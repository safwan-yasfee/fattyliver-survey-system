<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\Patient;
use App\Services\VisitCalculations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LabResultController extends Controller
{
    public function edit(
        Request $request,
        Patient $patient,
        int $visit
    ): View {
        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->with('labResults.labTest')
            ->findOrFail($visit);

        $tests = LabTest::where('is_active', true)
            ->orderBy('name')
            ->get();

        $results = $studyVisit->labResults
            ->sortBy('lab_test_id')
            ->values();

        $selectedResult = $results->firstWhere(
            'lab_test_id',
            $request->integer('test')
        );

        $calculations = VisitCalculations::forVisit(
            $patient,
            $studyVisit
        );

        return view('patients.lab-results', compact(
            'patient',
            'studyVisit',
            'tests',
            'results',
            'selectedResult',
            'calculations'
        ));
    }

    public function update(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {
        Gate::authorize('view-patient-records');
        Gate::authorize('manage-lab-results');

        $studyVisit = $patient->visits()->findOrFail($visit);

        $data = $request->validate([
            'lab_test_id' => [
                'required',
                'integer',
                Rule::exists('lab_tests', 'id')
                    ->where('is_active', true),
            ],
            'result_value' => [
                'nullable',
                'required_without:result_text',
                'numeric',
                'decimal:0,4',
                'between:-9999999999,9999999999',
            ],
            'result_text' => [
                'nullable',
                'required_without:result_value',
                'string',
                'max:10000',
            ],
            'unit' => [
                'nullable',
                'required_with:reference_upper_limit',
                'string',
                'max:50',
            ],
            'reference_upper_limit' => [
                'nullable',
                'numeric',
                'decimal:0,4',
                'gt:0',
                'max:9999999999.9999',
            ],
            'tested_at' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ], [
            'unit.required_with' =>
                __('clinical_messages.lab_unit_required'),
            'reference_upper_limit.gt' =>
                __('clinical_messages.reference_limit_positive'),
        ], [
            'reference_upper_limit' => __('clinical_messages.upper_reference_limit'),
            'unit' => __('clinical_messages.reported_unit'),
        ]);

        $testId = $data['lab_test_id'];
        unset($data['lab_test_id']);

        $studyVisit->labResults()->updateOrCreate(
            ['lab_test_id' => $testId],
            $data
        );

        return redirect()
            ->route('patients.visits.labs.edit', [
                'patient' => $patient,
                'visit' => $studyVisit->getKey(),
                'test' => $testId,
            ])
            ->with('success', __('clinical_messages.lab_saved'));
    }
}
