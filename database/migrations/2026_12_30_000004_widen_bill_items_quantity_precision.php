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
        if (Schema::hasTable('bill_items') && Schema::hasColumn('bill_items', 'quantity')) {
            Schema::table('bill_items', function (Blueprint $table) {
                $table->decimal('quantity', 12, 3)->default(1)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('bill_items') && Schema::hasColumn('bill_items', 'quantity')) {
            Schema::table('bill_items', function (Blueprint $table) {
                $table->decimal('quantity', 10, 2)->default(1)->change();
            });
        }
    }
};
