<?php

namespace Database\Seeders;

use App\Models\ClinicProfile;
use App\Models\Doctor;
use App\Models\PracticeSession;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        ClinicProfile::query()->firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Klinik Sehat',
                'tagline' => 'Klinik keluarga terpercaya',
                'about_description' => 'Tim medis kami siap membantu Anda dan keluarga merasa lebih baik.',
                'operational_hours' => "Senin-Jumat 08.00-17.00\nSabtu 08.00-12.00\nMinggu tutup",
            ],
        );

        Doctor::query()->firstOrCreate(
            ['full_name' => 'dr. Maya Putri, M.Kes.'],
            [
                'specialization' => 'Dokter Umum',
                'bio' => 'Mendampingi kesehatan Anda dengan pemeriksaan yang ramah dan menyeluruh.',
                'is_active' => true,
            ],
        );

        PracticeSession::query()->firstOrCreate(
            ['session_date' => today()->toDateString()],
            ['is_open' => true, 'opened_at' => now()],
        );
    }
}
