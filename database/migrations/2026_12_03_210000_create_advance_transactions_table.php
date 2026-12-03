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
        Schema::create('advance_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('transaction_type', 20); // 'debit' (Advance Given) | 'credit' (Advance Returned / Payment)
            $table->string('entry_source', 30)->default('advance_register'); // 'advance_register' | 'receive_payment'
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date');
            $table->text('description');
            $table->string('idempotency_token', 64)->nullable()->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['department_id', 'transaction_date', 'id'], 'adv_tx_dept_date_id_idx');
            $table->index(['transaction_type', 'transaction_date'], 'adv_tx_type_date_idx');
            $table->index('entry_source', 'adv_tx_source_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advance_transactions');
    }
};
