<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('clinic_profile')
            ->where(function ($query): void {
                $query->whereNull('operational_hours')
                    ->orWhere('operational_hours', '');
            })
            ->update([
                'operational_hours' => "Senin-Jumat 08.00-17.00\nSabtu 08.00-12.00\nMinggu tutup",
            ]);
    }

    public function down(): void
    {
        // Keep configured hours when rolling back this data migration.
    }
};
