<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            if (!Schema::hasColumn('tenders', 'procurement_method')) {
                $table->string('procurement_method', 120)->nullable()->after('category');
            }
            if (!Schema::hasColumn('tenders', 'award_date')) {
                $table->date('award_date')->nullable()->after('awarded_amount');
            }
            if (!Schema::hasColumn('tenders', 'remarks')) {
                $table->text('remarks')->nullable()->after('contract_terms');
            }
            if (!Schema::hasColumn('tenders', 'is_draft')) {
                $table->boolean('is_draft')->default(false)->after('status');
            }
            if (!Schema::hasColumn('tenders', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('tenders', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        if (!Schema::hasTable('epad_attachments')) {
            Schema::create('epad_attachments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('epad_id')->index();
                $table->string('title', 255);
                $table->string('file_name', 255);
                $table->string('file_type', 20)->default('PDF');
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('path', 500);
                $table->unsignedBigInteger('uploaded_by')->nullable();
                $table->timestamps();

                $table->foreign('epad_id')->references('id')->on('tenders')->onDelete('cascade');
                $table->foreign('uploaded_by')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('epad_attachments');

        Schema::table('tenders', function (Blueprint $table) {
            $cols = [];
            foreach (['procurement_method', 'award_date', 'remarks', 'is_draft', 'updated_by', 'deleted_at'] as $col) {
                if (Schema::hasColumn('tenders', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
