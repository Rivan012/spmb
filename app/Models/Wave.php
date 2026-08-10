<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wave extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'is_active',
        'result_start_at',
        'result_end_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'result_start_at' => 'datetime',
            'result_end_at' => 'datetime',
        ];
    }

    /**
     * Check if result/kelulusan is currently visible (now between start and end).
     */
    public function isResultVisible(): bool
    {
        if (!$this->result_start_at) return false;
        $now = now();
        if ($now->lt($this->result_start_at)) return false;
        if ($this->result_end_at && $now->gt($this->result_end_at)) return false;
        return true;
    }

    /**
     * Get tracks for this wave.
     */
    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class);
    }

    /**
     * Get active tracks for this wave.
     */
    public function activeTracks(): HasMany
    {
        return $this->hasMany(Track::class)->where('is_active', true);
    }

    /**
     * Get registrations for this wave.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(StudentRegistration::class);
    }
}
