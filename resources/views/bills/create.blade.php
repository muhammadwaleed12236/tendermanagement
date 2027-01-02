<x-app-layout>
    @php
        $editingBill = (isset($bill) && $bill->exists) ? $bill : null;
        $isEdit = (bool) $editingBill;

        $selectedCompanyId = old('company_id', $editingBill?->company_id ?? ($defaultCompany?->id ?? ''));
        $selectedCompany = $companies->firstWhere('id', $selectedCompanyId) ?? $defaultCompany;
        $defaultCoVendorType = ($selectedCompany?->vendor_type === 'AG Sindh' || (empty($selectedCompany?->vendor_no) && !empty($selectedCompany?->vendor_ag_sindh))) ? 'AG Sindh' : 'AGPR';
        $initialVendorType = old('vendor_type', $editingBill?->vendor_type ?: $defaultCoVendorType);
        $defaultCoVendorNo = $initialVendorType === 'AG Sindh'
            ? ($selectedCompany?->vendor_ag_sindh ?: ($selectedCompany?->vendor_no ?? ''))
            : ($selectedCompany?->vendor_no ?: ($selectedCompany?->vendor_ag_sindh ?? ''));
        $initialVendorNo = old('vendor_number', $editingBill ? ($editingBill->vendor_number ?: $editingBill->agpr_vendor_no ?: $defaultCoVendorNo) : $defaultCoVendorNo);
        $initialNtn = old('ntn_number', $editingBill ? ($editingBill->ntn_number ?? '') : ($selectedCompany?->ntn ?? ''));
        $initialStrn = old('strn_number', $editingBill ? ($editingBill->strn_number ?? '') : ($selectedCompany?->gst ?? ''));
        $initialSst = old('sst_number', $editingBill ? ($editingBill->sst_number ?? '') : ($selectedCompany?->sst ?? ''));

        $rawInitStatus = old('status', $editingBill?->status ?? 'approved');
        $initialBillStatus = in_array($rawInitStatus, ['pending', 'draft'], true)
            ? 'pending'
            : (in_array($rawInitStatus, ['paid', 'printed'], true) ? $rawInitStatus : 'approved');

        $initialTaxType = old('tax_type', $editingBill?->tax_type ?? 'gst_18');
        $initialGstRate = old('gst_rate', $editingBill ? rtrim(rtrim(number_format((float) $editingBill->gst_rate, 2, '.', ''), '0'), '.') : '18');
        if ($initialGstRate === '') {
            $initialGstRate = '0';
        }
        $initialGstAmount = old('gst_amount', $editingBill ? (string) round((float) $editingBill->gst_amount, 0, PHP_ROUND_HALF_UP) : '0');
        $initialTaxDeduction = old('tax_deduction', $editingBill ? (string) round((float) $editingBill->tax_deduction, 0, PHP_ROUND_HALF_UP) : '0');
        $initialDeductionRate = ($editingBill && (float) $editingBill->gross_amount > 0 && (float) $editingBill->tax_deduction > 0)
            ? round(((float) $editingBill->tax_deduction / (float) $editingBill->gross_amount) * 100, 2)
            : 0;

        $initialInvoiceDate = old(
            'invoice_date',
            $editingBill?->invoice_date
                ? ($editingBill->invoice_date instanceof \Carbon\Carbon ? $editingBill->invoice_date->format('Y-m-d') : date('Y-m-d', strtotime((string) $editingBill->invoice_date)))
                : date('Y-m-d')
        );
        $initMonth = (int) date('n', strtotime($initialInvoiceDate));
        $autoQuarter = match (true) {
            $initMonth >= 7 && $initMonth <= 9 => '1st Qtr',
            $initMonth >= 10 && $initMonth <= 12 => '2nd Qtr',
            $initMonth >= 1 && $initMonth <= 3 => '3rd Qtr',
            default => '4th Qtr',
        };
        $initialQuarter = old('quarter', $editingBill?->quarter ?: $autoQuarter);
        $editingQuarterNum = $editingBill
            ? (\App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($editingBill->quarter) ?? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($initialQuarter))
            : null;

        $initialCostCenter = old('cost_center', $editingBill?->cost_center ?? '');
        $initialBudgetHeadId = old('budget_head_id', $editingBill?->budget_head_id ?? '');
        $initialHeadCode = old('head_code', $editingBill?->head_code ?? '');
        $initialHeadDesc = old('head_description', $editingBill?->head_description ?? '');
        $initialHeadOfAccount = old('head_of_account', $editingBill?->head_of_account ?? '');
        $initialBillNumber = old('bill_number', $editingBill?->bill_number ?? ($suggestedBillNumber ?? ''));
        $initialMilestoneDesc = old('milestone_description', $editingBill?->milestone_description ?? '');
        $initialDispatchDate = old(
            'dispatch_date',
            $editingBill?->dispatch_date
                ? ($editingBill->dispatch_date instanceof \Carbon\Carbon ? $editingBill->dispatch_date->format('Y-m-d') : date('Y-m-d', strtotime((string) $editingBill->dispatch_date)))
                : ''
        );
        $initialRemarks = old('remarks', $editingBill?->remarks ?? '');
        $showExtraDrawer = $isEdit && (trim((string) $initialMilestoneDesc) !== '' || trim((string) $initialDispatchDate) !== '' || trim((string) $initialRemarks) !== '' || !empty($editingBill?->attachment_path));
        $selectedDeptId = old('department_id', $editingBill?->department_id ?? $selectedDeptId ?? '');
        $selectedTenderId = old('tender_id', $editingBill?->tender_id ?? $selectedTenderId ?? '');

        $defaultDescriptions = collect([
            'Cost of Other Stores',
            'Others',
            'Transportation of Goods',
            'Stationery',
            'Printing and Publication',
            'Newspapers, Periodicals and Books',
            'POL (Petrol, Oil & Lubricants)',
            'Repair & Maintenance of Machinery',
            'IT & Computer Equipment',
            'Office Furniture & Fixture',
            'Utilities & Communications',
        ]);
        $dbHeadDescs = $departments->flatMap(fn($d) => $d->budgetHeads->pluck('head_name'))->filter()->unique();
        $headDescriptions = $dbHeadDescs->merge($defaultDescriptions)->filter()->unique()->values();
        if (!empty($initialHeadDesc) && !$headDescriptions->contains($initialHeadDesc)) {
            $headDescriptions = $headDescriptions->prepend($initialHeadDesc)->unique()->values();
        }

        $oldItems = old('items');
        if (!is_array($oldItems) || count($oldItems) === 0) {
            if ($editingBill && $editingBill->items->count() > 0) {
                $oldItems = $editingBill->items->map(function ($it) {
                    return [
                        'item_name' => (string) ($it->item_name ?? ''),
                        'quantity' => (float) ($it->quantity ?? 1),
                        'unit' => $it->unit ?: 'Nos',
                        'unit_price' => (float) ($it->unit_price ?? 0),
                    ];
                })->values()->all();
            } else {
                $oldItems = [
                    ['item_name' => '', 'quantity' => 1, 'unit' => 'Nos', 'unit_price' => 0],
                ];
            }
        }
    @endphp

    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + CREATE PURCHASE BILL & INVOICE
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .bill-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .bill-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .bill-page *::before,
        .bill-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }

        .bill-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .bill-shell {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Master Header Banner (Lock PDF Standard) */
        .bill-master-banner {
            width: 100%;
            min-height: 82px;
            padding: 14px 22px;
            border-radius: 14px;
            border: 2px solid #ffffff;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .bill-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .bill-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.22;
            pointer-events: none;
            line-height: 0;
        }

        @media (min-width: 768px) {
            .bill-banner-secretariat {
                display: block;
            }
        }

        .bill-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }

        .bill-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #0052B4;
            font-size: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        }

        .bill-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }

        .bill-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.015em;
        }

        .bill-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }

        /* Lock PDF Curved Tab Cards */
        .bill-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: visible;
            display: flex;
            flex-direction: column;
        }

        .bill-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 4px;
            min-height: 40px;
            overflow: hidden;
        }

        .bill-tab-left {
            display: flex;
            align-items: stretch;
            flex-shrink: 1;
            min-width: 0;
        }

        .bill-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px 6px 12px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }

        .bill-tab-circle {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 12px;
        }

        .bill-curved-tab-cap {
            width: 20px;
            height: 40px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .bill-bar-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            padding: 4px 8px 4px 2px;
            flex-wrap: nowrap;
            min-width: 0;
            flex-shrink: 1;
        }

        .bill-card-body {
            padding: 13px 15px 14px;
            background: #ffffff;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            flex: 1;
        }

        /* Upper 3-Column Layout */
        .bill-top-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        @media (min-width: 1120px) {
            .bill-top-grid {
                grid-template-columns: minmax(0, 1.20fr) minmax(0, 1.00fr) minmax(0, 1.08fr);
                grid-auto-rows: auto;
                align-items: stretch;
            }
        }

        @media (min-width: 1120px) and (max-width: 1380px) {
            .bill-top-grid {
                grid-template-columns: minmax(0, 1.24fr) minmax(0, 0.98fr) minmax(0, 1.06fr);
            }
            .erp-main-content .bill-top-grid .bill-curved-tab {
                padding: 6px 7px 6px 9px !important;
                gap: 6px !important;
            }
            .bill-status-btn {
                font-size: 10.5px;
                gap: 3px;
                padding: 0 5px;
            }
        }

        @media (min-width: 1120px) {
            .bill-top-grid > div:nth-of-type(1) {
                grid-column: 1;
                grid-row: 1 / 3;
            }

            .bill-top-grid > div:nth-of-type(2),
            .bill-top-grid > div:nth-of-type(3) {
                display: contents;
            }

            .bill-top-grid > div:nth-of-type(2) > .bill-card:nth-of-type(1) {
                grid-column: 2;
                grid-row: 1;
            }

            .bill-top-grid > div:nth-of-type(2) > .bill-card:nth-of-type(2) {
                grid-column: 2;
                grid-row: 2;
            }

            .bill-top-grid > div:nth-of-type(3) > .bill-card:nth-of-type(1) {
                grid-column: 3;
                grid-row: 1;
            }

            .bill-top-grid > div:nth-of-type(3) > .bill-card:nth-of-type(2) {
                grid-column: 3;
                grid-row: 2;
            }
        }

        .bill-card,
        .bill-col-stack,
        .bill-card-body,
        .bill-card-body > *,
        .bill-card-body .grid > *,
        .bill-row-c-grid > div {
            min-width: 0;
        }

        .bill-card {
            height: 100%;
        }

        .bill-row-split-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        @media (min-width: 640px) {
            .bill-row-split-grid {
                grid-template-columns: 112px minmax(0, 1fr);
                column-gap: 10px;
            }
        }
        @media (min-width: 1381px) {
            .bill-row-split-grid {
                grid-template-columns: 120px minmax(0, 1fr);
                column-gap: 12px;
            }
        }

        .bill-row-split-grid > div {
            min-width: 0;
        }

        /* Lock Row C spacing inside Department & Invoice Details */
        .bill-row-c-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        @media (min-width: 640px) {
            .bill-row-c-grid {
                grid-template-columns: 112px 104px minmax(140px, 1fr);
                gap: 6px;
            }
            .bill-row-c-grid > div {
                min-width: 0;
            }
            .bill-row-c-grid .bill-input {
                padding-left: 7px;
                padding-right: 7px;
            }
        }
        @media (min-width: 1381px) {
            .bill-row-c-grid {
                grid-template-columns: 120px 124px minmax(152px, 1fr);
                gap: 8px;
            }
        }
        .bill-serial-tip-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .bill-serial-tip-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 11px;
            text-decoration: none;
            cursor: pointer;
        }
        .bill-serial-tip-btn.is-danger {
            background: #FEE2E2;
            color: #DC2626;
            border: 1px solid #FCA5A5;
        }
        .bill-serial-tip-btn.is-ok {
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #86EFAC;
        }
        .bill-serial-tip-btn.is-muted {
            background: #F1F5F9;
            color: #64748B;
            border: 1px solid #CBD5E1;
        }
        .bill-serial-tip-pop {
            display: none;
            position: absolute;
            bottom: calc(100% + 6px);
            left: 0;
            right: auto;
            min-width: 185px;
            max-width: 240px;
            padding: 7px 10px;
            border-radius: 8px;
            background: #0F172A;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.35;
            white-space: normal;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.28);
            z-index: 60;
            pointer-events: none;
        }
        .bill-serial-tip-wrap:hover .bill-serial-tip-pop,
        .bill-serial-tip-btn:focus .bill-serial-tip-pop {
            display: block;
        }

        .bill-col-stack {
            display: flex;
            flex-direction: column;
            gap: 14px;
            height: 100%;
        }

        .bill-col-stack > .bill-card:last-child {
            flex: 1;
        }

        /* Form Typography & Inputs */
        .bill-field-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #334155;
            letter-spacing: 0.01em;
            margin-bottom: 4px;
            white-space: nowrap;
        }

        .bill-req {
            color: #DC2626;
            font-weight: 800;
        }

        .bill-input,
        .bill-select {
            width: 100%;
            height: 36px;
            background: #ffffff;
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .bill-select {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%230B2863'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 12px 12px;
            padding-left: 8px;
            padding-right: 24px;
            text-overflow: ellipsis;
        }
        .bill-tax-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 6px;
            align-items: end;
        }
        @media (min-width: 640px) {
            .bill-tax-row {
                grid-template-columns: minmax(106px, 1.15fr) minmax(74px, 0.78fr) minmax(104px, 1.07fr);
            }
        }
        #tax_type_select {
            font-size: 12px;
            padding-left: 7px;
            padding-right: 17px;
            background-position: right 5px center;
            background-size: 10px 10px;
        }
        .bill-select option,
        .bill-select option:checked {
            font-size: 12.5px !important;
            font-weight: 600 !important;
        }

        .bill-input::placeholder {
            color: #94A3B8;
            font-weight: 500;
        }

        .bill-input:focus,
        .bill-select:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.13);
        }

        .erp-main-content .bill-input.is-bill-has-no,
        .bill-input.is-bill-has-no {
            border-color: #16A34A !important;
            background-color: #F0FDF4 !important;
            color: #15803D !important;
            font-weight: 800 !important;
        }
        .erp-main-content .bill-input.is-bill-has-no:focus,
        .bill-input.is-bill-has-no:focus {
            border-color: #15803D !important;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.16) !important;
        }
        .erp-main-content .bill-input.is-bill-empty,
        .bill-input.is-bill-empty {
            border-color: #DC2626 !important;
            background-color: #FEF2F2 !important;
            color: #B91C1C !important;
            font-weight: 800 !important;
        }
        .erp-main-content .bill-input.is-bill-empty::placeholder,
        .bill-input.is-bill-empty::placeholder {
            color: #DC2626 !important;
            opacity: 0.72;
        }
        .erp-main-content .bill-input.is-bill-empty:focus,
        .bill-input.is-bill-empty:focus {
            border-color: #DC2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.16) !important;
        }

        .bill-help {
            margin-top: 3px;
            font-size: 10.5px;
            font-weight: 500;
            color: #64748B;
            line-height: 1.25;
        }

        .bill-inline-meta {
            margin-top: 4px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
            font-size: 10.5px;
            font-weight: 600;
            color: #475569;
        }

        .bill-pill-auto {
            display: inline-flex;
            align-items: center;
            padding: 1px 8px;
            border-radius: 9999px;
            background: #DCFCE7;
            color: #15803D;
            font-size: 10px;
            font-weight: 800;
            border: 1px solid #BBF7D0;
        }

        .bill-pill-help {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 1px 8px;
            border-radius: 9999px;
            background: #EFF6FF;
            color: #1D4ED8;
            font-size: 10px;
            font-weight: 700;
            border: 1px solid #BFDBFE;
            cursor: pointer;
            transition: background 0.14s ease;
        }

        .bill-pill-help:hover {
            background: #DBEAFE;
        }

        .bill-text-link {
            background: none;
            border: none;
            padding: 0;
            font-size: 11px;
            font-weight: 700;
            color: #1565C0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .bill-text-link:hover {
            color: #0B2863;
            text-decoration: underline;
        }

        /* Status Toggle Pill (Generated / Pending) */
        .bill-status-wrap {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: #F1F5F9;
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            padding: 3px;
            height: 36px;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .bill-status-btn {
            flex: 1 1 auto;
            min-width: 0;
            height: 28px;
            padding: 0 7px;
            border-radius: 6px;
            border: none;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: all 0.15s ease;
            white-space: nowrap;
            background: transparent;
            color: #64748B;
        }

        .bill-status-btn.active-generated {
            background: #16A34A;
            color: #FFFFFF;
            box-shadow: 0 2px 5px rgba(22, 163, 74, 0.25);
        }

        .bill-status-btn.active-pending {
            background: #F59E0B;
            color: #FFFFFF;
            box-shadow: 0 2px 5px rgba(245, 158, 11, 0.25);
        }

        /* Clear X inside Tax Rate */
        .bill-input-wrap {
            position: relative;
        }

        .bill-input-clear {
            position: absolute;
            right: 7px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: none;
            background: #E2E8F0;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .bill-input-clear:hover {
            background: #CBD5E1;
            color: #0F172A;
        }

        /* Lock PDF Wave Summary Cards (Budget Compliance) */
        .bill-comp-alert-box {
            border-radius: 9px;
            padding: 13px 15px;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.52;
            border: 1px solid #BFDBFE;
            background: rgba(239, 246, 255, 0.92);
            color: #1E3A8A;
        }

        .bill-comp-alert-box.is-ok {
            border-color: #A7F3D0;
            background: #ECFDF5;
            color: #064E3B;
        }

        .bill-comp-alert-box.is-error {
            border-color: #FCA5A5;
            background: #FEF2F2;
            color: #991B1B;
            font-weight: 700;
        }

        .bill-comp-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 4px;
            margin-top: 6px;
        }

        @media (min-width: 520px) {
            .bill-comp-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .bill-comp-tile {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            padding: 10px 2px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 98px;
            min-width: 0;
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.05);
        }

        .bill-comp-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 20px;
            pointer-events: none;
            z-index: 1;
        }

        .bill-comp-icon {
            position: relative;
            z-index: 2;
            width: 36px;
            height: 36px;
            border-radius: 11px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 16px;
            margin-bottom: 6px;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.25);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .bill-comp-tile:hover .bill-comp-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        .bill-comp-blue {
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%);
            border: 2px solid #173870;
        }
        .bill-comp-blue .bill-comp-icon { background: #173870; border-bottom: 3px solid #0b1c3b; box-shadow: 0 6px 14px rgba(23, 56, 112, 0.35); }

        .bill-comp-amber {
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF0DF 100%);
            border: 2px solid #B94E00;
        }
        .bill-comp-amber .bill-comp-icon { background: #B94E00; border-bottom: 3px solid #6b2b00; box-shadow: 0 6px 14px rgba(185, 78, 0, 0.35); }

        .bill-comp-green {
            background: linear-gradient(180deg, #FFFFFF 0%, #EDF5E9 100%);
            border: 2px solid #315D32;
        }
        .bill-comp-green .bill-comp-icon { background: #315D32; border-bottom: 3px solid #183219; box-shadow: 0 6px 14px rgba(49, 93, 50, 0.35); }

        .bill-comp-red {
            background: linear-gradient(180deg, #FFFFFF 0%, #FCEBF0 100%);
            border: 2px solid #881E3F;
        }
        .bill-comp-red .bill-comp-icon { background: #881E3F; border-bottom: 3px solid #4c0d21; box-shadow: 0 6px 14px rgba(136, 30, 63, 0.35); }

        .erp-main-content .bill-comp-k,
        .bill-comp-k {
            position: relative;
            z-index: 2;
            font-size: 10.5px !important;
            font-weight: 800;
            margin: 2px 0px;
            line-height: 1.2;
            letter-spacing: -0.025em;
            white-space: nowrap !important;
            max-width: 100%;
            text-align: center;
        }

        .bill-comp-v {
            position: relative;
            z-index: 2;
            font-size: 14.5px;
            font-weight: 900;
            margin-top: 3px;
            white-space: nowrap;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Lock PDF Items Table (#E3F2FD Rounded Header Pills + White Separated Cells + All Center Align) */
        .bill-table-frame {
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
        }

        .bill-items-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 800px;
            text-align: center;
            background: #FFFFFF;
        }

        .bill-items-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            padding: 9px 8px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            text-align: center;
            white-space: nowrap;
            line-height: 1.25;
        }

        .bill-items-table tbody tr {
            background: transparent;
            transition: background-color 0.12s ease;
        }

        .bill-items-table tbody tr:hover td {
            background: #F5F9FF;
        }

        .bill-items-table tbody td {
            background: #FFFFFF;
            padding: 6px 7px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
            font-size: 12.5px;
            font-weight: 500;
            color: #111111;
            text-align: center;
        }

        .bill-cell-input {
            width: 100%;
            height: 34px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            padding: 0 8px;
            font-size: 12.5px;
            font-weight: 500;
            color: #0F172A;
            background: #ffffff;
            text-align: center;
            transition: border-color 0.14s ease, box-shadow 0.14s ease;
        }

        .bill-cell-input:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 2.5px rgba(21, 101, 192, 0.12);
        }

        .bill-cell-textarea {
            width: 100%;
            min-height: 36px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.45;
            color: #0F172A;
            background: #ffffff;
            text-align: left;
            resize: vertical;
            overflow-y: hidden;
            white-space: pre-wrap;
            overflow-wrap: break-word;
            transition: border-color 0.14s ease, box-shadow 0.14s ease;
        }

        .bill-cell-textarea:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 2.5px rgba(21, 101, 192, 0.12);
        }

        /* Lock PDF Circular Pastel Action Button */
        .tr-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, filter 0.12s ease;
        }

        .tr-act-btn:hover {
            transform: scale(1.07);
            filter: brightness(0.95);
        }

        .tr-act-delete {
            background: #FEE2E2;
            color: #DC2626;
        }

        /* Header Pill Buttons on Section 2 */
        .bill-hbtn-count {
            background: #0F2F6B;
            color: #ffffff;
            padding: 4px 11px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
        }

        .bill-hbtn-primary {
            background: linear-gradient(180deg, #1E7BE5 0%, #1565C0 100%);
            color: #ffffff;
            padding: 5px 12px;
            border-radius: 8px;
            border: 1px solid #0E4EA0;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.22);
        }

        .bill-hbtn-primary:hover {
            filter: brightness(1.06);
        }

        .bill-hbtn-outline {
            background: #ffffff;
            color: #0B2863;
            padding: 5px 12px;
            border-radius: 8px;
            border: 1.5px solid #9DC0EC;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .bill-hbtn-outline:hover {
            background: #EFF6FF;
            border-color: #1565C0;
        }

        /* Bottom Bar Buttons */
        .bill-btn-cancel {
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            color: #0B2863;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.08);
            text-decoration: none;
        }

        .bill-btn-cancel:hover {
            background: #EFF6FF;
        }

        .bill-btn-submit {
            background: linear-gradient(180deg, #16A34A 0%, #15803D 100%);
            border: 1.5px solid #166534;
            color: #FFFFFF;
            border-radius: 10px;
            padding: 10px 22px;
            font-size: 13.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.28);
            transition: transform 0.14s ease, filter 0.14s ease;
        }

        .bill-btn-submit:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }

        .bill-btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        /* Hide default browser number spinners for cleaner alignment */
        .bill-no-spin::-webkit-outer-spin-button,
        .bill-no-spin::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .bill-no-spin {
            -moz-appearance: textfield;
        }
    </style>

    <div class="bill-page">
        <div class="bill-shell">
            <!-- Validation / Flash Errors -->
            @if ($errors->any())
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-800 shadow-sm">
                    <div class="flex items-center gap-2 font-bold text-red-900 mb-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Please fix the following before submitting:</span>
                    </div>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- 1. Lock PDF Master Header Banner -->
            <div class="bill-master-banner">
                <svg class="bill-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="bill-banner-secretariat" aria-hidden="true">
                    <svg width="200" height="74" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="91" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="101" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="111" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="124" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="bill-header-left">
                    <div class="bill-header-icon" aria-hidden="true">
                        <x-master-icon type="create_bill" />
                    </div>
                    <div class="bill-banner-divider"></div>
                    <div>
                        <h1 class="bill-title">
                            {{ $isEdit ? "Edit Purchase Bill & Invoice #{$editingBill->bill_number}" : 'Create Purchase Bill & Invoice' }}
                        </h1>
                        <p class="bill-subtitle">
                            {{ $isEdit ? 'Unified Edit Mode — Update bill fields, long multiline items, taxes & released budget verification' : 'Departmental Procurement Billing, AGPR / AG Sindh Tax Mapping & Released Budget Verification' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <form action="{{ $isEdit ? route('bills.update', $editingBill) : route('bills.store') }}" method="POST" enctype="multipart/form-data" id="bill-form" onsubmit="return handleFormSubmitLock(event)">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <input type="hidden" name="return_to" value="{{ old('return_to', request()->query('return_to', '')) }}">

                <!-- Hidden compatibility fields required by BillController & POL Engine -->
                <span id="organization_resolved_text" class="hidden"></span>
                <input type="hidden" name="status" id="bill_status_input" value="{{ $initialBillStatus }}">
                <input type="hidden" name="head_code" id="head_code_input" value="{{ $initialHeadCode }}">
                <input type="hidden" name="head_description" id="head_desc_select" value="{{ $initialHeadDesc }}">
                <input type="hidden" name="milestone_description" value="{{ $initialMilestoneDesc }}">
                <input type="hidden" name="dispatch_date" value="{{ $initialDispatchDate }}">
                <input type="hidden" name="remarks" value="{{ $initialRemarks }}">
                <input type="hidden" name="agpr_vendor_no" id="company_agpr_no" value="{{ old('agpr_vendor_no', $initialVendorNo) }}">
                <input type="hidden" id="deduction_rate" value="{{ $initialDeductionRate }}">
                <input type="hidden" name="tax_deduction" id="tax_deduction" value="{{ $initialTaxDeduction }}">
                <input type="hidden" id="tender_select" name="tender_id" value="{{ $selectedTenderId }}">

                <!-- 3-Column Upper Workspace -->
                <div class="bill-top-grid mb-3.5">
                    <!-- COLUMN 1: 1 DEPARTMENT & INVOICE DETAILS -->
                    <div class="bill-card">
                        <div class="bill-section-bar">
                            <div class="bill-tab-left">
                                <div class="bill-curved-tab">
                                    <span class="bill-tab-circle"><i class="fa-solid fa-building-columns"></i></span>
                                    <span>1 &nbsp;Department &amp; Invoice Details</span>
                                </div>
                                <svg class="bill-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                </svg>
                            </div>
                        </div>

                        <div class="bill-card-body space-y-2.5" style="display:flex;flex-direction:column;gap:12px;">
                            <!-- Row A: Cost Center (narrow) & Department Name (wide) -->
                            <div class="bill-row-split-grid">
                                <div>
                                    <label class="bill-field-label" for="cost_center_input">Cost Center <span class="bill-req">*</span></label>
                                    <input type="text" name="cost_center" id="cost_center_input" value="{{ $initialCostCenter }}"
                                           placeholder="e.g. KA-6914" class="bill-input">
                                    <div class="bill-help">Org. Head</div>
                                </div>
                                <div>
                                    <label class="bill-field-label" for="department_select">Department Name <span class="bill-req">*</span></label>
                                    <select name="department_id" id="department_select" required onchange="window.quarterManuallyChanged = false; updateDepartmentDetails()" class="bill-select">
                                        <option value="">-- Select Department --</option>
                                        @foreach($departments as $dept)
                                            @php
                                                $isEditingThisDept = $isEdit && (int) $editingBill->department_id === (int) $dept->id;
                                                $billBackAmount = $isEditingThisDept ? (float) ($editingBill->net_amount ?? 0) : 0.0;
                                                $editingHeadId = $isEditingThisDept ? (int) ($editingBill->budget_head_id ?? 0) : 0;

                                                $uniqueDeptHeads = \App\Models\DepartmentBudgetHead::consolidateUniqueHeads($dept->budgetHeads, $editingHeadId ?: null)
                                                    ->reject(fn ($h) => $h->isPolHead() && !($isEditingThisDept && $editingHeadId > 0 && (int) $h->id === $editingHeadId));

                                                $deptHeadsJson = $uniqueDeptHeads->map(function ($h) use ($dept, $isEditingThisDept, $editingBill, $editingHeadId, $billBackAmount, $editingQuarterNum) {
                                                    $primaryQtrNum = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($h->quarter)
                                                        ?? ($h->quarters
                                                            ->sortByDesc(fn ($q) => (float) ($q->released_budget ?? 0) + (float) ($q->original_budget ?? 0))
                                                            ->first()?->quarter_number ?? 1);
                                                    $primaryQtrLabel = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel(max(1, min(4, (int) $primaryQtrNum)));

                                                    $headRel = (float) ($h->released_budget ?? 0);
                                                    $headSpent = (float) ($h->expenditure ?? 0);
                                                    $isSameHead = $isEditingThisDept && $editingHeadId > 0 && (int) $h->id === $editingHeadId;
                                                    if ($isSameHead) {
                                                        $headSpent = max(0, $headSpent - $billBackAmount);
                                                    }
                                                    $headBal = $isSameHead ? max(0, $headRel - $headSpent) : (float) $h->released_balance;

                                                    $billsByQ = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
                                                    foreach ($dept->bills->where('budget_head_id', $h->id)->where('status', '!=', 'cancelled') as $hb) {
                                                        if ($isSameHead && $editingBill && (int) $hb->id === (int) $editingBill->id) {
                                                            continue;
                                                        }
                                                        $bq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($hb->quarter)
                                                            ?? ($hb->invoice_date ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($hb->invoice_date)) : null)
                                                            ?? 1;
                                                        $billsByQ[$bq] += (float) ($hb->net_amount ?? 0);
                                                    }

                                                    return [
                                                        'id' => $h->id,
                                                        'code' => (string) ($h->head_code ?? ''),
                                                        'name' => (string) ($h->head_name ?? ''),
                                                        'primary_quarter' => $primaryQtrLabel,
                                                        'original_budget' => (float) ($h->original_budget ?? 0),
                                                        'released_budget' => $headRel,
                                                        'spent' => $headSpent,
                                                        'released_balance' => $headBal,
                                                        'max_one_bill_limit' => $h->max_one_bill_limit !== null ? (float) $h->max_one_bill_limit : null,
                                                        'quarters' => $h->quarters->mapWithKeys(function ($q) use ($h, $isSameHead, $billBackAmount, $editingQuarterNum, $billsByQ, $headBal) {
                                                            $qn = (int) $q->quarter_number;
                                                            $qRel = (float) ($q->released_budget ?? 0);
                                                            $qSpent = max((float) ($q->expenditure ?? 0), (float) ($billsByQ[$qn] ?? 0.0));
                                                            $cumRelUpToQ = (float) $h->quarters->where('quarter_number', '<=', $qn)->sum('released_budget');
                                                            $cumStoredExpUpToQ = (float) $h->quarters->where('quarter_number', '<=', $qn)->sum('expenditure');
                                                            if ($isSameHead && $editingQuarterNum !== null && $qn >= (int) $editingQuarterNum) {
                                                                $cumStoredExpUpToQ = max(0.0, $cumStoredExpUpToQ - $billBackAmount);
                                                            }
                                                            $cumBillsUpToQ = 0.0;
                                                            for ($k = 1; $k <= $qn; $k++) {
                                                                $cumBillsUpToQ += (float) ($billsByQ[$k] ?? 0.0);
                                                            }
                                                            $qBal = min($headBal, max(0.0, $cumRelUpToQ - max($cumStoredExpUpToQ, $cumBillsUpToQ)));
                                                            return [
                                                                $qn => [
                                                                    'released_budget' => $qRel,
                                                                    'spent' => $qSpent,
                                                                    'released_balance' => round($qBal, 2),
                                                                ],
                                                            ];
                                                        })->all(),
                                                    ];
                                                })->values();

                                                $deptRawAvail = (float) $dept->availableReleasedBudget();
                                                $deptWasDeducted = $isEditingThisDept && (
                                                    !empty($editingBill->budget_head_id)
                                                    || $editingBill->status === 'paid'
                                                    || (!$dept->budgetHeads()->exists() && $editingBill->status === 'approved')
                                                );
                                                $deptAdjAvail = $deptWasDeducted ? ($deptRawAvail + $billBackAmount) : $deptRawAvail;
                                            @endphp
                                            <option value="{{ $dept->id }}"
                                                    data-name="{{ $dept->name }}"
                                                    data-code="{{ $dept->code }}"
                                                    data-cost-center="{{ $dept->cost_center ?? '' }}"
                                                    data-released="{{ $dept->releasedBudgetTotal() }}"
                                                    data-total-spent="{{ $dept->expenditureTotal() }}"
                                                    data-available="{{ $deptAdjAvail }}"
                                                    data-comm-applicable="{{ $dept->commission_applicable ? '1' : '0' }}"
                                                    data-comm-type="{{ $dept->commission_type ?? 'percentage' }}"
                                                    data-comm-basis="{{ $dept->commission_basis ?? 'bill_amount' }}"
                                                    data-comm-rate="{{ (float) ($dept->commission_rate ?? 0) }}"
                                                    data-comm-fixed="{{ (float) ($dept->commission_fixed_amount ?? 0) }}"
                                                    data-heads='@json($deptHeadsJson)'
                                                    {{ (string) old('department_id', $selectedDeptId) === (string) $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }} {{ $dept->code ? "({$dept->code})" : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="bill-inline-meta">
                                        <span>Financial Period:</span>
                                        <span id="fy_period_badge" class="bill-pill-auto">Auto</span>
                                        <button type="button" onclick="openFyHelpModal()" class="bill-pill-help">
                                            <i class="fa-solid fa-circle-info"></i> Help &amp; Info
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Row B: Quarter (left) & Head of Account / Description (wide right) -->
                            <div class="bill-row-split-grid">
                                <div>
                                    <label class="bill-field-label" for="quarter_select">Quarter</label>
                                    <select name="quarter" id="quarter_select" onchange="window.quarterManuallyChanged = true; if(typeof refreshQuarterHeadOptions==='function') refreshQuarterHeadOptions();" class="bill-select">
                                        <option value="1st Qtr" {{ $initialQuarter === '1st Qtr' ? 'selected' : '' }}>1st Qtr</option>
                                        <option value="2nd Qtr" {{ $initialQuarter === '2nd Qtr' ? 'selected' : '' }}>2nd Qtr</option>
                                        <option value="3rd Qtr" {{ $initialQuarter === '3rd Qtr' ? 'selected' : '' }}>3rd Qtr</option>
                                        <option value="4th Qtr" {{ $initialQuarter === '4th Qtr' ? 'selected' : '' }}>4th Qtr</option>
                                    </select>
                                    <div class="bill-help">Financial Quarter</div>
                                </div>
                                <div>
                                    <label class="bill-field-label" for="budget_head_select">Head of Account / Description <span class="bill-req">*</span></label>
                                    <select name="budget_head_id" id="budget_head_select" onchange="handleBudgetHeadChange()" class="bill-select" style="font-size: 12px; padding-right: 22px;">
                                        <option value="">-- Select Head of Account / Description --</option>
                                    </select>
                                    <div class="bill-inline-meta whitespace-nowrap">
                                        <button type="button" onclick="openNewHeadModal()" class="bill-text-link">+ Add New Head</button>
                                        <span class="text-slate-300">|</span>
                                        <button type="button" onclick="openCatalogModal()" class="bill-text-link">+ New Item/Head</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Row C: Bill #, Bill Date & Bill Status -->
                            <div class="bill-row-c-grid">
                                <div>
                                    <label class="bill-field-label" for="bill_number_input" style="display:flex;align-items:center;justify-content:flex-start;gap:5px;min-height:18px;">
                                        <span id="company_serial_status" class="bill-serial-tip-wrap"></span>
                                        <span>Bill # <span class="bill-req">*</span></span>
                                    </label>
                                    <input type="text" name="bill_number" id="bill_number_input" required
                                           value="{{ $initialBillNumber }}"
                                           placeholder="Auto #" style="font-size: 12.5px;" class="bill-input text-center {{ trim((string) $initialBillNumber) !== '' ? 'is-bill-has-no' : 'is-bill-empty' }}">
                                </div>
                                <div>
                                    <label class="bill-field-label" for="invoice_date_input" style="display:flex;align-items:center;min-height:18px;">Bill Date <span class="bill-req">*</span></label>
                                    <input type="date" name="invoice_date" id="invoice_date_input" required
                                           value="{{ $initialInvoiceDate }}"
                                           onchange="handleBillDateChange(this.value)"
                                           style="padding: 0 7px; font-size: 12px;" class="bill-input">
                                </div>
                                <div>
                                    <label class="bill-field-label" style="display:flex;align-items:center;min-height:18px;">Bill Status</label>
                                    <div class="bill-status-wrap" role="group" aria-label="Bill Status">
                                        <button type="button" id="status_btn_approved"
                                                onclick="setBillStatus('approved')"
                                                class="bill-status-btn {{ $initialBillStatus !== 'pending' ? 'active-generated' : '' }}">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Generated</span>
                                        </button>
                                        <button type="button" id="status_btn_pending"
                                                onclick="setBillStatus('pending')"
                                                class="bill-status-btn {{ $initialBillStatus === 'pending' ? 'active-pending' : '' }}">
                                            <i class="fa-solid fa-clock"></i>
                                            <span>Pending</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Active Head of Account / Description Balance Banner & Editable Bill Subject (P22) -->
                            <div id="head-active-banner"
                                 style="border: 1px solid #BFDBFE; background: rgba(239, 246, 255, 0.82); border-radius: 10px; padding: 9px 11px; flex-direction: column; gap: 7px;"
                                 class="{{ ($initialHeadCode || $initialHeadOfAccount) ? '' : 'hidden' }} rounded-lg border border-blue-200 bg-blue-50/80 flex flex-col">
                                <div style="display: flex; flex-direction: column; gap: 5px; line-height: 1.25;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <span class="text-[11px] font-extrabold text-[#0B2863]" style="line-height: 1.25;">Active Head of Account / Description</span>
                                        <button type="button" onclick="quickFillHeadBill()"
                                                style="padding: 2px 9px; line-height: 1.25; border: none;"
                                                class="rounded-md bg-blue-600 text-white text-[10.5px] font-bold hover:bg-blue-700 cursor-pointer shrink-0">
                                            Auto-Fill Head
                                        </button>
                                    </div>
                                    <div id="banner-head-name" class="text-[11.5px] font-bold text-slate-900 break-words" style="line-height: 1.25;">{{ trim(implode(' - ', array_filter([$initialHeadCode, $initialHeadDesc]))) ?: '—' }}</div>
                                    <div class="text-[11px] font-semibold text-slate-700" style="line-height: 1.25;">
                                        Balance: <strong id="banner-head-rem" class="text-emerald-700">PKR 0.00</strong>
                                    </div>
                                </div>
                                <div>
                                    <textarea name="head_of_account" id="head_of_account_input" rows="2" maxlength="2000"
                                              oninput="this.dataset.manual='1'; formDirty = true;"
                                              placeholder="Enter Head of Account / Description (Custom Subject printed on Bill / Cash Memo)..."
                                              class="w-full rounded-lg border border-blue-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-800 focus:outline-none focus:border-blue-600 resize-y leading-snug">{{ $initialHeadOfAccount }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COLUMN 2: VENDOR DETAILS + TAXES & DEDUCTIONS -->
                    <div class="bill-col-stack">
                        <!-- Card: BILLING COMPANY / VENDOR DETAILS -->
                        <div class="bill-card">
                            <div class="bill-section-bar">
                                <div class="bill-tab-left">
                                    <div class="bill-curved-tab">
                                        <span class="bill-tab-circle"><i class="fa-solid fa-users"></i></span>
                                        <span>Billing Company / Vendor Details</span>
                                    </div>
                                    <svg class="bill-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                    </svg>
                                </div>
                            </div>

                            <div class="bill-card-body">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-3.5" style="row-gap:14px;column-gap:14px;">
                                    <div>
                                        <label class="bill-field-label" for="company_select">Vendor Name</label>
                                        <select name="company_id" id="company_select" onchange="updateCompanyDetails()" class="bill-select">
                                            <option value="">-- Select Vendor --</option>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}"
                                                        data-name="{{ $company->name }}"
                                                        data-template-key="{{ $company->original_template_key ?? ($company->invoice_template ?? '') }}"
                                                        data-vendor-type="{{ ($company->vendor_type === 'AG Sindh' || (empty($company->vendor_no) && !empty($company->vendor_ag_sindh))) ? 'AG Sindh' : 'AGPR' }}"
                                                        data-vendor-agpr="{{ $company->vendor_no ?? '' }}"
                                                        data-vendor-ag-sindh="{{ $company->vendor_ag_sindh ?? '' }}"
                                                        data-vendor-no="{{ $company->vendor_no ?? ($company->vendor_ag_sindh ?? '') }}"
                                                        data-ntn="{{ $company->ntn ?? '' }}"
                                                        data-strn="{{ $company->gst ?? '' }}"
                                                        data-sst="{{ $company->sst ?? '' }}"
                                                        {{ (string) $selectedCompanyId === (string) $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}{{ $company->is_default ? ' (Default)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="bill-field-label" for="company_vendor_type">Vendor Type</label>
                                        <select name="vendor_type" id="company_vendor_type" onchange="handleVendorTypeChange()" class="bill-select">
                                            <option value="AGPR" {{ $initialVendorType !== 'AG Sindh' ? 'selected' : '' }}>AGPR</option>
                                            <option value="AG Sindh" {{ $initialVendorType === 'AG Sindh' ? 'selected' : '' }}>AG Sindh</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="bill-field-label" for="company_vendor_no">Vendor Number</label>
                                        <input type="text" name="vendor_number" id="company_vendor_no" value="{{ $initialVendorNo }}"
                                               oninput="document.getElementById('company_agpr_no').value = this.value"
                                               placeholder="e.g. 33036984" class="bill-input">
                                    </div>
                                    <div>
                                        <label class="bill-field-label" for="company_ntn">NTN #</label>
                                        <input type="text" name="ntn_number" id="company_ntn" value="{{ $initialNtn }}"
                                               placeholder="e.g. 3437101-0" class="bill-input">
                                    </div>
                                    <div>
                                        <label class="bill-field-label" for="company_strn">GST / STRN #</label>
                                        <input type="text" name="strn_number" id="company_strn" value="{{ $initialStrn }}"
                                               placeholder="e.g. 3777878239067" class="bill-input">
                                    </div>
                                    <div>
                                        <label class="bill-field-label" for="company_sst">SST #</label>
                                        <input type="text" name="sst_number" id="company_sst" value="{{ $initialSst }}"
                                               placeholder="e.g. 5347701-2" class="bill-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card: TAXES & DEDUCTIONS -->
                        <div class="bill-card" id="taxes-deductions-card">
                            <div class="bill-section-bar">
                                <div class="bill-tab-left">
                                    <div class="bill-curved-tab">
                                        <span class="bill-tab-circle"><i class="fa-solid fa-calculator"></i></span>
                                        <span>Taxes &amp; Deductions</span>
                                    </div>
                                    <svg class="bill-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                    </svg>
                                </div>
                            </div>

                            <div class="bill-card-body">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-[10px] font-extrabold tracking-wider text-blue-700">
                                        Sales Tax (GST / SST) Dual-Linked % &amp; PKR
                                    </span>
                                    <span id="gst_badge_val" class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200 text-[10.5px] font-extrabold">
                                        + PKR 0
                                    </span>
                                </div>

                                <div class="bill-tax-row">
                                    <div style="min-width:0;">
                                        <label class="bill-field-label" for="tax_type_select">Tax Mode</label>
                                        <select name="tax_type" id="tax_type_select" onchange="handleTaxModeChange()" class="bill-select">
                                            <option value="gst_18" {{ $initialTaxType === 'gst_18' ? 'selected' : '' }}>18% GST</option>
                                            <option value="sst_15" {{ $initialTaxType === 'sst_15' ? 'selected' : '' }}>15% SST</option>
                                            <option value="without_tax" {{ $initialTaxType === 'without_tax' ? 'selected' : '' }}>Without Tax (0%)</option>
                                            <option value="custom" {{ $initialTaxType === 'custom' ? 'selected' : '' }}>Custom Rate</option>
                                        </select>
                                    </div>
                                    <div style="min-width:0;">
                                        <label class="bill-field-label" for="gst_rate">Tax Rate (%)</label>
                                        <div class="bill-input-wrap">
                                            <input type="number" step="0.01" min="0" max="100" name="gst_rate" id="gst_rate"
                                                   value="{{ $initialGstRate }}" oninput="handleGstRateChange()"
                                                   class="bill-input bill-no-spin pr-7">
                                            <button type="button" onclick="clearGstRate()" title="Set 0% Tax" class="bill-input-clear">&times;</button>
                                        </div>
                                    </div>
                                    <div style="min-width:0;">
                                        <label class="bill-field-label" for="gst_amount">Tax Amount (PKR)</label>
                                        <input type="number" step="0.01" min="0" name="gst_amount" id="gst_amount"
                                               value="{{ $initialGstAmount }}" oninput="handleGstAmountChange()"
                                               class="bill-input bill-no-spin text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 mt-2">
                                    <span class="bill-help mt-0">Set to 0 if this product/head has 0% GST (e.g. non-GST items)</span>
                                    <button type="button" onclick="toggleWhtDrawer()" class="text-[10.5px] font-bold text-slate-500 hover:text-blue-700 shrink-0 cursor-pointer">
                                        + WHT
                                    </button>
                                </div>

                                <div id="wht-optional-drawer" class="{{ (float) $initialTaxDeduction > 0 ? '' : 'hidden' }} mt-2 pt-2 border-t border-slate-200 grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="bill-field-label">WHT Rate (%)</label>
                                        <input type="number" step="0.01" min="0" max="100" id="deduction_rate_vis" value="{{ $initialDeductionRate }}"
                                               oninput="syncWhtFromRate(this.value)" class="bill-input bill-no-spin h-8 text-xs">
                                    </div>
                                    <div>
                                        <label class="bill-field-label">WHT Amount (PKR)</label>
                                        <input type="number" step="0.01" min="0" id="deduction_amount_vis" value="{{ $initialTaxDeduction }}"
                                               oninput="syncWhtFromAmount(this.value)" class="bill-input bill-no-spin h-8 text-xs text-right">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COLUMN 3: BUDGET COMPLIANCE + INVOICE FINANCIAL SUMMARY -->
                    <div class="bill-col-stack">
                        <!-- Card: Budget Compliance -->
                        <div class="bill-card" id="budget-alert-box">
                            <div class="bill-section-bar">
                                <div class="bill-tab-left">
                                    <div class="bill-curved-tab">
                                        <span class="bill-tab-circle"><i class="fa-solid fa-layer-group"></i></span>
                                        <span>Budget Compliance</span>
                                    </div>
                                    <svg class="bill-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                    </svg>
                                </div>
                            </div>

                            <div class="bill-card-body flex flex-col justify-between gap-2.5" style="padding:13px 11px 14px;">
                                <div id="budget-alert-banner" class="bill-comp-alert-box">
                                    <span id="budget-alert-text">Please select a target department to verify available (Released) Budget Balance.</span>
                                </div>

                                <div class="bill-comp-grid" style="margin-top: 0;">
                                    <div class="bill-comp-tile bill-comp-blue">
                                        <div class="bill-comp-icon" aria-hidden="true"><i class="fa-solid fa-landmark"></i></div>
                                        <span class="bill-comp-k text-[#173870]">Released Budget</span>
                                        <span id="comp-avail" class="bill-comp-v text-[#0b2863] tabular-nums">PKR 0</span>
                                        <svg class="bill-comp-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                                        </svg>
                                    </div>
                                    <div class="bill-comp-tile bill-comp-amber">
                                        <div class="bill-comp-icon" aria-hidden="true"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                                        <span class="bill-comp-k text-[#B94E00]">This Bill</span>
                                        <span id="comp-bill" class="bill-comp-v text-[#7C2D12] tabular-nums">PKR 0</span>
                                        <svg class="bill-comp-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.65"/>
                                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.95"/>
                                        </svg>
                                    </div>
                                    <div id="comp-rem-tile" class="bill-comp-tile bill-comp-green">
                                        <div id="comp-rem-icon" class="bill-comp-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></div>
                                        <span id="comp-rem-label" class="bill-comp-k text-[#315D32]">Remaining Budget</span>
                                        <span id="comp-rem" class="bill-comp-v text-[#1B4332] tabular-nums">PKR 0</span>
                                        <svg id="comp-rem-wave" class="bill-comp-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                            <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                                            <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                                        </svg>
                                    </div>
                                </div>

                                @include('bills.partials.commission_and_limit_widget')
                            </div>
                        </div>

                        <!-- Card: Invoice Financial Summary -->
                        <div class="bill-card">
                            <div class="bill-section-bar">
                                <div class="bill-tab-left">
                                    <div class="bill-curved-tab">
                                        <span class="bill-tab-circle"><i class="fa-solid fa-coins"></i></span>
                                        <span>Invoice Financial Summary</span>
                                    </div>
                                    <svg class="bill-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                    </svg>
                                </div>
                            </div>

                            <div class="bill-card-body flex flex-col justify-between gap-3">
                                <div class="space-y-2.5 text-[13px]">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-slate-600">Subtotal (Gross Items)</span>
                                        <span id="subtotal_display" class="font-extrabold text-slate-900 tabular-nums">PKR 0</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-slate-600">Sales Tax (GST)</span>
                                        <span id="summary_gst_display" class="font-extrabold text-red-600 tabular-nums">+ PKR 0</span>
                                    </div>
                                    <div id="summary_ded_row" class="{{ (float) $initialTaxDeduction > 0 ? '' : 'hidden' }} flex items-center justify-between">
                                        <span class="font-semibold text-slate-600">Withholding Tax (WHT)</span>
                                        <span id="summary_deduction_display" class="font-extrabold text-amber-700 tabular-nums">- PKR {{ number_format((float) round((float) $initialTaxDeduction, 0, PHP_ROUND_HALF_UP), 0) }}</span>
                                    </div>
                                </div>

                                <div class="border-t border-slate-200 pt-3 flex items-center justify-between">
                                    <span class="text-[13px] font-extrabold tracking-wide text-slate-900">Net Payable:</span>
                                    <span id="net_display" class="text-[18px] font-extrabold text-slate-900 tabular-nums">PKR 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Full-Width Card: 2 INVOICE ITEMS & DETAILS -->
                <div class="bill-card mb-3.5">
                    <div class="bill-section-bar">
                        <div class="bill-tab-left">
                            <div class="bill-curved-tab">
                                <span class="bill-tab-circle"><i class="fa-solid fa-cart-shopping"></i></span>
                                <span>2 &nbsp;Invoice Items &amp; Details</span>
                            </div>
                            <svg class="bill-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>

                        <div id="non-pol-card2-head" class="bill-bar-right">
                            <span id="items-counter" class="bill-hbtn-count">1 Row</span>
                            <button type="button" onclick="addProductRow()" class="bill-hbtn-primary">
                                <i class="fa-solid fa-plus"></i> Add Item
                            </button>
                            <button type="button" id="toggle-paste-btn" onclick="togglePastePanel()" class="bill-hbtn-outline">
                                <i class="fa-solid fa-table-cells"></i> Paste from Excel / Text
                            </button>
                            <button type="button" onclick="openCatalogModal()" class="bill-hbtn-outline">
                                <i class="fa-solid fa-layer-group"></i> Pick from Catalog
                            </button>
                        </div>
                    </div>

                    <div class="bill-card-body">
                        <!-- Quick Paste Control Strip (Auto-Hidden in POL Mode by pol_billing_engine CSS) -->
                        <div id="quick-paste-panel" class="mb-3 pb-3 border-b border-slate-100" style="margin-bottom:16px;padding-bottom:14px;">
                            <div class="flex flex-wrap items-center gap-3 mb-2" style="margin-bottom:11px;gap:12px;">
                                <label class="inline-flex items-center gap-2 text-[12px] font-bold text-slate-900 cursor-pointer" style="display:inline-flex;align-items:center;gap:8px;" onclick="focusPasteTextarea()">
                                    <input type="radio" checked readonly class="accent-blue-600 w-3.5 h-3.5" style="margin:0;">
                                    <span>Quick Paste from Excel (Description, Qty, Price)</span>
                                </label>
                                <button type="button" onclick="triggerAutoPopulatePaste()"
                                        class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold inline-flex items-center gap-1 hover:bg-emerald-100 cursor-pointer">
                                    <i class="fa-solid fa-rotate"></i> Auto-populate
                                </button>
                                <span id="paste-catalog-status" class="hidden text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-full px-2.5 py-0.5"></span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[11.5px] font-semibold text-slate-700" style="display:flex;flex-wrap:wrap;align-items:center;row-gap:10px;column-gap:22px;line-height:1.5;margin-top:4px;">
                                <label class="inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap" style="display:inline-flex;align-items:center;gap:7px;">
                                    <input type="radio" name="paste_mode" value="append" class="accent-blue-600 w-3.5 h-3.5" style="margin:0;">
                                    <span>Append to Table</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap" style="display:inline-flex;align-items:center;gap:7px;">
                                    <input type="radio" name="paste_mode" value="replace" checked class="accent-blue-600 w-3.5 h-3.5" style="margin:0;">
                                    <span>Replace Existing Rows</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap text-blue-800" style="display:inline-flex;align-items:center;gap:7px;">
                                    <input type="checkbox" id="paste_save_catalog" checked class="accent-blue-600 w-3.5 h-3.5 rounded" style="margin:0;">
                                    <span>Save to Products Catalog</span>
                                </label>
                            </div>

                            <!-- Duplicate Row Detection Alert -->
                            <div id="duplicate-items-warning" class="hidden mt-2.5 px-3 py-2 rounded-lg bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold flex items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                                <span id="duplicate-items-msg">Duplicate item rows detected.</span>
                            </div>

                            <!-- Expandable Excel Paste Box -->
                            <div id="excel-paste-box" class="hidden mt-2.5 rounded-xl border border-blue-200 bg-blue-50/60 p-2.5">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-bold text-blue-900">
                                        Paste rows copied from Excel / CSV (`Description`, `Qty`, `Unit`, `Unit Price` or `Description | Qty | Price`):
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="applyExcelPasteToInvoice()"
                                                class="px-3 py-1 rounded-md bg-blue-600 text-white text-[11px] font-bold hover:bg-blue-700 cursor-pointer">
                                            Populate Rows
                                        </button>
                                        <button type="button" onclick="togglePastePanel(false)"
                                                class="px-2 py-1 rounded-md bg-white border border-slate-300 text-slate-600 text-[11px] font-bold hover:bg-slate-50 cursor-pointer">
                                            Close
                                        </button>
                                    </div>
                                </div>
                                <textarea id="excel_paste_input" rows="3"
                                          placeholder="Example:&#10;Cat6 Shielded Ethernet Cable 305m Roll&#9;12&#9;Nos&#9;18500&#10;A4 Photocopy Paper 80gsm 500 Sheets&#9;10&#9;Reams&#9;1450"
                                          class="w-full rounded-lg border border-blue-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:outline-none focus:border-blue-500"></textarea>
                            </div>
                        </div>

                        <!-- Dynamic Al-Mehran POL Daily Log Engine Partial (Required for POL Vendors) -->
                        @include('bills.partials.pol_invoice_sheet')

                        <!-- Standard Items Table -->
                        <div id="non-pol-items-wrap">
                            <div class="bill-table-frame" style="margin-bottom:14px;">
                                <table class="bill-items-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 72px;">Sr. No.</th>
                                            <th>Item Description</th>
                                            <th style="width: 110px;">Qty <span class="bill-req">*</span></th>
                                            <th style="width: 120px;">Unit</th>
                                            <th style="width: 175px;">Unit Price (PKR) <span class="bill-req">*</span></th>
                                            <th style="width: 155px;">Total (PKR)</th>
                                            <th style="width: 72px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="items-body">
                                        @foreach($oldItems as $idx => $item)
                                            @php
                                                $qVal = (float) ($item['quantity'] ?? 1);
                                                $pVal = (float) ($item['unit_price'] ?? 0);
                                                $rowTot = $qVal * $pVal;
                                            @endphp
                                            <tr class="item-row">
                                                <td class="row-sr text-center text-slate-700 font-semibold">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td>
                                                    <textarea name="items[{{ $idx }}][item_name]"
                                                              rows="1" required
                                                              placeholder="Type description or pick from catalog..."
                                                              oninput="autoResizeItemTextarea(this); formDirty = true;"
                                                              onpaste="normalizeTextareaBrPaste(this)"
                                                              class="bill-cell-textarea item-name-input">{{ $item['item_name'] ?? '' }}</textarea>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]"
                                                           value="{{ $item['quantity'] ?? 1 }}" required
                                                           oninput="onItemCellInput(this)"
                                                           class="bill-cell-input item-qty text-center bill-no-spin">
                                                </td>
                                                <td>
                                                    <input type="text" name="items[{{ $idx }}][unit]"
                                                           value="{{ $item['unit'] ?? 'Nos' }}"
                                                           placeholder="Nos"
                                                           class="bill-cell-input item-unit text-center">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0" name="items[{{ $idx }}][unit_price]"
                                                           value="{{ $item['unit_price'] ?? 0 }}" required
                                                           oninput="onItemCellInput(this)"
                                                           class="bill-cell-input item-price text-center bill-no-spin">
                                                </td>
                                                <td class="row-total text-center font-bold text-slate-900 tabular-nums">
                                                    {{ number_format((float) round($rowTot, 0, PHP_ROUND_HALF_UP), 0) }}
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" onclick="removeItemRow(this)" class="tr-act-btn tr-act-delete" title="Remove Item">
                                                        <i class="fa-solid fa-trash-can text-[13px]"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Table Footer Links -->
                            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 px-1" style="margin-top:14px;">
                                <div class="flex flex-wrap items-center gap-3 text-[12px] font-bold">
                                    <button type="button" onclick="addProductRow()" class="text-blue-700 hover:text-blue-900 inline-flex items-center gap-1 cursor-pointer">
                                        <i class="fa-solid fa-plus"></i> Add Another Line Item
                                    </button>
                                    <span class="text-slate-300">|</span>
                                    <a href="{{ route('products.index') }}" class="text-blue-700 hover:text-blue-900 inline-flex items-center gap-1.5 no-underline">
                                        <i class="fa-solid fa-gear"></i> Manage / Import Catalog
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Bottom Action Footer -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <button type="button" onclick="confirmCancelReturn('{{ $isEdit ? route('bills.daily-report') : route('bills.ready-to-print') }}')" class="bill-btn-cancel">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Cancel &amp; Return</span>
                    </button>

                    <button type="submit" id="submit_bill_btn" class="bill-btn-submit">
                        <i class="fa-solid fa-check"></i>
                        <span>{{ $isEdit ? 'Update & Save Bill' : 'Confirm & Submit Bill' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 1: Financial Period Help & Info -->
    <div id="fy-help-modal" class="hidden fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Financial Period &amp; Quarter Rules</span>
                </div>
                <button type="button" onclick="closeModalById('fy-help-modal')" aria-label="Close" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
            </div>
            <div class="p-5 text-xs text-slate-700 space-y-2.5 leading-relaxed">
                <p>Pakistan Government Fiscal Year runs from <strong>1st July to 30th June</strong>:</p>
                <ul class="list-disc pl-5 space-y-1">
                    <li><strong>1st Qtr:</strong> July – September</li>
                    <li><strong>2nd Qtr:</strong> October – December</li>
                    <li><strong>3rd Qtr:</strong> January – March</li>
                    <li><strong>4th Qtr:</strong> April – June</li>
                </ul>
                <p class="text-slate-500">Changing the <strong>Bill Date</strong> automatically updates the Quarter unless you manually select another quarter.</p>
                <div class="pt-2 text-right">
                    <button type="button" onclick="closeModalById('fy-help-modal')" class="px-4 py-1.5 rounded-lg bg-[#1565C0] text-white font-bold cursor-pointer">Got It</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 2: Add New Budget Head -->
    <div id="new-head-modal" class="hidden fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Add New Budget Head</span>
                </div>
                <button type="button" onclick="closeModalById('new-head-modal')" aria-label="Close" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
            </div>
            <div class="p-5 space-y-3">
                <div>
                    <label class="bill-field-label">Head Name / Description <span class="bill-req">*</span></label>
                    <input type="text" id="modal_head_name" placeholder="e.g. Computer Hardware / Stationery" class="bill-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="bill-field-label">Head Code</label>
                        <input type="text" id="modal_head_code" placeholder="e.g. A03901" class="bill-input">
                    </div>
                    <div>
                        <label class="bill-field-label">Allocated Budget (PKR)</label>
                        <input type="number" step="0.01" min="0" id="modal_head_budget" placeholder="0.00" class="bill-input bill-no-spin">
                    </div>
                </div>
                <div id="new-head-msg" class="hidden text-xs font-bold"></div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalById('new-head-modal')" class="bill-hbtn-outline px-4 py-2">Cancel</button>
                    <button type="button" onclick="submitNewHead()" class="bill-hbtn-primary px-4 py-2">Save Budget Head</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 3: Add New Vendor / Billing Company -->
    <div id="new-company-modal" class="hidden fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-building"></i>
                    <span>Add New Vendor / Billing Company</span>
                </div>
                <button type="button" onclick="closeModalById('new-company-modal')" aria-label="Close" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
            </div>
            <div class="p-5 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="bill-field-label">Company / Vendor Name <span class="bill-req">*</span></label>
                        <input type="text" id="mc_name" placeholder="e.g. Alpha Traders Pvt Ltd" class="bill-input">
                    </div>
                    <div>
                        <label class="bill-field-label">Vendor Type</label>
                        <select id="mc_vendor_type" class="bill-select">
                            <option value="AGPR">AGPR</option>
                            <option value="AG Sindh">AG Sindh</option>
                        </select>
                    </div>
                    <div>
                        <label class="bill-field-label">Vendor Number</label>
                        <input type="text" id="mc_vendor_no" placeholder="e.g. 33036984" class="bill-input">
                    </div>
                    <div>
                        <label class="bill-field-label">NTN #</label>
                        <input type="text" id="mc_ntn" placeholder="e.g. 3437101-0" class="bill-input">
                    </div>
                    <div>
                        <label class="bill-field-label">GST / STRN #</label>
                        <input type="text" id="mc_strn" placeholder="e.g. 3777878239067" class="bill-input">
                    </div>
                    <div>
                        <label class="bill-field-label">SST #</label>
                        <input type="text" id="mc_sst" placeholder="e.g. 5347701-2" class="bill-input">
                    </div>
                </div>
                <div id="new-company-msg" class="hidden text-xs font-bold"></div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalById('new-company-modal')" class="bill-hbtn-outline px-4 py-2">Cancel</button>
                    <button type="button" onclick="submitNewCompany()" class="bill-hbtn-primary px-4 py-2">Save Vendor</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 4: Pick Products from Catalog -->
    <div id="catalog-modal" class="hidden fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                <div class="flex items-center gap-2 font-bold text-sm">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Pick Items from Catalog</span>
                </div>
                <button type="button" onclick="closeModalById('catalog-modal')" aria-label="Close" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
            </div>
            <div class="p-4 space-y-3">
                <input type="text" id="catalog_search_input" oninput="filterCatalogList(this.value)"
                       placeholder="Search product catalog by name or unit..." class="bill-input">
                <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100" id="catalog-items-list">
                    @forelse($products as $prod)
                        @php
                            $prodDesc = $prod->description ?? $prod->name ?? '';
                            $prodUnit = $prod->unit ?? 'Nos';
                            $prodPrice = (float) ($prod->default_price ?? $prod->unit_price ?? 0);
                        @endphp
                        <div class="catalog-pick-row flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-blue-50/70"
                             data-search="{{ strtolower(trim($prodDesc . ' ' . $prodUnit . ' ' . ($prod->head_of_account ?? ''))) }}">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate">
                                    @if(!empty($prod->head_of_account))
                                        <span class="inline-block px-1.5 py-0.5 rounded bg-blue-50 border border-blue-200 text-blue-800 text-[10px] font-extrabold mr-1">{{ $prod->head_of_account }}</span>
                                    @endif
                                    {{ $prodDesc }}
                                </div>
                                <div class="text-[11px] font-semibold text-slate-500">
                                    Unit: {{ $prodUnit }} &bull; Default Rate: PKR {{ number_format($prodPrice, 2) }}
                                </div>
                            </div>
                            <button type="button"
                                    onclick='pickCatalogProduct(@json($prodDesc), @json($prodUnit), {{ $prodPrice }})'
                                    class="bill-hbtn-primary shrink-0">
                                <i class="fa-solid fa-plus"></i> Insert
                            </button>
                        </div>
                    @empty
                        <div id="catalog-empty-placeholder" class="p-6 text-center text-xs font-semibold text-slate-500">
                            No catalog items found yet. You can import or add items via Manage / Import Catalog.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentGross = 0;
        let lastGstSource = 'rate';
        let lastDeductionSource = 'amount';
        let rowSeq = {{ count($oldItems) }};
        let activeHeadBalance = null;
        let currentDeptHeads = [];
        window.currentBillNetPayable = 0;
        window.currentBillReleasedPool = 0;
        let formDirty = false;
        const isEditMode = @json($isEdit);
        const companySerialMap = @json($companySerialMap ?? []);
        @php
            $initialHydrateStateArr = [
                'is_edit' => $isEdit,
                'has_old' => !empty(old()),
                'cost_center' => (string) $initialCostCenter,
                'budget_head_id' => (string) $initialBudgetHeadId,
                'head_code' => (string) $initialHeadCode,
                'head_description' => (string) $initialHeadDesc,
                'head_of_account' => (string) $initialHeadOfAccount,
                'quarter' => (string) $initialQuarter,
                'tax_type' => (string) $initialTaxType,
                'gst_rate' => (string) $initialGstRate,
                'gst_amount' => (string) $initialGstAmount,
                'tax_deduction' => (string) $initialTaxDeduction,
            ];
        @endphp
        const initialHydrateState = {!! json_encode($initialHydrateStateArr, JSON_UNESCAPED_UNICODE) !!};
        window.quarterManuallyChanged = Boolean(isEditMode && initialHydrateState.quarter);

        function autoResizeItemTextarea(el) {
            if (!el) return;
            el.style.height = 'auto';
            el.style.height = Math.max(36, Math.min(420, el.scrollHeight + 2)) + 'px';
            if (el.scrollHeight > 418) {
                el.style.overflowY = 'auto';
            } else {
                el.style.overflowY = 'hidden';
            }
        }

        function normalizeBrToNewline(text) {
            return String(text ?? '')
                .replace(/\r\n/g, '\n')
                .replace(/\r/g, '\n')
                .replace(/<\/p>\s*<p[^>]*>/gi, '\n\n')
                .replace(/<br\s*\/?>/gi, '\n')
                .replace(/<\/?(?:p|div)[^>]*>/gi, '\n');
        }

        function normalizeTextareaBrPaste(el) {
            if (!el) return;
            setTimeout(() => {
                if (/<br|<\/?p|<\/?div/i.test(el.value)) {
                    el.value = normalizeBrToNewline(el.value).trim();
                }
                autoResizeItemTextarea(el);
                formDirty = true;
            }, 0);
        }

        function parseQuarterNumFromLabel(raw) {
            const qVal = String(raw || '').toLowerCase().trim();
            if (!qVal) return null;
            if (qVal.includes('1st') || qVal.includes('q1') || qVal === '1') return 1;
            if (qVal.includes('2nd') || qVal.includes('q2') || qVal === '2') return 2;
            if (qVal.includes('3rd') || qVal.includes('q3') || qVal === '3') return 3;
            if (qVal.includes('4th') || qVal.includes('q4') || qVal === '4') return 4;
            return null;
        }

        function getSelectedQuarterNumber() {
            return parseQuarterNumFromLabel(document.getElementById('quarter_select')?.value || '');
        }

        function getHeadMetricsForQuarter(h, qNum) {
            const qMap = h && h.quarters ? h.quarters : null;
            const hasQuarterMap = Boolean(qMap && Object.keys(qMap).length > 0);
            const annualRel = parseFloat(h.released_budget ?? h.allocated_budget ?? 0) || 0;
            const annualSpent = parseFloat(h.spent ?? h.expenditure ?? 0) || 0;
            const annualBal = (h.released_balance !== undefined && h.released_balance !== null)
                ? Math.max(0, parseFloat(h.released_balance) || 0)
                : Math.max(0, annualRel - annualSpent);

            if (qNum !== null) {
                if (hasQuarterMap) {
                    const qData = qMap[qNum] ?? qMap[String(qNum)] ?? null;
                    if (qData) {
                        const qRel = parseFloat(qData.released_budget ?? 0) || 0;
                        const qSpent = parseFloat(qData.spent ?? 0) || 0;
                        const qBal = Math.min(annualBal, Math.max(0, parseFloat(qData.released_balance ?? (qRel - qSpent)) || 0));
                        return { rel: qRel, spent: qSpent, bal: qBal, hasQuarterEntry: qRel > 0.009 || qBal > 0.009 };
                    }
                    // Head has budgets recorded in OTHER quarter(s), not the currently selected quarter
                    return { rel: 0, spent: 0, bal: 0, hasQuarterEntry: false };
                }

                // Legacy head without per-quarter table rows: scope strictly to its primary quarter
                const pqNum = parseQuarterNumFromLabel(h.primary_quarter);
                if (pqNum !== null && pqNum !== qNum) {
                    return { rel: 0, spent: 0, bal: 0, hasQuarterEntry: false };
                }
            }
            return { rel: annualRel, spent: annualSpent, bal: annualBal, hasQuarterEntry: annualRel > 0.009 || annualBal > 0.009 };
        }

        function getHeadQuarterMetrics(h) {
            return getHeadMetricsForQuarter(h, getSelectedQuarterNumber());
        }

        function erpBillRound(v) {
            const n = Number(v) || 0;
            return n < 0 ? -Math.round(Math.abs(n)) : Math.round(n);
        }

        function fmtMoney(n) {
            return erpBillRound(n).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        }

        function setBillStatus(status) {
            const input = document.getElementById('bill_status_input');
            const btnGen = document.getElementById('status_btn_approved');
            const btnPen = document.getElementById('status_btn_pending');
            if (input) input.value = status;
            if (btnGen) btnGen.classList.toggle('active-generated', status === 'approved');
            if (btnPen) btnPen.classList.toggle('active-pending', status === 'pending');
            formDirty = true;
        }

        function handleBillDateChange(dateStr) {
            if (!dateStr) return;
            const d = new Date(dateStr + 'T00:00:00');
            if (isNaN(d.getTime())) return;
            const m = d.getMonth() + 1;
            const y = d.getFullYear();

            const fyStart = m >= 7 ? y : y - 1;
            const fyEl = document.getElementById('fy_period_badge');
            if (fyEl) {
                fyEl.textContent = `${fyStart}-${fyStart + 1}`;
            }

            if (!window.quarterManuallyChanged) {
                let q = '4th Qtr';
                if (m >= 7 && m <= 9) q = '1st Qtr';
                else if (m >= 10 && m <= 12) q = '2nd Qtr';
                else if (m >= 1 && m <= 3) q = '3rd Qtr';
                const qSel = document.getElementById('quarter_select');
                if (qSel) qSel.value = q;
            }
            formDirty = true;
        }

        function syncHeadOfAccountHidden() {
            const hc = document.getElementById('head_code_input')?.value || '';
            const hd = document.getElementById('head_desc_select')?.value || '';
            const input = document.getElementById('head_of_account_input');
            if (!input) return;
            const autoVal = hc ? `${hc}${hd ? ' - ' + hd : ''}` : hd;
            const curVal = input.value.trim();
            if (!curVal || (input.dataset.manual !== '1' && curVal === (input.dataset.autoVal || ''))) {
                input.value = autoVal;
                input.dataset.autoVal = autoVal;
                input.dataset.manual = '0';
            }
        }

        function populateHeadAndDescriptionSelectors(preserveSelection = false, autoSyncQuarter = true) {
            const deptSel = document.getElementById('department_select');
            const headSel = document.getElementById('budget_head_select');
            const descSelect = document.getElementById('head_desc_select');
            const deptSelected = Boolean(deptSel && deptSel.value);
            const prevHeadId = preserveSelection ? (headSel?.value || '') : '';
            const prevDescVal = preserveSelection ? (descSelect?.value || '') : '';

            if (headSel) {
                headSel.innerHTML = '<option value="">-- Select Head of Account / Description --</option>';
            }
            activeHeadBalance = null;
            document.getElementById('head-active-banner')?.classList.add('hidden');

            const isDescSelect = descSelect && descSelect.tagName === 'SELECT';
            const masterDescs = (() => {
                if (!isDescSelect) return [];
                try {
                    return JSON.parse(descSelect?.getAttribute('data-default-descs') || '[]');
                } catch (e) {
                    return [];
                }
            })();

            const headMetrics = currentDeptHeads.map(h => {
                const m = getHeadQuarterMetrics(h);
                return { head: h, rel: m.rel, spent: m.spent, bal: m.bal, hasQuarterEntry: m.hasQuarterEntry };
            });

            const activeQtrLabel = document.getElementById('quarter_select')?.value || 'Selected Quarter';
            window.selectedQuarterTotalPool = deptSelected
                ? (headMetrics.length > 0 ? headMetrics.reduce((s, x) => s + Math.max(0, x.bal), 0) : null)
                : null;

            const activeHeadEntries = headMetrics.filter(x => x.bal > 0.009);
            const frozenHeadEntries = headMetrics.filter(x => x.bal <= 0.009);

            if (headSel && deptSelected) {
                activeHeadEntries.forEach(({ head: h, rel, spent, bal }) => {
                    const o = document.createElement('option');
                    o.value = h.id;
                    o.textContent = (h.code ? `[${h.code}] ` : '') + (h.name || 'Budget Head') + ` — Avail: PKR ${fmtMoney(bal)}`;
                    o.setAttribute('data-code', h.code || '');
                    o.setAttribute('data-name', h.name || '');
                    o.setAttribute('data-quarter', h.primary_quarter || '');
                    o.setAttribute('data-released', rel);
                    o.setAttribute('data-spent', spent);
                    o.setAttribute('data-balance', bal);
                    o.setAttribute('data-frozen', '0');
                    o.setAttribute('data-max-bill-limit', h.max_one_bill_limit ?? '');
                    if (prevHeadId && String(h.id) === String(prevHeadId)) {
                        o.selected = true;
                    }
                    headSel.appendChild(o);
                });

                frozenHeadEntries.forEach(({ head: h, rel, spent, bal }) => {
                    const o = document.createElement('option');
                    o.value = h.id;
                    o.style.color = '#DC2626';
                    o.textContent = `🔒 ` + (h.code ? `[${h.code}] ` : '') + (h.name || 'Budget Head') + ` (No Budget in ${activeQtrLabel} — PKR 0)`;
                    o.setAttribute('data-code', h.code || '');
                    o.setAttribute('data-name', h.name || '');
                    o.setAttribute('data-quarter', h.primary_quarter || '');
                    o.setAttribute('data-released', rel);
                    o.setAttribute('data-spent', spent);
                    o.setAttribute('data-balance', bal);
                    o.setAttribute('data-frozen', '1');
                    o.setAttribute('data-max-bill-limit', h.max_one_bill_limit ?? '');
                    if (prevHeadId && String(h.id) === String(prevHeadId)) {
                        o.selected = true;
                    }
                    headSel.appendChild(o);
                });
            }

            if (isDescSelect && descSelect) {
                descSelect.innerHTML = '';
                const activeNamesSet = new Set();

                if (!deptSelected) {
                    descSelect.appendChild(new Option('-- Select Department First --', ''));
                } else if (activeHeadEntries.length === 0) {
                    descSelect.appendChild(new Option(`-- No Budget Available in ${activeQtrLabel} (PKR 0) --`, ''));
                } else {
                    descSelect.appendChild(new Option('-- Select Active Account Head --', ''));
                    activeHeadEntries.forEach(({ head: h, bal }) => {
                        const labelName = (h.name || '').trim() || (h.code || 'Budget Head');
                        activeNamesSet.add(labelName.toLowerCase());
                        const o = document.createElement('option');
                        o.value = h.name || labelName;
                        o.textContent = `${h.name || labelName} (Avail: PKR ${fmtMoney(bal)})`;
                        o.setAttribute('data-head-id', h.id);
                        o.setAttribute('data-code', h.code || '');
                        o.setAttribute('data-balance', bal);
                        if (prevDescVal && o.value.toLowerCase() === prevDescVal.toLowerCase()) {
                            o.selected = true;
                        }
                        descSelect.appendChild(o);
                    });
                }

                // Append department's zero-budget heads for the selected quarter
                frozenHeadEntries.forEach(({ head: h }) => {
                    const labelName = (h.name || '').trim();
                    if (!labelName || activeNamesSet.has(labelName.toLowerCase())) return;
                    activeNamesSet.add(labelName.toLowerCase());
                    const o = document.createElement('option');
                    o.value = labelName;
                    o.style.color = '#DC2626';
                    o.setAttribute('data-head-id', h.id);
                    o.textContent = `🔒 ${labelName} (No Budget in ${activeQtrLabel} — PKR 0)`;
                    descSelect.appendChild(o);
                });

                masterDescs.forEach(desc => {
                    const d = String(desc || '').trim();
                    if (!d || activeNamesSet.has(d.toLowerCase())) return;
                    activeNamesSet.add(d.toLowerCase());
                    const o = document.createElement('option');
                    o.value = d;
                    o.disabled = true;
                    o.style.color = '#94A3B8';
                    o.textContent = `🔒 ${d} (Frozen — No Budget)`;
                    descSelect.appendChild(o);
                });
            }

            // Auto-select single active budgeted head if nothing is selected yet
            if (headSel && !headSel.value && activeHeadEntries.length === 1) {
                headSel.value = String(activeHeadEntries[0].head.id);
            }

            handleBudgetHeadChange(autoSyncQuarter);
        }

        function updateDepartmentDetails(isInitialHydrate = false) {
            const deptSel = document.getElementById('department_select');
            const headSel = document.getElementById('budget_head_select');
            const ccInput = document.getElementById('cost_center_input');
            if (!deptSel || !headSel) return;

            const opt = deptSel.options[deptSel.selectedIndex];
            currentDeptHeads = [];

            if (opt && opt.value) {
                const cc = opt.getAttribute('data-cost-center') || opt.getAttribute('data-code') || '';
                if (ccInput && cc && !(isInitialHydrate && ccInput.value.trim() !== '')) {
                    ccInput.value = cc;
                }
                try {
                    currentDeptHeads = JSON.parse(opt.getAttribute('data-heads') || '[]');
                } catch (e) { currentDeptHeads = []; }
            }

            const shouldPreserveQuarter = (isInitialHydrate && (initialHydrateState.is_edit || initialHydrateState.has_old)) || window.quarterManuallyChanged;
            if (opt && opt.value && !shouldPreserveQuarter && currentDeptHeads.length > 0) {
                const qSel = document.getElementById('quarter_select');
                if (qSel) {
                    const quarterOrder = [
                        { num: 1, label: '1st Qtr' },
                        { num: 2, label: '2nd Qtr' },
                        { num: 3, label: '3rd Qtr' },
                        { num: 4, label: '4th Qtr' },
                    ];
                    const firstActiveQ = quarterOrder.find(q =>
                        currentDeptHeads.some(h => getHeadMetricsForQuarter(h, q.num).bal > 0.009)
                    ) || quarterOrder.find(q =>
                        currentDeptHeads.some(h => getHeadMetricsForQuarter(h, q.num).hasQuarterEntry)
                    );
                    if (firstActiveQ) {
                        qSel.value = firstActiveQ.label;
                    }
                }
            }

            if (isInitialHydrate && (initialHydrateState.is_edit || initialHydrateState.has_old)) {
                if (headSel && initialHydrateState.budget_head_id) {
                    headSel.value = initialHydrateState.budget_head_id;
                }
                const descEl = document.getElementById('head_desc_select');
                if (descEl && initialHydrateState.head_description) {
                    descEl.value = initialHydrateState.head_description;
                }
                populateHeadAndDescriptionSelectors(true, false);
                if (headSel && initialHydrateState.budget_head_id) {
                    const hasOpt = Array.from(headSel.options).some(o => String(o.value) === String(initialHydrateState.budget_head_id));
                    if (hasOpt) headSel.value = initialHydrateState.budget_head_id;
                } else if (headSel && !initialHydrateState.budget_head_id && initialHydrateState.is_edit) {
                    headSel.value = '';
                }
                handleBudgetHeadChange(false);

                const codeInput = document.getElementById('head_code_input');
                if (codeInput && initialHydrateState.head_code && !codeInput.value.trim()) {
                    codeInput.value = initialHydrateState.head_code;
                }
                if (descEl && initialHydrateState.head_description) {
                    if (descEl.tagName === 'SELECT') {
                        const matchOpt = Array.from(descEl.options).find(o => o.value.toLowerCase() === initialHydrateState.head_description.toLowerCase());
                        if (matchOpt) {
                            matchOpt.disabled = false;
                            descEl.value = matchOpt.value;
                        }
                    } else if (!descEl.value.trim()) {
                        descEl.value = initialHydrateState.head_description;
                    }
                }
                const subjEl = document.getElementById('head_of_account_input');
                if (subjEl && initialHydrateState.head_of_account) {
                    subjEl.value = initialHydrateState.head_of_account;
                    subjEl.dataset.manual = '1';
                    document.getElementById('head-active-banner')?.classList.remove('hidden');
                }
                syncHeadOfAccountHidden();
            } else {
                populateHeadAndDescriptionSelectors(false);
            }

            if (typeof syncOrganizationBadgeFromDept === 'function') syncOrganizationBadgeFromDept();
            calcTotals();
            if (!isInitialHydrate) formDirty = true;
        }

        function refreshQuarterHeadOptions() {
            populateHeadAndDescriptionSelectors(true, false);
            calcTotals();
            formDirty = true;
        }

        function handleBudgetHeadChange(autoSyncQuarter = true) {
            const headSel = document.getElementById('budget_head_select');
            const codeInput = document.getElementById('head_code_input');
            const descSelect = document.getElementById('head_desc_select');
            const banner = document.getElementById('head-active-banner');
            const remSpan = document.getElementById('banner-head-rem');
            const quarterSel = document.getElementById('quarter_select');
            const activeQtrLabel = quarterSel?.value || 'this quarter';
            const opt = headSel?.options[headSel.selectedIndex];

            if (opt && opt.value) {
                const hCode = opt.getAttribute('data-code') || '';
                const hName = opt.getAttribute('data-name') || '';
                const balAttr = opt.getAttribute('data-balance');
                const rel = parseFloat(opt.getAttribute('data-released') || '0') || 0;
                const spent = parseFloat(opt.getAttribute('data-spent') || '0') || 0;
                activeHeadBalance = balAttr !== null ? Math.max(0, parseFloat(balAttr) || 0) : Math.max(0, rel - spent);

                if (codeInput) codeInput.value = hCode;
                if (descSelect && hName) {
                    if (descSelect.tagName === 'SELECT') {
                        const matchOpt = Array.from(descSelect.options).find(o => o.getAttribute('data-head-id') === String(opt.value) || o.value.toLowerCase() === hName.toLowerCase());
                        if (matchOpt) {
                            descSelect.value = matchOpt.value;
                        }
                    } else {
                        descSelect.value = hName;
                    }
                }
                if (banner) {
                    const displayLabel = [hCode, hName].filter(Boolean).join(' - ') || 'Budget Head';
                    document.getElementById('banner-head-name').textContent = displayLabel;
                    if (remSpan) {
                        if (activeHeadBalance <= 0.009) {
                            remSpan.textContent = `PKR 0 (Is quarter (${activeQtrLabel}) mein koi bhi budget available nahi hai)`;
                            remSpan.className = 'text-rose-600';
                            banner.style.borderColor = '#FDA4AF';
                            banner.style.background = 'rgba(255, 241, 242, 0.9)';
                        } else {
                            remSpan.textContent = 'PKR ' + fmtMoney(activeHeadBalance);
                            remSpan.className = 'text-emerald-700';
                            banner.style.borderColor = '#BFDBFE';
                            banner.style.background = 'rgba(239, 246, 255, 0.82)';
                        }
                    }
                    banner.classList.remove('hidden');
                }
            } else {
                activeHeadBalance = null;
                banner?.classList.add('hidden');
                if (codeInput) codeInput.value = '';
                if (descSelect) descSelect.value = '';
            }
            syncHeadOfAccountHidden();
            calcTotals();
        }

        function handleHeadDescChange() {
            const descSelect = document.getElementById('head_desc_select');
            const headSel = document.getElementById('budget_head_select');
            if (!descSelect || !headSel) return;

            const selOpt = descSelect.options[descSelect.selectedIndex];
            if (!selOpt || selOpt.disabled) {
                if (headSel) headSel.value = '';
                handleBudgetHeadChange();
                return;
            }

            const linkedId = selOpt.getAttribute('data-head-id');
            if (linkedId && Array.from(headSel.options).some(o => String(o.value) === String(linkedId) && !o.disabled)) {
                headSel.value = linkedId;
            } else if (selOpt.value) {
                const byName = Array.from(headSel.options).find(o => !o.disabled && (o.getAttribute('data-name') || '').toLowerCase() === selOpt.value.toLowerCase());
                if (byName) headSel.value = byName.value;
            } else {
                headSel.value = '';
            }
            handleBudgetHeadChange();
            formDirty = true;
        }

        function quickFillHeadBill() {
            const headSel = document.getElementById('budget_head_select');
            const opt = headSel?.options[headSel.selectedIndex];
            if (!opt || !opt.value) return;
            const hCode = opt.getAttribute('data-code') || '';
            const hName = opt.getAttribute('data-name') || 'Departmental Procurement';
            const subjEl = document.getElementById('head_of_account_input');
            if (subjEl) {
                subjEl.value = [hCode, hName].filter(Boolean).join(' - ');
                subjEl.dataset.manual = '0';
                subjEl.dataset.autoVal = subjEl.value;
            }
            const firstName = document.querySelector('#items-body .item-row .item-name-input');
            if (firstName && !firstName.value.trim()) {
                firstName.value = hName;
                autoResizeItemTextarea(firstName);
            }
            checkDuplicateBillItems();
            calcTotals();
        }

        function handleVendorTypeChange(forceUpdate = true) {
            const sel = document.getElementById('company_select');
            const opt = sel?.options[sel.selectedIndex];
            const vTypeSel = document.getElementById('company_vendor_type');
            const vNoInput = document.getElementById('company_vendor_no');
            const vAgprHidden = document.getElementById('company_agpr_no');
            if (!opt || !opt.value || !vTypeSel || !vNoInput) return;

            const vType = vTypeSel.value === 'AG Sindh' ? 'AG Sindh' : 'AGPR';
            const agprNo = opt.getAttribute('data-vendor-agpr') || '';
            const agSindhNo = opt.getAttribute('data-vendor-ag-sindh') || '';
            const mappedNo = vType === 'AG Sindh' ? agSindhNo : agprNo;

            if (forceUpdate || !vNoInput.value.trim()) {
                vNoInput.value = mappedNo;
                if (vAgprHidden) vAgprHidden.value = mappedNo;
            }
            formDirty = true;
        }

        function applyBillNoFieldStyle(billEl) {
            if (!billEl) return;
            const hasVal = (billEl.value || '').trim().length > 0;
            billEl.style.borderColor = '';
            billEl.classList.toggle('is-bill-has-no', hasVal);
            billEl.classList.toggle('is-bill-empty', !hasVal);
        }

        function syncCompanyBillSerial(companyId, isUserChange = true) {
            const billEl = document.getElementById('bill_number_input');
            const statusEl = document.getElementById('company_serial_status');
            if (!billEl || !statusEl) return;

            if (isEditMode) {
                statusEl.innerHTML = '<span class="bill-serial-tip-btn is-muted"><i class="fa-solid fa-lock"></i><span class="bill-serial-tip-pop">Existing Bill # (Edit Mode)</span></span>';
                applyBillNoFieldStyle(billEl);
                return;
            }

            const info = companyId ? (companySerialMap[String(companyId)] || null) : null;
            if (!info) {
                if (isUserChange) billEl.value = '';
                statusEl.innerHTML = '<span class="bill-serial-tip-btn is-muted"><i class="fa-solid fa-circle-info"></i><span class="bill-serial-tip-pop">Select billing company to load free Bill No.</span></span>';
                applyBillNoFieldStyle(billEl);
                return;
            }

            const freeNos = Array.isArray(info.free_bill_nos) ? info.free_bill_nos : [];
            if ((info.free_count || 0) <= 0) {
                if (isUserChange || !initialHydrateState.has_old || !freeNos.includes(billEl.value.trim())) {
                    billEl.value = '';
                }
                statusEl.innerHTML = '<a href="{{ route('bill-serials.index') }}" class="bill-serial-tip-btn is-danger" title="0 free Bill No. — Click to Add Serials"><i class="fa-solid fa-triangle-exclamation"></i><span class="bill-serial-tip-pop"><strong style="color:#FCA5A5;">0 Free Bill No.</strong><br>Click icon to add serials in Master Data.</span></a>';
                applyBillNoFieldStyle(billEl);
                return;
            }

            const curVal = billEl.value.trim();
            if (isUserChange || !curVal || !freeNos.includes(curVal)) {
                billEl.value = info.next_bill_no || freeNos[0] || '';
            }
            statusEl.innerHTML = '<span class="bill-serial-tip-btn is-ok"><i class="fa-solid fa-circle-check"></i><span class="bill-serial-tip-pop"><strong style="color:#86EFAC;">Free: ' + info.free_count + '</strong> &bull; Next Serial: ' + (info.next_serial_no || '-') + '</span></span>';
            applyBillNoFieldStyle(billEl);
        }

        function updateCompanyDetails(isUserChange = true) {
            const sel = document.getElementById('company_select');
            const opt = sel?.options[sel.selectedIndex];
            if (opt && opt.value) {
                const rawType = opt.getAttribute('data-vendor-type') || 'AGPR';
                const vType = rawType === 'AG Sindh' ? 'AG Sindh' : 'AGPR';
                const vTypeSel = document.getElementById('company_vendor_type');
                if (vTypeSel && isUserChange) {
                    if (!Array.from(vTypeSel.options).some(o => o.value === vType)) {
                        vTypeSel.add(new Option(vType, vType));
                    }
                    vTypeSel.value = vType;
                }
                const activeType = (vTypeSel?.value === 'AG Sindh') ? 'AG Sindh' : 'AGPR';
                const vNo = activeType === 'AG Sindh'
                    ? (opt.getAttribute('data-vendor-ag-sindh') || '')
                    : (opt.getAttribute('data-vendor-agpr') || opt.getAttribute('data-vendor-no') || '');
                const vNoEl = document.getElementById('company_vendor_no');
                const vAgprEl = document.getElementById('company_agpr_no');
                if (vNoEl && (isUserChange || !vNoEl.value.trim())) vNoEl.value = vNo;
                if (vAgprEl && (isUserChange || !vAgprEl.value.trim())) vAgprEl.value = vNo;

                if (isUserChange || !document.getElementById('company_ntn').value.trim()) {
                    document.getElementById('company_ntn').value = opt.getAttribute('data-ntn') || '';
                }
                if (isUserChange || !document.getElementById('company_strn').value.trim()) {
                    document.getElementById('company_strn').value = opt.getAttribute('data-strn') || '';
                }
                if (isUserChange || !document.getElementById('company_sst').value.trim()) {
                    document.getElementById('company_sst').value = opt.getAttribute('data-sst') || '';
                }
            }
            syncCompanyBillSerial(opt?.value || '', isUserChange);
            if (isUserChange) formDirty = true;
        }

        function handleTaxModeChange() {
            const mode = document.getElementById('tax_type_select')?.value;
            const rateEl = document.getElementById('gst_rate');
            if (!rateEl) return;
            lastGstSource = 'rate';
            if (mode === 'gst_18') rateEl.value = '18';
            else if (mode === 'sst_15') rateEl.value = '15';
            else if (mode === 'without_tax') rateEl.value = '0';
            calcTotals();
            formDirty = true;
        }

        function clearGstRate() {
            const modeEl = document.getElementById('tax_type_select');
            const rateEl = document.getElementById('gst_rate');
            const amtEl = document.getElementById('gst_amount');
            if (modeEl) modeEl.value = 'without_tax';
            if (rateEl) rateEl.value = '0';
            if (amtEl) amtEl.value = '0';
            lastGstSource = 'rate';
            calcTotals();
            formDirty = true;
        }

        function handleGstRateChange() {
            const rateVal = parseFloat(document.getElementById('gst_rate')?.value) || 0;
            const modeEl = document.getElementById('tax_type_select');
            if (modeEl && modeEl.value !== 'without_tax') {
                if (rateVal === 0) modeEl.value = 'without_tax';
                else if (rateVal === 18) modeEl.value = 'gst_18';
                else if (rateVal === 15) modeEl.value = 'sst_15';
                else modeEl.value = 'custom';
            }
            lastGstSource = 'rate';
            calcTotals();
            formDirty = true;
        }

        function handleGstAmountChange() {
            lastGstSource = 'amount';
            const modeEl = document.getElementById('tax_type_select');
            const amt = parseFloat(document.getElementById('gst_amount')?.value) || 0;
            if (modeEl && modeEl.value !== 'without_tax') {
                if (amt === 0) modeEl.value = 'without_tax';
                else if (currentGross > 0) {
                    const computedRate = Math.round(((amt / currentGross) * 100) * 100) / 100;
                    if (Math.abs(computedRate - 18) < 0.01) modeEl.value = 'gst_18';
                    else if (Math.abs(computedRate - 15) < 0.01) modeEl.value = 'sst_15';
                    else modeEl.value = 'custom';
                }
            }
            calcTotals();
            formDirty = true;
        }

        function toggleWhtDrawer() {
            document.getElementById('wht-optional-drawer')?.classList.toggle('hidden');
        }

        function syncWhtFromRate(val) {
            lastDeductionSource = 'rate';
            document.getElementById('deduction_rate').value = val || '0';
            const g = currentGross || 0;
            const dedAmt = erpBillRound((g * (parseFloat(val) || 0)) / 100);
            document.getElementById('tax_deduction').value = String(dedAmt);
            document.getElementById('deduction_amount_vis').value = String(dedAmt);
            document.getElementById('summary_ded_row')?.classList.toggle('hidden', dedAmt <= 0);
            calcTotals();
        }

        function syncWhtFromAmount(val) {
            lastDeductionSource = 'amount';
            const amt = erpBillRound(parseFloat(val) || 0);
            document.getElementById('tax_deduction').value = String(amt);
            document.getElementById('summary_ded_row')?.classList.toggle('hidden', amt <= 0);
            calcTotals();
        }

        function checkBudgetCompliance(netBill) {
            const deptSel = document.getElementById('department_select');
            const opt = deptSel?.options[deptSel.selectedIndex];
            const availEl = document.getElementById('comp-avail');
            const billEl = document.getElementById('comp-bill');
            const remEl = document.getElementById('comp-rem');
            const remTile = document.getElementById('comp-rem-tile');
            const remLabel = document.getElementById('comp-rem-label');
            const alertBanner = document.getElementById('budget-alert-banner');
            const alertText = document.getElementById('budget-alert-text');

            if (billEl) billEl.textContent = 'PKR ' + fmtMoney(netBill);

            if (!opt || !opt.value) {
                if (availEl) availEl.textContent = 'PKR 0';
                if (remEl) remEl.textContent = 'PKR 0';
                if (alertBanner) alertBanner.className = 'bill-comp-alert-box';
                if (alertText) alertText.textContent = 'Please select a target department to verify available (Released) Budget Balance.';
                return;
            }

            const deptAvail = parseFloat(opt.getAttribute('data-available') || '0') || 0;
            const netVal = parseFloat(netBill) || 0;
            const activeQtrLabel = document.getElementById('quarter_select')?.value || 'Selected Quarter';
            const qtrTotalPool = (window.selectedQuarterTotalPool !== undefined && window.selectedQuarterTotalPool !== null)
                ? window.selectedQuarterTotalPool
                : null;
            const releasedPool = activeHeadBalance !== null
                ? Math.min(activeHeadBalance, deptAvail)
                : (qtrTotalPool !== null ? Math.min(qtrTotalPool, deptAvail) : deptAvail);
            const remaining = releasedPool - netVal;
            window.currentBillNetPayable = netVal;
            window.currentBillReleasedPool = releasedPool;

            if (availEl) availEl.textContent = 'PKR ' + fmtMoney(releasedPool);
            if (remEl) remEl.textContent = (remaining < 0 ? '-PKR ' : 'PKR ') + fmtMoney(Math.abs(remaining));

            const remWave = document.getElementById('comp-rem-wave');
            if (remaining < -0.009 || releasedPool <= 0.009) {
                remTile.className = 'bill-comp-tile bill-comp-red';
                remLabel.className = 'bill-comp-k text-[#881E3F]';
                remEl.className = 'bill-comp-v text-[#881E3F] tabular-nums';
                if (remWave) remWave.innerHTML = '<path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F5C2D1" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F5C2D1" fill-opacity="0.95"/>';
                alertBanner.className = 'bill-comp-alert-box is-error';
                alertText.textContent = releasedPool <= 0.009
                    ? `No Budget in ${activeQtrLabel} (PKR 0): Is quarter (${activeQtrLabel}) mein selected department / head ke liye koi bhi budget available nahi hai.`
                    : `Budget Exceeded (${activeQtrLabel}): Net Payable exceeds available Released Budget. Reduce items or release more budget.`;
            } else {
                remTile.className = 'bill-comp-tile bill-comp-green';
                remLabel.className = 'bill-comp-k text-[#315D32]';
                remEl.className = 'bill-comp-v text-[#1B4332] tabular-nums';
                if (remWave) remWave.innerHTML = '<path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>';
                alertBanner.className = 'bill-comp-alert-box is-ok';
                alertText.textContent = `Within Budget (${activeQtrLabel}): Sufficient Released Budget Balance available for this invoice.`;
            }

            if (typeof window.erpEvalCommissionAndLimit === 'function') {
                window.erpEvalCommissionAndLimit(netBill);
            }
        }

        function updateItemsRowMeta() {
            const rows = document.querySelectorAll('#items-body tr.item-row');
            rows.forEach((tr, i) => {
                const sr = tr.querySelector('.row-sr');
                if (sr) sr.textContent = String(i + 1).padStart(2, '0');
            });
            const counter = document.getElementById('items-counter');
            if (counter) {
                counter.textContent = rows.length === 1 ? '1 Row' : `${rows.length} Rows`;
            }
        }

        function checkDuplicateBillItems() {
            const tbody = document.getElementById('items-body');
            const warnBox = document.getElementById('duplicate-items-warning');
            const warnMsg = document.getElementById('duplicate-items-msg');
            if (!tbody) return [];

            const rows = Array.from(tbody.querySelectorAll('tr.item-row'));
            const map = new Map();
            rows.forEach((tr, idx) => {
                tr.classList.remove('bg-rose-50/70');
                const ta = tr.querySelector('.item-name-input');
                if (ta) {
                    ta.style.borderColor = '';
                }
                const norm = (ta?.value || '').trim().replace(/\s+/g, ' ').toLowerCase();
                if (!norm) return;
                if (!map.has(norm)) map.set(norm, []);
                map.get(norm).push({ rowNum: idx + 1, tr, ta, label: (ta?.value || '').trim().slice(0, 60) });
            });

            const dups = [];
            map.forEach((entries) => {
                if (entries.length > 1) {
                    dups.push(entries);
                    entries.forEach(e => {
                        e.tr.classList.add('bg-rose-50/70');
                        if (e.ta) e.ta.style.borderColor = '#DC2626';
                    });
                }
            });

            if (warnBox && warnMsg) {
                if (dups.length > 0) {
                    const summary = dups.map(group => {
                        const nums = group.map(g => 'Row ' + String(g.rowNum).padStart(2, '0')).join(' & ');
                        return `${nums}: "${group[0].label}"`;
                    }).join(' | ');
                    warnMsg.textContent = `Duplicate Item Row Detected (${summary}) — please combine or rename duplicate lines before submitting.`;
                    warnBox.classList.remove('hidden');
                } else {
                    warnBox.classList.add('hidden');
                }
            }
            return dups;
        }

        function onItemCellInput(el) {
            const tr = el.closest('tr.item-row');
            if (tr) {
                const q = parseFloat(tr.querySelector('.item-qty')?.value) || 0;
                const p = parseFloat(tr.querySelector('.item-price')?.value) || 0;
                const totCell = tr.querySelector('.row-total');
                if (totCell) totCell.textContent = fmtMoney(q * p);
            }
            checkDuplicateBillItems();
            calcTotals();
            formDirty = true;
        }

        function addProductRow(name = '', qty = 1, unit = 'Nos', price = 0) {
            const tbody = document.getElementById('items-body');
            if (!tbody) return;
            const i = rowSeq++;
            const rowTotal = (parseFloat(qty) || 0) * (parseFloat(price) || 0);
            const tr = document.createElement('tr');
            tr.className = 'item-row';
            tr.innerHTML = `
                <td class="row-sr text-center text-slate-700 font-semibold"></td>
                <td>
                    <textarea name="items[${i}][item_name]" rows="1" required
                              placeholder="Type description or pick from catalog..."
                              oninput="autoResizeItemTextarea(this); checkDuplicateBillItems(); formDirty = true;"
                              onpaste="normalizeTextareaBrPaste(this)"
                              class="bill-cell-textarea item-name-input"></textarea>
                </td>
                <td>
                    <input type="number" step="0.01" min="0.01" name="items[${i}][quantity]" required
                           oninput="onItemCellInput(this)"
                           class="bill-cell-input item-qty text-center bill-no-spin">
                </td>
                <td>
                    <input type="text" name="items[${i}][unit]" placeholder="Nos"
                           class="bill-cell-input item-unit text-center">
                </td>
                <td>
                    <input type="number" step="0.01" min="0" name="items[${i}][unit_price]" required
                           oninput="onItemCellInput(this)"
                           class="bill-cell-input item-price text-center bill-no-spin">
                </td>
                <td class="row-total text-center font-bold text-slate-900 tabular-nums">${fmtMoney(rowTotal)}</td>
                <td class="text-center">
                    <button type="button" onclick="removeItemRow(this)" class="tr-act-btn tr-act-delete" title="Remove Item">
                        <i class="fa-solid fa-trash-can text-[13px]"></i>
                    </button>
                </td>
            `;
            const nameEl = tr.querySelector('.item-name-input');
            nameEl.value = normalizeBrToNewline(name);
            tr.querySelector('.item-qty').value = qty;
            tr.querySelector('.item-unit').value = unit;
            tr.querySelector('.item-price').value = price;
            tbody.appendChild(tr);
            autoResizeItemTextarea(nameEl);
            updateItemsRowMeta();
            checkDuplicateBillItems();
            calcTotals();
            formDirty = true;
        }

        function removeItemRow(btn) {
            const tbody = document.getElementById('items-body');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('tr.item-row');
            if (rows.length <= 1) {
                const tr = btn.closest('tr.item-row');
                const taEl = tr.querySelector('.item-name-input');
                taEl.value = '';
                autoResizeItemTextarea(taEl);
                tr.querySelector('.item-qty').value = '1';
                tr.querySelector('.item-unit').value = 'Nos';
                tr.querySelector('.item-price').value = '0';
                tr.querySelector('.row-total').textContent = '0.00';
            } else {
                btn.closest('tr.item-row')?.remove();
            }
            updateItemsRowMeta();
            calcTotals();
            formDirty = true;
        }

        function togglePastePanel(forceOpen = null) {
            const box = document.getElementById('excel-paste-box');
            if (!box) return;
            if (forceOpen === true) box.classList.remove('hidden');
            else if (forceOpen === false) box.classList.add('hidden');
            else box.classList.toggle('hidden');

            if (!box.classList.contains('hidden')) {
                document.getElementById('excel_paste_input')?.focus();
            }
        }

        function focusPasteTextarea() {
            togglePastePanel(true);
        }

        function triggerAutoPopulatePaste() {
            const ta = document.getElementById('excel_paste_input');
            if (!ta || !ta.value.trim()) {
                togglePastePanel(true);
                return;
            }
            applyExcelPasteToInvoice();
        }

        function parseDelimitedClipboardRows(rawText) {
            const text = String(rawText || '').replace(/\r\n/g, '\n').replace(/\r/g, '\n');
            if (!text.trim()) return [];
            const delim = text.includes('\t') ? '\t' : (text.includes('|') ? '|' : null);
            if (!delim && !text.trim().startsWith('"')) {
                const nonEmpty = text.split('\n').map(l => l.trim()).filter(Boolean);
                const hasBullets = nonEmpty.some(l => /^[●•\-\*]\s+/.test(l)) && !nonEmpty.some(l => /,\s*[\d,.]+\s*$/.test(l));
                if (hasBullets) {
                    return [[normalizeBrToNewline(text).trim()]];
                }
            }
            const useDelim = delim || ',';
            const rows = [];
            let currentRow = [];
            let cell = '';
            let inQuotes = false;
            for (let idx = 0; idx < text.length; idx++) {
                const ch = text[idx];
                if (ch === '"') {
                    if (inQuotes && text[idx + 1] === '"') {
                        cell += '"';
                        idx++;
                    } else if (!inQuotes && cell.trim() === '') {
                        inQuotes = true;
                        cell = '';
                    } else if (inQuotes) {
                        inQuotes = false;
                    } else {
                        cell += ch;
                    }
                } else if (!inQuotes && ch === useDelim) {
                    currentRow.push(normalizeBrToNewline(cell).trim());
                    cell = '';
                } else if (!inQuotes && ch === '\n') {
                    currentRow.push(normalizeBrToNewline(cell).trim());
                    if (currentRow.some(c => c !== '')) {
                        rows.push(currentRow);
                    }
                    currentRow = [];
                    cell = '';
                } else {
                    cell += ch;
                }
            }
            currentRow.push(normalizeBrToNewline(cell).trim());
            if (currentRow.some(c => c !== '')) {
                rows.push(currentRow);
            }

            // Also merge unquoted continuation/bullet lines preceding a delimited item row
            // (e.g. unquoted paragraph + ● bullets copied from Word/WhatsApp followed by `\t1\tJob\t378000`)
            if (delim && rows.some(r => r.length >= 2)) {
                const merged = [];
                let pendingDescLines = [];
                rows.forEach(r => {
                    if (r.length === 1 && r[0]) {
                        pendingDescLines.push(r[0]);
                    } else {
                        if (pendingDescLines.length > 0) {
                            r[0] = pendingDescLines.join('\n') + (r[0] ? '\n' + r[0] : '');
                            pendingDescLines = [];
                        }
                        merged.push(r);
                    }
                });
                if (pendingDescLines.length > 0) {
                    if (merged.length > 0 && pendingDescLines.every(l => !/\t/.test(l)) && pendingDescLines.some(l => /^[●•\-\*]/.test(l))) {
                        merged[merged.length - 1][0] += '\n' + pendingDescLines.join('\n');
                    } else {
                        pendingDescLines.forEach(l => merged.push([l]));
                    }
                }
                return merged;
            }
            return rows;
        }

        async function applyExcelPasteToInvoice() {
            const ta = document.getElementById('excel_paste_input');
            const raw = ta?.value || '';
            let rawRows = parseDelimitedClipboardRows(raw);
            if (!rawRows.length) return;

            const mode = document.querySelector('input[name="paste_mode"]:checked')?.value || 'replace';
            const insertInvoice = true;
            const saveCatalog = document.getElementById('paste_save_catalog') ? document.getElementById('paste_save_catalog').checked : true;
            const curHeadCode = document.getElementById('head_code_input')?.value?.trim() || '';
            const curHeadDesc = document.getElementById('head_desc_select')?.value?.trim() || '';

            const parsed = [];
            rawRows.forEach(clean => {
                if (!clean[0]) return;
                // Fallback when pasted as single-line space-separated columns (e.g. "A03942 Cost of Others Stores Tissue Box 1 200.00 Nos")
                if (clean.length === 1 && !String(clean[0]).includes('\n')) {
                    const mSpace = String(clean[0]).trim().match(/^([A-Z]\d{3,5})\s+(.+?)\s+(\d+(?:\.\d+)?)\s+([\d,]+(?:\.\d+)?)\s+([A-Za-z]+)$/i);
                    if (mSpace) {
                        const rowHead = mSpace[1].trim();
                        const midText = mSpace[2].trim();
                        const rowQty = parseFloat(mSpace[3]) || 1;
                        const rowPrice = parseFloat(mSpace[4].replace(/,/g, '')) || 0;
                        const rowUnit = mSpace[5].trim() || 'Nos';
                        parsed.push({
                            head_of_account: rowHead,
                            head_description: curHeadDesc || null,
                            name: midText,
                            qty: rowQty,
                            unit: rowUnit,
                            price: rowPrice
                        });
                        return;
                    }
                }
                // Detect 6-column Product Catalog paste: HeadCode | HeadDesc | ProductDesc | Qty | Rate | Unit
                if (clean.length >= 6 && /^[A-Z]\d{3,}/i.test(clean[0])) {
                    const rowHead = clean[0].trim();
                    const rowHeadDesc = (clean[1] || '').trim();
                    const rowDesc = (clean[2] || '').trim();
                    const rowQty = parseFloat(String(clean[3] || '1').replace(/,/g, '')) || 1;
                    const rowPrice = parseFloat(String(clean[4] || '0').replace(/,/g, '')) || 0;
                    const rowUnit = (clean[5] || 'Nos').trim() || 'Nos';
                    if (/^product description$/i.test(rowDesc) || /^head of account$/i.test(rowHead)) return;
                    if (rowDesc) {
                        parsed.push({ head_of_account: rowHead, head_description: rowHeadDesc, name: rowDesc, qty: rowQty, unit: rowUnit, price: rowPrice });
                    }
                    return;
                }

                let desc = clean[0];
                let qty = 1, unit = 'Nos', price = 0;

                if (clean.length === 2) {
                    price = parseFloat(clean[1].replace(/,/g, '')) || 0;
                } else if (clean.length === 3) {
                    qty = parseFloat(clean[1].replace(/,/g, '')) || 1;
                    price = parseFloat(clean[2].replace(/,/g, '')) || 0;
                } else if (clean.length >= 4) {
                    qty = parseFloat(clean[1].replace(/,/g, '')) || 1;
                    if (!isNaN(parseFloat(clean[2].replace(/,/g, ''))) && isNaN(parseFloat(clean[3].replace(/,/g, '')))) {
                        price = parseFloat(clean[2].replace(/,/g, '')) || 0;
                    } else {
                        unit = clean[2] || 'Nos';
                        price = parseFloat(clean[3].replace(/,/g, '')) || 0;
                    }
                }
                parsed.push({ head_of_account: curHeadCode || null, head_description: curHeadDesc || null, name: desc, qty, unit, price });
            });

            if (insertInvoice && parsed.length) {
                const tbody = document.getElementById('items-body');
                if (mode === 'replace' && tbody) {
                    tbody.innerHTML = '';
                }
                parsed.forEach(item => addProductRow(item.name, item.qty, item.unit, item.price));
            }

            if (saveCatalog && parsed.length) {
                const badge = document.getElementById('paste-catalog-status');
                try {
                    const catRes = await fetch(@json(route('products.import')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            items: parsed.map(p => ({
                                head_of_account: p.head_of_account || curHeadCode || null,
                                head_description: p.head_description || curHeadDesc || null,
                                name: p.name,
                                quantity: p.qty,
                                unit: p.unit,
                                unit_price: p.price
                            }))
                        })
                    });
                    const catJson = await catRes.json().catch(() => null);
                    if (catRes.ok && catJson && catJson.success) {
                        if (badge) {
                            badge.textContent = catJson.count > 0
                                ? `${catJson.count} item(s) saved to Product Catalog`
                                : 'Already in Product Catalog';
                            badge.classList.remove('hidden');
                        }
                        if (catJson.count > 0) {
                            const list = document.getElementById('catalog-items-list');
                            document.getElementById('catalog-empty-placeholder')?.remove();
                            if (list) {
                                parsed.forEach(p => {
                                    const row = document.createElement('div');
                                    row.className = 'catalog-pick-row flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-blue-50/70';
                                    row.setAttribute('data-search', ((p.name || '') + ' ' + (p.unit || 'Nos') + ' ' + (p.head_of_account || '')).toLowerCase());
                                    const headTag = p.head_of_account ? `<span class="inline-block px-1.5 py-0.5 rounded bg-blue-50 border border-blue-200 text-blue-800 text-[10px] font-extrabold mr-1">${escapeHtml(p.head_of_account)}</span>` : '';
                                    row.innerHTML = `<div class="min-w-0"><div class="text-xs font-bold text-slate-900 truncate">${headTag}${escapeHtml(p.name)}</div><div class="text-[11px] font-semibold text-slate-500">Unit: ${escapeHtml(p.unit || 'Nos')} &bull; Default Rate: PKR ${Number(p.price || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div></div><button type="button" class="bill-hbtn-primary shrink-0"><i class="fa-solid fa-plus"></i> Insert</button>`;
                                    row.querySelector('button').addEventListener('click', () => pickCatalogProduct(p.name, p.unit || 'Nos', Number(p.price || 0)));
                                    list.prepend(row);
                                });
                            }
                        }
                    } else if (badge) {
                        badge.textContent = catJson?.message || 'Catalog save failed';
                        badge.classList.remove('hidden');
                    }
                } catch (e) { console.warn('Catalog sync skipped', e); }
            }
        }

        function toggleExtraOptions() {
            document.getElementById('extra-dispatch-drawer')?.classList.toggle('hidden');
        }

        function openModalById(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.remove('hidden');
                el.classList.add('flex');
            }
        }

        function closeModalById(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
            }
        }

        function openFyHelpModal() { openModalById('fy-help-modal'); }
        function openCatalogModal() { openModalById('catalog-modal'); document.getElementById('catalog_search_input')?.focus(); }
        function openNewCompanyModal() { openModalById('new-company-modal'); document.getElementById('mc_name')?.focus(); }

        function openNewHeadModal() {
            const deptId = document.getElementById('department_select')?.value;
            if (!deptId) {
                window.erpPopup.warning('Please select a Department first before adding a new Budget Head.', {
                    onClose: () => document.getElementById('department_select')?.focus()
                });
                return;
            }
            openModalById('new-head-modal');
            document.getElementById('modal_head_name')?.focus();
        }

        async function submitNewHead() {
            const deptId = document.getElementById('department_select')?.value;
            const name = document.getElementById('modal_head_name')?.value.trim();
            const code = document.getElementById('modal_head_code')?.value.trim();
            const allocated_budget = parseFloat(document.getElementById('modal_head_budget')?.value) || 0;
            const msg = document.getElementById('new-head-msg');

            if (!deptId || !name) {
                msg.textContent = 'Department and Head Name are required.';
                msg.className = 'text-xs font-bold text-red-600';
                msg.classList.remove('hidden');
                return;
            }

            const codeNorm = (code || '').toUpperCase().replace(/[\s\-_]+/g, '');
            if (['A03807', 'A03809', 'A03305'].includes(codeNorm) || /\b(p\.?\s*o\.?\s*l|cng)\b/i.test(name)) {
                msg.textContent = 'POL Account Heads belong to POL Billing (/bills/create-pol) and cannot be added inside standard Create Bill.';
                msg.className = 'text-xs font-bold text-red-600';
                msg.classList.remove('hidden');
                return;
            }

            try {
                const res = await fetch(`/departments/${deptId}/budget-heads`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ head_name: name, head_code: code, original_budget: allocated_budget, released_budget: allocated_budget })
                });
                const data = await res.json();
                if (!res.ok || !data.id) {
                    throw new Error(data.message || 'Unable to create budget head.');
                }
                const headSel = document.getElementById('budget_head_select');
                const opt = new Option((data.code ? `[${data.code}] ` : '') + data.name, data.id, true, true);
                opt.setAttribute('data-code', data.code || '');
                opt.setAttribute('data-name', data.name || '');
                opt.setAttribute('data-released', data.allocated_budget ?? 0);
                opt.setAttribute('data-spent', '0');
                headSel.add(opt);
                handleBudgetHeadChange();
                document.getElementById('modal_head_name').value = '';
                document.getElementById('modal_head_code').value = '';
                document.getElementById('modal_head_budget').value = '';
                msg.classList.add('hidden');
                closeModalById('new-head-modal');
                window.erpPopup.success('Budget Head "' + (data.name || name) + '" has been created successfully.');
            } catch (err) {
                msg.textContent = err.message;
                msg.className = 'text-xs font-bold text-red-600';
                msg.classList.remove('hidden');
            }
        }

        async function submitNewCompany() {
            const name = document.getElementById('mc_name')?.value.trim();
            const vendor_type = document.getElementById('mc_vendor_type')?.value || 'ASPR';
            const vendor_number = document.getElementById('mc_vendor_no')?.value.trim();
            const ntn_number = document.getElementById('mc_ntn')?.value.trim();
            const strn_number = document.getElementById('mc_strn')?.value.trim();
            const sst_number = document.getElementById('mc_sst')?.value.trim();
            const msg = document.getElementById('new-company-msg');

            if (!name) {
                msg.textContent = 'Company / Vendor Name is required.';
                msg.className = 'text-xs font-bold text-red-600';
                msg.classList.remove('hidden');
                return;
            }

            try {
                const res = await fetch(@json(route('companies.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ name, vendor_type, vendor_number, agpr_vendor_no: vendor_number, ntn_number, strn_number, sst_number })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Unable to save vendor.');

                const co = data.company || data;
                const sel = document.getElementById('company_select');
                const opt = new Option(co.name || name, co.id || '', true, true);
                opt.setAttribute('data-name', co.name || name);
                opt.setAttribute('data-template-key', co.template_key || '');
                opt.setAttribute('data-vendor-type', co.vendor_type || vendor_type);
                opt.setAttribute('data-vendor-no', co.vendor_number || vendor_number);
                opt.setAttribute('data-ntn', co.ntn_number || ntn_number);
                opt.setAttribute('data-strn', co.strn_number || strn_number);
                opt.setAttribute('data-sst', co.sst_number || sst_number);
                sel.add(opt);
                updateCompanyDetails();
                if (typeof syncPolMode === 'function') syncPolMode();
                msg.classList.add('hidden');
                closeModalById('new-company-modal');
                window.erpPopup.success('Company / Vendor "' + (co.name || name) + '" has been created successfully.');
            } catch (err) {
                msg.textContent = err.message;
                msg.className = 'text-xs font-bold text-red-600';
                msg.classList.remove('hidden');
            }
        }

        function filterCatalogList(q) {
            const term = (q || '').trim().toLowerCase();
            document.querySelectorAll('#catalog-items-list .catalog-pick-row').forEach(el => {
                el.style.display = !term || el.dataset.search.includes(term) ? 'flex' : 'none';
            });
        }

        function pickCatalogProduct(name, unit, price) {
            const rows = document.querySelectorAll('#items-body tr.item-row');
            const emptyRow = Array.from(rows).find(r => !r.querySelector('.item-name-input')?.value.trim());
            if (emptyRow) {
                const nameEl = emptyRow.querySelector('.item-name-input');
                nameEl.value = name;
                autoResizeItemTextarea(nameEl);
                emptyRow.querySelector('.item-unit').value = unit || 'Nos';
                emptyRow.querySelector('.item-price').value = price || 0;
                onItemCellInput(emptyRow.querySelector('.item-price'));
            } else {
                addProductRow(name, 1, unit || 'Nos', price || 0);
            }
            closeModalById('catalog-modal');
        }

        function confirmCancelReturn(url) {
            if (!formDirty) {
                window.location.href = url;
                return;
            }
            window.erpPopup.warning('You have unsaved changes. Are you sure you want to leave?', {
                showCancel: true,
                confirmText: 'Leave Page',
                cancelText: 'Stay',
                onConfirm: () => { window.location.href = url; }
            });
        }

        function handleFormSubmitLock(e) {
            const btn = document.getElementById('submit_bill_btn');
            if (btn && btn.disabled) {
                e.preventDefault();
                return false;
            }

            const deptSel = document.getElementById('department_select');
            const headSel = document.getElementById('budget_head_select');
            if (!deptSel || !deptSel.value) {
                e.preventDefault();
                window.erpPopup.warning('Please select a Target Department before saving.', {
                    onClose: () => deptSel?.focus()
                });
                return false;
            }

            if (currentDeptHeads.length > 0 && (!headSel || !headSel.value)) {
                e.preventDefault();
                window.erpPopup.warning('Please select an active budgeted Head / Product before creating this bill.', {
                    onClose: () => headSel?.focus()
                });
                return false;
            }

            const nonPolVisible = !document.getElementById('non-pol-items-wrap')?.classList.contains('hidden');
            if (nonPolVisible) {
                const dups = checkDuplicateBillItems();
                if (dups.length > 0) {
                    e.preventDefault();
                    const firstGroup = dups[0];
                    const rowNums = firstGroup.map(g => 'Row ' + String(g.rowNum).padStart(2, '0')).join(' & ');
                    window.erpPopup.warning(`Duplicate Item Detected (${rowNums}: "${firstGroup[0].label}"). Please remove or merge duplicate item rows before submitting.`, {
                        onClose: () => firstGroup[1]?.ta?.focus()
                    });
                    return false;
                }
            }

            const netBill = parseFloat(window.currentBillNetPayable || 0) || 0;
            const pool = parseFloat(window.currentBillReleasedPool || 0) || 0;
            const selQtrLabel = document.getElementById('quarter_select')?.value || 'Selected Quarter';
            if (pool <= 0.009) {
                e.preventDefault();
                window.erpPopup.warning(`Is quarter (${selQtrLabel}) mein selected head / department ke liye koi bhi budget available nahi hai (PKR 0).`);
                return false;
            }
            if (netBill > (pool + 0.009)) {
                e.preventDefault();
                window.erpPopup.warning(`Account Head Budget Exceeded (${selQtrLabel}): Bill payable (PKR ${fmtMoney(netBill)}) exceeds available Released Budget Balance (PKR ${fmtMoney(pool)}).`);
                return false;
            }

            if (!isEditMode) {
                const compSel = document.getElementById('company_select');
                const compId = compSel?.value || '';
                const serialInfo = compId ? (companySerialMap[String(compId)] || null) : null;
                const billEl = document.getElementById('bill_number_input');
                const billNoVal = (billEl?.value || '').trim();
                if (!compId || !serialInfo) {
                    e.preventDefault();
                    window.erpPopup.warning('Please select a Billing Company / Vendor before creating this bill.', {
                        onClose: () => compSel?.focus()
                    });
                    return false;
                }
                if ((serialInfo.free_count || 0) <= 0) {
                    e.preventDefault();
                    window.erpPopup.warning(`Cannot create bill: No available Bill & Serial Numbers exist for "${serialInfo.company_name}". Please add Bill & Serial Numbers first in Master Data > Bill & Serial Number Management.`);
                    return false;
                }
                if (!billNoVal || !(serialInfo.free_bill_nos || []).includes(billNoVal)) {
                    e.preventDefault();
                    window.erpPopup.warning(`Bill No. "${billNoVal || '(empty)'}" is not an available stocked Bill Number for "${serialInfo.company_name}". Next available Bill No: ${serialInfo.next_bill_no || 'None'}.`, {
                        onClose: () => billEl?.focus()
                    });
                    return false;
                }
            }

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = isEditMode
                    ? '<i class="fa-solid fa-spinner fa-spin"></i> <span>Updating Bill...</span>'
                    : '<i class="fa-solid fa-spinner fa-spin"></i> <span>Submitting Bill...</span>';
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const invDateEl = document.getElementById('invoice_date_input');
            if (invDateEl) handleBillDateChange(invDateEl.value);

            if (isEditMode && initialHydrateState.quarter) {
                const qSel = document.getElementById('quarter_select');
                if (qSel) qSel.value = initialHydrateState.quarter;
            }

            if ((isEditMode || initialHydrateState.has_old) && parseFloat(initialHydrateState.gst_amount || 0) > 0) {
                const grossInit = Array.from(document.querySelectorAll('#items-body tr.item-row')).reduce((acc, tr) => {
                    return acc + ((parseFloat(tr.querySelector('.item-qty')?.value) || 0) * (parseFloat(tr.querySelector('.item-price')?.value) || 0));
                }, 0);
                const r = parseFloat(initialHydrateState.gst_rate || 0) || 0;
                const a = parseFloat(initialHydrateState.gst_amount || 0) || 0;
                if (Math.abs(a - Math.round((grossInit * r) * 100) / 10000) > 0.05) {
                    lastGstSource = 'amount';
                }
            }

            updateDepartmentDetails(true);
            updateCompanyDetails(false);
            document.querySelectorAll('.bill-cell-textarea.item-name-input').forEach(autoResizeItemTextarea);
            updateItemsRowMeta();
            syncHeadOfAccountHidden();
            if (typeof window.calcTotals === 'function') window.calcTotals();
            formDirty = false;

            const billNoField = document.getElementById('bill_number_input');
            if (billNoField) {
                billNoField.addEventListener('input', () => applyBillNoFieldStyle(billNoField));
                billNoField.addEventListener('change', () => applyBillNoFieldStyle(billNoField));
                applyBillNoFieldStyle(billNoField);
            }

            const excelTa = document.getElementById('excel_paste_input');
            if (excelTa) {
                excelTa.addEventListener('paste', () => setTimeout(() => applyExcelPasteToInvoice(), 40));
            }
        });
    </script>

    @include('bills.partials.pol_billing_engine')
</x-app-layout>
