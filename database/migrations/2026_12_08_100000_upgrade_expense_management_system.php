<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            if (!Schema::hasColumn('expenses', 'is_frozen')) {
                $table->boolean('is_frozen')->default(false)->after('status');
            }
            if (!Schema::hasColumn('expenses', 'frozen_at')) {
                $table->timestamp('frozen_at')->nullable()->after('is_frozen');
            }
            if (!Schema::hasColumn('expenses', 'frozen_by')) {
                $table->unsignedBigInteger('frozen_by')->nullable()->after('frozen_at');
            }
            if (!Schema::hasColumn('expenses', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('expenses', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable()->after('frozen_by');
            }
            if (!Schema::hasColumn('expenses', 'is_overpayment_flagged')) {
                $table->boolean('is_overpayment_flagged')->default(false)->after('cancellation_reason');
            }
        });

        if (!Schema::hasTable('expense_reminders')) {
            Schema::create('expense_reminders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('expense_id')->unique();
                $table->string('module_category', 60)->index();
                $table->date('due_date')->index();
                $table->boolean('remind_before_days')->default(false);
                $table->timestamp('remind_at')->nullable()->index();
                $table->string('status', 30)->default('pending')->index(); // pending, due, overdue, snoozed, dismissed, completed
                $table->timestamp('snoozed_until')->nullable();
                $table->timestamp('dismissed_at')->nullable();
                $table->unsignedBigInteger('dismissed_by')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamp('last_notified_at')->nullable();
                $table->text('meta')->nullable();
                $table->timestamps();

                $table->foreign('expense_id')->references('id')->on('expenses')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('expense_cash_flows')) {
            Schema::create('expense_cash_flows', function (Blueprint $table) {
                $table->id();
                $table->date('entry_date')->index();
                $table->string('cost_centre', 60)->nullable()->index();
                $table->unsignedBigInteger('department_id')->nullable()->index();
                $table->unsignedBigInteger('expense_id')->nullable()->index();
                $table->unsignedBigInteger('advance_transaction_id')->nullable()->index();
                $table->string('payment_event_key', 120)->nullable()->unique();
                $table->string('entry_type', 20)->default('debit')->index(); // credit | debit
                $table->text('description');
                $table->decimal('credit_amount', 15, 2)->default(0);
                $table->decimal('debit_amount', 15, 2)->default(0);
                $table->string('payment_source', 80)->nullable();
                $table->string('reference_no', 120)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('expense_module_settings')) {
            Schema::create('expense_module_settings', function (Blueprint $table) {
                $table->id();
                $table->string('category_key', 60);
                $table->string('setting_key', 80);
                $table->text('setting_value')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->unique(['category_key', 'setting_key']);
            });

            $now = now();
            $defaults = [
                ['department_daily_expenses', 'monthly_budget_limit', '200000'],
                ['home_expenses', 'monthly_budget_limit', '100000'],
                ['office_expenses', 'monthly_budget_limit', '200000'],
                ['home_expenses', 'household_members', json_encode(['Family', 'Home', 'Father', 'Mother', 'Personal'])],
                ['home_expenses', 'expense_types', json_encode(['Groceries', 'Milk & Dairy Supplies', 'Internet Bill', 'Utility - Water Tanker', 'Household Maintenance', 'Medical', 'Education'])],
                ['office_expenses', 'expense_categories', json_encode(['Maintenance', 'Stationery', 'IT & Computer', 'Utilities', 'Office Supplies', 'Courier & Postage', 'Refreshments'])],
                ['credit_card_payments', 'card_banks', json_encode(['Meezan Bank', 'HBL', 'MCB', 'UBL', 'Bank Alfalah', 'Standard Chartered'])],
                ['utilities', 'utility_types', json_encode(['SSGC', 'K-Electric', 'Water', 'PTCL', 'Internet', 'Sewerage'])],
            ];

            foreach ($defaults as [$cat, $key, $val]) {
                DB::table('expense_module_settings')->insert([
                    'category_key' => $cat,
                    'setting_key' => $key,
                    'setting_value' => $val,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Align expense_categories theme colors cleanly with approved specification
        $colorMap = [
            'credit_card_payments' => '#E85B00',
            'department_daily_expenses' => '#0755B8',
            'home_expenses' => '#52008F',
            'utilities' => '#8E002D',
            'office_expenses' => '#087A20',
        ];
        foreach ($colorMap as $code => $hex) {
            DB::table('expense_categories')->where('code', $code)->update(['color' => $hex]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_module_settings');
        Schema::dropIfExists('expense_cash_flows');
        Schema::dropIfExists('expense_reminders');

        Schema::table('expenses', function (Blueprint $table) {
            $cols = array_filter(
                ['is_frozen', 'frozen_at', 'frozen_by', 'updated_by', 'cancellation_reason', 'is_overpayment_flagged'],
                fn ($c) => Schema::hasColumn('expenses', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
