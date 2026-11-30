<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // visit_id is already defined in the original migration.
    }

    public function down(): void
    {
        // Preserve the original visit_id column.
    }
};