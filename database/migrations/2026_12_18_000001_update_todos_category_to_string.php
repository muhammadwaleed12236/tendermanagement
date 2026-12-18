<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('todos')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `todos` MODIFY COLUMN `category` VARCHAR(50) NOT NULL DEFAULT 'general'");
            DB::statement("ALTER TABLE `todos` MODIFY COLUMN `priority` VARCHAR(30) NOT NULL DEFAULT 'medium'");
            if (Schema::hasColumn('todos', 'status')) {
                DB::statement("ALTER TABLE `todos` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'pending'");
            }
            return;
        }

        Schema::table('todos', function (Blueprint $table) {
            $table->string('category', 50)->default('general')->change();
            $table->string('priority', 30)->default('medium')->change();
        });
    }

    public function down(): void
    {
        // Keep string column safely without truncating extended task categories.
    }
};
