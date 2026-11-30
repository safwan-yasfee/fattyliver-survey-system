<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_results', function (Blueprint $table) {
            $table->text('result_text')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Preserve laboratory result information.
    }
};