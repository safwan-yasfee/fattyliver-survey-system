<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FibrosisScore extends Model
{
    protected $fillable = [
        'fast_score',
        'fast_assessment_date',
        'fast_source',
        'fast_notes',
    ];

    protected function casts(): array
    {
        return [
            'fast_score' => 'decimal:5',
            'fast_assessment_date' => 'date',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(
            Visit::class,
            'visit_id',
            'visit_id'
        );
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}