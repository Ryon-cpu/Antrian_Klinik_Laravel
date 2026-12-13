<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'tagline',
    'about_description',
    'address',
    'phone',
    'email',
    'operational_hours',
])]
class ClinicProfile extends Model
{
    protected $table = 'clinic_profile';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
    }
}
