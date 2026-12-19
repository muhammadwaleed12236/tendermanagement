<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('bill_serial_numbers')) {
            Schema::create('bill_serial_numbers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
                $table->string('bill_no', 100)->unique();
                $table->string('serial_no', 100)->unique();
                $table->enum('status', ['free', 'frozen'])->default('free')->index();
                $table->dateTime('freeze_date')->nullable();
                $table->string('used_in_bill', 100)->nullable();
                $table->string('remarks', 255)->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['company_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bill_serial_numbers');
    }
};
