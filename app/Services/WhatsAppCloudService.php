<?php

namespace App\Services;

use App\Models\PatientQueue;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppCloudService
{
    /**
     * @return array{status: 'disabled'|'skipped'|'sent'|'failed', message: string, provider_message_id?: string}
     */
    public function sendRegistrationConfirmation(PatientQueue $queue): array
    {
        $configuration = config('services.whatsapp');

        if (! ($configuration['enabled'] ?? false)) {
            return [
                'status' => 'disabled',
                'message' => 'Notifikasi WhatsApp belum diaktifkan.',
            ];
        }

        $accessToken = trim((string) ($configuration['access_token'] ?? ''));
        $phoneNumberId = trim((string) ($configuration['phone_number_id'] ?? ''));

        if ($accessToken === '' || $phoneNumberId === '') {
            return [
                'status' => 'disabled',
                'message' => 'Konfigurasi WhatsApp Cloud API belum lengkap.',
            ];
        }

        $recipient = $this->normalizeRecipient($queue->patient_phone);
        if ($recipient === null) {
            return [
                'status' => 'failed',
                'message' => 'Nomor WhatsApp pasien tidak valid.',
            ];
        }

        $clinicName = config('app.name', 'Klinik Sehat');
        $message = implode("\n", [
            "Halo {$queue->patient_name},",
            '',
            "Pendaftaran Anda di {$clinicName} berhasil diterima.",
            "Nomor antrean: {$queue->queue_code}",
            'Tanggal kunjungan: '.$queue->visit_date->translatedFormat('l, d-m-Y'),
            "Status: {$queue->status}",
            '',
            'Mohon hadir sesuai jadwal pelayanan klinik.',
        ]);

        $apiVersion = trim((string) ($configuration['api_version'] ?? 'v23.0'));
        $apiVersion = $apiVersion !== '' ? $apiVersion : 'v23.0';

        try {
            $response = Http::acceptJson()
                ->withToken($accessToken)
                ->timeout(10)
                ->retry(2, 500, throw: false)
                ->post("https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $recipient,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => $message,
                    ],
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('WhatsApp Cloud API connection failed.', [
                'queue_id' => $queue->id,
                'exception' => $exception->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'message' => 'Notifikasi WhatsApp tidak dapat dikirim karena masalah koneksi.',
            ];
        }

        if (! $response->successful()) {
            $providerCode = data_get($response->json(), 'error.code');
            Log::warning('WhatsApp Cloud API rejected a registration message.', [
                'queue_id' => $queue->id,
                'http_status' => $response->status(),
                'provider_code' => $providerCode,
            ]);

            return [
                'status' => 'failed',
                'message' => 'Notifikasi WhatsApp ditolak oleh penyedia.',
            ];
        }

        $providerMessageId = data_get($response->json(), 'messages.0.id');

        return [
            'status' => 'sent',
            'message' => 'Konfirmasi pendaftaran berhasil dikirim melalui WhatsApp.',
            'provider_message_id' => is_string($providerMessageId) ? $providerMessageId : null,
        ];
    }

    private function normalizeRecipient(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', trim($phone));
        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        if (strlen($digits) < 10 || strlen($digits) > 15) {
            return null;
        }

        return $digits;
    }

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
