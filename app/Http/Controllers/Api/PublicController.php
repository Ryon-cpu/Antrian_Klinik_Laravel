<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClinicProfile;
use App\Models\Doctor;
use App\Models\PatientQueue;
use App\Models\PracticeSession;
use App\Services\ClinicEventPublisher;
use App\Services\WhatsAppCloudService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class PublicController extends Controller
{
    private const MAX_PUBLIC_REGISTRATIONS = 5;

    public function __construct(
        private ClinicEventPublisher $eventPublisher,
        private WhatsAppCloudService $whatsAppCloudService,
    ) {}

    public function landingInfo(): JsonResponse
    {
        $today = today()->toDateString();
        $clinic = ClinicProfile::query()->firstOrFail();
        $practiceSession = PracticeSession::query()->firstOrCreate(
            ['session_date' => $today],
            ['is_open' => false],
        );
        $currentServing = PatientQueue::query()
            ->whereDate('visit_date', $today)
            ->whereIn('status', ['CALLED', 'SERVING'])
            ->orderByDesc('called_at')
            ->first();

        return response()->json([
            'clinic' => $clinic->only([
                'name',
                'tagline',
                'about_description',
                'address',
                'phone',
                'operational_hours',
            ]),
            'doctors' => Doctor::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->get([
                    'id',
                    'full_name',
                    'specialization',
                    'str_sip_number',
                    'bio',
                    'photo_url',
                    'schedule_info',
                ]),
            'practice_status' => [
                'is_open' => $practiceSession->is_open,
                'session_date' => $today,
                'closed_reason' => $practiceSession->closed_reason,
            ],
            'queue_summary' => [
                'current_serving_code' => $currentServing?->queue_code,
                'total_waiting_today' => PatientQueue::query()
                    ->whereDate('visit_date', $today)
                    ->where('status', 'WAITING')
                    ->count(),
            ],
        ]);
    }

    public function registerQueue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visit_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'patient_name' => ['required', 'string', 'max:150'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'patient_phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+()\\s-]+$/'],
            'companion_name' => ['nullable', 'string', 'max:150'],
            'patient_nik' => ['nullable', 'string', 'max:20', 'regex:/^\\d+$/'],
            'category' => ['nullable', 'in:UMUM,BPJS,PRIORITAS'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'medical_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $phoneKey = hash('sha256', preg_replace('/\s+/', '', $validated['patient_phone']) ?? '');
        $rateLimitKeys = [
            'public-registration:ip:'.hash('sha256', (string) $request->ip()),
            'public-registration:phone:'.$phoneKey,
        ];

        foreach ($rateLimitKeys as $key) {
            if (RateLimiter::tooManyAttempts($key, self::MAX_PUBLIC_REGISTRATIONS)) {
                return response()->json([
                    'error' => 'RATE_LIMITED',
                    'message' => 'Batas pendaftaran tercapai. Silakan coba kembali beberapa menit lagi.',
                    'retry_after' => RateLimiter::availableIn($key),
                ], 429);
            }
        }

        foreach ($rateLimitKeys as $key) {
            RateLimiter::hit($key, 600);
        }

        $patientName = trim(strip_tags($validated['patient_name']));
        if ($patientName === '') {
            return response()->json([
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => ['patient_name' => ['Nama pasien wajib diisi.']],
            ], 422);
        }

        $visitDate = $validated['visit_date'];
        if ($visitDate === today()->toDateString()) {
            $practiceSession = PracticeSession::query()
                ->whereDate('session_date', $visitDate)
                ->first();

            if (! $practiceSession?->is_open) {
                return response()->json([
                    'error' => 'PRACTICE_CLOSED',
                    'message' => 'Maaf, pendaftaran antrian sedang ditutup karena praktik klinik belum dibuka atau sudah selesai.',
                ], 403);
            }
        }

        $queue = DB::transaction(function () use ($validated, $patientName, $visitDate): PatientQueue {
            ClinicProfile::query()->lockForUpdate()->firstOrFail();

            if ($visitDate === today()->toDateString()) {
                $practiceSession = PracticeSession::query()
                    ->whereDate('session_date', $visitDate)
                    ->lockForUpdate()
                    ->first();

                if (! $practiceSession?->is_open) {
                    throw new HttpResponseException(response()->json([
                        'error' => 'PRACTICE_CLOSED',
                        'message' => 'Maaf, pendaftaran antrian sedang ditutup karena praktik klinik belum dibuka atau sudah selesai.',
                    ], 403));
                }
            }

            $queueNumber = ((int) PatientQueue::query()
                ->whereDate('visit_date', $visitDate)
                ->max('queue_number')) + 1;
            $isPriority = ($validated['category'] ?? 'UMUM') === 'PRIORITAS';
            $queuePrefix = $isPriority ? 'P-' : 'A-';

            $queue = PatientQueue::query()->create([
                'visit_date' => $visitDate,
                'queue_number' => $queueNumber,
                'queue_code' => $queuePrefix.str_pad((string) $queueNumber, 3, '0', STR_PAD_LEFT),
                'patient_name' => $patientName,
                'patient_age' => $validated['age'] ?? null,
                'patient_phone' => trim(strip_tags($validated['patient_phone'])),
                'companion_name' => isset($validated['companion_name'])
                    ? trim(strip_tags($validated['companion_name']))
                    : null,
                'patient_nik' => $validated['patient_nik'] ?? null,
                'category' => $validated['category'] ?? 'UMUM',
                'notes' => isset($validated['notes']) ? trim(strip_tags($validated['notes'])) : null,
                'medical_notes' => isset($validated['medical_notes']) ? trim(strip_tags($validated['medical_notes'])) : null,
                'status' => 'WAITING',
                'is_priority' => $isPriority,
                'registered_at' => now(),
            ]);

            $this->eventPublisher->publish('queue:new_registered', 'staff', [
                'id' => $queue->id,
                'visit_date' => $visitDate,
                'queue_code' => $queue->queue_code,
                'patient_name' => $queue->patient_name,
                'patient_age' => $queue->patient_age,
                'patient_phone' => $queue->patient_phone,
                'companion_name' => $queue->companion_name,
                'category' => $queue->category,
                'notes' => $queue->notes,
                'medical_notes' => $queue->medical_notes,
                'status' => $queue->status,
                'registered_at' => $queue->registered_at->toISOString(),
            ]);
            $this->eventPublisher->publish('queue:updated', 'public', $this->publicQueueSummary($visitDate));

            return $queue;
        }, attempts: 5);

        $priorityOrder = $queue->is_priority ? 1 : 0;
        $waitingAhead = PatientQueue::query()
            ->whereDate('visit_date', $visitDate)
            ->where('status', 'WAITING')
            ->where(function ($query) use ($queue, $priorityOrder): void {
                $query->where('is_priority', '>', $priorityOrder)
                    ->orWhere(function ($query) use ($queue, $priorityOrder): void {
                        $query->where('is_priority', $priorityOrder)
                            ->where('queue_number', '<', $queue->queue_number);
                    });
            })
            ->count();

        $whatsAppStatus = $this->whatsAppCloudService->sendRegistrationConfirmation($queue);

        return response()->json([
            'message' => 'Pendaftaran antrian berhasil',
            'data' => [
                'id' => $queue->id,
                'visit_date' => $queue->visit_date->toDateString(),
                'queue_code' => $queue->queue_code,
                'patient_name' => $queue->patient_name,
                'patient_age' => $queue->patient_age,
                'companion_name' => $queue->companion_name,
                'category' => $queue->category,
                'notes' => $queue->notes,
                'medical_notes' => $queue->medical_notes,
                'status' => $queue->status,
                'waiting_ahead' => $waitingAhead,
                'registered_at' => $queue->registered_at->toISOString(),
                'whatsapp_status' => $whatsAppStatus,
            ],
        ], 201);
    }

    /**
     * @return array{visit_date: string, current_serving_code: string|null, total_waiting: int}
     */
    private function publicQueueSummary(string $visitDate): array
    {
        return [
            'visit_date' => $visitDate,
            'current_serving_code' => PatientQueue::query()
                ->whereDate('visit_date', $visitDate)
                ->whereIn('status', ['CALLED', 'SERVING'])
                ->orderByDesc('called_at')
                ->value('queue_code'),
            'total_waiting' => PatientQueue::query()
                ->whereDate('visit_date', $visitDate)
                ->where('status', 'WAITING')
                ->count(),
        ];
    }
}
