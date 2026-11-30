<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Support\StudyUiData;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LiverScoreController extends Controller
{
    public function index(Patient $patient): View
    {
        Gate::authorize('view-patient-records');

        $rows = StudyUiData::scoreRows($patient);

        return view('components.study-ui.scores', [
            'patient' => $patient,
            'rows' => $rows,
            'series' => StudyUiData::chartSeries($rows),
        ]);
    }
}