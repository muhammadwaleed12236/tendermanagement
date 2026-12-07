<?php

use Database\Seeders\FuelRateSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fuel_rates')) {
            Schema::create('fuel_rates', function (Blueprint $table) {
                $table->id();
                $table->date('rate_date')->unique();
                $table->decimal('premier_rate', 10, 2)->nullable();
                $table->decimal('diesel_rate', 10, 2)->nullable();
                $table->boolean('is_holiday')->default(false);
                $table->string('remarks', 255)->nullable();
                $table->string('source', 60)->default('manual');
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        Schema::table('bill_items', function (Blueprint $table) {
            if (!Schema::hasColumn('bill_items', 'item_date')) {
                $table->date('item_date')->nullable()->after('bill_id');
            }
            if (!Schema::hasColumn('bill_items', 'vehicle_type')) {
                $table->string('vehicle_type', 40)->nullable()->after('item_date');
            }
            if (!Schema::hasColumn('bill_items', 'vehicle_no')) {
                $table->string('vehicle_no', 60)->nullable()->after('vehicle_type');
            }
            if (!Schema::hasColumn('bill_items', 'fuel_type')) {
                $table->string('fuel_type', 20)->nullable()->after('vehicle_no');
            }
            if (!Schema::hasColumn('bill_items', 'premier_rate')) {
                $table->decimal('premier_rate', 10, 2)->nullable()->after('unit_price');
            }
            if (!Schema::hasColumn('bill_items', 'diesel_rate')) {
                $table->decimal('diesel_rate', 10, 2)->nullable()->after('premier_rate');
            }
            if (!Schema::hasColumn('bill_items', 'oil_amount')) {
                $table->decimal('oil_amount', 10, 2)->nullable()->after('diesel_rate');
            }
            if (!Schema::hasColumn('bill_items', 'brake_oil_amount')) {
                $table->decimal('brake_oil_amount', 10, 2)->nullable()->after('oil_amount');
            }
            if (!Schema::hasColumn('bill_items', 'accessories_amount')) {
                $table->decimal('accessories_amount', 10, 2)->nullable()->after('brake_oil_amount');
            }
        });

        FuelRateSeeder::seed2026Rates();
    }

    public function down(): void
    {
        Schema::table('bill_items', function (Blueprint $table) {
            foreach ([
                'item_date', 'vehicle_type', 'vehicle_no', 'fuel_type',
                'premier_rate', 'diesel_rate', 'oil_amount', 'brake_oil_amount', 'accessories_amount',
            ] as $col) {
                if (Schema::hasColumn('bill_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('fuel_rates');
    }
};
