<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            if (!Schema::hasColumn('bills', 'tax_type')) {
                $table->string('tax_type', 30)->nullable()->after('gst_rate');
            }
        });

        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'original_template_key')) {
                $table->string('original_template_key', 60)->nullable()->after('invoice_template');
            }
        });

        // Populate verified original_template_key for the 10 archive-mapped companies without altering existing data
        $verifiedKeys = [
            'al_madina',
            'shaheen',
            'comzon',
            'asra_traders',
            'al_noor',
            'hayah',
            'rizwan_autoes',
            'al_mehran_gasoline',
            'al_mehran_enterprises',
            'noble_traders',
        ];

        $companies = DB::table('companies')->get(['id', 'company_name', 'invoice_template']);
        foreach ($companies as $company) {
            $key = null;
            if (in_array($company->invoice_template, $verifiedKeys, true)) {
                $key = $company->invoice_template;
            } else {
                $norm = strtolower(trim(preg_replace('/\s+/', ' ', str_replace(['m/s.', 'm/s', '.', ',', '&'], [' ', ' ', ' ', ' ', ' and '], $company->company_name))));
                $aliases = [
                    'al madina enterprises' => 'al_madina',
                    'shaheen enterprises' => 'shaheen',
                    'shahen enterprises' => 'shaheen',
                    'comzon' => 'comzon',
                    'asra traders' => 'asra_traders',
                    'al noor enterprises' => 'al_noor',
                    'al-noor enterprises' => 'al_noor',
                    'hayah enterprises' => 'hayah',
                    'rizwan autoes' => 'rizwan_autoes',
                    'al mehran gasoline and petroleum service' => 'al_mehran_gasoline',
                    'al-mehran gasoline and petroleum service' => 'al_mehran_gasoline',
                    'al mehran enterprises' => 'al_mehran_enterprises',
                    'al-mehran enterprises' => 'al_mehran_enterprises',
                    'noble traders' => 'noble_traders',
                ];
                $key = $aliases[$norm] ?? null;
            }

            if ($key !== null) {
                DB::table('companies')->where('id', $company->id)->update(['original_template_key' => $key]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            if (Schema::hasColumn('bills', 'tax_type')) {
                $table->dropColumn('tax_type');
            }
        });

        Schema::table('companies', function (Blueprint $table) {
            if (Schema::hasColumn('companies', 'original_template_key')) {
                $table->dropColumn('original_template_key');
            }
        });
    }
};
