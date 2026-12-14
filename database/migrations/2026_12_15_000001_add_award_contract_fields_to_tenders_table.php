<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            if (!Schema::hasColumn('tenders', 'invoice_billing_status')) {
                $table->string('invoice_billing_status')->nullable()->after('documents_completed_at');
            }

            // Screen 3: Letter of Intent (LOI)
            if (!Schema::hasColumn('tenders', 'loi_company_id')) {
                $table->unsignedBigInteger('loi_company_id')->nullable()->after('letter_of_intent_file');
            }
            if (!Schema::hasColumn('tenders', 'loi_subject')) {
                $table->string('loi_subject')->nullable()->after('loi_company_id');
            }
            if (!Schema::hasColumn('tenders', 'loi_body')) {
                $table->longText('loi_body')->nullable()->after('loi_subject');
            }
            if (!Schema::hasColumn('tenders', 'loi_response_due')) {
                $table->date('loi_response_due')->nullable()->after('loi_body');
            }

            // Screen 4: Performance Security extended fields
            if (!Schema::hasColumn('tenders', 'performance_security_type')) {
                $table->string('performance_security_type')->default('pay_order')->after('performance_security_status');
            }
            if (!Schema::hasColumn('tenders', 'performance_security_expiry_date')) {
                $table->date('performance_security_expiry_date')->nullable()->after('performance_security_date');
            }
            if (!Schema::hasColumn('tenders', 'performance_security_bank')) {
                $table->string('performance_security_bank')->nullable()->after('performance_security_expiry_date');
            }
            if (!Schema::hasColumn('tenders', 'performance_security_branch')) {
                $table->string('performance_security_branch')->nullable()->after('performance_security_bank');
            }
            if (!Schema::hasColumn('tenders', 'performance_security_beneficiary')) {
                $table->string('performance_security_beneficiary')->nullable()->after('performance_security_branch');
            }
            if (!Schema::hasColumn('tenders', 'performance_security_remarks')) {
                $table->text('performance_security_remarks')->nullable()->after('performance_security_beneficiary');
            }

            // Screen 5: Award Letter extended fields
            if (!Schema::hasColumn('tenders', 'award_company_id')) {
                $table->unsignedBigInteger('award_company_id')->nullable()->after('award_letter_file');
            }
            if (!Schema::hasColumn('tenders', 'award_subject')) {
                $table->string('award_subject')->nullable()->after('award_company_id');
            }
            if (!Schema::hasColumn('tenders', 'award_body')) {
                $table->longText('award_body')->nullable()->after('award_subject');
            }
            if (!Schema::hasColumn('tenders', 'award_start_date')) {
                $table->date('award_start_date')->nullable()->after('award_body');
            }
            if (!Schema::hasColumn('tenders', 'award_completion_days')) {
                $table->integer('award_completion_days')->nullable()->after('award_start_date');
            }

            // Screen 6: Contract Details
            if (!Schema::hasColumn('tenders', 'contract_no')) {
                $table->string('contract_no')->nullable()->after('award_completion_days');
            }
            if (!Schema::hasColumn('tenders', 'contract_date')) {
                $table->date('contract_date')->nullable()->after('contract_no');
            }
            if (!Schema::hasColumn('tenders', 'contract_value')) {
                $table->decimal('contract_value', 15, 2)->nullable()->after('contract_date');
            }
            if (!Schema::hasColumn('tenders', 'contract_type')) {
                $table->string('contract_type')->nullable()->after('contract_value');
            }
            if (!Schema::hasColumn('tenders', 'contract_commencement_date')) {
                $table->date('contract_commencement_date')->nullable()->after('contract_type');
            }
            if (!Schema::hasColumn('tenders', 'contract_completion_date')) {
                $table->date('contract_completion_date')->nullable()->after('contract_commencement_date');
            }
            if (!Schema::hasColumn('tenders', 'contract_title')) {
                $table->string('contract_title', 1000)->nullable()->after('contract_completion_date');
            }
            if (!Schema::hasColumn('tenders', 'contract_terms')) {
                $table->text('contract_terms')->nullable()->after('contract_title');
            }
            if (!Schema::hasColumn('tenders', 'contract_file')) {
                $table->string('contract_file')->nullable()->after('contract_terms');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            $cols = [
                'invoice_billing_status',
                'loi_company_id', 'loi_subject', 'loi_body', 'loi_response_due',
                'performance_security_type', 'performance_security_expiry_date', 'performance_security_bank',
                'performance_security_branch', 'performance_security_beneficiary', 'performance_security_remarks',
                'award_company_id', 'award_subject', 'award_body', 'award_start_date', 'award_completion_days',
                'contract_no', 'contract_date', 'contract_value', 'contract_type',
                'contract_commencement_date', 'contract_completion_date', 'contract_title',
                'contract_terms', 'contract_file',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('tenders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
