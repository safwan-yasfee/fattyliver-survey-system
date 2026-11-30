<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('lab_tests', 'name')) {
            Schema::table('lab_tests', function (Blueprint $table) {
                $table->renameColumn('test_name', 'name');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasColumn('lab_tests', 'name') &&
            !Schema::hasColumn('lab_tests', 'test_name')
        ) {
            Schema::table('lab_tests', function (Blueprint $table) {
                $table->renameColumn('name', 'test_name');
            });
        }
    }
};