<?php

namespace Tests\Feature;

use App\Models\ClinicEvent;
use App\Models\Doctor;
use App\Models\PatientQueue;
use App\Models\PracticeSession;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use Tymon\JWTAuth\JWTGuard;

class ClinicBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_staff_dashboard_shows_jwt_login_before_operational_data(): void
    {
        $this->get('/petugas/dashboard')
            ->assertOk()
            ->assertSee('Masuk ke dashboard')
            ->assertSee('id="staff-login-form"', false)
            ->assertSee('href="#antrean"', false)
            ->assertSee('href="#selesai-diperiksa"', false)
            ->assertSee('href="#pasien-dibatalkan"', false)
            ->assertSee('href="#dokter"', false)
            ->assertSee('href="#jam-pelayanan"', false)
            ->assertSee('href="#laporan"', false)
            ->assertSee('id="clinic-hours-form"', false)
            ->assertSee('data-staff-view="clinic-hours"', false)
            ->assertSee('Buka Layar Antrean')
            ->assertSee('data-staff-view="dashboard"', false)
            ->assertSee('data-staff-view="queues"', false)
            ->assertSee('data-staff-view="completed"', false)
            ->assertSee('data-staff-view="cancelled"', false)
            ->assertSee('data-staff-view="doctors"', false)
            ->assertSee('data-staff-view="reports"', false)
            ->assertSee('Ringkasan Antrean')
            ->assertSee('Dokter & Praktik', false)
            ->assertSee('Ringkasan Kunjungan')
            ->assertSee('data-dashboard-current-serving', false)
            ->assertSee('data-dashboard-doctor-name', false);
    }

    public function test_public_queue_display_page_is_available_for_the_waiting_room_screen(): void
    {
        $this->get('/layar-antrean')
            ->assertOk()
            ->assertSee('INFORMASI ANTREAN PASIEN')
            ->assertSee('data-queue-display', false)
            ->assertSee('data-current-queue', false)
            ->assertSee('data-waiting-count', false)
            ->assertSee('data-queue-sound-toggle', false)
            ->assertSee('Aktifkan suara panggilan');
    }

    public function test_staff_section_urls_redirect_to_dashboard_anchors(): void
    {
        $pages = [
            '/petugas/antrean' => '#antrean',
            '/petugas/selesai-diperiksa' => '#selesai-diperiksa',
            '/petugas/dibatalkan' => '#pasien-dibatalkan',
            '/petugas/jadwal-dokter' => '#dokter',
            '/petugas/jam-pelayanan' => '#jam-pelayanan',
            '/petugas/laporan' => '#laporan',
        ];

        foreach ($pages as $uri => $anchor) {
            $response = $this->get($uri)->assertRedirect();
            $this->assertStringEndsWith('/petugas/dashboard'.$anchor, $response->headers->get('Location'));
        }
    }

    public function test_public_landing_info_returns_the_seeded_clinic_and_single_active_doctor(): void
    {
        $this->getJson('/api/public/landing-info')
            ->assertOk()
            ->assertJsonPath('clinic.name', 'Klinik Sehat')
            ->assertJsonPath('clinic.operational_hours', "Senin-Jumat 08.00-17.00\nSabtu 08.00-12.00\nMinggu tutup")
            ->assertJsonPath('practice_status.is_open', true)
            ->assertJsonCount(1, 'doctors')
            ->assertJsonPath('doctors.0.full_name', 'dr. Maya Putri, M.Kes.');
    }

    public function test_public_registration_form_has_an_optional_nik_input(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('name="patient_nik"', false)
            ->assertSee('Masukkan NIK pasien');
    }

    public function test_public_event_stream_returns_recent_events_without_keepalive_polling(): void
    {
        $event = ClinicEvent::query()->create([
            'audience' => 'public',
            'event_name' => 'queue:updated',
            'data' => [
                'visit_date' => today()->toDateString(),
                'current_serving_code' => 'A-001',
                'total_waiting' => 2,
            ],
            'created_at' => now(),
        ]);

        $response = $this->get('/api/public/events', [
            'Last-Event-ID' => (string) ($event->id - 1),
        ]);

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/event-stream; charset=UTF-8')
            ->assertStreamedContent(
                "retry: 3000\n\n".
                "id: {$event->id}\n".
                "event: queue:updated\n".
                'data: {"visit_date":"'.today()->toDateString().'","current_serving_code":"A-001","total_waiting":2}'."\n\n",
            );
    }

    public function test_public_event_stream_starts_after_existing_events_when_no_cursor_is_provided(): void
    {
        $event = ClinicEvent::query()->create([
            'audience' => 'public',
            'event_name' => 'queue:called',
            'data' => [
                'visit_date' => today()->toDateString(),
                'queue_code' => 'A-001',
                'status' => 'CALLED',
            ],
            'created_at' => now(),
        ]);

        $this->get('/api/public/events')
            ->assertOk()
            ->assertStreamedContent("retry: 3000\n\nid: {$event->id}\n\n");
    }

    public function test_public_registration_creates_a_sanitized_queue_with_daily_numbering(): void
    {
        $this->postJson('/api/public/queues/register', $this->registrationPayload([
            'patient_name' => '<strong>Budi Santoso</strong>',
            'companion_name' => '<em>Siti Aminah</em>',
            'patient_nik' => '3201234567890123',
            'notes' => '<script>alert(1)</script>Demam sejak kemarin.',
        ]))
            ->assertCreated()
            ->assertJsonPath('data.queue_code', 'A-001')
            ->assertJsonPath('data.patient_name', 'Budi Santoso')
            ->assertJsonPath('data.companion_name', 'Siti Aminah')
            ->assertJsonPath('data.notes', 'alert(1)Demam sejak kemarin.')
            ->assertJsonPath('data.status', 'WAITING');

        $this->postJson('/api/public/queues/register', $this->registrationPayload([
            'patient_phone' => '08123456790',
        ]))
            ->assertCreated()
            ->assertJsonPath('data.queue_code', 'A-002');

        $this->assertDatabaseCount('queues', 2);
        $this->assertDatabaseHas('queues', [
            'queue_code' => 'A-001',
            'patient_nik' => '3201234567890123',
        ]);
        $this->assertDatabaseHas('clinic_events', [
            'audience' => 'staff',
            'event_name' => 'queue:new_registered',
        ]);
        $publicEvent = ClinicEvent::query()
            ->where('audience', 'public')
            ->where('event_name', 'queue:updated')
            ->firstOrFail();
        $this->assertArrayNotHasKey('patient_name', $publicEvent->data);
    }

    public function test_public_registration_can_send_a_whatsapp_confirmation_through_cloud_api(): void
    {
        config()->set('services.whatsapp', [
            'enabled' => true,
            'access_token' => 'test-token',
            'phone_number_id' => '123456789',
            'api_version' => 'v23.0',
        ]);

        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'messages' => [['id' => 'wamid.test-message']],
            ], 200),
        ]);

        $this->postJson('/api/public/queues/register', $this->registrationPayload([
            'patient_phone' => '08123456789',
        ]))
            ->assertCreated()
            ->assertJsonPath('data.whatsapp_status.status', 'sent')
            ->assertJsonPath('data.whatsapp_status.provider_message_id', 'wamid.test-message');

        Http::assertSent(function ($request): bool {
            $body = $request->data();

            return $request->url() === 'https://graph.facebook.com/v23.0/123456789/messages'
                && $body['messaging_product'] === 'whatsapp'
                && $body['to'] === '628123456789'
                && str_contains($body['text']['body'], 'A-001');
        });
    }

    public function test_public_registration_is_blocked_when_today_is_closed(): void
    {
        PracticeSession::query()->whereDate('session_date', today())->update([
            'is_open' => false,
            'closed_at' => now(),
        ]);

        $this->postJson('/api/public/queues/register', $this->registrationPayload())
            ->assertForbidden()
            ->assertJsonPath('error', 'PRACTICE_CLOSED');

        $this->assertDatabaseCount('queues', 0);
    }

    public function test_public_registration_is_rate_limited_by_ip(): void
    {
        foreach (range(1, 5) as $index) {
            $this->postJson('/api/public/queues/register', $this->registrationPayload([
                'patient_phone' => '0812345678'.$index,
            ]))->assertCreated();
        }

        $this->postJson('/api/public/queues/register', $this->registrationPayload([
            'patient_phone' => '08123456786',
        ]))
            ->assertTooManyRequests()
            ->assertJsonPath('error', 'RATE_LIMITED');
    }

    public function test_staff_login_issues_a_jwt_and_protected_routes_require_it(): void
    {
        $user = User::factory()->create([
            'username' => 'petugas1',
            'password' => 'correct horse battery staple',
        ]);

        $this->getJson('/api/staff/auth/me')->assertUnauthorized();

        $login = $this->postJson('/api/auth/login', [
            'username' => 'petugas1',
            'password' => 'correct horse battery staple',
        ])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.username', 'petugas1');

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/staff/auth/me')
            ->assertOk()
            ->assertJsonPath('user.name', $user->name);

        $this->withToken($token)
            ->postJson('/api/staff/auth/logout')
            ->assertOk();
    }

    public function test_deactivated_staff_cannot_continue_using_an_existing_jwt(): void
    {
        $staff = User::factory()->create();
        $token = $this->createStaffToken($staff);
        $staff->update(['is_active' => false]);

        $this->withToken($token)
            ->getJson('/api/staff/auth/me')
            ->assertForbidden()
            ->assertJsonPath('error', 'ACCOUNT_INACTIVE');
    }

    public function test_staff_can_close_practice_and_public_registration_is_blocked(): void
    {
        $staff = User::factory()->create();
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->postJson('/api/staff/practice/toggle', [
                'is_open' => false,
                'closed_reason' => 'Kuota hari ini penuh.',
            ])
            ->assertOk()
            ->assertJsonPath('practice_status.is_open', false)
            ->assertJsonPath('practice_status.closed_reason', 'Kuota hari ini penuh.');

        $this->getJson('/api/public/landing-info')
            ->assertOk()
            ->assertJsonPath('practice_status.is_open', false);
        $this->assertDatabaseHas('clinic_events', [
            'audience' => 'public',
            'event_name' => 'practice:status_changed',
        ]);

        $this->postJson('/api/public/queues/register', $this->registrationPayload())
            ->assertForbidden();
    }

    public function test_staff_content_updates_publish_public_refresh_events(): void
    {
        $staff = User::factory()->create();
        $doctor = Doctor::query()->firstOrFail();
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->putJson('/api/staff/clinic-profile', [
                'name' => 'Klinik Sehat Baru',
                'tagline' => 'Melayani dengan ramah.',
                'operational_hours' => "Senin-Sabtu 07.00-16.00\nMinggu tutup",
            ])
            ->assertOk()
            ->assertJsonPath('clinic.name', 'Klinik Sehat Baru')
            ->assertJsonPath('clinic.operational_hours', "Senin-Sabtu 07.00-16.00\nMinggu tutup");

        $this->withToken($token)
            ->getJson('/api/public/landing-info')
            ->assertOk()
            ->assertJsonPath('clinic.operational_hours', "Senin-Sabtu 07.00-16.00\nMinggu tutup");

        $this->withToken($token)
            ->putJson("/api/staff/doctors/{$doctor->id}", [
                'full_name' => 'dr. Maya Putri, M.Kes.',
                'specialization' => 'Dokter Umum',
                'bio' => 'Pemeriksaan kesehatan umum.',
            ])
            ->assertOk();

        $this->assertDatabaseCount('clinic_events', 2);
        $this->assertDatabaseHas('clinic_events', [
            'audience' => 'public',
            'event_name' => 'clinic:content_updated',
        ]);
    }

    public function test_staff_queue_search_filters_by_patient_and_note(): void
    {
        $staff = User::factory()->create();
        $this->createQueue([
            'queue_number' => 1,
            'queue_code' => 'A-001',
            'patient_name' => 'Budi Santoso',
            'notes' => 'Demam tinggi',
        ]);
        $this->createQueue([
            'queue_number' => 2,
            'queue_code' => 'A-002',
            'patient_name' => 'Siti Aminah',
            'notes' => 'Kontrol rutin',
        ]);
        $this->createQueue([
            'queue_number' => 3,
            'queue_code' => 'A-003',
            'status' => 'CANCELLED',
        ]);
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->getJson('/api/staff/queues?search=Demam&status=WAITING')
            ->assertOk()
            ->assertJsonPath('summary.total_registered', 3)
            ->assertJsonPath('summary.waiting', 2)
            ->assertJsonPath('summary.cancelled', 1)
            ->assertJsonCount(1, 'queues')
            ->assertJsonPath('queues.0.patient_name', 'Budi Santoso');
    }

    public function test_staff_next_call_completes_the_active_queue_and_calls_priority_first(): void
    {
        $staff = User::factory()->create();
        $active = $this->createQueue([
            'queue_number' => 1,
            'queue_code' => 'A-001',
            'status' => 'CALLED',
            'called_at' => now()->subMinutes(5),
        ]);
        $regular = $this->createQueue([
            'queue_number' => 2,
            'queue_code' => 'A-002',
        ]);
        $priority = $this->createQueue([
            'queue_number' => 3,
            'queue_code' => 'A-003',
            'category' => 'PRIORITAS',
            'is_priority' => true,
        ]);
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->postJson('/api/staff/queues/next')
            ->assertOk()
            ->assertJsonPath('data.id', $priority->id)
            ->assertJsonPath('data.status', 'CALLED');

        $this->assertDatabaseHas('queues', [
            'id' => $active->id,
            'status' => 'COMPLETED',
        ]);
        $this->assertDatabaseHas('queues', [
            'id' => $regular->id,
            'status' => 'WAITING',
        ]);
        $this->assertDatabaseHas('clinic_events', [
            'audience' => 'staff',
            'event_name' => 'queue:called',
        ]);
        $this->assertDatabaseHas('clinic_events', [
            'audience' => 'public',
            'event_name' => 'queue:called',
        ]);
    }

    public function test_staff_can_return_a_skipped_queue_to_waiting(): void
    {
        $staff = User::factory()->create();
        $queue = $this->createQueue(['status' => 'SKIPPED']);
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/call-skipped", ['action' => 'WAITING'])
            ->assertOk()
            ->assertJsonPath('data.status', 'WAITING');

        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'status' => 'WAITING',
        ]);
    }

    public function test_patient_queue_is_cancelled_after_missing_the_third_call(): void
    {
        $staff = User::factory()->create();
        $queue = $this->createQueue(['queue_number' => 1]);
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->postJson('/api/staff/queues/next')
            ->assertOk()
            ->assertJsonPath('data.id', $queue->id)
            ->assertJsonPath('data.recall_count', 0);

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/skip")
            ->assertOk()
            ->assertJsonPath('data.status', 'SKIPPED');

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/call-skipped")
            ->assertOk()
            ->assertJsonPath('data.recall_count', 1);

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/skip")
            ->assertOk()
            ->assertJsonPath('data.status', 'SKIPPED');

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/call-skipped")
            ->assertOk()
            ->assertJsonPath('data.recall_count', 2);

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/skip")
            ->assertOk()
            ->assertJsonPath('message', 'Pasien tidak hadir setelah dipanggil 3 kali. Antrian dibatalkan.')
            ->assertJsonPath('data.status', 'CANCELLED')
            ->assertJsonPath('data.cancellation_reason', 'Tidak hadir setelah dipanggil 3 kali.');

        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'status' => 'CANCELLED',
            'recall_count' => 2,
            'cancellation_reason' => 'Tidak hadir setelah dipanggil 3 kali.',
        ]);
    }

    public function test_staff_can_manually_cancel_a_queue_with_a_reason(): void
    {
        $staff = User::factory()->create();
        $queue = $this->createQueue();
        $token = $this->createStaffToken($staff);

        $this->withToken($token)
            ->postJson("/api/staff/queues/{$queue->id}/cancel", [
                'reason' => 'Dibatalkan atas permintaan pasien.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'CANCELLED')
            ->assertJsonPath('data.cancellation_reason', 'Dibatalkan atas permintaan pasien.');

        $this->assertDatabaseHas('queues', [
            'id' => $queue->id,
            'status' => 'CANCELLED',
            'cancellation_reason' => 'Dibatalkan atas permintaan pasien.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function registrationPayload(array $overrides = []): array
    {
        return array_merge([
            'visit_date' => today()->toDateString(),
            'patient_name' => 'Budi Santoso',
            'age' => 35,
            'patient_phone' => '08123456789',
            'category' => 'UMUM',
            'notes' => 'Demam.',
        ], $overrides);
    }

    private function createStaffToken(User $staff): string
    {
        $guard = auth('api');
        if (! $guard instanceof JWTGuard) {
            throw new \LogicException('The API guard must use JWT authentication.');
        }

        return $guard->login($staff);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createQueue(array $overrides = []): PatientQueue
    {
        $queueNumber = $overrides['queue_number'] ?? 10;

        return PatientQueue::query()->create(array_merge([
            'visit_date' => today()->toDateString(),
            'queue_number' => $queueNumber,
            'queue_code' => 'A-'.str_pad((string) $queueNumber, 3, '0', STR_PAD_LEFT),
            'patient_name' => 'Pasien Uji',
            'patient_age' => 30,
            'patient_phone' => '08123456789',
            'category' => 'UMUM',
            'status' => 'WAITING',
            'is_priority' => false,
            'recall_count' => 0,
            'registered_at' => now(),
        ], $overrides));
    }
}
