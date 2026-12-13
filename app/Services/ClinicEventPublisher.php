<?php

namespace App\Services;

use App\Models\ClinicEvent;

class ClinicEventPublisher
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function publish(string $eventName, string $audience, array $data): void
    {
        ClinicEvent::query()->create([
            'audience' => $audience,
            'event_name' => $eventName,
            'data' => $data,
            'created_at' => now(),
        ]);
    }
}
