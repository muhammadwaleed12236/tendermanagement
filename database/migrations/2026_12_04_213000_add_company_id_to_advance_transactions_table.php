<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('advance_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('advance_transactions', 'company_id')) {
                $table->foreignId('company_id')
                    ->nullable()
                    ->after('department_id')
                    ->constrained('companies')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advance_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('advance_transactions', 'company_id')) {
                $table->dropConstrainedForeignId('company_id');
            }
        });
    }
};
