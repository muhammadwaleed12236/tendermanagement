<?php

use Database\Seeders\CompanySeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        CompanySeeder::ensureStandardCompanies();
    }

    public function down(): void
    {
        // Intentionally non-destructive: preserve live vendor/company records and bill foreign keys.
    }
};
