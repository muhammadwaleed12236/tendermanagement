<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cheques')) {
            Schema::table('cheques', function (Blueprint $table) {
                if (!Schema::hasColumn('cheques', 'combined_bill_ids')) {
                    $table->text('combined_bill_ids')->nullable()->after('bill_id');
                }
                if (!Schema::hasColumn('cheques', 'matched_bill_numbers')) {
                    $table->string('matched_bill_numbers', 500)->nullable()->after('combined_bill_ids');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cheques')) {
            Schema::table('cheques', function (Blueprint $table) {
                foreach (['matched_bill_numbers', 'combined_bill_ids'] as $col) {
                    if (Schema::hasColumn('cheques', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
