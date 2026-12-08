<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cheque_batches')) {
            Schema::create('cheque_batches', function (Blueprint $table) {
                $table->id();
                $table->string('batch_no', 40)->unique();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->string('cost_center', 100);
                $table->string('department_name', 255);
                $table->date('entry_date');
                $table->text('remarks')->nullable();
                $table->string('status', 30)->default('completed'); // completed | in_process | saved
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['entry_date', 'cost_center'], 'chq_batch_date_cc_idx');
            });
        }

        Schema::table('cheques', function (Blueprint $table) {
            if (!Schema::hasColumn('cheques', 'batch_id')) {
                $table->foreignId('batch_id')->nullable()->after('id')->constrained('cheque_batches')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('cheques', 'sheet_type')) {
                $table->string('sheet_type', 30)->default('department_copy')->after('batch_id'); // department_copy | office_record
            }
            if (!Schema::hasColumn('cheques', 'online_fee')) {
                $table->decimal('online_fee', 12, 2)->default(100.00)->after('amount_to_paid_department');
            }
            if (!Schema::hasColumn('cheques', 'row_order')) {
                $table->unsignedInteger('row_order')->default(0)->after('online_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cheques', function (Blueprint $table) {
            foreach (['batch_id', 'sheet_type', 'online_fee', 'row_order'] as $col) {
                if (Schema::hasColumn('cheques', 'batch_id') && $col === 'batch_id') {
                    $table->dropConstrainedForeignId('batch_id');
                } elseif (Schema::hasColumn('cheques', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::dropIfExists('cheque_batches');
    }
};
