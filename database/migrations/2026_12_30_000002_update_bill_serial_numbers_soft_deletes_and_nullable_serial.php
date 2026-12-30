<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('bill_serial_numbers')) {
            return;
        }

        // Convert any blank strings to NULL before altering column nullable
        DB::table('bill_serial_numbers')->where('serial_no', '')->update(['serial_no' => null]);

        Schema::table('bill_serial_numbers', function (Blueprint $table) {
            $table->string('serial_no', 100)->nullable()->change();
            if (!Schema::hasColumn('bill_serial_numbers', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('bill_serial_numbers')) {
            return;
        }

        Schema::table('bill_serial_numbers', function (Blueprint $table) {
            if (Schema::hasColumn('bill_serial_numbers', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
