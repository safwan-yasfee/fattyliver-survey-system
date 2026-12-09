<?php

namespace App\Observers;

use App\Support\StudyAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyAuditObserver
{
    // Record creation

    public function created(Model $model): void
    {
        StudyAudit::record(
            'create',
            $model
        );
    }

    // Record updates

    public function updated(Model $model): void
    {
        $fields = array_keys(
            $model->getChanges()
        );

        $fields = array_values(
            array_diff($fields, [
                'updated_at',
                'created_at',
                'deleted_at',
            ])
        );

        if (empty($fields)) {
            return;
        }

        StudyAudit::record(
            'update',
            $model,
            $fields
        );
    }

    // Record deletion or soft deletion

    public function deleted(Model $model): void
    {
        $usesSoftDeletes = in_array(
            SoftDeletes::class,
            class_uses_recursive($model),
            true
        );

        if (
            $usesSoftDeletes &&
            !$model->isForceDeleting() &&
            $model->trashed()
        ) {
            StudyAudit::record(
                'archive',
                $model,
                ['deleted_at']
            );

            return;
        }

        StudyAudit::record(
            'delete',
            $model
        );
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