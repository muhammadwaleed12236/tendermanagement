<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bills', 'pol_col_header')) {
            Schema::table('bills', function (Blueprint $table) {
                $table->string('pol_col_header', 40)->nullable()->after('pol_vehicle_no');
            });
        }

        // Update companies still carrying the older factory defaults (150/90/45/0)
        // to the client-approved Studio Print defaults (Top 250px [2.6in], Bottom 90px, Side 10px, Sig Top +32px)
        DB::table('companies')
            ->where('body_side_margin', 45)
            ->whereIn('body_top_margin', [150, 170])
            ->where('sig_top_margin', 0)
            ->update([
                'body_top_margin' => 250,
                'body_bottom_margin' => 90,
                'body_side_margin' => 10,
                'sig_top_margin' => 32,
                'sig_bottom_margin' => 0,
            ]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('bills', 'pol_col_header')) {
            Schema::table('bills', function (Blueprint $table) {
                $table->dropColumn('pol_col_header');
            });
        }
    }
};
