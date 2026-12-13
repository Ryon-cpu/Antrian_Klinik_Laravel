<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'visit_date',
    'queue_number',
    'queue_code',
    'patient_name',
    'patient_age',
    'patient_phone',
    'companion_name',
    'patient_nik',
    'category',
    'notes',
    'medical_notes',
    'status',
    'is_priority',
    'recall_count',
    'registered_at',
    'called_at',
    'completed_at',
    'cancellation_reason',
    'handled_by',
])]
class PatientQueue extends Model
{
    protected $table = 'queues';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visit_date' => 'date:Y-m-d',
            'is_priority' => 'boolean',
            'registered_at' => 'datetime',
            'called_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
