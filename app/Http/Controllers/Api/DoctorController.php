<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Services\ClinicEventPublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function __construct(private ClinicEventPublisher $eventPublisher) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'doctors' => Doctor::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $doctor = Doctor::query()->create($this->validatedDoctor($request));
        $this->publishContentUpdated();

        return response()->json([
            'message' => 'Profil dokter berhasil ditambahkan.',
            'doctor' => $doctor,
        ], 201);
    }

    public function update(Request $request, Doctor $doctor): JsonResponse
    {
        $doctor->update($this->validatedDoctor($request));
        $doctor->refresh();
        $this->publishContentUpdated();

        return response()->json([
            'message' => 'Profil dokter berhasil diperbarui.',
            'doctor' => $doctor,
        ]);
    }

    public function destroy(Doctor $doctor): JsonResponse
    {
        $doctor->update(['is_active' => false]);
        $this->publishContentUpdated();

        return response()->json([
            'message' => 'Profil dokter berhasil dinonaktifkan.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedDoctor(Request $request): array
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'specialization' => ['required', 'string', 'max:100'],
            'str_sip_number' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string'],
            'photo_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'schedule_info' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        foreach (['full_name', 'specialization', 'str_sip_number', 'bio', 'schedule_info'] as $field) {
            if (isset($validated[$field])) {
                $validated[$field] = trim(strip_tags($validated[$field]));
            }
        }

        return $validated;
    }

    private function publishContentUpdated(): void
    {
        $this->eventPublisher->publish('clinic:content_updated', 'public', [
            'updated_at' => now()->toISOString(),
        ]);
    }
}
