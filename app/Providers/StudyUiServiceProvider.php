<?php

namespace App\Providers;

use App\Models\StudyAuditLog;
use App\Observers\StudyAuditObserver;
use App\Support\StudyUiAccess;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class StudyUiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('study-ui.*', function ($view): void {
            $user = auth()->user();

            $view->with([
                'role' => StudyUiAccess::role($user),
                'canWrite' => StudyUiAccess::allows($user, 'write'),
                'canExport' => StudyUiAccess::allows($user, 'export'),
            ]);
        });

        $models = [
            'Patient',
            'Visit',
            'User',
            'Consent',
            'ConsentVersion',
            'LabResult',
            'ElastographyResult',
            'StudySuggestion',
        ];

        foreach ($models as $name) {
            $class = 'App\\Models\\' . $name;

            if (class_exists($class)) {
                $class::observe(StudyAuditObserver::class);
            }
        }

        Event::listen(Login::class, function (Login $event): void {
            StudyAuditLog::create([
                'user_id' => $event->user->getAuthIdentifier(),
                'action' => 'Login',
                'subject_type' => 'User',
                'subject_id' => (string)
                    $event->user->getAuthIdentifier(),
            ]);
        });
    }
}