<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    protected $fillable = [
        'user_id',
        'semester',
        'math',
        'indonesian',
        'english',
        'science',
        'average',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'math' => 'float',
            'indonesian' => 'float',
            'english' => 'float',
            'science' => 'float',
            'average' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
