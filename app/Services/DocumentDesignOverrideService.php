<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyDocumentDesign;
use Illuminate\Support\Facades\Schema;

class DocumentDesignOverrideService
{
    /** @var array<string, array|null> */
    protected static array $cache = [];

    /** @var bool|null */
    protected static ?bool $tableExists = null;

    public static function defaultSettings(): array
    {
        return [
            'font_family' => '',
            'base_font_size' => null,
            'line_height' => null,
            'margins' => [
                'top' => null,
                'bottom' => null,
                'side' => null,
            ],
            'table' => [
                'th_bg' => '',
                'border_color' => '',
                'border_width' => null,
                'total_bg' => '',
                'stripe_bg' => '',
                'header_font_size' => null,
                'header_bold' => '',
                'header_align' => '',
                'header_pad_y' => null,
                'body_font_size' => null,
                'body_align' => '',
                'row_pad_y' => null,
                'col_widths' => [],
            ],
            'blocks' => [
                'title' => [
                    'font_size' => null,
                    'bold' => '',
                    'align' => '',
                    'bg' => '',
                ],
                'party' => [
                    'font_size' => null,
                    'bold' => '',
                    'align' => '',
                    'bg' => '',
                ],
                'meta_date' => [
                    'height' => null,
                    'pad_y' => null,
                    'font_size' => null,
                    'bold' => '',
                    'align' => '',
                ],
                'summary' => [
                    'width' => null,
                    'offset_y' => 0,
                    'font_size' => null,
                    'bold' => '',
                    'align' => '',
                ],
                'stamp' => [
                    'offset_y' => 0,
                    'offset_x' => 0,
                    'font_size' => null,
                    'bold' => '',
                    'border_style' => '',
                    'visible' => true,
                ],
                'terms' => [
                    'font_size' => null,
                    'bold' => '',
                    'align' => '',
                    'visible' => true,
                    'custom_text' => '',
                ],
            ],
        ];
    }

    public static function availableDocumentsForCompany(?Company $company, ?CompanyTemplateResolver $resolver = null): array
    {
        $resolver = $resolver ?: app(CompanyTemplateResolver::class);

        if ($company && $resolver->isAlMehranGasoline($company)) {
            return [
                'invoice' => [
                    'key' => 'invoice',
                    'label' => 'POL Bill / Invoice',
                    'short' => 'POL Bill',
                    'tax_mode' => 'without_tax',
                ],
            ];
        }

        return [
            'invoice' => [
                'key' => 'invoice',
                'label' => 'Bill / Cash Memo',
                'short' => 'Bill / Invoice',
                'tax_mode' => 'without_tax',
            ],
            'sales_tax_invoice' => [
                'key' => 'sales_tax_invoice',
                'label' => 'GST Sales Tax Invoice (18%)',
                'short' => 'GST Invoice',
                'tax_mode' => 'gst_18',
            ],
            'sindh_sales_tax_invoice' => [
                'key' => 'sindh_sales_tax_invoice',
                'label' => 'SST Sindh Sales Tax Invoice (15%)',
                'short' => 'SST Invoice',
                'tax_mode' => 'sst_15',
            ],
            'quotation' => [
                'key' => 'quotation',
                'label' => 'Quotation / Estimate',
                'short' => 'Quotation',
                'tax_mode' => 'without_tax',
            ],
            'delivery_challan' => [
                'key' => 'delivery_challan',
                'label' => 'Delivery Challan',
                'short' => 'Delivery Challan',
                'tax_mode' => 'without_tax',
            ],
            'work_completion' => [
                'key' => 'work_completion',
                'label' => 'Work Completion Certificate',
                'short' => 'Work Completion',
                'tax_mode' => 'without_tax',
            ],
            'comparative_statement' => [
                'key' => 'comparative_statement',
                'label' => 'Comparative Statement',
                'short' => 'Comparative',
                'tax_mode' => 'without_tax',
            ],
        ];
    }

    public static function flushCache(?int $companyId = null, ?string $docType = null): void
    {
        if ($companyId === null) {
            self::$cache = [];
            return;
        }
        if ($docType !== null) {
            $canon = CompanyDocumentDesign::canonicalDocType($docType);
            unset(self::$cache["{$companyId}:{$canon}"]);
            return;
        }
        foreach (array_keys(self::$cache) as $k) {
            if (str_starts_with($k, "{$companyId}:")) {
                unset(self::$cache[$k]);
            }
        }
    }

    public static function getSettingsForDocument(?int $companyId, ?string $docType): ?array
    {
        if (!$companyId || $companyId <= 0) {
            return null;
        }

        if (self::$tableExists === null) {
            self::$tableExists = Schema::hasTable('company_document_designs');
        }
        if (!self::$tableExists) {
            return null;
        }

        $canonical = CompanyDocumentDesign::canonicalDocType($docType);
        $cacheKey = "{$companyId}:{$canonical}";

        if (!array_key_exists($cacheKey, self::$cache)) {
            $row = CompanyDocumentDesign::where('company_id', $companyId)
                ->where('document_type', $canonical)
                ->where('is_active', true)
                ->first();

            if ($row && CompanyDocumentDesign::settingsHaveOverrides($row->settings)) {
                self::$cache[$cacheKey] = self::mergeWithDefaults($row->settings);
            } else {
                self::$cache[$cacheKey] = null;
            }
        }

        return self::$cache[$cacheKey];
    }

    /**
     * Get map of which documents have custom saved overrides for a given company.
     *
     * @return array<string, bool>
     */
    public static function savedStatusMapForCompany(?int $companyId): array
    {
        if (!$companyId || $companyId <= 0) {
            return [];
        }
        if (self::$tableExists === null) {
            self::$tableExists = Schema::hasTable('company_document_designs');
        }
        if (!self::$tableExists) {
            return [];
        }

        $map = [];
        $rows = CompanyDocumentDesign::where('company_id', $companyId)
            ->where('is_active', true)
            ->get();

        foreach ($rows as $row) {
            if (CompanyDocumentDesign::settingsHaveOverrides($row->settings)) {
                $map[$row->document_type] = true;
            }
        }

        return $map;
    }

    public static function mergeWithDefaults(?array $raw): array
    {
        $def = self::defaultSettings();
        if (!is_array($raw) || empty($raw)) {
            return $def;
        }

        $merged = $def;
        $merged['font_family'] = self::sanitizeFontFamily($raw['font_family'] ?? '');
        $merged['base_font_size'] = self::clampFloat($raw['base_font_size'] ?? null, 7.0, 26.0);
        $merged['line_height'] = self::clampFloat($raw['line_height'] ?? null, 0.9, 2.5);

        $rawMargins = is_array($raw['margins'] ?? null) ? $raw['margins'] : [];
        $merged['margins'] = [
            'top' => self::clampInt($rawMargins['top'] ?? null, 0, 500),
            'bottom' => self::clampInt($rawMargins['bottom'] ?? null, 0, 400),
            'side' => self::clampInt($rawMargins['side'] ?? null, 0, 140),
        ];

        $rawTable = is_array($raw['table'] ?? null) ? $raw['table'] : [];
        $colWidths = [];
        if (is_array($rawTable['col_widths'] ?? null)) {
            foreach ($rawTable['col_widths'] as $w) {
                $val = self::clampFloat($w, 2.0, 85.0);
                if ($val !== null) {
                    $colWidths[] = round($val, 2);
                }
            }
        }

        $merged['table'] = [
            'th_bg' => self::sanitizeColor($rawTable['th_bg'] ?? ''),
            'border_color' => self::sanitizeColor($rawTable['border_color'] ?? ''),
            'border_width' => self::clampFloat($rawTable['border_width'] ?? null, 0.0, 5.0),
            'total_bg' => self::sanitizeColor($rawTable['total_bg'] ?? ''),
            'stripe_bg' => self::sanitizeColor($rawTable['stripe_bg'] ?? ''),
            'header_font_size' => self::clampFloat($rawTable['header_font_size'] ?? null, 6.5, 24.0),
            'header_bold' => self::sanitizeWeight($rawTable['header_bold'] ?? ''),
            'header_align' => self::sanitizeAlign($rawTable['header_align'] ?? ''),
            'header_pad_y' => self::clampInt($rawTable['header_pad_y'] ?? null, 0, 32),
            'body_font_size' => self::clampFloat($rawTable['body_font_size'] ?? null, 6.5, 24.0),
            'body_align' => self::sanitizeAlign($rawTable['body_align'] ?? ''),
            'row_pad_y' => self::clampInt($rawTable['row_pad_y'] ?? null, 0, 42),
            'col_widths' => $colWidths,
        ];

        $rawBlocks = is_array($raw['blocks'] ?? null) ? $raw['blocks'] : [];

        foreach (['title', 'party'] as $bk) {
            $rb = is_array($rawBlocks[$bk] ?? null) ? $rawBlocks[$bk] : [];
            $merged['blocks'][$bk] = [
                'font_size' => self::clampFloat($rb['font_size'] ?? null, 7.0, 36.0),
                'bold' => self::sanitizeWeight($rb['bold'] ?? ''),
                'align' => self::sanitizeAlign($rb['align'] ?? ''),
                'bg' => self::sanitizeColor($rb['bg'] ?? ''),
            ];
        }

        $rm = is_array($rawBlocks['meta_date'] ?? null) ? $rawBlocks['meta_date'] : [];
        $merged['blocks']['meta_date'] = [
            'height' => self::clampInt($rm['height'] ?? null, 18, 220),
            'pad_y' => self::clampInt($rm['pad_y'] ?? null, 0, 40),
            'font_size' => self::clampFloat($rm['font_size'] ?? null, 7.0, 24.0),
            'bold' => self::sanitizeWeight($rm['bold'] ?? ''),
            'align' => self::sanitizeAlign($rm['align'] ?? ''),
        ];

        $rs = is_array($rawBlocks['summary'] ?? null) ? $rawBlocks['summary'] : [];
        $merged['blocks']['summary'] = [
            'width' => self::clampInt($rs['width'] ?? null, 25, 100),
            'offset_y' => self::clampInt($rs['offset_y'] ?? 0, -180, 240) ?? 0,
            'font_size' => self::clampFloat($rs['font_size'] ?? null, 7.0, 26.0),
            'bold' => self::sanitizeWeight($rs['bold'] ?? ''),
            'align' => self::sanitizeAlign($rs['align'] ?? ''),
        ];

        $rst = is_array($rawBlocks['stamp'] ?? null) ? $rawBlocks['stamp'] : [];
        $bStyle = strtolower(trim((string) ($rst['border_style'] ?? '')));
        $merged['blocks']['stamp'] = [
            'offset_y' => self::clampInt($rst['offset_y'] ?? 0, -180, 240) ?? 0,
            'offset_x' => self::clampInt($rst['offset_x'] ?? 0, -240, 240) ?? 0,
            'font_size' => self::clampFloat($rst['font_size'] ?? null, 7.0, 22.0),
            'bold' => self::sanitizeWeight($rst['bold'] ?? ''),
            'border_style' => in_array($bStyle, ['solid', 'dashed', 'bold_solid', 'none'], true) ? $bStyle : '',
            'visible' => array_key_exists('visible', $rst) ? (bool) $rst['visible'] : true,
        ];

        $rt = is_array($rawBlocks['terms'] ?? null) ? $rawBlocks['terms'] : [];
        $customText = trim((string) ($rt['custom_text'] ?? ''));
        if (mb_strlen($customText) > 5000) {
            $customText = mb_substr($customText, 0, 5000);
        }
        $merged['blocks']['terms'] = [
            'font_size' => self::clampFloat($rt['font_size'] ?? null, 7.0, 20.0),
            'bold' => self::sanitizeWeight($rt['bold'] ?? ''),
            'align' => self::sanitizeAlign($rt['align'] ?? ''),
            'visible' => array_key_exists('visible', $rt) ? (bool) $rt['visible'] : true,
            'custom_text' => $customText,
        ];

        return $merged;
    }

    /**
     * Build scoped CSS rules for an active override configuration.
     * Emits empty string when settings hold zero overrides.
     */
    public static function buildScopedCss(string $scopeSelector, ?array $settings): string
    {
        if (!$settings || !CompanyDocumentDesign::settingsHaveOverrides($settings)) {
            return '';
        }

        $s = self::mergeWithDefaults($settings);
        $css = [];

        // 1. Font Family, Base Size & Line Height
        if ($s['font_family'] !== '') {
            $ff = $s['font_family'];
            $css[] = "{$scopeSelector}, {$scopeSelector} [class*=\"tpl-\"], {$scopeSelector} .cs-paper, {$scopeSelector} table, {$scopeSelector} td, {$scopeSelector} th, {$scopeSelector} div, {$scopeSelector} span { font-family: {$ff} !important; }";
        }
        if ($s['base_font_size'] !== null) {
            $sz = $s['base_font_size'];
            $css[] = "{$scopeSelector} [class*=\"tpl-\"], {$scopeSelector} .cs-paper { font-size: {$sz}px !important; }";
        }
        if ($s['line_height'] !== null) {
            $lh = $s['line_height'];
            $css[] = "{$scopeSelector} [class*=\"tpl-\"], {$scopeSelector} .cs-paper, {$scopeSelector} .orig-items-table td { line-height: {$lh} !important; }";
        }

        // 2. Document Body Padding / Margins Override
        $m = $s['margins'];
        $bodySel = "{$scopeSelector} .lh-body-frame > tr > td > div:first-child, {$scopeSelector} .lh-print-body-cell > div:first-child, {$scopeSelector} > .cs-paper";
        $mRules = [];
        if ($m['top'] !== null) {
            $mRules[] = "padding-top: {$m['top']}px !important;";
        }
        if ($m['bottom'] !== null) {
            $mRules[] = "padding-bottom: {$m['bottom']}px !important;";
        }
        if ($m['side'] !== null) {
            $mRules[] = "padding-left: {$m['side']}px !important; padding-right: {$m['side']}px !important;";
        }
        if (!empty($mRules)) {
            $css[] = $bodySel . ' { ' . implode(' ', $mRules) . ' }';
        }

        // 3. Table Styling (Expand table selectors individually so descendant suffix never leaks onto table element!)
        $t = $s['table'];
        $tblBases = ["{$scopeSelector} table.orig-items-table", "{$scopeSelector} table.cs-table"];
        $tblScope = function (string $suffix = '') use ($tblBases): string {
            return implode(', ', array_map(fn (string $b) => $b . $suffix, $tblBases));
        };

        if ($t['th_bg'] !== '') {
            $bg = $t['th_bg'];
            $textClr = self::isDarkHex($bg) ? '#FFFFFF' : '#111827';
            $css[] = $tblScope(' thead th') . ", {$scopeSelector} table.orig-items-table tr[class*=\"-h1\"] th, {$scopeSelector} table.orig-items-table tr[class*=\"-h2\"] th { background: {$bg} !important; background-color: {$bg} !important; color: {$textClr} !important; }";
        }

        $bRules = [];
        if ($t['border_color'] !== '') {
            $bRules[] = 'border-color: ' . $t['border_color'] . ' !important;';
        }
        if ($t['border_width'] !== null) {
            $bRules[] = 'border-width: ' . $t['border_width'] . 'px !important;';
            if ((float) $t['border_width'] === 0.0) {
                $bRules[] = 'border-style: none !important;';
            }
        }
        if (!empty($bRules)) {
            $joined = implode(' ', $bRules);
            $css[] = $tblScope('') . ', ' . $tblScope(' th') . ', ' . $tblScope(' td:not(.as-sum-spacer)') . " { {$joined} }";
        }

        if ($t['stripe_bg'] !== '') {
            $css[] = $tblScope(' tbody tr:nth-child(even)') . ', ' . $tblScope(' tbody tr:nth-child(even) td:not(.as-sum-spacer)') . " { background-color: {$t['stripe_bg']} !important; }";
        }

        if ($t['total_bg'] !== '') {
            $tBg = $t['total_bg'];
            $tTxt = self::isDarkHex($tBg) ? '#FFFFFF' : '#111827';
            $totSel = "{$scopeSelector} .am-summary-cell--grand, {$scopeSelector} .am-summary-cell--black, {$scopeSelector} .nb-total-bar, {$scopeSelector} .as-sum-row.is-total td:not(.as-sum-spacer), {$scopeSelector} .sh-due-bar, {$scopeSelector} tr.gs-total-row td, {$scopeSelector} tr.an-grand-row--shaded td, {$scopeSelector} tr.an-grand-row td, {$scopeSelector} tr.ra-total-row td, {$scopeSelector} tr.an-sti-total-row td:last-child, {$scopeSelector} table.hy-sum-box tr:last-child td";
            $css[] = "{$totSel} { background: {$tBg} !important; background-color: {$tBg} !important; color: {$tTxt} !important; }";
        }

        $thRules = [];
        if ($t['header_font_size'] !== null) {
            $thRules[] = "font-size: {$t['header_font_size']}px !important;";
        }
        if ($t['header_bold'] !== '') {
            $thRules[] = "font-weight: {$t['header_bold']} !important;";
        }
        if ($t['header_align'] !== '') {
            $thRules[] = "text-align: {$t['header_align']} !important;";
        }
        if ($t['header_pad_y'] !== null) {
            $thRules[] = "padding-top: {$t['header_pad_y']}px !important; padding-bottom: {$t['header_pad_y']}px !important;";
        }
        if (!empty($thRules)) {
            $css[] = $tblScope(' thead th') . ' { ' . implode(' ', $thRules) . ' }';
        }

        $tdRules = [];
        if ($t['body_font_size'] !== null) {
            $tdRules[] = "font-size: {$t['body_font_size']}px !important;";
        }
        if ($t['body_align'] !== '') {
            $tdRules[] = "text-align: {$t['body_align']} !important;";
        }
        if ($t['row_pad_y'] !== null) {
            $tdRules[] = "padding-top: {$t['row_pad_y']}px !important; padding-bottom: {$t['row_pad_y']}px !important;";
        }
        if (!empty($tdRules)) {
            $css[] = $tblScope(' tbody tr.orig-item-row td') . ', ' . $tblScope(' tbody tr:not(.as-sum-row) td') . ' { ' . implode(' ', $tdRules) . ' }';
        }

        if (!empty($t['col_widths'])) {
            $css[] = $tblScope('') . ' { table-layout: fixed !important; width: 100% !important; }';
            foreach ($t['col_widths'] as $idx => $pct) {
                $colIdx = $idx + 1;
                if ((float) $pct > 0) {
                    $css[] = $tblScope(" colgroup col:nth-child({$colIdx})") . ', ' . $tblScope(" thead th:nth-child({$colIdx})") . ', ' . $tblScope(" tbody tr.orig-item-row td:nth-child({$colIdx})") . " { width: {$pct}% !important; min-width: {$pct}% !important; max-width: {$pct}% !important; }";
                }
            }
        }

        // 4. Semantic Block Overrides
        $blocks = $s['blocks'];

        // Title Block
        $titleSel = implode(', ', [
            "{$scopeSelector} .am-pill-box",
            "{$scopeSelector} .am-sti-pill-inner",
            "{$scopeSelector} .ame-title-bill",
            "{$scopeSelector} .ame-title-doc",
            "{$scopeSelector} .ame-sti-heading",
            "{$scopeSelector} .gs-heading",
            "{$scopeSelector} .an-top-heading",
            "{$scopeSelector} .as-heading",
            "{$scopeSelector} .cz-badge",
            "{$scopeSelector} .hy-main-title",
            "{$scopeSelector} .nb-title-bold",
            "{$scopeSelector} .nb-title-light",
            "{$scopeSelector} .ra-sale-bar",
            "{$scopeSelector} .cs-main-title",
            "{$scopeSelector} [data-doc-block=\"title\"]",
        ]);
        $css = array_merge($css, self::blockTypographyCss($titleSel, $blocks['title'], true));

        // Party Block
        $partySel = implode(', ', [
            "{$scopeSelector} .am-top-left",
            "{$scopeSelector} .am-top-left *",
            "{$scopeSelector} .am-sti-card",
            "{$scopeSelector} .ame-sti-party-col",
            "{$scopeSelector} .an-meta-left",
            "{$scopeSelector} .an-sti-party-box",
            "{$scopeSelector} .as-card",
            "{$scopeSelector} .cz-desc-box",
            "{$scopeSelector} .cz-sti-party",
            "{$scopeSelector} .hy-sti-party-box",
            "{$scopeSelector} .sh-party-band",
            "{$scopeSelector} .sh-party-band *",
            "{$scopeSelector} .nb-top-left",
            "{$scopeSelector} .nb-top-left *",
            "{$scopeSelector} .nb-sti-party:not(.erp-terms-block)",
            "{$scopeSelector} .ra-party-card",
            "{$scopeSelector} [data-doc-block=\"party\"]",
            "{$scopeSelector} [data-doc-block=\"party\"] *",
        ]);
        $css = array_merge($css, self::blockTypographyCss($partySel, $blocks['party'], true));

        // Meta / Date Box
        $meta = $blocks['meta_date'];
        $metaBoxSel = implode(', ', [
            "{$scopeSelector} .am-top-right",
            "{$scopeSelector} .am-dated-line",
            "{$scopeSelector} .ame-meta-box",
            "{$scopeSelector} .ame-sti-meta-bar",
            "{$scopeSelector} .gs-period-pill",
            "{$scopeSelector} .gs-meta-bar",
            "{$scopeSelector} .an-meta-right",
            "{$scopeSelector} .an-sti-meta-tbl",
            "{$scopeSelector} .as-date-pill",
            "{$scopeSelector} .as-date-blank",
            "{$scopeSelector} table.cz-kv-clean",
            "{$scopeSelector} .hy-dbl-outer",
            "{$scopeSelector} .nb-meta-card",
            "{$scopeSelector} .ra-float-card",
            "{$scopeSelector} [data-doc-block=\"meta_date\"]",
        ]);
        $mBoxRules = [];
        if ($meta['height'] !== null) {
            $mBoxRules[] = "min-height: {$meta['height']}px !important;";
        }
        if ($meta['pad_y'] !== null) {
            $mBoxRules[] = "padding-top: {$meta['pad_y']}px !important; padding-bottom: {$meta['pad_y']}px !important;";
        }
        if ($meta['font_size'] !== null) {
            $mBoxRules[] = "font-size: {$meta['font_size']}px !important;";
        }
        if ($meta['bold'] !== '') {
            $mBoxRules[] = "font-weight: {$meta['bold']} !important;";
        }
        if ($meta['align'] !== '') {
            $mBoxRules[] = "text-align: {$meta['align']} !important;";
        }
        if (!empty($mBoxRules)) {
            $joined = implode(' ', $mBoxRules);
            $css[] = "{$metaBoxSel} { {$joined} }";
            if ($meta['height'] !== null) {
                $css[] = "{$scopeSelector} .am-dated-line, {$scopeSelector} .as-date-blank, {$scopeSelector} .ame-sti-blank-line { min-height: {$meta['height']}px !important; height: {$meta['height']}px !important; display: inline-flex !important; align-items: flex-end !important; }";
                $css[] = "{$scopeSelector} .nb-meta-card td, {$scopeSelector} table.ra-meta-kv td, {$scopeSelector} table.an-meta-tbl td, {$scopeSelector} table.ame-meta-box td { height: {$meta['height']}px !important; vertical-align: middle !important; }";
            }
            if ($meta['font_size'] !== null) {
                $css[] = "{$scopeSelector} .nb-meta-card td, {$scopeSelector} table.ra-meta-kv td, {$scopeSelector} table.an-meta-tbl td, {$scopeSelector} table.ame-meta-box td, {$scopeSelector} [data-doc-block=\"meta_date\"] * { font-size: {$meta['font_size']}px !important; }";
            }
        }

        // Summary / Totals Block
        $sum = $blocks['summary'];
        $sumWrapSel = implode(', ', [
            "{$scopeSelector} .am-summary-bar",
            "{$scopeSelector} .ame-totals-right",
            "{$scopeSelector} .an-totals-wrap",
            "{$scopeSelector} .cz-sum-box",
            "{$scopeSelector} .hy-sum-right",
            "{$scopeSelector} .nb-sum-wrap",
            "{$scopeSelector} .sh-sum-right",
            "{$scopeSelector} [data-doc-block=\"summary\"]",
        ]);
        $sumTextSel = implode(', ', [
            $sumWrapSel,
            "{$scopeSelector} .am-summary-label",
            "{$scopeSelector} .am-summary-val",
            "{$scopeSelector} table.ame-tot-tbl td",
            "{$scopeSelector} table.an-totals-table td",
            "{$scopeSelector} .as-sum-row td",
            "{$scopeSelector} .cz-sum-inner td",
            "{$scopeSelector} table.hy-sum-box td",
            "{$scopeSelector} .nb-sum-box td",
            "{$scopeSelector} .nb-total-bar span",
            "{$scopeSelector} table.sh-sum-kv td",
            "{$scopeSelector} .sh-due-bar span",
        ]);
        if ($sum['width'] !== null) {
            $css[] = "{$scopeSelector} .ame-totals-right, {$scopeSelector} .an-totals-wrap, {$scopeSelector} .cz-sum-box, {$scopeSelector} .hy-sum-right, {$scopeSelector} .nb-sum-wrap, {$scopeSelector} .sh-sum-right, {$scopeSelector} .am-summary-bar { width: {$sum['width']}% !important; max-width: 100% !important; margin-left: auto !important; }";
            $css[] = "{$scopeSelector} table.ame-tot-tbl, {$scopeSelector} table.an-totals-table, {$scopeSelector} .cz-sum-inner, {$scopeSelector} table.hy-sum-box, {$scopeSelector} .nb-sum-box, {$scopeSelector} .sh-sum-box { width: 100% !important; }";
        }
        $sumOffsetY = (int) ($sum['offset_y'] ?? 0);
        if ($sumOffsetY !== 0) {
            $css[] = "{$scopeSelector} .am-summary-bar, {$scopeSelector} .ame-totals-right, {$scopeSelector} .an-totals-wrap, {$scopeSelector} .cz-sum-box, {$scopeSelector} .hy-sum-right, {$scopeSelector} .nb-sum-wrap, {$scopeSelector} .sh-sum-right, {$scopeSelector} .as-sum-row, {$scopeSelector} [data-doc-block=\"summary\"] { transform: translateY({$sumOffsetY}px) !important; }";
        }
        $sumTextRules = [];
        if ($sum['font_size'] !== null) {
            $sumTextRules[] = "font-size: {$sum['font_size']}px !important;";
        }
        if ($sum['bold'] !== '') {
            $sumTextRules[] = "font-weight: {$sum['bold']} !important;";
        }
        if ($sum['align'] !== '') {
            $sumTextRules[] = "text-align: {$sum['align']} !important;";
        }
        if (!empty($sumTextRules)) {
            $css[] = "{$sumTextSel} { " . implode(' ', $sumTextRules) . " }";
        }

        // Stamp & Signature Block
        $stp = $blocks['stamp'];
        $stpSel = implode(', ', [
            "{$scopeSelector} .orig-sig-block",
            "{$scopeSelector} .lh-sig-spaced",
            "{$scopeSelector} .lh-sig-spaced-tall",
            "{$scopeSelector} .sh-sign-right-wrap",
            "{$scopeSelector} .ra-sign-right",
            "{$scopeSelector} .as-auth-sign",
            "{$scopeSelector} .cz-left-sign",
            "{$scopeSelector} [data-doc-block=\"stamp\"]",
        ]);
        $stpRules = [];
        if (($stp['visible'] ?? true) === false) {
            $stpRules[] = 'display: none !important;';
        } else {
            if ((int) $stp['offset_y'] !== 0 || (int) $stp['offset_x'] !== 0) {
                $ox = (int) $stp['offset_x'];
                $oy = (int) $stp['offset_y'];
                $stpRules[] = "transform: translate({$ox}px, {$oy}px) !important;";
            }
            if ($stp['border_style'] === 'dashed') {
                $stpRules[] = 'border: 1.5px dashed #111827 !important; border-radius: 6px !important; padding: 10px 14px !important;';
            } elseif ($stp['border_style'] === 'solid') {
                $stpRules[] = 'border: 1.5px solid #111827 !important; border-radius: 6px !important; padding: 10px 14px !important;';
            } elseif ($stp['border_style'] === 'bold_solid') {
                $stpRules[] = 'border: 2px solid #000000 !important; border-radius: 6px !important; padding: 10px 14px !important;';
            } elseif ($stp['border_style'] === 'none') {
                $stpRules[] = 'border: none !important;';
            }
        }
        if (!empty($stpRules)) {
            $css[] = "{$stpSel} { " . implode(' ', $stpRules) . " }";
        }
        if ($stp['font_size'] !== null || $stp['bold'] !== '') {
            $stTxtRules = [];
            if ($stp['font_size'] !== null) {
                $stTxtRules[] = "font-size: {$stp['font_size']}px !important;";
            }
            if ($stp['bold'] !== '') {
                $stTxtRules[] = "font-weight: {$stp['bold']} !important;";
            }
            $joined = implode(' ', $stTxtRules);
            $css[] = "{$stpSel}, {$scopeSelector} .orig-sig-block *, {$scopeSelector} .nb-stamp-card *, {$scopeSelector} .am-sign-footer *, {$scopeSelector} .sh-sign-right-box *, {$scopeSelector} .ra-sign-right *, {$scopeSelector} .as-auth-sign * { {$joined} }";
        }

        // Terms & Conditions Block
        $terms = $blocks['terms'];
        $termsSel = "{$scopeSelector} [data-doc-block=\"terms\"], {$scopeSelector} .erp-terms-block";
        $trRules = [];
        if (($terms['visible'] ?? true) === false) {
            $trRules[] = 'display: none !important;';
        }
        if ($terms['font_size'] !== null) {
            $trRules[] = "font-size: {$terms['font_size']}px !important;";
        }
        if ($terms['bold'] !== '') {
            $trRules[] = "font-weight: {$terms['bold']} !important;";
        }
        if ($terms['align'] !== '') {
            $trRules[] = "text-align: {$terms['align']} !important;";
        }
        if (!empty($trRules)) {
            $joined = implode(' ', $trRules);
            $css[] = "{$termsSel}, {$scopeSelector} [data-doc-block=\"terms\"] * { {$joined} }";
        }

        return implode("\n", $css);
    }

    protected static function blockTypographyCss(string $selector, array $b, bool $allowBg = false): array
    {
        $rules = [];
        if (($b['font_size'] ?? null) !== null) {
            $rules[] = "font-size: {$b['font_size']}px !important;";
        }
        if (!empty($b['bold'])) {
            $rules[] = "font-weight: {$b['bold']} !important;";
        }
        if (!empty($b['align'])) {
            $rules[] = "text-align: {$b['align']} !important;";
        }
        if ($allowBg && !empty($b['bg'])) {
            $txtClr = self::isDarkHex($b['bg']) ? '#FFFFFF' : '#111827';
            $rules[] = "background: {$b['bg']} !important; background-color: {$b['bg']} !important; color: {$txtClr} !important;";
        }
        if (empty($rules)) {
            return [];
        }
        return ["{$selector} { " . implode(' ', $rules) . " }"];
    }

    protected static function sanitizeFontFamily(?string $val): string
    {
        $val = trim((string) $val);
        if ($val === '' || strlen($val) > 220) {
            return '';
        }
        // Strip braces, semicolons, quotes traversal hazards
        return preg_replace('/[{};<>]/', '', $val) ?: '';
    }

    protected static function sanitizeColor(?string $val): string
    {
        $val = trim((string) $val);
        if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $val)) {
            return strtoupper($val);
        }
        return '';
    }

    protected static function sanitizeAlign(?string $val): string
    {
        $val = strtolower(trim((string) $val));
        return in_array($val, ['left', 'center', 'right', 'justify'], true) ? $val : '';
    }

    protected static function sanitizeWeight($val): string
    {
        $val = trim((string) $val);
        return in_array($val, ['300', '400', '500', '600', '700', '800', '900'], true) ? $val : '';
    }

    protected static function clampInt($val, int $min, int $max): ?int
    {
        if ($val === null || $val === '') {
            return null;
        }
        if (!is_numeric($val)) {
            return null;
        }
        return max($min, min($max, (int) round((float) $val)));
    }

    protected static function clampFloat($val, float $min, float $max): ?float
    {
        if ($val === null || $val === '') {
            return null;
        }
        if (!is_numeric($val)) {
            return null;
        }
        return round(max($min, min($max, (float) $val)), 2);
    }

    public static function isDarkHex(string $hex): bool
    {
        $h = ltrim($hex, '#');
        if (strlen($h) === 3) {
            $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        if (strlen($h) < 6) {
            return false;
        }
        $r = hexdec(substr($h, 0, 2));
        $g = hexdec(substr($h, 2, 2));
        $b = hexdec(substr($h, 4, 2));
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255.0;
        return $luminance < 0.52;
    }
}
