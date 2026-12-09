@extends('layouts.patients')

@section('content')

    <header class="page-heading">

        <div>

            <p class="eyebrow">

                {{ request()->routeIs('dashboard.research*')
                    ? __('ui.research_workspace')
                    : __('ui.clinical_workspace') }}

            </p>

            <h1>
                @yield('dashboard-title', __('ui.dashboard'))
            </h1>

            <p class="page-description">

                {{ __('ui.welcome_user', [
                    'name' => auth()->user()->name
                ]) }}

            </p>

        </div>

        <nav class="d-flex flex-wrap gap-2"
             aria-label="{{ __('ui.dashboard_navigation') }}">

            <a href="{{ route('dashboard') }}"

               class="btn {{ request()->routeIs('dashboard')
                   ? 'btn-primary'
                   : 'btn-outline-secondary' }}"

               @if(request()->routeIs('dashboard'))
                   aria-current="page"
               @endif>

                {{ __('ui.clinical_dashboard') }}

            </a>

            <a href="{{ route('dashboard.research') }}"

               class="btn {{ request()->routeIs('dashboard.research*')
                   ? 'btn-research'
                   : 'btn-outline-secondary' }}"

               @if(request()->routeIs('dashboard.research*'))
                   aria-current="page"
               @endif>

                {{ __('ui.research_dashboard') }}

            </a>

        </nav>

    </header>

    @yield('dashboard-content')

@endsection