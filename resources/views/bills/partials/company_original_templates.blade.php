@php
    $companyKey = $resolution['company_key'] ?? null;
    $variantKey = $resolution['variant_key'] ?? 'gst_18';
    $docType = $resolution['document_type'] ?? ($documentType ?? 'invoice');
    $taxInfo = $resolution['tax'] ?? ['mode' => 'gst_18', 'rate' => $gstRate, 'label' => '18% GST', 'short_label' => '18% GST', 'is_tax_exempt' => ($gstRate <= 0), 'hide_tax_on_bill' => false];
    $effectiveTaxRate = (float) ($taxInfo['rate'] ?? $gstRate ?? 0);
    $usePassedTaxAmount = ($effectiveTaxRate > 0)
        && (($markupPercent ?? 0) <= 0.0001)
        && empty($taxInfo['is_tax_exempt'])
        && isset($gstAmount)
        && (float) $gstAmount > 0
        && abs($effectiveTaxRate - (float) ($gstRate ?? 0)) < 0.01;
    $effectiveTaxAmount = $effectiveTaxRate > 0
        ? ($usePassedTaxAmount ? round((float) $gstAmount, 2) : round($grossTotal * ($effectiveTaxRate / 100), 2))
        : 0.0;
    $effectiveGrandTotal = \App\Services\CompanyTemplateResolver::roundPayable($grossTotal + $effectiveTaxAmount);
    $showsTaxBreakdown = in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice', 'comparative_statement'], true);
    $hideTaxOnBill = !empty($taxInfo['hide_tax_on_bill']) || (($taxInfo['mode'] ?? '') === 'without_tax');
    $showTaxRow = ($effectiveTaxRate > 0 && empty($taxInfo['is_tax_exempt'])) && ($showsTaxBreakdown || !$hideTaxOnBill);
    $taxLabelShort = $taxInfo['short_label'] ?? ($effectiveTaxRate . '% Tax');
    $isQuotation = ($docType === 'quotation');
    $docTitle = $isQuotation ? 'QUOTATION' : 'INVOICE';
    $invDateStr = $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : now()->format('d-m-Y');
    $invSlashDate = $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d/m/Y') : now()->format('d/m/Y');
    $amountInWords = \App\Services\CompanyTemplateResolver::amountToWords($effectiveGrandTotal);
    $subjectText = $bill->head_of_account ?: ($bill->milestone_description ?: ($company?->default_subject ?: 'Supply of Procurement / General Store Items'));

    $lh = $resolution['official_letterhead'] ?? [];
    $hasOfficialHeader = !empty($lh['has_header']) && !empty($lh['header_image_url']);
    $hasOfficialFooter = !empty($lh['has_footer']) && !empty($lh['footer_image_url']);
@endphp

@php
    $showLetterheadBand = ($docType !== 'comparative_statement');
@endphp

@php
    $ddRawDocType = $docType ?? ($documentType ?? 'invoice');
    $ddCanonDocType = \App\Models\CompanyDocumentDesign::canonicalDocType($ddRawDocType);
    $ddCompanyId = isset($company) ? ($company->id ?? null) : null;
    $ddSettings = $customDesignSettings ?? (!empty($skipSavedDesign) ? null : \App\Services\DocumentDesignOverrideService::getSettingsForDocument($ddCompanyId, $ddCanonDocType));
    $ddHasOverrides = !empty($ddSettings) && \App\Models\CompanyDocumentDesign::settingsHaveOverrides($ddSettings);
    $ddScopeId = $designScopeId ?? ('doc-scope-' . ($ddCompanyId ?? '0') . '-' . $ddCanonDocType . '-' . substr(md5(uniqid('', true)), 0, 6));
    $ddScopedCss = $ddHasOverrides ? \App\Services\DocumentDesignOverrideService::buildScopedCss('[data-design-scope="' . $ddScopeId . '"]', $ddSettings) : '';
    $ddShouldBindRuntime = $ddHasOverrides || !empty($isDesignEditor);
@endphp
@if($ddHasOverrides && $ddScopedCss !== '')
<style data-doc-design-css="{{ $ddScopeId }}">
{!! $ddScopedCss !!}
</style>
@endif
<div class="orig-doc-wrap"
     @if($ddShouldBindRuntime)
         id="{{ $ddScopeId }}"
         data-design-scope="{{ $ddScopeId }}"
         data-company-id="{{ $ddCompanyId ?? 0 }}"
         data-doc-type="{{ $ddCanonDocType }}"
         @if($ddHasOverrides) data-design-config='@json($ddSettings)' @endif
     @endif>
@if($ddShouldBindRuntime && empty($omitDesignRuntimeScript))
    @include('bills.partials.document_design_runtime')
@endif
<table class="lh-print-frame">

    {{-- =======================================================================
         OFFICIAL HEADER BAND (From Letter Head (Header & Footer).rar PDFs)
         Hidden automatically in Stationery / Body Only mode & Comparative Statement
         ======================================================================= --}}
    @if($showLetterheadBand && $hasOfficialHeader)
        <thead class="lh-official-header">
            <tr>
                <td>
                    <img src="{{ $lh['header_image_url'] }}" alt="{{ $vendorName }} Official Header" class="lh-plate-img">
                </td>
            </tr>
        </thead>
    @elseif($showLetterheadBand && $companyKey === 'al_mehran_enterprises')
        <thead class="lh-official-header">
            <tr>
                <td style="padding: 20px 36px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid #3b0d0c; padding-bottom: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <svg width="52" height="52" viewBox="0 0 64 64">
                                <polygon points="32,4 58,19 58,45 32,60 6,45 6,19" fill="none" stroke="#111827" stroke-width="5"/>
                                <text x="20" y="42" font-family="Arial Black, sans-serif" font-weight="900" font-size="30" fill="#111827">A</text>
                            </svg>
                            <div>
                                <div style="font-size: 24px; font-weight: 900; letter-spacing: 0.5px; color: #111827; line-height: 1;">AL-MEHRAN</div>
                                <div style="font-size: 11px; font-weight: 800; letter-spacing: 2px; color: #3b0d0c;">ENTERPRISES</div>
                            </div>
                        </div>
                        <div style="text-align: right; font-size: 10px; font-weight: 700; line-height: 1.4;">
                            <div>Government Contractor and All Kinds of General Order Supplier</div>
                            <div>Deals In: Event Organizer Catering / Food Services / Panaflex</div>
                            <div>Machinery / Equipment / Furniture</div>
                        </div>
                    </div>
                </td>
            </tr>
        </thead>
    @elseif($showLetterheadBand && $companyKey === 'noble_traders')
        <thead class="lh-official-header">
            <tr>
                <td style="padding: 22px 36px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 1.5px solid #1e3a8a; padding-bottom: 10px;">
                        <div style="display: flex; align-items: baseline; gap: 10px;">
                            <span style="font-size: 30px; font-weight: 900; color: #0f2454; letter-spacing: 1px;">NOBLE</span>
                            <span style="font-size: 26px; font-style: italic; font-family: Georgia, serif; font-weight: 700; color: #111827;">Traders</span>
                        </div>
                        <div style="text-align: right; font-size: 11px; font-weight: 700; color: #111827;">
                            Complete Solution on Demand<br>Business &amp; All Kinds of General Order Suppliers
                        </div>
                    </div>
                </td>
            </tr>
        </thead>
    @endif

    {{-- =======================================================================
         COMPANY-SPECIFIC DYNAMIC BODY (Recreated from Invoice Templets (1).rar)
         ======================================================================= --}}
    <tbody class="lh-body-frame">
        <tr>
            <td>

@if(!empty($blankPreview))
    <div class="lh-blank-spacer" style="min-height: 540px;"></div>
@elseif($docType === 'comparative_statement')
    @include('bills.templates.comparative_statement')
@elseif(empty($companyKey))
    @include('bills.templates.unmapped_fallback')
@elseif($companyKey === 'al_madina')
    @include('bills.templates.al_madina')
@elseif($companyKey === 'shaheen')
    @include('bills.templates.shaheen')

{{-- =======================================================================
     3. COMZON (Bill 18% GST, Without Tax, Sales Tax Invoice, Delivery Challan)
     ======================================================================= --}}
@elseif($companyKey === 'comzon')
    @include('bills.templates.comzon')

{{-- =======================================================================
     4. ASRA TRADERS (Updated Templates -> templates/asra_traders.blade.php)
     ======================================================================= --}}
@elseif($companyKey === 'asra_traders')
    @include('bills.templates.asra_traders')

@elseif($companyKey === 'al_noor')
    @include('bills.templates.al_noor')

@elseif($companyKey === 'hayah')
    @include('bills.templates.hayah')

@elseif($companyKey === 'rizwan_autoes')
    @include('bills.templates.rizwan_autoes')

@elseif($companyKey === 'al_mehran_gasoline')
    @include('bills.templates.al_mehran_gasoline')

{{-- =======================================================================
     9. AL-MEHRAN ENTERPRISES (Complete Invoice Scan Layout)
     ======================================================================= --}}
@elseif($companyKey === 'al_mehran_enterprises')
    @include('bills.templates.al_mehran_enterprises')

{{-- =======================================================================
     10. NOBLE TRADERS (Complete Invoice Scan Layout)
     ======================================================================= --}}
@elseif($companyKey === 'noble_traders')
    @include('bills.templates.noble_traders')
@endif

            </td>
        </tr>
    </tbody>

    {{-- =======================================================================
         OFFICIAL FOOTER BAND (From Letter Head (Header & Footer).rar PDFs)
         Hidden automatically in Stationery / Body Only mode via CSS
         ======================================================================= --}}
    @if($showLetterheadBand && $hasOfficialFooter)
        <tfoot class="lh-official-footer">
            <tr>
                <td>
                    <img src="{{ $lh['footer_image_url'] }}" alt="{{ $vendorName }} Official Footer" class="lh-plate-img">
                </td>
            </tr>
        </tfoot>
    @elseif($showLetterheadBand && $companyKey === 'al_mehran_enterprises')
        <tfoot class="lh-official-footer">
            <tr>
                <td>
                    <div style="background: #3b0d0c; color: #ffffff; text-align: center; padding: 7px 20px; font-size: 10.5px; font-weight: 700;">
                        {{ $vendorAddress ?: '11-C/A, Street # 1, Sehar Commercial Phase VII, D.H.A., Karachi.' }} &nbsp; Tel: {{ $vendorPhone }}
                    </div>
                </td>
            </tr>
        </tfoot>
    @elseif($showLetterheadBand && $companyKey === 'noble_traders')
        <tfoot class="lh-official-footer">
            <tr>
                <td>
                    <div style="position: relative; background: #1e3a8a; color: #ffffff; padding: 12px 32px; border-radius: 0 90px 0 0; width: 78%; font-size: 10px; line-height: 1.5;">
                        <div><strong>Address:</strong> {{ $vendorAddress }}</div>
                        <div><strong>Phone:</strong> {{ $vendorPhone }} &nbsp;|&nbsp; <strong>Email:</strong> {{ $company?->email ?: 'noble.traders2011@gmail.com' }} &nbsp;|&nbsp; <strong>NTN:</strong> {{ $vendorNtn }}</div>
                    </div>
                </td>
            </tr>
        </tfoot>
    @endif

</table>
</div>
