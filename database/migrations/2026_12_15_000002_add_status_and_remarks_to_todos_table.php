<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            if (!Schema::hasColumn('todos', 'status')) {
                $table->string('status')->default('pending')->after('priority');
            }
            if (!Schema::hasColumn('todos', 'remarks')) {
                $table->text('remarks')->nullable()->after('description');
            }
            if (!Schema::hasColumn('todos', 'completed_by')) {
                $table->foreignId('completed_by')->nullable()->after('completed_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('todos', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // Backfill status from legacy is_completed flag
        DB::table('todos')->where('is_completed', true)->update(['status' => 'completed']);
        DB::table('todos')->where('is_completed', false)->whereNull('status')->update(['status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            if (Schema::hasColumn('todos', 'completed_by')) {
                $table->dropForeign(['completed_by']);
                $table->dropColumn('completed_by');
            }
            foreach (['status', 'remarks', 'deleted_at'] as $col) {
                if (Schema::hasColumn('todos', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
