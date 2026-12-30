<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bills')) {
            Schema::table('bills', function (Blueprint $table) {
                if (!Schema::hasColumn('bills', 'department_name')) {
                    $table->string('department_name', 255)->nullable()->after('department_id');
                }
                if (!Schema::hasColumn('bills', 'department_address')) {
                    $table->string('department_address', 255)->nullable()->after('department_name');
                }
                if (!Schema::hasColumn('bills', 'department_contact_no')) {
                    $table->string('department_contact_no', 100)->nullable()->after('department_address');
                }
            });

            // Backfill department snapshots onto existing bills so Bills never lose context if their Department is deleted later
            $depts = DB::table('departments')->get()->keyBy('id');
            DB::table('bills')
                ->whereNotNull('department_id')
                ->orderBy('id')
                ->chunkById(200, function ($bills) use ($depts) {
                    foreach ($bills as $b) {
                        $dept = $depts->get($b->department_id);
                        if (!$dept) {
                            continue;
                        }
                        $updates = [];
                        if (empty($b->department_name)) {
                            $updates['department_name'] = $dept->name;
                        }
                        if (empty($b->department_address)) {
                            $updates['department_address'] = $dept->city ?: 'Karachi';
                        }
                        if (empty($b->department_contact_no) && !empty($dept->contact_no)) {
                            $updates['department_contact_no'] = $dept->contact_no;
                        }
                        if (empty($b->cost_center) && !empty($dept->code)) {
                            $updates['cost_center'] = $dept->code;
                        }
                        if (!empty($updates)) {
                            DB::table('bills')->where('id', $b->id)->update($updates);
                        }
                    }
                });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bills')) {
            Schema::table('bills', function (Blueprint $table) {
                foreach (['department_name', 'department_address', 'department_contact_no'] as $col) {
                    if (Schema::hasColumn('bills', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
