<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientQueue;
use App\Services\ClinicEventPublisher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    private const STATUSES = ['WAITING', 'CALLED', 'SERVING', 'SKIPPED', 'COMPLETED', 'CANCELLED'];

    private const MAX_CALL_ATTEMPTS = 3;

    public function __construct(private ClinicEventPublisher $eventPublisher) {}

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', 'in:'.implode(',', self::STATUSES)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $date = $validated['date'] ?? today()->toDateString();
        $search = trim($validated['search'] ?? '');
        $baseQuery = PatientQueue::query()->whereDate('visit_date', $date);

        $queuesQuery = clone $baseQuery;
        if (isset($validated['status'])) {
            $queuesQuery->where('status', $validated['status']);
        }
        if ($search !== '') {
            $queuesQuery->where(function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where('patient_name', 'like', $term)
                    ->orWhere('companion_name', 'like', $term)
                    ->orWhere('queue_code', 'like', $term)
                    ->orWhere('notes', 'like', $term)
                    ->orWhere('medical_notes', 'like', $term);
            });
        }

        $summary = [
            'total_registered' => (clone $baseQuery)->count(),
            'waiting' => (clone $baseQuery)->where('status', 'WAITING')->count(),
            'completed' => (clone $baseQuery)->where('status', 'COMPLETED')->count(),
            'skipped' => (clone $baseQuery)->where('status', 'SKIPPED')->count(),
            'cancelled' => (clone $baseQuery)->where('status', 'CANCELLED')->count(),
        ];
        $currentActive = (clone $baseQuery)
            ->whereIn('status', ['CALLED', 'SERVING'])
            ->orderByDesc('called_at')
            ->first();

        $queues = $queuesQuery
            ->orderByDesc('is_priority')
            ->orderBy('queue_number')
            ->get();

        return response()->json([
            'date' => $date,
            'summary' => $summary,
            'current_active' => $currentActive ? $this->queuePayload($currentActive) : null,
            'queues' => $queues->map(fn (PatientQueue $queue): array => $this->queuePayload($queue)),
        ]);
    }

    public function next(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = $validated['date'] ?? today()->toDateString();

        $completedQueue = null;
        $queue = DB::transaction(function () use ($request, $date, &$completedQueue): ?PatientQueue {
            $activeQueue = PatientQueue::query()
                ->whereDate('visit_date', $date)
                ->whereIn('status', ['CALLED', 'SERVING'])
                ->lockForUpdate()
                ->orderByDesc('called_at')
                ->first();

            if ($activeQueue) {
                $activeQueue->update([
                    'status' => 'COMPLETED',
                    'completed_at' => now(),
                    'handled_by' => $request->user()->id,
                ]);
                $completedQueue = $activeQueue->refresh();
            }

            $nextQueue = PatientQueue::query()
                ->whereDate('visit_date', $date)
                ->where('status', 'WAITING')
                ->orderByDesc('is_priority')
                ->orderBy('queue_number')
                ->lockForUpdate()
                ->first();

            if (! $nextQueue) {
                return null;
            }

            $nextQueue->update([
                'status' => 'CALLED',
                'called_at' => now(),
                'recall_count' => $nextQueue->recall_count + (int) ($nextQueue->called_at !== null),
                'handled_by' => $request->user()->id,
            ]);

            return $nextQueue->refresh();
        }, attempts: 5);

        if (! $queue) {
            if ($completedQueue) {
                $this->publishQueueUpdate($completedQueue);
            }

            return response()->json([
                'error' => 'NO_WAITING_QUEUE',
                'message' => 'Tidak ada pasien yang sedang menunggu.',
            ], 404);
        }

        $this->publishQueueUpdate($queue, 'queue:called');

        return response()->json([
            'message' => 'Antrian berhasil dipanggil.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    public function recall(Request $request, PatientQueue $queue): JsonResponse
    {
        if (! in_array($queue->status, ['CALLED', 'SERVING'], true)) {
            return $this->invalidTransition('Hanya pasien yang sedang dipanggil atau dilayani yang dapat dipanggil ulang.');
        }

        $queue->increment('recall_count', 1, ['handled_by' => $request->user()->id]);
        $queue->refresh();
        $this->publishQueueUpdate($queue, 'queue:called');

        return response()->json([
            'message' => 'Panggilan antrian diulang.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    public function skip(Request $request, PatientQueue $queue): JsonResponse
    {
        if (! in_array($queue->status, ['WAITING', 'CALLED'], true)) {
            return $this->invalidTransition('Hanya antrian menunggu atau dipanggil yang dapat dilewati.');
        }

        $shouldCancel = $queue->status === 'CALLED'
            && $queue->called_at !== null
            && $queue->recall_count + 1 >= self::MAX_CALL_ATTEMPTS;
        $cancellationReason = $shouldCancel ? 'Tidak hadir setelah dipanggil 3 kali.' : null;

        $queue->update([
            'status' => $shouldCancel ? 'CANCELLED' : 'SKIPPED',
            'cancellation_reason' => $cancellationReason,
            'handled_by' => $request->user()->id,
        ]);
        $queue->refresh();
        $this->publishQueueUpdate($queue);

        return response()->json([
            'message' => $shouldCancel
                ? 'Pasien tidak hadir setelah dipanggil 3 kali. Antrian dibatalkan.'
                : 'Antrian berhasil dilewati.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    public function cancel(Request $request, PatientQueue $queue): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        if (! in_array($queue->status, ['WAITING', 'CALLED', 'SERVING', 'SKIPPED'], true)) {
            return $this->invalidTransition('Hanya antrian yang belum selesai atau dibatalkan yang dapat dibatalkan.');
        }

        $reason = trim($validated['reason'] ?? '');
        $queue->update([
            'status' => 'CANCELLED',
            'cancellation_reason' => $reason !== '' ? $reason : 'Dibatalkan oleh petugas.',
            'handled_by' => $request->user()->id,
        ]);
        $queue->refresh();
        $this->publishQueueUpdate($queue);

        return response()->json([
            'message' => 'Antrian berhasil dibatalkan.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    public function callSkipped(Request $request, PatientQueue $queue): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['nullable', 'in:CALLED,WAITING'],
        ]);

        if ($queue->status !== 'SKIPPED') {
            return $this->invalidTransition('Hanya pasien yang terlewat yang dapat dipanggil kembali.');
        }

        $action = $validated['action'] ?? 'CALLED';
        if ($action === 'CALLED') {
            $anotherActiveQueue = PatientQueue::query()
                ->whereDate('visit_date', $queue->visit_date->toDateString())
                ->whereIn('status', ['CALLED', 'SERVING'])
                ->exists();

            if ($anotherActiveQueue) {
                return $this->invalidTransition('Selesaikan antrian aktif sebelum memanggil pasien terlewat.');
            }
        }

        $queue->update([
            'status' => $action,
            'called_at' => $action === 'CALLED' ? now() : $queue->called_at,
            'recall_count' => $queue->recall_count + (int) ($action === 'CALLED' && $queue->called_at !== null),
            'handled_by' => $request->user()->id,
        ]);
        $queue->refresh();
        $this->publishQueueUpdate($queue, $action === 'CALLED' ? 'queue:called' : 'queue:updated');

        return response()->json([
            'message' => $action === 'CALLED' ? 'Pasien terlewat berhasil dipanggil.' : 'Pasien dikembalikan ke daftar tunggu.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    public function priority(Request $request, PatientQueue $queue): JsonResponse
    {
        $validated = $request->validate([
            'is_priority' => ['required', 'boolean'],
        ]);

        if ($queue->status !== 'WAITING') {
            return $this->invalidTransition('Prioritas hanya dapat diubah pada antrian yang menunggu.');
        }

        $queue->update([
            'is_priority' => $validated['is_priority'],
            'handled_by' => $request->user()->id,
        ]);
        $queue->refresh();
        $this->publishQueueUpdate($queue);

        return response()->json([
            'message' => 'Prioritas antrian berhasil diperbarui.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    public function complete(Request $request, PatientQueue $queue): JsonResponse
    {
        if (! in_array($queue->status, ['CALLED', 'SERVING'], true)) {
            return $this->invalidTransition('Hanya pasien aktif yang dapat ditandai selesai.');
        }

        $queue->update([
            'status' => 'COMPLETED',
            'completed_at' => now(),
            'handled_by' => $request->user()->id,
        ]);
        $queue->refresh();
        $this->publishQueueUpdate($queue);

        return response()->json([
            'message' => 'Pasien berhasil ditandai selesai.',
            'data' => $this->queuePayload($queue),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function queuePayload(PatientQueue $queue): array
    {
        return [
            'id' => $queue->id,
            'visit_date' => $queue->visit_date->toDateString(),
            'queue_number' => $queue->queue_number,
            'queue_code' => $queue->queue_code,
            'patient_name' => $queue->patient_name,
            'patient_age' => $queue->patient_age,
            'companion_name' => $queue->companion_name,
            'patient_phone' => $queue->patient_phone,
            'category' => $queue->category,
            'notes' => $queue->notes,
            'medical_notes' => $queue->medical_notes,
            'is_priority' => $queue->is_priority,
            'status' => $queue->status,
            'recall_count' => $queue->recall_count,
            'registered_at' => $queue->registered_at?->toISOString(),
            'called_at' => $queue->called_at?->toISOString(),
            'completed_at' => $queue->completed_at?->toISOString(),
            'cancellation_reason' => $queue->cancellation_reason,
        ];
    }

    private function invalidTransition(string $message): JsonResponse
    {
        return response()->json([
            'error' => 'INVALID_QUEUE_TRANSITION',
            'message' => $message,
        ], 409);
    }

    private function publishQueueUpdate(PatientQueue $queue, string $publicEvent = 'queue:updated'): void
    {
        $payload = $this->queuePayload($queue);
        $this->eventPublisher->publish('queue:updated', 'staff', $payload);

        if ($publicEvent === 'queue:called') {
            $this->eventPublisher->publish('queue:called', 'staff', $payload);
            $this->eventPublisher->publish('queue:called', 'public', [
                'visit_date' => $queue->visit_date->toDateString(),
                'queue_code' => $queue->queue_code,
                'status' => $queue->status,
            ]);
        }

        $this->eventPublisher->publish('queue:updated', 'public', [
            'visit_date' => $queue->visit_date->toDateString(),
            'current_serving_code' => PatientQueue::query()
                ->whereDate('visit_date', $queue->visit_date->toDateString())
                ->whereIn('status', ['CALLED', 'SERVING'])
                ->orderByDesc('called_at')
                ->value('queue_code'),
            'total_waiting' => PatientQueue::query()
                ->whereDate('visit_date', $queue->visit_date->toDateString())
                ->where('status', 'WAITING')
                ->count(),
        ]);
    }
}
