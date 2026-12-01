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
        Schema::table('departments', function (Blueprint $table) {
            if (!Schema::hasColumn('departments', 'contact_no')) {
                $table->string('contact_no', 50)->nullable()->after('head_of_department');
            }
        });

        Schema::table('department_budget_heads', function (Blueprint $table) {
            if (!Schema::hasColumn('department_budget_heads', 'quarter')) {
                $table->string('quarter', 30)->nullable()->after('year');
            }
            if (!Schema::hasColumn('department_budget_heads', 'bill_to_name')) {
                $table->text('bill_to_name')->nullable()->after('head_name');
            }
            if (!Schema::hasColumn('department_budget_heads', 'remarks')) {
                $table->text('remarks')->nullable()->after('notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            if (Schema::hasColumn('departments', 'contact_no')) {
                $table->dropColumn('contact_no');
            }
        });

        Schema::table('department_budget_heads', function (Blueprint $table) {
            $cols = array_filter(['quarter', 'bill_to_name', 'remarks'], fn ($col) => Schema::hasColumn('department_budget_heads', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
