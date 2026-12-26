<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            if (!Schema::hasColumn('bills', 'pol_table_type')) {
                $table->string('pol_table_type', 20)->nullable()->after('cost_center');
            }
            if (!Schema::hasColumn('bills', 'pol_vehicle_type')) {
                $table->string('pol_vehicle_type', 40)->nullable()->after('pol_table_type');
            }
            if (!Schema::hasColumn('bills', 'pol_vehicle_no')) {
                $table->string('pol_vehicle_no', 80)->nullable()->after('pol_vehicle_type');
            }
        });

        Schema::table('bill_items', function (Blueprint $table) {
            if (!Schema::hasColumn('bill_items', 'cng_rate')) {
                $table->decimal('cng_rate', 10, 2)->nullable()->after('diesel_rate');
            }
            if (!Schema::hasColumn('bill_items', 'qty_label')) {
                $table->string('qty_label', 60)->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('bill_items', 'lubricant_text')) {
                $table->string('lubricant_text', 500)->nullable()->after('accessories_amount');
            }
            if (!Schema::hasColumn('bill_items', 'lubricant_type')) {
                $table->string('lubricant_type', 60)->nullable()->after('lubricant_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bill_items', function (Blueprint $table) {
            foreach (['cng_rate', 'qty_label', 'lubricant_text', 'lubricant_type'] as $col) {
                if (Schema::hasColumn('bill_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('bills', function (Blueprint $table) {
            foreach (['pol_table_type', 'pol_vehicle_type', 'pol_vehicle_no'] as $col) {
                if (Schema::hasColumn('bills', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
