<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clinic_events', function (Blueprint $table) {
            $table->id();
            $table->string('audience', 10);
            $table->string('event_name', 64);
            $table->json('data');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['audience', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_events');
    }
};
