<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consent_versions', function (Blueprint $table) {
            $table->longText('consent_text_bn')->nullable()->change();

            $table->string('version_code', 50)->change();

            $table->boolean('is_active')->default(false)->change();

            $table->text('notes')->nullable();
        });

        Schema::table('consents', function (Blueprint $table) {
            $table->foreignId('withdrawn_by')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();

            $table->text('withdrawal_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('consents', function (Blueprint $table) {
            $table->dropForeign(['withdrawn_by']);

            $table->dropColumn([
                'withdrawn_by',
                'withdrawal_reason',
            ]);
        });

        Schema::table('consent_versions', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};