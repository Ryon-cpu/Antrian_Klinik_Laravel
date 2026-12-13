<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PracticeSession;
use App\Services\ClinicEventPublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PracticeController extends Controller
{
    public function __construct(private ClinicEventPublisher $eventPublisher) {}

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'is_open' => ['required', 'boolean'],
            'closed_reason' => ['nullable', 'string', 'max:255'],
        ]);
        $isOpen = (bool) $validated['is_open'];

        $session = DB::transaction(function () use ($validated, $isOpen, $request): PracticeSession {
            PracticeSession::query()->firstOrCreate(
                ['session_date' => today()->toDateString()],
                ['is_open' => false],
            );

            $session = PracticeSession::query()
                ->whereDate('session_date', today()->toDateString())
                ->lockForUpdate()
                ->firstOrFail();

            $session->update([
                'is_open' => $isOpen,
                'opened_at' => $isOpen ? now() : $session->opened_at,
                'closed_at' => $isOpen ? null : now(),
                'closed_reason' => $isOpen
                    ? null
                    : (isset($validated['closed_reason']) ? trim(strip_tags($validated['closed_reason'])) : null),
                'updated_by' => $request->user()->id,
            ]);

            $session->refresh();
            $this->eventPublisher->publish('practice:status_changed', 'public', [
                'session_date' => $session->session_date->toDateString(),
                'is_open' => $session->is_open,
                'closed_reason' => $session->closed_reason,
            ]);

            return $session;
        });

        $status = $session->is_open ? 'DIBUKA' : 'TUTUP';

        return response()->json([
            'message' => "Status praktik klinik berhasil diperbarui menjadi {$status}.",
            'practice_status' => [
                'session_date' => $session->session_date->toDateString(),
                'is_open' => $session->is_open,
                'closed_reason' => $session->closed_reason,
            ],
        ]);
    }
}
