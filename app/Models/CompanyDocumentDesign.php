<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyDocumentDesign extends Model
{
    protected $fillable = [
        'company_id',
        'document_type',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    /**
     * Normalize requested/internal document types to canonical storage keys.
     */
    public static function canonicalDocType(?string $docType): string
    {
        $type = strtolower(trim((string) $docType));
        return match ($type) {
            'bill', 'cash_memo', 'invoice', '' => 'invoice',
            'gst', 'gst_invoice', 'sales_tax', 'sales_tax_invoice' => 'sales_tax_invoice',
            'sst', 'sst_invoice', 'sindh_sales_tax', 'sindh_sales_tax_invoice' => 'sindh_sales_tax_invoice',
            'quote', 'quotation' => 'quotation',
            'dc', 'challan', 'delivery_challan' => 'delivery_challan',
            'wcc', 'wc', 'work_completion', 'work_completion_certificate' => 'work_completion',
            'cs', 'comparative', 'comparative_statement' => 'comparative_statement',
            default => $type,
        };
    }

    /**
     * Determine whether stored settings hold at least one actual customization.
     */
    public static function settingsHaveOverrides(?array $settings): bool
    {
        if (empty($settings)) {
            return false;
        }

        if (!empty($settings['font_family']) || !empty($settings['base_font_size']) || !empty($settings['line_height'])) {
            return true;
        }

        $margins = $settings['margins'] ?? [];
        if (($margins['top'] ?? null) !== null || ($margins['bottom'] ?? null) !== null || ($margins['side'] ?? null) !== null) {
            return true;
        }

        $table = $settings['table'] ?? [];
        foreach (['th_bg', 'border_color', 'total_bg', 'stripe_bg', 'header_bold', 'header_align', 'body_align'] as $k) {
            if (!empty($table[$k])) {
                return true;
            }
        }
        foreach (['border_width', 'header_font_size', 'header_pad_y', 'body_font_size', 'row_pad_y'] as $k) {
            if (($table[$k] ?? null) !== null && $table[$k] !== '') {
                return true;
            }
        }
        if (!empty($table['col_widths']) && is_array($table['col_widths'])) {
            foreach ($table['col_widths'] as $w) {
                if ((float) $w > 0) {
                    return true;
                }
            }
        }

        $blocks = $settings['blocks'] ?? [];
        foreach ($blocks as $blockName => $b) {
            if (!is_array($b)) {
                continue;
            }
            if ($blockName === 'summary') {
                if (((int) ($b['offset_y'] ?? 0)) !== 0) {
                    return true;
                }
            }
            if ($blockName === 'stamp') {
                if (((int) ($b['offset_y'] ?? 0)) !== 0 || ((int) ($b['offset_x'] ?? 0)) !== 0 || !empty($b['border_style']) || ($b['visible'] ?? true) === false) {
                    return true;
                }
            }
            if ($blockName === 'terms') {
                if (($b['visible'] ?? true) === false || trim((string) ($b['custom_text'] ?? '')) !== '') {
                    return true;
                }
            }
            foreach (['font_size', 'bold', 'align', 'bg', 'height', 'pad_y', 'width'] as $bk) {
                if (isset($b[$bk]) && $b[$bk] !== '' && $b[$bk] !== null) {
                    return true;
                }
            }
        }

        return false;
    }
}
