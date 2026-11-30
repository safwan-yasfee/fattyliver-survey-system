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
            $issues[] = 'Save the visit assessment date.';
        } else {
            $assessmentDate = $visit->assessment_date->format('Y-m-d');

            if ($assessmentDate > today()->toDateString()) {
                $issues[] = 'The assessment date cannot be in the future.';
            }

            if (
                $patient->date_of_birth &&
                $assessmentDate < $patient->date_of_birth->format('Y-m-d')
            ) {
                $issues[] = 'The assessment date cannot precede the patient’s date of birth.';
            }
        }

        if (!$visit->investigator) {
            $issues[] = 'Select and save the investigator.';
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
            $issues[] = 'Save at least one vital measurement.';
        }

        $safety = $visit->safetyAssessment;

        if (!$safety) {
            $issues[] = 'Save the visit safety assessment on the Adverse Events page.';
        } elseif (
            !$safety->assessment_date ||
            $safety->assessment_date->format('Y-m-d') > today()->toDateString()
        ) {
            $issues[] = 'Save a valid safety assessment date.';
        }

        return $issues;
    }
}