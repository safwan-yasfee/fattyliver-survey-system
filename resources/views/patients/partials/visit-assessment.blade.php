<section class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Visit Assessment Details</h2>

        @if ($errors->getBag('assessment')->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->getBag('assessment')->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patients.visits.assessment.update', [$patient, $studyVisit]) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="visit_assessment_date" class="form-label">
                        Assessment / Interview Date
                    </label>

                    <input id="visit_assessment_date" name="assessment[assessment_date]" type="date"
                        class="form-control" max="{{ today()->toDateString() }}" value="{{ old(
    'assessment.assessment_date',
    $studyVisit->assessment_date?->format('Y-m-d')
) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="visit_investigator_id" class="form-label">
                        Investigator
                    </label>

                    @php
                        $glycemicStatus = old(
                            'assessment.has_ifg_or_diabetes',
                            $studyVisit->has_ifg_or_diabetes
                        );

                        if (is_bool($glycemicStatus)) {
                            $glycemicStatus = $glycemicStatus ? '1' : '0';
                        }

                        $glycemicStatus = is_scalar($glycemicStatus)
                            ? (string) $glycemicStatus
                            : '';
                    @endphp

                    <div class="col-md-6">
                        <label for="has_ifg_or_diabetes" class="form-label">
                            Impaired Fasting Glucose or Diabetes
                        </label>

                        <select id="has_ifg_or_diabetes" name="assessment[has_ifg_or_diabetes]" class="form-select"
                            aria-describedby="glycemic-status-help">
                            <option value="" @selected($glycemicStatus === '')>
                                Not assessed / Unknown
                            </option>

                            <option value="1" @selected($glycemicStatus === '1')>
                                Yes
                            </option>

                            <option value="0" @selected($glycemicStatus === '0')>
                                No
                            </option>
                        </select>

                        <div id="glycemic-status-help" class="form-text">
                            Record the clinician’s assessment for this visit.
                        </div>
                    </div>

                    <select id="visit_investigator_id" name="assessment[investigator_id]" class="form-select" required>
                        <option value="">Select investigator</option>

                        @foreach ($investigators as $investigator)
                            <option value="{{ $investigator->id }}" @selected(
                                (string) old(
                                    'assessment.investigator_id',
                                    $studyVisit->investigator_id
                                ) === (string) $investigator->id
                            )>
                                {{ $investigator->name }}
                                @if ($investigator->role)
                                    — {{ $investigator->role->name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($investigators->isEmpty())
                <p class="text-danger small mt-3">
                    No eligible investigator is available.
                    Ask the Admin to activate an authorized staff account.
                </p>
            @endif

            <button type="submit" class="btn btn-primary mt-4" @disabled($investigators->isEmpty())>
                Save Assessment Details
            </button>
        </form>
    </div>
</section>