<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_results', function (Blueprint $table) {
            // Upper reference limit from this laboratory report.
            // Uses the same unit as the numeric result.
            $table->decimal('reference_upper_limit', 14, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lab_results', function (Blueprint $table) {
            $table->dropColumn('reference_upper_limit');
        });
    }
};