<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Visit;

class VisitCompletionChecklist
{
    public static function issues(
        Patient $patient,
        Visit $visit
    ): array {
        $visit->loadMissing([
            'investigator',
            'vitals',
            'safetyAssessment',
        ]);

        $issues = [];

        if (!$visit->assessment_date) {

            $issues[] = __('clinical_messages.assessment_date_required');

        } else {

            $assessmentDate = $visit->assessment_date->format('Y-m-d');

            if ($assessmentDate > today()->toDateString()) {

                $issues[] = __('clinical_messages.future_assessment_date');
            }

            if (
                $patient->date_of_birth &&
                $assessmentDate < $patient->date_of_birth->format('Y-m-d')
            ) {
                $issues[] = __('clinical_messages.assessment_before_birth');
            }
        }

        if (!$visit->investigator) {

            $issues[] = __('clinical_messages.investigator_required');
        }

        $measurementFields = [
            'weight_kg',
            'height_cm',
            'waist_cm',
            'systolic_bp',
            'diastolic_bp',
            'heart_rate',
        ];

        $hasMeasurement = false;

        if ($visit->vitals) {

            foreach ($measurementFields as $field) {

                if ($visit->vitals->{$field} !== null) {

                    $hasMeasurement = true;

                    break;
                }
            }
        }

        if (!$hasMeasurement) {

            $issues[] = __('clinical_messages.vital_measurement_required');
        }

        $safety = $visit->safetyAssessment;

        if (!$safety) {

            $issues[] = __('clinical_messages.safety_assessment_required');

        } elseif (
            !$safety->assessment_date ||
            $safety->assessment_date->format('Y-m-d') > today()->toDateString()
        ) {
            $issues[] = __('clinical_messages.valid_safety_date_required');
        }

        return $issues;
    }
}