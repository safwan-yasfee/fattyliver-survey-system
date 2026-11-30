<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // status is already defined in the original migration.
    }

    public function down(): void
    {
        // Preserve the original status column.
    }
};