<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitSafetyAssessment extends Model
{
    protected $fillable = [
        'assessment_date',
        'fatigue',
        'headache',
        'nausea',
        'diarrhea',
        'abdominal_pain',
        'other_adverse_effects',
        'other_effect_details',
        'any_severe_adverse_effect',
        'hospitalization_due_to_adverse_effect',
        'dose_reduction_required',
        'temporary_drug_interruption',
        'permanent_drug_discontinuation',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'assessment_date' => 'date',

            'fatigue' => 'boolean',
            'headache' => 'boolean',
            'nausea' => 'boolean',
            'diarrhea' => 'boolean',
            'abdominal_pain' => 'boolean',
            'other_adverse_effects' => 'boolean',

            'any_severe_adverse_effect' => 'boolean',
            'hospitalization_due_to_adverse_effect' => 'boolean',
            'dose_reduction_required' => 'boolean',
            'temporary_drug_interruption' => 'boolean',
            'permanent_drug_discontinuation' => 'boolean',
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