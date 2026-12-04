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
            'documents' => ['invoice'],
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
                    'source_file' => 'Shahen Enterprises (Without Tax).png',
                ],
                'sst_15' => [
                    'label' => 'With Tax 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Shahen Enterprises (With Tax 15% SST).png',
                ],
            ],
            'documents' => ['invoice'],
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
                    'source_file' => 'Bill 18% GST.jpg',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Sales Tax Invoice (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'GST.jpg',
                ],
                'delivery_challan' => [
                    'label' => 'Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'CHALLAN',
                    'source_file' => 'Delivery Challan.jpg',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'delivery_challan'],
        ],
        'asra_traders' => [
            'name' => 'Asra Traders',
            'folder' => 'Asra Traders',
            'default_variant' => 'sst_15',
            'variants' => [
                'sst_15' => [
                    'label' => 'Bill Tax 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Bill Tax 15%.jpg',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Service Sales Tax Invoice (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'SST.jpg',
                ],
                'delivery_challan' => [
                    'label' => 'Work Completion / Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WORK COMPLETION',
                    'source_file' => 'Delivery Challan.jpg',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'delivery_challan'],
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
                    'source_file' => 'Without Tax.jpg',
                ],
                'sst_15' => [
                    'label' => '15% Tax / SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => '15% Tax.jpg',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Sindh Sales Tax Invoice (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'SST.jpg',
                ],
                'delivery_challan' => [
                    'label' => 'Work Completion / Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WORK COMPLETION',
                    'source_file' => 'Delivery Challan.jpg',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'delivery_challan'],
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
                    'source_file' => 'Without Tax.jpg',
                ],
                'sst_15' => [
                    'label' => 'Bill 15% SST',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'Bill 15% SST.jpg',
                ],
                'sales_tax_invoice' => [
                    'label' => 'Sindh Sales Tax Invoice (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'SST.jpg',
                ],
                'delivery_challan' => [
                    'label' => 'Work Completion / Delivery Challan',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'WORK COMPLETION',
                    'source_file' => 'Delivery Challan.jpg',
                ],
            ],
            'documents' => ['invoice', 'sales_tax_invoice', 'delivery_challan'],
        ],
        'rizwan_autoes' => [
            'name' => 'Rizwan Autoes',
            'folder' => 'Rizwan Autoes',
            'default_variant' => 'gst_18',
            'variants' => [
                'gst_18' => [
                    'label' => 'Rizwan Autoes (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'Rizwan Autoes.jpg',
                ],
            ],
            'documents' => ['invoice'],
        ],
        'al_mehran_gasoline' => [
            'name' => 'Al-Mehran Gasoline & Petroleum Service',
            'folder' => 'Al-Mehran Gasoline & Petroleum Service',
            'default_variant' => 'without_tax',
            'variants' => [
                'without_tax' => [
                    'label' => 'Petroleum & Fuel Bill (CNG / Vehicle / Generator)',
                    'tax_rate' => 0.0,
                    'tax_badge' => 'FUEL BILL',
                    'source_file' => 'Vehicle.jpg / CNG.jpg / Generator.jpg / Different.jpg',
                ],
            ],
            'documents' => ['invoice'],
        ],
        'al_mehran_enterprises' => [
            'name' => 'Al-Mehran Enterprises',
            'folder' => 'Al Mehran',
            'default_variant' => 'gst_18',
            'variants' => [
                'gst_18' => [
                    'label' => 'Al-Mehran Enterprises (18% GST)',
                    'tax_rate' => 18.0,
                    'tax_badge' => '18% GST',
                    'source_file' => 'CamScanner 11-21-2026 18.12_06.jpg',
                ],
            ],
            'documents' => ['invoice', 'quotation'],
        ],
        'noble_traders' => [
            'name' => 'Noble Traders',
            'folder' => 'Noble Traders',
            'default_variant' => 'sst_15',
            'variants' => [
                'sst_15' => [
                    'label' => 'Noble Traders (15% SST)',
                    'tax_rate' => 15.0,
                    'tax_badge' => '15% SST',
                    'source_file' => 'CamScanner 11-21-2026 18.12_04.jpg',
                ],
            ],
            'documents' => ['invoice', 'quotation'],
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
     * Determine actual bill tax mode & rate without forcing 18% when bill is 0% (Without Tax).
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
                'rate' => $rate,
                'label' => $label,
                'short_label' => $short,
                'is_tax_exempt' => $rate <= 0,
            ];
        }

        $storedType = $bill->tax_type;
        $storedRate = (float) ($bill->gst_rate ?? 0);
        $storedAmt = (float) ($bill->gst_amount ?? 0);
        $gross = (float) ($bill->gross_amount ?? 0);
        $net = (float) ($bill->net_amount ?? 0);
        $deduction = (float) ($bill->tax_deduction ?? 0);

        if ($storedType === 'without_tax' || $storedRate <= 0.0 || ($storedType === null && $storedAmt <= 0.0 && $gross > 0 && abs(($gross - $deduction) - $net) < 0.01)) {
            return [
                'mode' => 'without_tax',
                'rate' => 0.0,
                'label' => 'Without Tax (0%)',
                'short_label' => 'No Tax',
                'is_tax_exempt' => true,
            ];
        }

        if ($storedType === 'sst_15' || ($storedType !== 'gst_18' && abs($storedRate - 15.0) < 0.01)) {
            return [
                'mode' => 'sst_15',
                'rate' => 15.0,
                'label' => '15% SST',
                'short_label' => '15% SST',
                'is_tax_exempt' => false,
            ];
        }

        if ($storedType === 'gst_18' || abs($storedRate - 18.0) < 0.01) {
            return [
                'mode' => 'gst_18',
                'rate' => 18.0,
                'label' => '18% GST',
                'short_label' => '18% GST',
                'is_tax_exempt' => false,
            ];
        }

        $taxName = $storedType === 'sst' ? 'SST' : 'GST';
        return [
            'mode' => 'custom',
            'rate' => $storedRate,
            'label' => rtrim(rtrim(number_format($storedRate, 2), '0'), '.') . "% {$taxName}",
            'short_label' => rtrim(rtrim(number_format($storedRate, 2), '0'), '.') . "% {$taxName}",
            'is_tax_exempt' => false,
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

        // New / unmapped company -> automatic fallback to existing system default template
        if (!$companyKey) {
            $fallback = ($company && !empty($company->invoice_template) && array_key_exists($company->invoice_template, $galleryOptions))
                ? $company->invoice_template
                : 'navy_wave';

            return [
                'is_original_company_template' => false,
                'company_key' => null,
                'fallback_template' => $fallback,
                'template_name' => 'Default System Template (' . ($galleryOptions[$fallback]['name'] ?? 'Executive Navy Wave') . ')',
                'variant_key' => $tax['mode'],
                'variant_label' => $tax['label'],
                'source_file' => null,
                'tax' => $tax,
                'tax_warning' => null,
                'available_documents' => ['invoice'],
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

        // Special document modes (sales_tax_invoice or delivery_challan) when supported by the company archive
        if ($documentType === 'sales_tax_invoice' && isset($variants['sales_tax_invoice'])) {
            $variantKey = 'sales_tax_invoice';
            $variant = $variants['sales_tax_invoice'];
            if ($tax['rate'] != $variant['tax_rate']) {
                $warning = "Archive Sales Tax Invoice scan for {$meta['name']} uses {$variant['tax_badge']}, while this bill uses {$tax['label']}. Displaying the bill's exact tax calculation ({$tax['label']}).";
            }
        } elseif ($documentType === 'delivery_challan' && isset($variants['delivery_challan'])) {
            $variantKey = 'delivery_challan';
            $variant = $variants['delivery_challan'];
        } else {
            // Tax-mode selection among company's archive variants
            $requestedMode = $tax['mode'];
            if (isset($variants[$requestedMode])) {
                $variantKey = $requestedMode;
                $variant = $variants[$requestedMode];
            } else {
                // Safe fallback within THIS company's own layout without mislabeling tax
                $variantKey = $meta['default_variant'];
                $variant = $variants[$variantKey];
                $availableLabels = collect($variants)
                    ->filter(fn ($v, $k) => in_array($k, ['without_tax', 'sst_15', 'gst_18'], true))
                    ->pluck('tax_badge')
                    ->implode(', ');
                $warning = "No separate '{$tax['label']}' scan exists in the archive for {$meta['name']} (archive contains: {$availableLabels}). Rendering {$meta['name']}'s original layout safely with exact bill tax figures ({$tax['label']}).";
            }
        }

        $lh = self::OFFICIAL_LETTERHEADS[$companyKey] ?? null;
        $stampMeta = self::OFFICIAL_STAMPS[$companyKey] ?? null;

        return [
            'is_original_company_template' => true,
            'company_key' => $companyKey,
            'fallback_template' => null,
            'template_name' => $meta['name'] . ' — ' . $variant['label'],
            'variant_key' => $variantKey,
            'variant_label' => $variant['label'],
            'source_file' => $variant['source_file'],
            'tax' => $tax,
            'tax_warning' => $warning,
            'available_documents' => $meta['documents'],
            'document_type' => $documentType,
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
     * Convert numeric PKR amount into readable English words.
     */
    public static function amountToWords(float $amount): string
    {
        $whole = (int) round($amount);
        if ($whole <= 0) {
            return 'PKR Zero Only';
        }

        return 'PKR ' . self::convertIntToWords($whole) . ' Only';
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
