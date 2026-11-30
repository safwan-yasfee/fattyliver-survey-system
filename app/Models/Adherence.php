<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Adherence extends Model
{
    protected $table = 'adherence';

    protected $fillable = [
        'assessment_date',

        // Retained for existing assessments.
        'tablets_expected',
        'tablets_taken',

        // Structured questionnaire fields.
        'tablets_prescribed',
        'tablets_returned',
        'missed_doses',
        'assessment_method',
        'missed_dose_reason',
        'missed_dose_reason_details',
        'statin_therapy',
        'concomitant_medications',

        'notes',
    ];

    protected function casts(): array
    {
        return [
            'assessment_date' => 'date',

            'tablets_expected' => 'integer',
            'tablets_taken' => 'integer',

            'tablets_prescribed' => 'integer',
            'tablets_returned' => 'integer',
            'missed_doses' => 'integer',

            'statin_therapy' => 'boolean',
            'adherence_percentage' => 'decimal:2',
        ];
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(
            Treatment::class,
            'treatment_id',
            'id'
        );
    }
}