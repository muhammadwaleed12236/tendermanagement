<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fuel_rates', function (Blueprint $table) {
            if (!Schema::hasColumn('fuel_rates', 'cng_rate')) {
                $table->decimal('cng_rate', 10, 2)->nullable()->after('diesel_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fuel_rates', function (Blueprint $table) {
            if (Schema::hasColumn('fuel_rates', 'cng_rate')) {
                $table->dropColumn('cng_rate');
            }
        });
    }
};
