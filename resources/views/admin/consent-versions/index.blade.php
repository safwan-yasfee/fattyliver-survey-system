
@extends('layouts.patients')
@section('title', 'Consent Versions')

@section('content')
<div class="modern-page">

    {{-- Page header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="page-eyebrow mb-2">ADMIN WORKSPACE / CONSENT MANAGEMENT</p>
            <h1 class="page-title mb-1">Consent Version Management</h1>
            <p class="text-secondary mb-0">
                Manage research consent document versions and availability.
            </p>
        </div>
        <a href="{{ route('dashboard.research') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Research Dashboard
        </a>
    </header>

    {{-- Summary banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 fw-bold text-white">
                <i class="bi bi-file-earmark-text me-2"></i>
                Research Consent Documents
            </h2>
            <p class="text-white-50 mb-0">
                Create versions and manage their availability for patient consent.
            </p>
        </div>
        <div>
            <div class="small text-white-50">Recorded Versions</div>
            <div class="fs-2 fw-bold">{{ $versions->total() }}</div>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['Total Versions', $versions->total(), 'files', 'primary'],
            ['Active on This Page', $versions->where('is_active', true)->count(), 'check-circle', 'success'],
            ['Inactive on This Page', $versions->where('is_active', false)->count(), 'pause-circle', 'secondary']
        ] as [$label, $value, $icon, $color])
            <div class="col-md-4">
                <div class="modern-card mb-0 d-flex align-items-center gap-3 h-100">
                    <div class="modern-avatar">
                        <i class="bi bi-{{ $icon }} text-{{ $color }} fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-secondary">{{ $label }}</div>
                        <div class="fs-3 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Create consent version --}}
    <section class="modern-card">
        <h2 class="section-title">
            <i class="bi bi-file-earmark-plus me-2"></i>
            Create Consent Version
        </h2>

        <div class="alert alert-info small">
            Enter the version identifier and effective date from the approved
            consent document.
        </div>

        <form method="POST" action="{{ route('admin.consent-versions.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="version_code" class="form-label">
                        Version Code <span class="text-danger">*</span>
                    </label>
                    <input id="version_code" name="version_code" type="text"
                           maxlength="50" value="{{ old('version_code') }}"
                           class="form-control @error('version_code') is-invalid @enderror"
                           placeholder="Enter version identifier" required>
                    @error('version_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="effective_date" class="form-label">
                        Effective Date <span class="text-danger">*</span>
                    </label>
                    <input id="effective_date" name="effective_date" type="date"
                           value="{{ old('effective_date') }}"
                           class="form-control @error('effective_date') is-invalid @enderror"
                           required>
                    @error('effective_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="title" class="form-label">
                        Document Title <span class="text-danger">*</span>
                    </label>
                    <input id="title" name="title" type="text" maxlength="255"
                           value="{{ old('title') }}"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="Enter consent document title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="is_active" class="form-label">Availability</label>
                    <select id="is_active" name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror"
                            required>
                        <option value="0" @selected((string) old('is_active', '0') === '0')>
                            Inactive
                        </option>
                        <option value="1" @selected((string) old('is_active', '0') === '1')>
                            Active — available for selection
                        </option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="notes" class="form-label">Additional Notes</label>
                    <textarea id="notes" name="notes" rows="4" maxlength="10000"
                              class="form-control @error('notes') is-invalid @enderror"
                              placeholder="Enter relevant document notes">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="border-top mt-4 pt-3 d-flex justify-content-end gap-2">
                <button type="reset" class="btn btn-outline-secondary">Reset Form</button>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Save Consent Version
                </button>
            </div>
        </form>
    </section>

    {{-- Recorded consent versions --}}
    <section class="modern-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h2 class="section-title mb-0">
                <i class="bi bi-clock-history me-2"></i> Recorded Versions
            </h2>
            <span class="badge text-bg-light">{{ $versions->total() }} Versions</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Version</th>
                        <th>Document Title</th>
                        <th>Effective Date</th>
                        <th>Status</th>
                        <th>Consent Records</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($versions as $version)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="modern-avatar">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <strong>{{ $version->version_code ?? '—' }}</strong>
                            </div>
                        </td>
                        <td>{{ $version->title ?? '—' }}</td>
                        <td>{{ $version->effective_date?->format('d M Y') ?? '—' }}</td>
                        <td>
                            <span class="badge text-bg-{{ $version->is_active ? 'success' : 'secondary' }}">
                                {{ $version->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge text-bg-light">{{ $version->consents_count }}</span>
                        </td>
                        <td>
                            <form method="POST"
                                  action="{{ route('admin.consent-versions.availability', $version) }}"
                                  onsubmit="return confirm('Change availability for this consent version?');">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="is_active"
                                       value="{{ $version->is_active ? '0' : '1' }}">

                                <button type="submit"
                                        class="btn btn-sm btn-outline-{{ $version->is_active ? 'danger' : 'success' }}">
                                    {{ $version->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-5">
                            <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>
                            No consent versions recorded.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($versions->hasPages())
            <div class="mt-3">
                {{ $versions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </section>

</div>
@endsection
