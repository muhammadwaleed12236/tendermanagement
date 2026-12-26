<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bill_items', function (Blueprint $table) {
            $table->longText('item_name')->change();
        });

        if (Schema::hasColumn('products', 'description')) {
            Schema::table('products', function (Blueprint $table) {
                $table->longText('description')->change();
            });
        }

        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'sig_top_margin')) {
                $table->integer('sig_top_margin')->default(0)->after('body_side_margin');
            }
            if (!Schema::hasColumn('companies', 'sig_bottom_margin')) {
                $table->integer('sig_bottom_margin')->default(0)->after('sig_top_margin');
            }
            if (!Schema::hasColumn('companies', 'table_row_scale')) {
                $table->integer('table_row_scale')->default(100)->after('sig_bottom_margin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            foreach (['table_row_scale', 'sig_bottom_margin', 'sig_top_margin'] as $col) {
                if (Schema::hasColumn('companies', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
