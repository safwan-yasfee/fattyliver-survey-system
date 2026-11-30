<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LifestyleProfile extends Model
{
    // The existing database table uses a singular name.
    protected $table = 'lifestyle_profile';

    protected $fillable = [
        // Existing summary fields
        'physical_activity',
        'dietary_habits',
        'smoking_history',
        'notes',

        // Physical activity
        'activity_level',
        'activity_type',
        'activity_days_per_week',

        // Diet
        'dietary_pattern',
        'dietary_pattern_details',
        'sugary_beverages_per_week',
        'fast_food_times_per_week',

        // Smoking and tobacco
        'smoking_status',
        'uses_smokeless_tobacco',
        'tobacco_details',
    ];

    protected function casts(): array
    {
        return [
            'activity_days_per_week' => 'integer',
            'sugary_beverages_per_week' => 'integer',
            'fast_food_times_per_week' => 'integer',
            'uses_smokeless_tobacco' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(
            Patient::class,
            'patient_id',
            'patient_id'
        );
    }
}