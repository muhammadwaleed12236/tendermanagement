<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('department_budget_heads', function (Blueprint $table) {
            if (!Schema::hasColumn('department_budget_heads', 'import_mode')) {
                $table->string('import_mode', 30)->nullable()->after('quarter');
            }
            if (!Schema::hasColumn('department_budget_heads', 'client_released_balance')) {
                $table->decimal('client_released_balance', 15, 2)->nullable()->after('released_budget');
            }
            if (!Schema::hasColumn('department_budget_heads', 'legacy_released_offset')) {
                $table->decimal('legacy_released_offset', 15, 2)->default(0)->after('client_released_balance');
            }
        });

        if (!Schema::hasTable('department_budget_head_quarters')) {
            Schema::create('department_budget_head_quarters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_budget_head_id')->constrained('department_budget_heads')->onDelete('cascade');
                $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
                $table->string('financial_year', 30);
                $table->unsignedTinyInteger('quarter_number'); // 1..4
                $table->string('quarter_label', 30); // 1st Qtr..4th Qtr
                $table->decimal('released_budget', 15, 2)->default(0);
                $table->decimal('ytd_released_budget', 15, 2)->nullable();
                $table->decimal('expenditure', 15, 2)->default(0);
                $table->decimal('ytd_expenditure', 15, 2)->nullable();
                $table->decimal('released_budget_balance', 15, 2)->default(0);
                $table->text('remarks')->nullable();
                $table->timestamps();

                $table->unique(['department_budget_head_id', 'quarter_number'], 'dbh_quarters_head_qtr_unique');
                $table->index(['department_id', 'financial_year', 'quarter_number'], 'dbh_quarters_dept_fy_qtr_idx');
            });
        }

        // Safely backfill existing budget heads that already carry a quarter so history appears cleanly without modifying heads.
        $existingHeads = DB::table('department_budget_heads')->whereNotNull('quarter')->get();
        $now = now();
        foreach ($existingHeads as $head) {
            $qStr = strtolower(trim((string) $head->quarter));
            $qNum = match (true) {
                str_contains($qStr, '1') || str_contains($qStr, 'first') => 1,
                str_contains($qStr, '2') || str_contains($qStr, 'second') => 2,
                str_contains($qStr, '3') || str_contains($qStr, 'third') => 3,
                str_contains($qStr, '4') || str_contains($qStr, 'fourth') => 4,
                default => null,
            };
            if ($qNum === null) {
                continue;
            }
            $canonical = match ($qNum) {
                1 => '1st Qtr',
                2 => '2nd Qtr',
                3 => '3rd Qtr',
                4 => '4th Qtr',
            };
            $exists = DB::table('department_budget_head_quarters')
                ->where('department_budget_head_id', $head->id)
                ->where('quarter_number', $qNum)
                ->exists();
            if (!$exists) {
                $bal = max(0, (float) $head->released_budget - (float) $head->expenditure);
                DB::table('department_budget_head_quarters')->insert([
                    'department_budget_head_id' => $head->id,
                    'department_id' => $head->department_id,
                    'financial_year' => (string) $head->year,
                    'quarter_number' => $qNum,
                    'quarter_label' => $canonical,
                    'released_budget' => (float) $head->released_budget,
                    'ytd_released_budget' => null,
                    'expenditure' => (float) $head->expenditure,
                    'ytd_expenditure' => null,
                    'released_budget_balance' => $bal,
                    'remarks' => $head->remarks,
                    'created_at' => $head->created_at ?? $now,
                    'updated_at' => $head->updated_at ?? $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('department_budget_head_quarters');

        Schema::table('department_budget_heads', function (Blueprint $table) {
            $cols = array_filter(
                ['import_mode', 'client_released_balance', 'legacy_released_offset'],
                fn ($col) => Schema::hasColumn('department_budget_heads', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
