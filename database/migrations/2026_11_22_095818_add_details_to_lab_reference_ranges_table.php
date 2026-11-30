<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_reference_ranges', function (Blueprint $table) {
            $table->renameColumn('minimum_age', 'min_age');
            $table->renameColumn('maximum_age', 'max_age');
        });
    }

    public function down(): void
    {
        Schema::table('lab_reference_ranges', function (Blueprint $table) {
            $table->renameColumn('min_age', 'minimum_age');
            $table->renameColumn('max_age', 'maximum_age');
        });
    }
};