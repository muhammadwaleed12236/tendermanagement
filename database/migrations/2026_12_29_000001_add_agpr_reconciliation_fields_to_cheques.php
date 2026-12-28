<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cheque_agpr_entries')) {
            Schema::create('cheque_agpr_entries', function (Blueprint $table) {
                $table->id();
                $table->string('import_batch_code', 40)->index();
                $table->string('company_name', 255);
                $table->string('token_number', 60)->nullable();
                $table->string('document_number', 100)->index();
                $table->date('cheque_date');
                $table->decimal('cheque_amount', 15, 2)->default(0);
                $table->decimal('bill_amount', 15, 2)->nullable();
                $table->string('cost_center', 100)->nullable()->index();
                $table->string('department_name', 255)->nullable();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->string('agpr_status', 60)->nullable();
                $table->foreignId('matched_bill_id')->nullable()->constrained('bills')->nullOnDelete();
                $table->foreignId('cheque_batch_id')->nullable()->constrained('cheque_batches')->nullOnDelete();
                $table->string('reconciliation_status', 30)->default('pending')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['cost_center', 'reconciliation_status'], 'agpr_cc_status_idx');
            });
        }

        Schema::table('cheques', function (Blueprint $table) {
            if (!Schema::hasColumn('cheques', 'agpr_entry_id')) {
                $table->foreignId('agpr_entry_id')->nullable()->after('bill_id')->constrained('cheque_agpr_entries')->nullOnDelete();
            }
            if (!Schema::hasColumn('cheques', 'agpr_status')) {
                $table->string('agpr_status', 60)->nullable()->after('cheque_date');
            }
            if (!Schema::hasColumn('cheques', 'tax_mode')) {
                $table->string('tax_mode', 40)->nullable()->after('agpr_status');
            }
            if (!Schema::hasColumn('cheques', 'sst_deduction_mode')) {
                $table->string('sst_deduction_mode', 10)->default('20')->after('tax_mode');
            }
            if (!Schema::hasColumn('cheques', 'agpr_commission')) {
                $table->decimal('agpr_commission', 15, 2)->default(0)->after('other_commission');
            }
            if (!Schema::hasColumn('cheques', 'dept_commission')) {
                $table->decimal('dept_commission', 15, 2)->default(0)->after('agpr_commission');
            }
            if (!Schema::hasColumn('cheques', 'contractor_commission')) {
                $table->decimal('contractor_commission', 15, 2)->default(0)->after('dept_commission');
            }
            if (!Schema::hasColumn('cheques', 'ao_commission')) {
                $table->decimal('ao_commission', 15, 2)->default(0)->after('contractor_commission');
            }
            if (!Schema::hasColumn('cheques', 'vendor_dept_comm_rate')) {
                $table->decimal('vendor_dept_comm_rate', 6, 2)->default(10.00)->after('ao_commission');
            }
            if (!Schema::hasColumn('cheques', 'agpr_comm_rate')) {
                $table->decimal('agpr_comm_rate', 6, 2)->default(5.00)->after('vendor_dept_comm_rate');
            }
            if (!Schema::hasColumn('cheques', 'dept_comm_rate')) {
                $table->decimal('dept_comm_rate', 6, 2)->default(2.00)->after('agpr_comm_rate');
            }
            if (!Schema::hasColumn('cheques', 'contractor_comm_rate')) {
                $table->decimal('contractor_comm_rate', 6, 2)->default(3.00)->after('dept_comm_rate');
            }
            if (!Schema::hasColumn('cheques', 'other_comm_rate')) {
                $table->decimal('other_comm_rate', 6, 2)->default(5.00)->after('contractor_comm_rate');
            }
            if (!Schema::hasColumn('cheques', 'vendor_comm_rate')) {
                $table->decimal('vendor_comm_rate', 6, 2)->default(4.00)->after('other_comm_rate');
            }
            if (!Schema::hasColumn('cheques', 'ao_comm_rate')) {
                $table->decimal('ao_comm_rate', 6, 2)->default(1.00)->after('vendor_comm_rate');
            }
        });

        Schema::table('cheque_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('cheque_batches', 'online_fee_per_cheque')) {
                $table->decimal('online_fee_per_cheque', 10, 2)->default(100.00)->after('status');
            }
            if (!Schema::hasColumn('cheque_batches', 'previous_os_amount')) {
                $table->decimal('previous_os_amount', 15, 2)->default(0)->after('online_fee_per_cheque');
            }
            if (!Schema::hasColumn('cheque_batches', 'previous_os_date')) {
                $table->date('previous_os_date')->nullable()->after('previous_os_amount');
            }
            if (!Schema::hasColumn('cheque_batches', 'cash_advance_amount')) {
                $table->decimal('cash_advance_amount', 15, 2)->default(0)->after('previous_os_date');
            }
            if (!Schema::hasColumn('cheque_batches', 'cash_advance_date')) {
                $table->date('cash_advance_date')->nullable()->after('cash_advance_amount');
            }
            if (!Schema::hasColumn('cheque_batches', 'paid_amount')) {
                $table->decimal('paid_amount', 15, 2)->default(0)->after('cash_advance_date');
            }
            if (!Schema::hasColumn('cheque_batches', 'paid_amount_date')) {
                $table->date('paid_amount_date')->nullable()->after('paid_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cheque_batches', function (Blueprint $table) {
            foreach ([
                'online_fee_per_cheque', 'previous_os_amount', 'previous_os_date',
                'cash_advance_amount', 'cash_advance_date', 'paid_amount', 'paid_amount_date',
            ] as $col) {
                if (Schema::hasColumn('cheque_batches', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('cheques', function (Blueprint $table) {
            if (Schema::hasColumn('cheques', 'agpr_entry_id')) {
                $table->dropConstrainedForeignId('agpr_entry_id');
            }
            foreach ([
                'agpr_status', 'tax_mode', 'sst_deduction_mode',
                'agpr_commission', 'dept_commission', 'contractor_commission', 'ao_commission',
                'vendor_dept_comm_rate', 'agpr_comm_rate', 'dept_comm_rate', 'contractor_comm_rate',
                'other_comm_rate', 'vendor_comm_rate', 'ao_comm_rate',
            ] as $col) {
                if (Schema::hasColumn('cheques', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('cheque_agpr_entries');
    }
};
