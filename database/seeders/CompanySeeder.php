<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        self::ensureStandardCompanies();
    }

    /**
     * Ensure all standard bidder/vendor companies exist without duplicating or altering existing rows.
     */
    public static function ensureStandardCompanies(): void
    {
        $standardCompanies = [
            [
                'company_name' => 'Al Madina Enterprises',
                'vendor_no' => '31441777',
                'ntn' => '8395914-4',
                'gst' => 'GST-8395914',
                'sst' => 'SST-8395914',
                'address' => 'Suit # 14/15 2nd Floor, Habib Centre, Rawalpindi / Islamabad',
                'contact_number' => '0333-5123456',
                'email' => 'almadinaenterprises@gmail.com',
                'invoice_template' => 'al_madina',
                'original_template_key' => 'al_madina',
                'is_default' => true,
            ],
            [
                'company_name' => 'Shaheen Enterprises',
                'vendor_no' => '31411210',
                'ntn' => '2786358-1',
                'gst' => 'GST-2786358',
                'sst' => 'SST-2786358',
                'address' => 'Office # 5, Al-Rehman Plaza, Blue Area, Islamabad',
                'contact_number' => '0300-9876543',
                'email' => 'shaheenenterprises.isb@gmail.com',
                'invoice_template' => 'shaheen',
                'original_template_key' => 'shaheen',
                'is_default' => false,
            ],
            [
                'company_name' => 'Comzon',
                'vendor_no' => '31427187',
                'ntn' => '4172421-1',
                'gst' => 'GST-4172421',
                'sst' => 'SST-4172421',
                'address' => 'Plot # 12, I-9 Industrial Area, Islamabad',
                'contact_number' => '051-4433221',
                'email' => 'info@comzon.com.pk',
                'invoice_template' => 'comzon',
                'original_template_key' => 'comzon',
                'is_default' => false,
            ],
            [
                'company_name' => 'Asra Traders',
                'vendor_no' => '31414441',
                'ntn' => '2704207-3',
                'gst' => 'GST-2704207',
                'sst' => 'SST-2704207',
                'address' => 'Shop # 8, Commercial Market, Satellite Town, Rawalpindi',
                'contact_number' => '0321-5551234',
                'email' => 'asratraders.rwp@gmail.com',
                'invoice_template' => 'asra_traders',
                'original_template_key' => 'asra_traders',
                'is_default' => false,
            ],
            [
                'company_name' => 'Al Noor Enterprises',
                'vendor_no' => '31441778',
                'ntn' => '4084606-2',
                'gst' => 'GST-4084606',
                'sst' => 'SST-4084606',
                'address' => 'House # 23-B, Street 14, F-8/1, Islamabad',
                'contact_number' => '0334-7778899',
                'email' => 'alnoorenterprises.pk@gmail.com',
                'invoice_template' => 'al_noor',
                'original_template_key' => 'al_noor',
                'is_default' => false,
            ],
            [
                'company_name' => 'Hayah Enterprises',
                'vendor_no' => '31441779',
                'ntn' => '8933215-1',
                'gst' => 'GST-8933215',
                'sst' => 'SST-8933215',
                'address' => 'Office 102, Executive Heights, G-11 Markaz, Islamabad',
                'contact_number' => '0312-3456789',
                'email' => 'hayahenterprises@gmail.com',
                'invoice_template' => 'hayah',
                'original_template_key' => 'hayah',
                'is_default' => false,
            ],
            [
                'company_name' => 'Rizwan Autoes',
                'vendor_no' => '31379767',
                'ntn' => '1553535-6',
                'gst' => 'GST-1553535',
                'sst' => 'SST-1553535',
                'address' => 'Main Murree Road, Saddar, Rawalpindi',
                'contact_number' => '0301-4455667',
                'email' => 'rizwanautoes.rwp@gmail.com',
                'invoice_template' => 'rizwan_autoes',
                'original_template_key' => 'rizwan_autoes',
                'is_default' => false,
            ],
            [
                'company_name' => 'Al-Mehran Gasoline & Petroleum Service',
                'vendor_no' => '31393671',
                'ntn' => '2786359-0',
                'gst' => 'GST-2786359',
                'sst' => 'SST-2786359',
                'address' => 'GT Road, Mandra / Gujar Khan, Rawalpindi',
                'contact_number' => '0345-9988776',
                'email' => 'almehran.petroleum@gmail.com',
                'invoice_template' => 'al_mehran_gasoline',
                'original_template_key' => 'al_mehran_gasoline',
                'is_default' => false,
            ],
            [
                'company_name' => 'Al-Mehran Enterprises',
                'vendor_no' => '31390455',
                'ntn' => '1419736-8',
                'gst' => 'GST-1419736',
                'sst' => 'SST-1419736',
                'address' => 'Office # 19, Civic Centre, Phase 4 Bahria Town, Islamabad',
                'contact_number' => '0322-1122334',
                'email' => 'almehranenterprises.pk@gmail.com',
                'invoice_template' => 'al_mehran_enterprises',
                'original_template_key' => 'al_mehran_enterprises',
                'is_default' => false,
            ],
            [
                'company_name' => 'Noble Traders',
                'vendor_no' => '31441780',
                'ntn' => '7323891-2',
                'gst' => 'GST-7323891',
                'sst' => 'SST-7323891',
                'address' => 'Plaza 45, Sector I-8 Markaz, Islamabad',
                'contact_number' => '0335-8899001',
                'email' => 'nobletraders.isb@gmail.com',
                'invoice_template' => 'noble_traders',
                'original_template_key' => 'noble_traders',
                'is_default' => false,
            ],
        ];

        $existingCompanies = Company::all();
        $hasDefaultAlready = $existingCompanies->contains(fn ($c) => (bool) $c->is_default);

        $normalize = fn (?string $name): string => strtolower((string) preg_replace('/[^a-z0-9]/i', '', (string) $name));
        $existingNormalized = $existingCompanies->mapWithKeys(fn ($c) => [$normalize($c->company_name) => $c]);

        foreach ($standardCompanies as $row) {
            $normKey = $normalize($row['company_name']);
            if ($existingNormalized->has($normKey)) {
                continue;
            }

            $setDefault = $row['is_default'] && !$hasDefaultAlready;
            if ($setDefault) {
                $hasDefaultAlready = true;
            }

            $created = Company::create([
                'company_name' => $row['company_name'],
                'vendor_no' => $row['vendor_no'],
                'ntn' => $row['ntn'],
                'gst' => $row['gst'],
                'sst' => $row['sst'],
                'address' => $row['address'],
                'contact_number' => $row['contact_number'],
                'email' => $row['email'],
                'status' => 'active',
                'is_default' => $setDefault,
                'invoice_template' => $row['invoice_template'],
                'original_template_key' => $row['original_template_key'],
                'letterhead_type' => 'system_default',
                'body_style' => 'corporate_navy',
                'show_on_print' => true,
                'show_unit_column' => true,
                'show_sr_column' => true,
                'total_layout' => 'auto',
            ]);

            $existingNormalized->put($normKey, $created);
        }
    }
}
