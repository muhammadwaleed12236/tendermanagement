<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('advance_transactions')) {
            Schema::table('advance_transactions', function (Blueprint $table) {
                if (!Schema::hasColumn('advance_transactions', 'cheque_batch_id')) {
                    $table->unsignedBigInteger('cheque_batch_id')->nullable()->after('company_id')->index();
                }
                if (!Schema::hasColumn('advance_transactions', 'attachment_path')) {
                    $table->string('attachment_path', 500)->nullable()->after('remarks');
                }
                if (!Schema::hasColumn('advance_transactions', 'attachment_name')) {
                    $table->string('attachment_name', 255)->nullable()->after('attachment_path');
                }
            });
        }

        if (Schema::hasTable('cheque_batches')) {
            Schema::table('cheque_batches', function (Blueprint $table) {
                if (!Schema::hasColumn('cheque_batches', 'settle_advance')) {
                    $table->boolean('settle_advance')->default(false)->after('paid_amount_date');
                }
                if (!Schema::hasColumn('cheque_batches', 'settled_advance_amount')) {
                    $table->decimal('settled_advance_amount', 15, 2)->default(0)->after('settle_advance');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('advance_transactions')) {
            Schema::table('advance_transactions', function (Blueprint $table) {
                foreach (['cheque_batch_id', 'attachment_path', 'attachment_name'] as $col) {
                    if (Schema::hasColumn('advance_transactions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('cheque_batches')) {
            Schema::table('cheque_batches', function (Blueprint $table) {
                foreach (['settle_advance', 'settled_advance_amount'] as $col) {
                    if (Schema::hasColumn('cheque_batches', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
