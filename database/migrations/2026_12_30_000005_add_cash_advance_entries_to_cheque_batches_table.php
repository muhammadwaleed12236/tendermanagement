<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cheque_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('cheque_batches', 'cash_advance_entries')) {
                $table->json('cash_advance_entries')->nullable()->after('cash_advance_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cheque_batches', function (Blueprint $table) {
            if (Schema::hasColumn('cheque_batches', 'cash_advance_entries')) {
                $table->dropColumn('cash_advance_entries');
            }
        });
    }
};
