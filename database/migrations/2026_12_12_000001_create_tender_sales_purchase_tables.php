<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tsp_vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tsp_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_no')->unique(); // e.g., PUR-000001
            $table->foreignId('tender_id')->constrained('tenders')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('tsp_vendors')->restrictOnDelete();
            $table->date('purchase_date');
            $table->string('vendor_invoice_no')->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('payment_terms')->default('Credit');
            $table->text('remarks')->nullable();
            $table->string('attachment_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tsp_purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('tsp_purchases')->cascadeOnDelete();
            $table->string('description');
            $table->string('unit')->default('Nos');
            $table->decimal('qty', 12, 2);
            $table->decimal('rate', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->timestamps();
        });

        Schema::create('tsp_vendor_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('tsp_purchases')->cascadeOnDelete();
            $table->date('payment_date');
            $table->string('mode')->default('Cheque'); // Cash, Cheque, Bank Transfer
            $table->string('ref_no')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tsp_sales', function (Blueprint $table) {
            $table->id();
            $table->string('sales_no')->unique();       // e.g., SAL-000001
            $table->string('sales_order_no')->unique(); // e.g., SO-000001
            $table->foreignId('tender_id')->constrained('tenders')->cascadeOnDelete();
            $table->date('sales_date');
            $table->string('delivery_location')->nullable();
            $table->string('supply_terms')->default('As per Work Order');
            $table->decimal('advance_amount', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->string('attachment_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tsp_sales_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('tsp_sales')->cascadeOnDelete();
            $table->string('description');
            $table->string('unit')->default('Nos');
            $table->decimal('qty', 12, 2);
            $table->decimal('rate', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->timestamps();
        });

        Schema::create('tsp_customer_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('tsp_sales')->cascadeOnDelete();
            $table->date('receipt_date');
            $table->string('mode')->default('Cheque'); // Cash, Cheque, Bank Transfer
            $table->string('ref_no')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tsp_customer_receipts');
        Schema::dropIfExists('tsp_sales_items');
        Schema::dropIfExists('tsp_sales');
        Schema::dropIfExists('tsp_vendor_payments');
        Schema::dropIfExists('tsp_purchase_items');
        Schema::dropIfExists('tsp_purchases');
        Schema::dropIfExists('tsp_vendors');
    }
};