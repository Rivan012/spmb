<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nisn',
        'nik',
        'phone',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'school_name',
        'school_npsn',
        'school_address',
        'graduation_year',
        'previous_major',
        'father_name',
        'father_nik',
        'father_birth_year',
        'father_education',
        'father_occupation',
        'father_income',
        'mother_name',
        'mother_nik',
        'mother_birth_year',
        'mother_education',
        'mother_occupation',
        'mother_income',
        'parent_phone',
        'parent_address',
        'is_completed',
        'is_permanent',
        'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_completed' => 'boolean',
            'is_permanent' => 'boolean',
            'locked_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
