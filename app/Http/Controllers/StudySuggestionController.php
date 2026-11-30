<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Services\VisitCalculations;

class StudySuggestionController extends Controller
{
public function index(Patient $patient, Visit $visit)
{
    Gate::authorize('view-patient-records');

    $this->checkVisit($patient, $visit);

    $visit->load([
        'labResults.labTest',
        'vitals',
        'recordedFibrosisScore',
    ]);

    $calculations = VisitCalculations::forVisit($patient, $visit);

    $suggestions = DB::table('study_suggestions as s')
        ->leftJoin('users as u', 's.author_id', '=', 'u.id')
        ->join('visits as v', 's.visit_id', '=', 'v.visit_id')
        ->where('v.patient_id', $patient->getKey())
        ->select('s.*', 'u.name as author_name', 'v.time_point')
        ->orderByDesc('s.created_at')
        ->orderByDesc('s.id')
        ->get();

    return view('components.study-ui.suggestion', [
        'patient' => $patient,
        'studyVisit' => $visit,
        'suggestions' => $suggestions,
        'calculations' => $calculations,
    ]);
}

    public function store(
        Request $request,
        Patient $patient,
        Visit $visit
    ) {
        Gate::authorize('write-doctor-suggestion');

        $this->checkVisit($patient, $visit);

        $validated = $request->validate([
            'suggestion' => ['required', 'string', 'max:10000'],
        ]);

        DB::transaction(function () use ($request, $visit, $validated) {
            $id = DB::table('study_suggestions')->insertGetId([
                'visit_id' => $visit->getKey(),
                'author_id' => $request->user()->id,
                'suggestion' => $validated['suggestion'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('study_audit_logs')->insert([
                'user_id' => $request->user()->id,
                'action' => 'create',
                'subject_type' => 'study_suggestion',
                'subject_id' => (string) $id,
                'field_names' => json_encode(['suggestion']),
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('study-ui.suggestion', [$patient, $visit])
            ->with('success', 'Doctor suggestion saved successfully.');
    }

    public function print(
        Patient $patient,
        Visit $visit,
        int $suggestion
    ) {
        Gate::authorize('view-patient-records');

        $this->checkVisit($patient, $visit);

        $record = DB::table('study_suggestions as s')
            ->leftJoin('users as u', 's.author_id', '=', 'u.id')
            ->where('s.id', $suggestion)
            ->where('s.visit_id', $visit->getKey())
            ->select('s.*', 'u.name as author_name')
            ->first();

        abort_if(!$record, 404);

        return view('components.study-ui.suggestion-print', [
            'patient' => $patient,
            'studyVisit' => $visit,
            'record' => $record,
        ]);
    }

    private function checkVisit(
        Patient $patient,
        Visit $visit
    ): void {
        abort_unless(
            (int) $visit->patient_id === (int) $patient->getKey(),
            404
        );
    }
}