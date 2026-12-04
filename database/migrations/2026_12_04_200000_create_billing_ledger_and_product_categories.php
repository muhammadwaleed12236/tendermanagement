<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_categories')) {
            Schema::create('product_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('head_of_account')->nullable();
                $table->string('description')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('head_description')->constrained('product_categories')->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'quantity')) {
                $table->decimal('quantity', 12, 2)->default(1)->after('description');
            }
        });

        if (!Schema::hasTable('department_billing_ledger_entries')) {
            Schema::create('department_billing_ledger_entries', function (Blueprint $table) {
                $table->id();
                $table->string('financial_year', 20)->nullable()->index();
                $table->string('cost_center', 50)->nullable()->index();
                $table->string('short_name', 150)->nullable();
                $table->string('head_of_account', 100)->nullable()->index();
                $table->string('head_description', 255)->nullable();
                $table->string('organization', 255)->nullable();
                $table->string('quarter', 30)->nullable()->index();
                $table->text('description');
                $table->decimal('quantity', 12, 2)->default(1);
                $table->decimal('rate', 15, 2)->default(0);
                $table->string('vendor_name', 255)->nullable()->index();
                $table->string('tax_info', 100)->nullable();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('department_billing_ledger_entries');

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'category_id')) {
                $table->dropConstrainedForeignId('category_id');
            }
            if (Schema::hasColumn('products', 'quantity')) {
                $table->dropColumn('quantity');
            }
        });

        Schema::dropIfExists('product_categories');
    }
};
