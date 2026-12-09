<?php

namespace App\Support;

use App\Models\StudyAuditLog;
use Illuminate\Database\Eloquent\Model;

final class StudyAudit
{
    /**
     * Record model-related activities.
     */

    public static function record(
        string $action,
        Model $model,
        array $fields = []
    ): void {

        self::activity(
            $action,
            class_basename($model),
            (string) $model->getKey(),
            $fields
        );
    }

    /**
     * Record general system activities.
     */

    public static function activity(
        string $action,
        string $subjectType,
        ?string $subjectId = null,
        array $fields = [],
        ?int $userId = null
    ): void {

        // Exclude sensitive credential and storage fields.

        $protectedFields = [
            'password',
            'current_password',
            'password_confirmation',
            'temporary_password',
            'remember_token',
            'two_factor_secret',
            'two_factor_recovery_codes',
            'api_token',
            'access_token',
            'refresh_token',
            'reset_token',
            'token',
            'secret',
            'storage_path',
            'sha256',
            'updated_at',
            'created_at',
        ];

        $fields = array_values(
            array_unique(
                array_filter(
                    $fields,
                    fn ($field) =>
                        is_string($field) &&
                        !in_array(
                            strtolower($field),
                            $protectedFields,
                            true
                        )
                )
            )
        );

        StudyAuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => strtolower(trim($action)),
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'field_names' => $fields,
            'created_at' => now(),
        ]);
    }

    /**
     * Record PDF export.
     */

    public static function exportPdf(
        Model $model
    ): void {

        self::record(
            'export_pdf',
            $model
        );
    }

    /**
     * Record Excel export.
     */

    public static function exportExcel(
        Model $model
    ): void {

        self::record(
            'export_excel',
            $model
        );
    }

    /**
     * Record successful login.
     */

    public static function login(
        int $userId
    ): void {

        self::activity(
            'login',
            'User',
            (string) $userId,
            [],
            $userId
        );
    }

    /**
     * Record logout.
     */

    public static function logout(
        int $userId
    ): void {

        self::activity(
            'logout',
            'User',
            (string) $userId,
            [],
            $userId
        );
    }
}