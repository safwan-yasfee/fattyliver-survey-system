<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // All columns already exist in the original migration.
    }

    public function down(): void
    {
        // Preserve existing elastography columns.
    }
};