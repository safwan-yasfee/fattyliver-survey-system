<?php

namespace App\Observers;

use App\Models\Patient;
use App\Support\StudyAudit;
use Illuminate\Database\Eloquent\Model;

class StudyAuditObserver
{
    // Record creation
    public function created(Model $model): void
    {
        StudyAudit::record('create', $model);
    }

    // Record updates
    public function updated(Model $model): void
    {
        $fields = array_keys($model->getChanges());

        $fields = array_values(array_diff($fields, [
            'updated_at',
            'created_at',
            'deleted_at',
        ]));

        if (empty($fields)) {
            return;
        }

        StudyAudit::record('update', $model, $fields);
    }

    // Record deletion or patient archiving
    public function deleted(Model $model): void
    {
        if ($model instanceof Patient) {
            if (!$model->isForceDeleting() && $model->trashed()) {
                StudyAudit::record(
                    'archive',
                    $model,
                    ['deleted_at']
                );

                return;
            }
        }

        StudyAudit::record('delete', $model);
    }

    // Record restoration
    public function restored(Model $model): void
    {
        StudyAudit::record(
            'restore',
            $model,
            ['deleted_at']
        );
    }
}