<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('elastography_results', function (Blueprint $table) {
            $table->decimal('lisa_db_m', 8, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('elastography_results', function (Blueprint $table) {
            $table->dropColumn('lisa_db_m');
        });
    }
};