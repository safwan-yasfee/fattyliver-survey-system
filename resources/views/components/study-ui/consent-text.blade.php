@extends('study-ui.layout')

@section('title', 'Approved consent text')

@section('content')
@can('manage-users')
    <header class="su-page-header">
        <div>
            <p class="su-eyebrow">ADMINISTRATION</p>
            <h1>Approved consent text</h1>

            <p class="text-secondary">
                Enter approved English and Bangla text for an unused version.
            </p>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('admin.consent-versions.index'))
            <x-study-ui.button
                :href="route('admin.consent-versions.index')"
                tone="save"
                icon="file-earmark-plus">
                Manage versions
            </x-study-ui.button>
        @endif
    </header>

    @forelse ($versions as $version)
        <x-study-ui.card
            :title="$version->version_code . ' · ' . $version->title"
            class="mb-4">

            <form method="POST"
                  action="{{ route('study-ui.admin.consent-text.update', $version) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="en{{ $version->id }}"
                               class="form-label">
                            Approved English text
                        </label>

                        <textarea id="en{{ $version->id }}"
                                  name="body_en"
                                  rows="12"
                                  maxlength="100000"
                                  class="form-control"
                                  required>{{ $version->body_en }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="bn{{ $version->id }}"
                               class="form-label">
                            অনুমোদিত বাংলা সম্মতিপত্র
                        </label>

                        <textarea id="bn{{ $version->id }}"
                                  name="body_bn"
                                  lang="bn"
                                  rows="12"
                                  maxlength="100000"
                                  class="form-control"
                                  required>{{ $version->body_bn }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <x-study-ui.button
                        type="submit"
                        tone="save"
                        icon="check2">
                        Save approved text
                    </x-study-ui.button>
                </div>

                <p class="su-helper mt-3 mb-0">
                    Used versions cannot be changed here.
                    Create a new version for revised wording.
                </p>
            </form>
        </x-study-ui.card>
    @empty
        <p>Create a consent version using Manage versions first.</p>
    @endforelse
    @endcan
@endsection