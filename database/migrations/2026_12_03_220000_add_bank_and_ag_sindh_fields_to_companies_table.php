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
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'vendor_ag_sindh')) {
                $table->string('vendor_ag_sindh', 100)->nullable()->after('vendor_no');
            }
            if (!Schema::hasColumn('companies', 'account_title')) {
                $table->string('account_title', 255)->nullable()->after('email');
            }
            if (!Schema::hasColumn('companies', 'bank_name')) {
                $table->string('bank_name', 255)->nullable()->after('account_title');
            }
            if (!Schema::hasColumn('companies', 'bank_branch_code')) {
                $table->string('bank_branch_code', 100)->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('companies', 'account_no')) {
                $table->string('account_no', 100)->nullable()->after('bank_branch_code');
            }
            if (!Schema::hasColumn('companies', 'iban')) {
                $table->string('iban', 100)->nullable()->after('account_no');
            }
            if (!Schema::hasColumn('companies', 'cnic')) {
                $table->string('cnic', 100)->nullable()->after('iban');
            }
            if (!Schema::hasColumn('companies', 'ddo_code')) {
                $table->string('ddo_code', 100)->nullable()->after('cnic');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $cols = array_filter([
                'vendor_ag_sindh',
                'account_title',
                'bank_name',
                'bank_branch_code',
                'account_no',
                'iban',
                'cnic',
                'ddo_code',
            ], fn ($col) => Schema::hasColumn('companies', $col));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
