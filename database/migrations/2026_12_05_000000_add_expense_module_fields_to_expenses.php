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
            if (!Schema::hasColumn('expenses', 'module_category')) {
                $table->string('module_category', 50)->nullable()->index()->after('expense_category_id');
            }
            if (!Schema::hasColumn('expenses', 'paid_amount')) {
                $table->decimal('paid_amount', 15, 2)->nullable()->after('amount');
            }
            if (!Schema::hasColumn('expenses', 'due_date')) {
                $table->date('due_date')->nullable()->after('expense_date');
            }
            if (!Schema::hasColumn('expenses', 'payment_source')) {
                $table->string('payment_source', 50)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('expenses', 'cost_centre')) {
                $table->string('cost_centre', 50)->nullable();
            }
            if (!Schema::hasColumn('expenses', 'meta')) {
                $table->text('meta')->nullable();
            }
        });

        // Reuse existing expense_categories structure for the five module categories.
        $now = now();
        $categories = [
            ['name' => 'Home Expenses', 'code' => 'home_expenses', 'description' => 'Personal household & home expenses'],
            ['name' => 'Office Expenses', 'code' => 'office_expenses', 'description' => 'Office operations & vendor expenses'],
            ['name' => 'Department Daily Expenses', 'code' => 'department_daily_expenses', 'description' => 'Departmental daily disbursements'],
            ['name' => 'Credit Card Payments', 'code' => 'credit_card_payments', 'description' => 'Credit card bill payments'],
            ['name' => 'Utilities', 'code' => 'utilities', 'description' => 'SSGC, water, electricity & utilities'],
        ];

        foreach ($categories as $cat) {
            $existing = DB::table('expense_categories')->where('name', $cat['name'])->first();
            if (!$existing) {
                DB::table('expense_categories')->insert([
                    'name' => $cat['name'],
                    'code' => $cat['code'],
                    'color' => '#1f62d6',
                    'description' => $cat['description'],
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['module_category', 'paid_amount', 'due_date', 'payment_source', 'cost_centre', 'meta']);
        });
    }
};
