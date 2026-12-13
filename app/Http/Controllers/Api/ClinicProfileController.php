<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClinicProfile;
use App\Services\ClinicEventPublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClinicProfileController extends Controller
{
    public function __construct(private ClinicEventPublisher $eventPublisher) {}

    public function show(): JsonResponse
    {
        return response()->json([
            'clinic' => ClinicProfile::query()->firstOrFail(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'about_description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'operational_hours' => ['nullable', 'string', 'max:1000'],
        ]);

        foreach (['name', 'tagline', 'about_description', 'address', 'phone', 'operational_hours'] as $field) {
            if (array_key_exists($field, $validated) && $validated[$field] !== null) {
                $validated[$field] = trim(strip_tags($validated[$field]));
            }
        }

        $clinic = ClinicProfile::query()->firstOrFail();
        $clinic->update($validated);
        $clinic->refresh();
        $this->eventPublisher->publish('clinic:content_updated', 'public', [
            'updated_at' => $clinic->updated_at?->toISOString(),
        ]);

        return response()->json([
            'message' => 'Profil klinik berhasil diperbarui.',
            'clinic' => $clinic,
        ]);
    }
}
