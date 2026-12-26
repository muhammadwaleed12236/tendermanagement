<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Company;

class CompanyTemplateResolver
{
    /**
     * Exact verified template definitions mapped 1-to-1 to the extracted RAR archive.
     */
    public const ARCHIVE_TEMPLATES = [
        'al_madina' => [
            'name' => 'Al Madina Enterprises',
            'folder' => 'Al Madina Enterprises',
            'default_variant' => 'gst_18',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Al Madina Enterprises (Without Tax).png',
                ],
                'sst_15' => [
                    'label' => 'With Tax 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Al Madina Enterprises (With Tax 15% SST).png',
                ],
                'gst_18' => [
                    'label' => 'With Tax 18% GST',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Al Madina Enterprises (With Tax 18% GST).png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'shaheen' => [
            'name' => 'Shaheen Enterprises',
            'folder' => 'Shaheen Enterprises',
            'default_variant' => 'sst_15',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Monochrome Invoice Template with Amount Due.png',
                ],
                'sst_15' => [
                    'label' => 'With Tax 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Bill.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'comzon' => [
            'name' => 'Comzon',
            'folder' => 'Comzon',
            'default_variant' => 'gst_18',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Without Tax.jpg',
                ],
                'gst_18' => [
                    'label' => 'Bill 18% GST',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Bill Invoice 18% GST.jpg',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Sales Tax Invoice (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Sales Tax Invoice.jpg',
                ],
                'delivery_challan' => [
                    'label' => 'Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'CHALLAN',
                    'source_file' => 'Delivery Challan 1.jpg',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'asra_traders' => [
            'name' => 'Asra Traders',
            'folder' => 'Asra Traders',
            'default_variant' => 'sst_15',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Invoice without Tax.png',
                ],
                'sst_15' => [
                    'label' => 'Bill Tax 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Invoice with Tax.png',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Service Sales Tax Invoice (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Sindh Sales Tax Invoice.png',
                ],
                'delivery_challan' => [
                    'label' => 'Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'CHALLAN',
                    'source_file' => 'Delivery Challan.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'al_noor' => [
            'name' => 'Al Noor Enterprises',
            'folder' => 'Al Noor Enterprises',
            'default_variant' => 'sst_15',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Bill without Tax.png',
                ],
                'sst_15' => [
                    'label' => '15% Tax / SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Bill.png',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Sindh Sales Tax Invoice (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Sindh Sales Tax Invoice.png',
                ],
                'delivery_challan' => [
                    'label' => 'Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'CHALLAN',
                    'source_file' => 'Delivery Challan Document.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'hayah' => [
            'name' => 'Hayah Enterprises',
            'folder' => 'Hayah Enterprises',
            'default_variant' => 'sst_15',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Bill without Taxes.png',
                ],
                'sst_15' => [
                    'label' => 'Bill 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Bill.png',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Sindh Sales Tax Invoice (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Sindh Sales Tax Invoice.png',
                ],
                'delivery_challan' => [
                    'label' => 'Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'CHALLAN',
                    'source_file' => 'Delivery Challan.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'rizwan_autoes' => [
            'name' => 'Rizwan Autoes',
            'folder' => 'Rizwan Autoes',
            'default_variant' => 'gst_18',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Invoice without Taxes.png',
                ],
                'gst_18' => [
                    'label' => 'Rizwan Autoes (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Invoice with Taxes.png',
                ],
                'sst_15' => [
                    'label' => 'Rizwan Autoes (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Sindh Sales Tax Invoice Layout.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'al_mehran_gasoline' => [
            'name' => 'Al-Mehran Gasoline & Petroleum Service',
            'folder' => 'Al-Mehran Gasoline & Petroleum Service',
            'default_variant' => 'without_tax',
            'is_simple_bill_only' => true,
            'variants' => [
                'without_tax' => [
                    'label' => 'Petroleum & Fuel Bill (Simple Bill Only)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'FUEL BILL (EXEMPT)',
                    'source_file' => '12.png / 13.png',
                ],
            ],
            'documents' => ['invoice'],
        ],
        'al_mehran_enterprises' => [
            'name' => 'Al-Mehran Enterprises',
            'folder' => 'Al Mehran',
            'default_variant' => 'sst_15',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Bill Cash Without Tax.png',
                ],
                'sst_15' => [
                    'label' => 'Al-Mehran Enterprises (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Bill Cash 15%.png',
                ],
                'gst_18' => [
                    'label' => 'Al-Mehran Enterprises (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Bill Cash 15%.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
        'noble_traders' => [
            'name' => 'Noble Traders',
            'folder' => 'Noble Traders',
            'default_variant' => 'sst_15',
            'variants' => [
                'without_tax' => [
                    'label' => 'Without Tax (0%)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WITHOUT TAX',
                    'source_file' => 'Invoice without Tax.png',
                ],
                'sst_15' => [
                    'label' => 'Noble Traders (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Invoice with Tax.png',
                ],
                'gst_18' => [
                    'label' => 'Noble Traders (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Invoice with Tax.png',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'sindh_sales_tax_invoice', 'delivery_challan', 'work_completion', 'comparative_statement', 'quotation'],
        ],
    ];

    /**
     * Verified official company Header & Footer artwork exported from "Letter Head (Header & Footer).rar" PDFs.
     */
    public const OFFICIAL_LETTERHEADS = [
        'al_madina' => [
            'header_pdf' => 'Al-Madina Enterprises 2 (H).pdf',
            'footer_pdf' => 'Al-Madina Enterprises 2 (F).pdf',
            'header_image' => 'letterheads/official/al_madina_header.png',
            'footer_image' => 'letterheads/official/al_madina_footer.png',
        ],
        'shaheen' => [
            'header_pdf' => 'Shaheen Enterprises 2 (H).pdf',
            'footer_pdf' => 'Shaheen Enterprises 2 (F).pdf',
            'header_image' => 'letterheads/official/shaheen_header.png',
            'footer_image' => 'letterheads/official/shaheen_footer.png',
        ],
        'comzon' => [
            'header_pdf' => 'Comzon LH plate (H).pdf',
            'footer_pdf' => null,
            'header_image' => 'letterheads/official/comzon_header.png',
            'footer_image' => null,
        ],
        'asra_traders' => [
            'header_pdf' => 'Asra Traders 2 (H).pdf',
            'footer_pdf' => 'Asra Traders 2 (F).pdf',
            'header_image' => 'letterheads/official/asra_traders_header.png',
            'footer_image' => 'letterheads/official/asra_traders_footer.png',
        ],
        'al_noor' => [
            'header_pdf' => 'Al Noor LH Plate (H).pdf',
            'footer_pdf' => 'Al Noor LH Plate (F).pdf',
            'header_image' => 'letterheads/official/al_noor_header.png',
            'footer_image' => 'letterheads/official/al_noor_footer.png',
        ],
        'hayah' => [
            'header_pdf' => 'Hayah Enterprises 2 (H).pdf',
            'footer_pdf' => 'Hayah Enterprises 2 (F).pdf',
            'header_image' => 'letterheads/official/hayah_header.png',
            'footer_image' => 'letterheads/official/hayah_footer.png',
        ],
        'rizwan_autoes' => [
            'header_pdf' => 'Rizwan Autoes 2 (H).pdf',
            'footer_pdf' => 'Rizwan Autoes 2 (F).pdf',
            'header_image' => 'letterheads/official/rizwan_autoes_header.png',
            'footer_image' => 'letterheads/official/rizwan_autoes_footer.png',
        ],
        'al_mehran_gasoline' => [
            'header_pdf' => 'Al Mehran Gasoline 2 (H).pdf',
            'footer_pdf' => 'Al Mehran Gasoline 2 (F).pdf',
            'header_image' => 'letterheads/official/al_mehran_gasoline_header.png',
            'footer_image' => 'letterheads/official/al_mehran_gasoline_footer.png',
        ],
    ];

    /**
     * Verified company-wise Stamp & Signature transparent PNG assets (extracted from client stamp sheets).
     */
    public const OFFICIAL_STAMPS = [
        'al_madina' => [
            'image' => 'letterheads/official/stamps/al_madina_stamp.png',
            'width' => 148,
            'bottom' => 16,
            'offset_x' => 6,
        ],
        'shaheen' => [
            'image' => 'letterheads/official/stamps/shaheen_stamp.png',
            'width' => 116,
            'bottom' => 14,
            'offset_x' => 0,
        ],
        'comzon' => [
            'image' => 'letterheads/official/stamps/comzon_stamp.png',
            'width' => 136,
            'bottom' => 12,
            'offset_x' => 4,
        ],
        'asra_traders' => [
            'image' => 'letterheads/official/stamps/asra_traders_stamp.png',
            'width' => 122,
            'bottom' => 12,
            'offset_x' => 0,
        ],
        'al_noor' => [
            'image' => 'letterheads/official/stamps/al_noor_stamp.png',
            'width' => 140,
            'bottom' => -6,
            'offset_x' => -8,
        ],
        'hayah' => [
            'image' => 'letterheads/official/stamps/hayah_stamp.png',
            'width' => 108,
            'bottom' => -10,
            'offset_x' => 6,
        ],
        'rizwan_autoes' => [
            'image' => 'letterheads/official/stamps/rizwan_autoes_stamp.png',
            'width' => 126,
            'bottom' => -12,
            'offset_x' => 6,
        ],
        'al_mehran_gasoline' => [
            'image' => 'letterheads/official/stamps/al_mehran_gasoline_stamp.png',
            'width' => 132,
            'bottom' => 10,
            'offset_x' => 4,
        ],
        'al_mehran_enterprises' => [
            'image' => 'letterheads/official/stamps/al_mehran_enterprises_stamp.png',
            'width' => 184,
            'bottom' => 12,
            'offset_x' => 4,
        ],
        'noble_traders' => [
            'image' => 'letterheads/official/stamps/noble_traders_stamp.png',
            'width' => 172,
            'bottom' => 6,
            'offset_x' => 8,
        ],
    ];

    /**
     * Controlled alias lookup (prevents partial-name collisions like Al-Mehran Gasoline vs Al-Mehran Enterprises).
     */
    public const CONTROLLED_ALIASES = [
        'al madina enterprises' => 'al_madina',
        'al madina' => 'al_madina',
        'shaheen enterprises' => 'shaheen',
        'shahen enterprises' => 'shaheen',
        'comzon' => 'comzon',
        'asra traders' => 'asra_traders',
        'al noor enterprises' => 'al_noor',
        'al noor' => 'al_noor',
        'hayah enterprises' => 'hayah',
        'rizwan autoes' => 'rizwan_autoes',
        'rizwan autos' => 'rizwan_autoes',
        'al mehran gasoline and petroleum service' => 'al_mehran_gasoline',
        'al mehran gasoline and petrolium service' => 'al_mehran_gasoline',
        'al mehran gasoline petroleum service' => 'al_mehran_gasoline',
        'al mehran enterprises' => 'al_mehran_enterprises',
        'al mehran' => 'al_mehran_enterprises',
        'noble traders' => 'noble_traders',
        'nobel traders' => 'noble_traders',
    ];

    public static function normalizeName(string $name): string
    {
        $clean = strtolower($name);
        $clean = str_replace(['m/s.', 'm/s', '&', '-', '.', ',', '(', ')'], [' ', ' ', ' and ', ' ', ' ', ' ', ' ', ' '], $clean);
        return trim(preg_replace('/\s+/', ' ', $clean));
    }

    public function resolveCompanyKey(?Company $company): ?string
    {
        if (!$company) {
            return null;
        }

        if (!empty($company->original_template_key) && array_key_exists($company->original_template_key, self::ARCHIVE_TEMPLATES)) {
            return $company->original_template_key;
        }

        if (!empty($company->invoice_template) && array_key_exists($company->invoice_template, self::ARCHIVE_TEMPLATES)) {
            return $company->invoice_template;
        }

        $norm = self::normalizeName($company->company_name);
        return self::CONTROLLED_ALIASES[$norm] ?? null;
    }

    /**
     * Resolve official Stamp & Signature asset metadata for a Company (used across Bills & Advance Ledger statements).
     */
    public function resolveStampForCompany(?Company $company): array
    {
        $companyKey = $this->resolveCompanyKey($company);
        $stampMeta = $companyKey ? (self::OFFICIAL_STAMPS[$companyKey] ?? null) : null;
        $relativePath = $stampMeta['image'] ?? null;
        $exists = $relativePath && file_exists(public_path($relativePath));

        return [
            'company_key' => $companyKey,
            'available' => $exists,
            'image_path' => $exists ? $relativePath : null,
            'image_url' => $exists ? asset($relativePath) : null,
            'width' => $stampMeta['width'] ?? 145,
        ];
    }

    /**
     * Determine actual bill tax mode & rate while keeping Without Tax visibility separate from manual rate.
     */
    public function resolveTaxConfiguration(Bill $bill, ?string $overrideTaxMode = null): array
    {
        if ($overrideTaxMode && in_array($overrideTaxMode, ['without_tax', 'sst_15', 'gst_18'], true)) {
            $rate = match ($overrideTaxMode) {
                'without_tax' => 0.0,
                'sst_15' => 15.0,
                'gst_18' => 18.0,
            };
            $label = match ($overrideTaxMode) {
                'without_tax' => 'Without Tax (0%)',
                'sst_15' => '15% SST',
                'gst_18' => '18% GST',
            };
            $short = match ($overrideTaxMode) {
                'without_tax' => 'No Tax',
                'sst_15' => '15% SST',
                'gst_18' => '18% GST',
            };

            return [
                'mode' => $overrideTaxMode,
                'tax_scheme' => match ($overrideTaxMode) {
                    'sst_15' => 'sst',
                    'gst_18' => 'gst',
                    default => 'none',
                },
                'rate' => $rate,
                'label' => $label,
                'short_label' => $short,
                'is_tax_exempt' => $rate <= 0,
                'hide_tax_on_bill' => ($overrideTaxMode === 'without_tax'),
            ];
        }

        $storedType = $bill->tax_type;
        $storedRate = (float) ($bill->gst_rate ?? 0);
        $storedAmt = (float) ($bill->gst_amount ?? 0);
        $gross = (float) ($bill->gross_amount ?? 0);
        $net = (float) ($bill->net_amount ?? 0);
        $deduction = (float) ($bill->tax_deduction ?? 0);

        if ($storedType === 'without_tax') {
            if ($storedRate > 0.0 || $storedAmt > 0.0) {
                $effectiveRate = $storedRate > 0.0
                    ? $storedRate
                    : ($gross > 0 ? round(($storedAmt / $gross) * 100, 2) : 0.0);
                $isSst = abs($effectiveRate - 15.0) < 0.01;
                $taxScheme = $isSst ? 'sst' : 'gst';
                $taxName = $isSst ? 'SST' : 'GST';
                $fmtRate = rtrim(rtrim(number_format($effectiveRate, 2), '0'), '.');

                return [
                    'mode' => 'without_tax',
                    'tax_scheme' => $taxScheme,
                    'rate' => $effectiveRate,
                    'label' => "Without Tax (Bill Hidden) + {$fmtRate}% {$taxName}",
                    'short_label' => "{$fmtRate}% {$taxName}",
                    'is_tax_exempt' => false,
                    'hide_tax_on_bill' => true,
                ];
            }

            return [
                'mode' => 'without_tax',
                'tax_scheme' => 'none',
                'rate' => 0.0,
                'label' => 'Without Tax (0%)',
                'short_label' => 'No Tax',
                'is_tax_exempt' => true,
                'hide_tax_on_bill' => true,
            ];
        }

        if ($storedRate <= 0.0 && $storedAmt <= 0.0) {
            return [
                'mode' => 'without_tax',
                'tax_scheme' => 'none',
                'rate' => 0.0,
                'label' => 'Without Tax (0%)',
                'short_label' => 'No Tax',
                'is_tax_exempt' => true,
                'hide_tax_on_bill' => true,
            ];
        }

        if ($storedType === null && $storedAmt <= 0.0 && $gross > 0 && abs(($gross - $deduction) - $net) < 0.01) {
            return [
                'mode' => 'without_tax',
                'tax_scheme' => 'none',
                'rate' => 0.0,
                'label' => 'Without Tax (0%)',
                'short_label' => 'No Tax',
                'is_tax_exempt' => true,
                'hide_tax_on_bill' => true,
            ];
        }

        if ($storedType === 'sst_15' || ($storedType !== 'gst_18' && $storedType !== 'custom' && abs($storedRate - 15.0) < 0.01)) {
            return [
                'mode' => 'sst_15',
                'tax_scheme' => 'sst',
                'rate' => 15.0,
                'label' => '15% SST',
                'short_label' => '15% SST',
                'is_tax_exempt' => false,
                'hide_tax_on_bill' => false,
            ];
        }

        if ($storedType === 'gst_18' || ($storedType !== 'custom' && abs($storedRate - 18.0) < 0.01)) {
            return [
                'mode' => 'gst_18',
                'tax_scheme' => 'gst',
                'rate' => 18.0,
                'label' => '18% GST',
                'short_label' => '18% GST',
                'is_tax_exempt' => false,
                'hide_tax_on_bill' => false,
            ];
        }

        $taxName = str_contains(strtolower((string) $storedType), 'sst') ? 'SST' : 'GST';
        return [
            'mode' => abs($storedRate - 15.0) < 0.01 ? 'sst_15' : (abs($storedRate - 18.0) < 0.01 ? 'gst_18' : 'custom'),
            'tax_scheme' => $taxName === 'SST' ? 'sst' : 'gst',
            'rate' => $storedRate,
            'label' => rtrim(rtrim(number_format($storedRate, 2), '0'), '.') . "% {$taxName}",
            'short_label' => rtrim(rtrim(number_format($storedRate, 2), '0'), '.') . "% {$taxName}",
            'is_tax_exempt' => $storedRate <= 0.0,
            'hide_tax_on_bill' => false,
        ];
    }

    /**
     * Resolve exact company design & tax variant (or safe system fallback for new/unmapped companies).
     */
    public function resolveForDocument(
        ?Company $company,
        Bill $bill,
        string $documentType = 'invoice',
        ?string $overrideTaxMode = null,
        ?string $overrideGalleryTemplate = null
    ): array {
        $tax = $this->resolveTaxConfiguration($bill, $overrideTaxMode);
        $galleryOptions = Company::templateOptions();

        // Explicit gallery pattern override (e.g. /bills/{bill}/invoice-design/navy_wave)
        if ($overrideGalleryTemplate && array_key_exists($overrideGalleryTemplate, $galleryOptions)) {
            $resolvedKey = $this->resolveCompanyKey($company);
            $stampMeta = $resolvedKey ? (self::OFFICIAL_STAMPS[$resolvedKey] ?? null) : null;

            return [
                'is_original_company_template' => false,
                'company_key' => $resolvedKey,
                'fallback_template' => $overrideGalleryTemplate,
                'template_name' => $galleryOptions[$overrideGalleryTemplate]['name'],
                'variant_key' => $tax['mode'],
                'variant_label' => $tax['label'],
                'source_file' => null,
                'tax' => $tax,
                'tax_warning' => null,
                'available_documents' => ['invoice'],
                'document_type' => $documentType,
                'stamp' => [
                    'available' => !empty($stampMeta['image']),
                    'image_url' => !empty($stampMeta['image']) ? asset($stampMeta['image']) : null,
                    'width' => $stampMeta['width'] ?? 145,
                    'bottom' => $stampMeta['bottom'] ?? 14,
                    'offset_x' => $stampMeta['offset_x'] ?? 0,
                ],
            ];
        }

        $companyKey = $this->resolveCompanyKey($company);

        // Al-Mehran Gasoline Special Exemption: strictly simple tax-exempt fuel bill only
        if ($companyKey === 'al_mehran_gasoline') {
            $tax = [
                'mode' => 'without_tax',
                'rate' => 0.0,
                'label' => 'Fuel / POL Bill (Tax Exempt)',
                'short_label' => 'Exempt',
                'is_tax_exempt' => true,
            ];
            $documentType = 'invoice';
        }

        // New / unmapped company -> automatic explicit fallback without cloning another company's design
        if (!$companyKey) {
            $fallback = ($company && !empty($company->invoice_template) && array_key_exists($company->invoice_template, $galleryOptions))
                ? $company->invoice_template
                : 'navy_wave';

            return [
                'is_original_company_template' => false,
                'company_key' => null,
                'fallback_template' => $fallback,
                'template_name' => 'System Fallback (' . ($galleryOptions[$fallback]['name'] ?? 'Executive Navy Wave') . ')',
                'variant_key' => $tax['mode'],
                'variant_label' => $tax['label'],
                'source_file' => null,
                'tax' => $tax,
                'tax_warning' => 'No custom supplied template mapped for this company. Displaying explicit system template with company details.',
                'available_documents' => array_column($this->availableDocumentsForBill($bill, $company, $overrideTaxMode), 'key'),
                'document_type' => $documentType,
                'stamp' => [
                    'available' => false,
                    'image_url' => null,
                    'width' => 145,
                    'bottom' => 14,
                    'offset_x' => 0,
                ],
            ];
        }

        $meta = self::ARCHIVE_TEMPLATES[$companyKey];
        $variants = $meta['variants'];
        $warning = null;

        // Normalize documentType aliases cleanly
        $normalizedDoc = match ($documentType) {
            'bill', 'bill_cash_memo', 'invoice' => 'invoice',
            'sindh_sales_tax_invoice' => 'sindh_sales_tax_invoice',
            'sales_tax_invoice' => 'sales_tax_invoice',
            'work_completion', 'work_completion_certificate' => 'work_completion',
            'delivery_challan' => 'delivery_challan',
            'comparative_statement' => 'comparative_statement',
            'quotation' => 'quotation',
            default => 'invoice',
        };

        // Select archive variant while keeping Bill's true document type
        if (in_array($normalizedDoc, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true) && isset($variants['sales_tax_invoice'])) {
            $variantKey = 'sales_tax_invoice';
            $variant = $variants['sales_tax_invoice'];
        } elseif (in_array($normalizedDoc, ['delivery_challan', 'work_completion'], true) && isset($variants['delivery_challan'])) {
            $variantKey = 'delivery_challan';
            $variant = $variants['delivery_challan'];
        } else {
            $requestedMode = $tax['mode'];
            if (isset($variants[$requestedMode])) {
                $variantKey = $requestedMode;
                $variant = $variants[$requestedMode];
            } else {
                $variantKey = $meta['default_variant'];
                $variant = $variants[$variantKey];
            }
        }

        $lh = self::OFFICIAL_LETTERHEADS[$companyKey] ?? null;
        $stampMeta = self::OFFICIAL_STAMPS[$companyKey] ?? null;

        return [
            'is_original_company_template' => true,
            'company_key' => $companyKey,
            'is_simple_bill_only' => !empty($meta['is_simple_bill_only']),
            'fallback_template' => null,
            'template_name' => $meta['name'] . ' — ' . $variant['label'],
            'variant_key' => $variantKey,
            'variant_label' => $variant['label'],
            'source_file' => $variant['source_file'],
            'tax' => $tax,
            'tax_warning' => $warning,
            'available_documents' => array_column($this->availableDocumentsForBill($bill, $company, $overrideTaxMode), 'key'),
            'document_type' => $normalizedDoc,
            'official_letterhead' => [
                'has_header' => !empty($lh['header_image']),
                'has_footer' => !empty($lh['footer_image']),
                'header_image_url' => !empty($lh['header_image']) ? asset($lh['header_image']) : null,
                'footer_image_url' => !empty($lh['footer_image']) ? asset($lh['footer_image']) : null,
                'header_pdf' => $lh['header_pdf'] ?? null,
                'footer_pdf' => $lh['footer_pdf'] ?? null,
            ],
            'stamp' => [
                'available' => !empty($stampMeta['image']),
                'image_url' => !empty($stampMeta['image']) ? asset($stampMeta['image']) : null,
                'width' => $stampMeta['width'] ?? 145,
                'bottom' => $stampMeta['bottom'] ?? 14,
                'offset_x' => $stampMeta['offset_x'] ?? 0,
            ],
        ];
    }

    /**
     * Check whether a company/bill is Al-Mehran Gasoline & Petroleum Service (Simple Fuel Bill only).
     */
    public function isAlMehranGasoline(?Company $company, ?Bill $bill = null): bool
    {
        $target = $company ?: $bill?->company;
        return $this->resolveCompanyKey($target) === 'al_mehran_gasoline';
    }

    /**
     * Return strictly the allowed Document Type cards for the Print Preview Studio
     * based on Tax Category (GST 18% vs SST 15% vs Al-Mehran Gasoline vs Without Tax).
     */
    public function availableDocumentsForBill(Bill $bill, ?Company $company = null, ?string $overrideTaxMode = null): array
    {
        $comp = $company ?: $bill->company;
        $companyKey = $this->resolveCompanyKey($comp);

        // Phase 7: Al-Mehran Gasoline has strictly ONLY a simple fuel Bill (no GST, SST, Challan, WCC, CS).
        if ($companyKey === 'al_mehran_gasoline') {
            return [
                [
                    'key' => 'bill',
                    'label' => 'Fuel / POL Bill',
                    'sub' => 'Simple Bill (No Tax / Exempt)',
                    'icon' => 'bill',
                    'orientation' => 'portrait',
                ],
            ];
        }

        $tax = $this->resolveTaxConfiguration($bill, $overrideTaxMode);

        // Phase 4B: SST 15% Matrix (Bill, Sindh Sales Tax Invoice, Work Completion Certificate, Comparative Statement)
        if ($tax['mode'] === 'sst_15' || (($tax['tax_scheme'] ?? '') === 'sst' && ($tax['rate'] ?? 0) > 0)) {
            return [
                [
                    'key' => 'bill',
                    'label' => 'Invoice Bill',
                    'sub' => !empty($tax['hide_tax_on_bill']) ? 'Bill / Cash Memo (Tax Hidden)' : 'Bill / Cash Memo (15% SST)',
                    'icon' => 'bill',
                    'orientation' => 'portrait',
                ],
                [
                    'key' => 'sindh_sales_tax_invoice',
                    'label' => 'Sindh Sales Tax Invoice',
                    'sub' => 'SRB ' . rtrim(rtrim(number_format((float) $tax['rate'], 2), '0'), '.') . '% SST Invoice',
                    'icon' => 'tax',
                    'orientation' => 'portrait',
                ],
                [
                    'key' => 'work_completion',
                    'label' => 'Work Completion Certificate',
                    'sub' => 'Completion & Service Sign-off',
                    'icon' => 'certificate',
                    'orientation' => 'portrait',
                ],
                [
                    'key' => 'comparative_statement',
                    'label' => 'Comparative Statement',
                    'sub' => '3-Vendor Comparison Sheet',
                    'icon' => 'compare',
                    'orientation' => 'landscape',
                ],
            ];
        }

        // Phase 4A: GST 18% & standard Sales Tax Bills (Bill, Sales Tax Invoice, Delivery Challan, Comparative Statement)
        if ($tax['mode'] === 'gst_18' || (($tax['rate'] ?? 0) > 0 && ($tax['tax_scheme'] ?? '') !== 'sst')) {
            return [
                [
                    'key' => 'bill',
                    'label' => 'Invoice Bill',
                    'sub' => !empty($tax['hide_tax_on_bill']) ? 'Bill / Cash Memo (Tax Hidden)' : 'Bill / Cash Memo',
                    'icon' => 'bill',
                    'orientation' => 'portrait',
                ],
                [
                    'key' => 'sales_tax_invoice',
                    'label' => 'Sales Tax Invoice',
                    'sub' => 'FBR ' . rtrim(rtrim(number_format((float) $tax['rate'], 2), '0'), '.') . '% GST Invoice',
                    'icon' => 'tax',
                    'orientation' => 'portrait',
                ],
                [
                    'key' => 'delivery_challan',
                    'label' => 'Delivery Challan',
                    'sub' => 'Goods Delivery Note',
                    'icon' => 'challan',
                    'orientation' => 'portrait',
                ],
                [
                    'key' => 'comparative_statement',
                    'label' => 'Comparative Statement',
                    'sub' => '3-Vendor Comparison Sheet',
                    'icon' => 'compare',
                    'orientation' => 'landscape',
                ],
            ];
        }

        // Without Tax (0% non-fuel)
        return [
            [
                'key' => 'bill',
                'label' => 'Invoice Bill',
                'sub' => 'Without Tax (0%)',
                'icon' => 'bill',
                'orientation' => 'portrait',
            ],
            [
                'key' => 'delivery_challan',
                'label' => 'Delivery Challan',
                'sub' => 'Goods Delivery Note',
                'icon' => 'challan',
                'orientation' => 'portrait',
            ],
            [
                'key' => 'work_completion',
                'label' => 'Work Completion Certificate',
                'sub' => 'Completion Sign-off',
                'icon' => 'certificate',
                'orientation' => 'portrait',
            ],
            [
                'key' => 'comparative_statement',
                'label' => 'Comparative Statement',
                'sub' => '3-Vendor Comparison Sheet',
                'icon' => 'compare',
                'orientation' => 'landscape',
            ],
        ];
    }

    /**
     * Compute dynamic billing period string from line item dates (fallback: invoice_date).
     */
    public static function billingPeriodLabel(Bill $bill): string
    {
        $dates = $bill->items
            ->pluck('item_date')
            ->filter()
            ->map(fn ($d) => $d instanceof \Carbon\Carbon ? $d : \Carbon\Carbon::parse($d))
            ->sort();

        if ($dates->isEmpty()) {
            $ref = $bill->invoice_date
                ? ($bill->invoice_date instanceof \Carbon\Carbon ? $bill->invoice_date : \Carbon\Carbon::parse($bill->invoice_date))
                : ($bill->created_at ?: now());
            return 'Bill for the Month of ' . $ref->format('F-Y');
        }

        $first = $dates->first();
        $last = $dates->last();
        $firstStr = $first->format('F-Y');
        $lastStr = $last->format('F-Y');

        if ($firstStr === $lastStr) {
            return 'Bill for the Month of ' . $firstStr;
        }

        return 'Bill for the Month of ' . $firstStr . ' to ' . $lastStr;
    }

    /**
     * Normalize multiline item descriptions (Excel newlines, <br> tags, paragraphs, bullet points) for clean storage.
     */
    public static function normalizeItemDescription(?string $raw): string
    {
        $text = (string) ($raw ?? '');
        if ($text === '') {
            return '';
        }

        // Convert HTML paragraph boundaries & <br> variants into plain newlines before storing
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/<\/p>\s*<p[^>]*>/i', "\n\n", $text) ?? $text;
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text) ?? $text;
        $text = preg_replace('/<\/?(?:p|div)[^>]*>/i', "\n", $text) ?? $text;

        return trim($text);
    }

    /**
     * Safely render multiline item descriptions for invoice/bill HTML tables without XSS risk.
     */
    public static function formatItemDescription(?string $raw): string
    {
        $normalized = self::normalizeItemDescription($raw);
        if ($normalized === '') {
            return '';
        }

        return nl2br(e($normalized), false);
    }

    /**
     * Format currency cleanly: integer when exact whole number (unless $alwaysTwoDecimals),
     * otherwise preserve 2 decimal places so decimal quotation markups like 7.5% never truncate.
     */
    public static function fmtAmount(float $amount, bool $alwaysTwoDecimals = false): string
    {
        if ($alwaysTwoDecimals || abs($amount - round($amount)) >= 0.005) {
            return number_format($amount, 2);
        }
        return number_format($amount, 0);
    }

    /**
     * Convert numeric PKR amount into readable English words (supports Paisa when present).
     */
    public static function amountToWords(float $amount, string $prefix = 'Rupees'): string
    {
        $rounded = round($amount, 2);
        $whole = (int) floor($rounded);
        $paisa = (int) round(($rounded - $whole) * 100);
        if ($whole <= 0 && $paisa <= 0) {
            return $prefix . ' Zero Only';
        }
        $words = $prefix . ' ' . self::convertIntToWords($whole);
        if ($paisa > 0) {
            $words .= ' and ' . self::convertIntToWords($paisa) . ' Paisa';
        }
        return $words . ' Only';
    }

    private static function convertIntToWords(int $num): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
            'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        if ($num < 20) {
            return $ones[$num];
        }
        if ($num < 100) {
            return $tens[intdiv($num, 10)] . ($num % 10 ? ' ' . $ones[$num % 10] : '');
        }
        if ($num < 1000) {
            return $ones[intdiv($num, 100)] . ' Hundred' . ($num % 100 ? ' ' . self::convertIntToWords($num % 100) : '');
        }
        if ($num < 1000000) {
            return self::convertIntToWords(intdiv($num, 1000)) . ' Thousand' . ($num % 1000 ? ' ' . self::convertIntToWords($num % 1000) : '');
        }
        if ($num < 1000000000) {
            return self::convertIntToWords(intdiv($num, 1000000)) . ' Million' . ($num % 1000000 ? ' ' . self::convertIntToWords($num % 1000000) : '');
        }

        return number_format($num);
    }
}
