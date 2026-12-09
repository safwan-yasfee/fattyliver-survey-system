<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LifestyleProfileController extends Controller
{
    public function edit(Patient $patient): View
    {
        Gate::authorize('view-patient-records');

        return view('patients.lifestyle', [
            'patient' => $patient,
            'lifestyle' => $patient->lifestyleProfile,
        ]);
    }

    public function update(
        Request $request,
        Patient $patient
    ): RedirectResponse {
        Gate::authorize('view-patient-records');
        Gate::authorize('edit-lifestyle-profile');

        $data = $request->validate([
            // Existing summary fields remain available.
            'physical_activity' => ['nullable', 'string', 'max:10000'],
            'dietary_habits' => ['nullable', 'string', 'max:10000'],
            'smoking_history' => ['nullable', 'string', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:10000'],

            // Physical activity
            'activity_level' => [
                'nullable',
                'string',
                Rule::in([
                    'Sedentary',
                    'Mild',
                    'Moderate',
                    'Vigorous',
                ]),
            ],
            'activity_type' => [
                'nullable',
                'string',
                'max:255',
            ],
            'activity_days_per_week' => [
                'nullable',
                'integer',
                'between:0,7',
            ],

            // Diet
            'dietary_pattern' => [
                'nullable',
                'string',
                Rule::in([
                    'High-fat',
                    'High-carbohydrate',
                    'Balanced',
                    'Other',
                ]),
            ],
            'dietary_pattern_details' => [
                'nullable',
                'required_if:dietary_pattern,Other',
                'string',
                'max:10000',
            ],
            'sugary_beverages_per_week' => [
                'nullable',
                'integer',
                'between:0,65535',
            ],
            'fast_food_times_per_week' => [
                'nullable',
                'integer',
                'between:0,65535',
            ],

            // Smoking and tobacco
            'smoking_status' => [
                'nullable',
                'string',
                Rule::in(['Never', 'Former', 'Current']),
            ],
            'uses_smokeless_tobacco' => [
                'nullable',
                'boolean',
            ],
            'tobacco_details' => [
                'exclude_if:uses_smokeless_tobacco,0',
                'nullable',
                'string',
                'max:10000',
            ],
        ], [], [
            'activity_days_per_week' => __('patient_messages.activity_days'),
            'dietary_pattern_details' => __('patient_messages.dietary_details'),
            'sugary_beverages_per_week' => __('patient_messages.sugary_beverages'),
            'fast_food_times_per_week' => __('patient_messages.fast_food_frequency'),
            'uses_smokeless_tobacco' => __('patient_messages.smokeless_tobacco'),
        ]);

        // An explicit "No" clears previously recorded tobacco details.
        // An unknown answer does not automatically clear them.
        if (
            array_key_exists('uses_smokeless_tobacco', $data) &&
            in_array(
                $data['uses_smokeless_tobacco'],
                [false, 0, '0'],
                true
            )
        ) {
            $data['tobacco_details'] = null;
        }

        // Assign patient_id through the relationship.
        // Update the existing profile or create one when missing.
        $patient->lifestyleProfile()->updateOrCreate([], $data);

        return redirect()
            ->route('patients.lifestyle.edit', $patient)
            ->with('success', __('patient_messages.lifestyle_saved'));
    }
}
