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
        Schema::create('queues', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('visit_date');
            $table->unsignedInteger('queue_number');
            $table->string('queue_code', 15);
            $table->string('patient_name', 150);
            $table->unsignedTinyInteger('patient_age')->nullable();
            $table->string('patient_phone', 25);
            $table->string('companion_name', 150)->nullable();
            $table->string('patient_nik', 20)->nullable();
            $table->enum('category', ['UMUM', 'BPJS', 'PRIORITAS'])->default('UMUM');
            $table->text('notes')->nullable();
            $table->text('medical_notes')->nullable();
            $table->enum('status', ['WAITING', 'CALLED', 'SERVING', 'SKIPPED', 'COMPLETED', 'CANCELLED'])->default('WAITING');
            $table->boolean('is_priority')->default(false);
            $table->unsignedInteger('recall_count')->default(0);
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['visit_date', 'queue_number']);
            $table->unique(['visit_date', 'queue_code']);
            $table->index(['visit_date', 'status', 'is_priority']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
