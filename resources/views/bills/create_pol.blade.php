<x-app-layout>
    @php
        $isEdit = isset($bill) && $bill->exists;
        $returnTo = old('return_to', request()->query('return_to', ''));
        $selectedCompanyId = old('company_id', $isEdit ? ($bill->company_id ?? $polCompany?->id ?? '') : ($polCompany?->id ?? ''));
        $selectedCompany = $companies->firstWhere('id', $selectedCompanyId) ?? ($isEdit ? $bill->company : $polCompany) ?? $polCompany;
        $initialVendorType = old('vendor_type', $isEdit ? ($bill->vendor_type ?: 'AGPR') : (($selectedCompany?->vendor_type === 'AG Sindh' || (empty($selectedCompany?->vendor_no) && !empty($selectedCompany?->vendor_ag_sindh))) ? 'AG Sindh' : 'AGPR'));
        $initialVendorNo = old('vendor_number', $isEdit ? ($bill->vendor_number ?: $bill->agpr_vendor_no) : ($selectedCompany?->vendor_no ?? ($selectedCompany?->vendor_ag_sindh ?? '')));
        $initialNtn = old('ntn_number', $isEdit ? ($bill->ntn_number ?? '') : ($selectedCompany?->ntn ?? ''));
        $initialStrn = old('strn_number', $isEdit ? ($bill->strn_number ?? '') : ($selectedCompany?->gst ?? ''));
        $initialSst = old('sst_number', $isEdit ? ($bill->sst_number ?? '') : ($selectedCompany?->sst ?? ''));

        $initialInvoiceDate = old('invoice_date', $isEdit && $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('Y-m-d') : date('Y-m-d'));
        $initMonth = (int) date('n', strtotime($initialInvoiceDate));
        $autoQuarter = match (true) {
            $initMonth >= 7 && $initMonth <= 9 => '1st Qtr',
            $initMonth >= 10 && $initMonth <= 12 => '2nd Qtr',
            $initMonth >= 1 && $initMonth <= 3 => '3rd Qtr',
            default => '4th Qtr',
        };
        $initialQuarter = old('quarter', $isEdit ? ($bill->quarter ?: $autoQuarter) : $autoQuarter);
        $initialBudgetHeadId = old('budget_head_id', $isEdit ? ($bill->budget_head_id ?? '') : '');
        $rawInitStatus = old('status', $isEdit ? ($bill->status ?: 'approved') : 'approved');
        $initialBillStatus = in_array($rawInitStatus, ['pending', 'draft'], true)
            ? 'pending'
            : (in_array($rawInitStatus, ['paid', 'printed'], true) ? $rawInitStatus : 'approved');
    @endphp

    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + CREATE NEW POL BILL
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .pol-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .pol-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .pol-page *::before,
        .pol-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }

        .pol-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .pol-shell {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Lock PDF Master Header Banner */
        .pol-master-banner {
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
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .pol-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .pol-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }

        @media (min-width: 768px) {
            .pol-banner-secretariat {
                display: block;
            }
        }

        .pol-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }

        .pol-header-icon {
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

        .pol-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }

        .pol-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }

        .pol-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }

        .pol-header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }

        .pol-hbtn-white {
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            color: #0b2863;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }

        .pol-hbtn-orange {
            background: linear-gradient(180deg, #FF9800 0%, #F57C00 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            border-radius: 9px;
            padding: 8px 15px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.22);
        }

        /* Lock PDF Cards */
        .pol-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: visible;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .pol-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            min-height: 40px;
            overflow: hidden;
        }

        .pol-tab-left {
            display: flex;
            align-items: stretch;
            flex-shrink: 0;
        }

        .pol-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }

        .pol-tab-circle {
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

        .pol-curved-tab-cap {
            width: 24px;
            height: 40px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .pol-card-body {
            padding: 13px 15px 14px;
            background: #ffffff;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            flex: 1;
            min-width: 0;
        }

        .pol-field-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #334155;
            letter-spacing: 0.01em;
            margin-bottom: 4px;
            white-space: nowrap;
        }

        .pol-input,
        .pol-select {
            width: 100%;
            height: 36px;
            background: #ffffff;
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
        }
        .pol-select {
            padding-right: 28px;
            text-overflow: ellipsis;
        }

        .pol-input:focus,
        .pol-select:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.13);
        }

        .erp-main-content .pol-input.is-bill-has-no,
        .pol-input.is-bill-has-no {
            border-color: #16A34A !important;
            background-color: #F0FDF4 !important;
            color: #15803D !important;
            font-weight: 800 !important;
            text-align: center;
        }
        .erp-main-content .pol-input.is-bill-has-no:focus,
        .pol-input.is-bill-has-no:focus {
            border-color: #15803D !important;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.16) !important;
        }
        .erp-main-content .pol-input.is-bill-empty,
        .pol-input.is-bill-empty {
            border-color: #DC2626 !important;
            background-color: #FEF2F2 !important;
            color: #B91C1C !important;
            font-weight: 800 !important;
            text-align: center;
        }
        .erp-main-content .pol-input.is-bill-empty::placeholder,
        .pol-input.is-bill-empty::placeholder {
            color: #DC2626 !important;
            opacity: 0.76;
            font-weight: 600;
        }
        .erp-main-content .pol-input.is-bill-empty:focus,
        .pol-input.is-bill-empty:focus {
            border-color: #DC2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.16) !important;
        }

        .pol-top-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }
        @media (min-width: 1024px) {
            .pol-top-row {
                grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
            }
        }
        .pol-ctx-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }
        @media (min-width: 640px) {
            .pol-ctx-grid {
                grid-template-columns: repeat(12, minmax(0, 1fr));
            }
            .pol-span-12 { grid-column: span 12 / span 12; min-width: 0; }
            .pol-span-9 { grid-column: span 9 / span 9; min-width: 0; }
            .pol-span-8 { grid-column: span 8 / span 8; min-width: 0; }
            .pol-span-7 { grid-column: span 7 / span 7; min-width: 0; }
            .pol-span-6 { grid-column: span 6 / span 6; min-width: 0; }
            .pol-span-5 { grid-column: span 5 / span 5; min-width: 0; }
            .pol-span-4 { grid-column: span 4 / span 4; min-width: 0; }
            .pol-span-3 { grid-column: span 3 / span 3; min-width: 0; }
            .pol-span-2 { grid-column: span 2 / span 2; min-width: 0; }
        }
        .pol-serial-tip-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .pol-serial-tip-btn {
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
        .pol-serial-tip-btn.is-danger { background: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }
        .pol-serial-tip-btn.is-ok { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .pol-serial-tip-btn.is-muted { background: #F1F5F9; color: #64748B; border: 1px solid #CBD5E1; }
        .pol-serial-tip-pop {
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
        .pol-serial-tip-wrap:hover .pol-serial-tip-pop,
        .pol-serial-tip-btn:focus .pol-serial-tip-pop {
            display: block;
        }

        /* Status Toggle Pill (Generated / Pending) */
        .pol-status-wrap {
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

        .pol-status-btn {
            flex: 1 1 auto;
            min-width: 0;
            height: 28px;
            padding: 0 10px;
            border-radius: 6px;
            border: none;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.15s ease;
            white-space: nowrap;
            background: transparent;
            color: #64748B;
        }

        .pol-status-btn.active-generated {
            background: #16A34A;
            color: #FFFFFF;
            box-shadow: 0 2px 5px rgba(22, 163, 74, 0.25);
        }

        .pol-status-btn.active-pending {
            background: #F59E0B;
            color: #FFFFFF;
            box-shadow: 0 2px 5px rgba(245, 158, 11, 0.25);
        }

        /* Lock PDF Wave Compliance Cards */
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
            gap: 6px;
            margin-top: 10px;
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
            padding: 11px 3px 17px;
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

        .bill-comp-k {
            position: relative;
            z-index: 2;
            font-size: 12.5px;
            font-weight: 800;
            margin: 2px 0px;
            line-height: 1.2;
            letter-spacing: -0.015em;
            white-space: nowrap;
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

        .tr-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .tr-act-btn:hover { transform: scale(1.07); filter: brightness(0.95); }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }
    </style>

    <div class="pol-page">
        <div class="pol-shell">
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

            <!-- Lock PDF Master Header Banner -->
            <div class="pol-master-banner">
                <svg class="pol-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="pol-banner-secretariat" aria-hidden="true">
                    <svg width="200" height="74" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="pol-header-left">
                    <div class="pol-header-icon" aria-hidden="true">
                        <x-master-icon type="pol_bill" />
                    </div>
                    <div class="pol-banner-divider"></div>
                    <div>
                        <h1 class="pol-title">{{ $isEdit ? 'Edit POL Bill #' . $bill->bill_number : 'Create New POL Bill' }}</h1>
                        <p class="pol-subtitle">POL Billing System &bull; Fuel Consumption Billing For Departments / Organizations</p>
                    </div>
                </div>

                <div class="pol-header-actions">
                    <a href="{{ route('fuel-rates.index') }}" class="pol-hbtn-white">
                        <i class="fa-solid fa-sliders"></i>
                        <span>Daily Fuel Rates</span>
                    </a>
                    <a href="{{ route('bills.ready-to-print') }}" class="pol-hbtn-orange">
                        <i class="fa-solid fa-print"></i>
                        <span>Ready-to-Print Queue</span>
                    </a>
                </div>
            </div>

            <form action="{{ $isEdit ? route('bills.update', $bill) : route('bills.store') }}" method="POST" enctype="multipart/form-data" id="bill-form" onsubmit="return validateAndSubmitPol(event)">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                <input type="hidden" name="return_to" value="{{ $returnTo }}">

                <span id="organization_resolved_text" class="hidden"></span>
                <input type="hidden" name="status" id="bill_status_input" value="{{ $initialBillStatus }}">
                <input type="hidden" name="head_of_account" id="head_of_account_hidden" value="{{ old('head_of_account', $isEdit ? ($bill->head_of_account ?? 'POL (Petrol, Oil & Lubricants)') : 'POL (Petrol, Oil & Lubricants)') }}">
                <input type="hidden" name="head_code" id="head_code_input" value="{{ old('head_code', $isEdit ? ($bill->head_code ?? '') : '') }}">
                <input type="hidden" name="head_description" id="head_description_input" value="{{ old('head_description', $isEdit ? ($bill->head_description ?? 'POL (Petrol, Oil & Lubricants)') : 'POL (Petrol, Oil & Lubricants)') }}">
                <input type="hidden" name="tax_type" id="tax_type_select" value="without_tax">
                <input type="hidden" name="gst_rate" id="gst_rate" value="0">
                <input type="hidden" name="gst_amount" id="gst_amount" value="0.00">
                <input type="hidden" id="deduction_rate" value="0">
                <input type="hidden" name="tax_deduction" id="tax_deduction" value="0">
                <input type="hidden" id="company_vendor_type" name="vendor_type" value="{{ $initialVendorType }}">
                <input type="hidden" id="company_vendor_no" name="vendor_number" value="{{ $initialVendorNo }}">
                <input type="hidden" id="company_agpr_no" name="agpr_vendor_no" value="{{ $initialVendorNo }}">
                <input type="hidden" id="company_ntn" name="ntn_number" value="{{ $initialNtn }}">
                <input type="hidden" id="company_strn" name="strn_number" value="{{ $initialStrn }}">
                <input type="hidden" id="company_sst" name="sst_number" value="{{ $initialSst }}">

                <!-- Top Context & Budget Compliance Row -->
                <div class="pol-top-row">
                    <!-- Left: Department & Vendor Context -->
                    <div class="pol-card">
                        <div class="pol-section-bar">
                            <div class="pol-tab-left">
                                <div class="pol-curved-tab">
                                    <span class="pol-tab-circle"><i class="fa-solid fa-building"></i></span>
                                    <span>Department, Vendor &amp; Bill Context</span>
                                </div>
                                <svg class="pol-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                </svg>
                            </div>
                        </div>

                        <div class="pol-card-body">
                            <div class="pol-ctx-grid">
                                <!-- Row 1: Cost Centre + Organization / Department * -->
                                <div class="pol-span-3">
                                    <label class="pol-field-label" for="cost_center_input">Cost Centre</label>
                                    <input type="text" name="cost_center" id="cost_center_input" value="{{ old('cost_center', $isEdit ? ($bill->cost_center ?? '') : '') }}"
                                           placeholder="e.g. KA-6914" class="pol-input">
                                </div>
                                <div class="pol-span-9">
                                    <label class="pol-field-label" for="department_select">Department Name <span class="text-red-600">*</span></label>
                                    <select name="department_id" id="department_select" required onchange="window.polQuarterManuallyChanged = false; updateDepartmentDetails()" class="pol-select">
                                        <option value="">-- Select Department --</option>
                                        @foreach($departments as $dept)
                                            @php
                                                $isEditingThisDept = $isEdit && (int) $bill->department_id === (int) $dept->id;
                                                $billBackAmount = $isEditingThisDept ? (float) ($bill->net_amount ?? 0) : 0.0;
                                                $editingPolHeadId = $isEditingThisDept
                                                    ? (int) ($bill->budget_head_id ?? 0)
                                                    : null;
                                                $editingQtrNum = ($isEditingThisDept && !empty($bill->quarter))
                                                    ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($bill->quarter)
                                                    : null;
                                                $uniqueDeptHeads = \App\Models\DepartmentBudgetHead::consolidateUniqueHeads($dept->budgetHeads, $editingPolHeadId);
                                                $polHeadsJson = $uniqueDeptHeads
                                                    ->filter(fn ($h) => $h->isPolHead() || ($editingPolHeadId && (int) $h->id === $editingPolHeadId))
                                                    ->map(function ($h) use ($dept, $bill, $isEditingThisDept, $editingPolHeadId, $billBackAmount, $editingQtrNum) {
                                                        $primaryQtrNum = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($h->quarter)
                                                            ?? ($h->quarters
                                                                ->sortByDesc(fn ($q) => (float) ($q->released_budget ?? 0) + (float) ($q->original_budget ?? 0))
                                                                ->first()?->quarter_number ?? 1);
                                                        $primaryQtrLabel = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel(max(1, min(4, (int) $primaryQtrNum)));
                                                        $headRel = (float) ($h->released_budget ?? 0);
                                                        $headSpent = (float) ($h->expenditure ?? 0);
                                                        $isSameHead = $isEditingThisDept && $editingPolHeadId > 0 && (int) $h->id === $editingPolHeadId;
                                                        if ($isSameHead) {
                                                            $headSpent = max(0, $headSpent - $billBackAmount);
                                                        }
                                                        $headBal = $isSameHead ? max(0, $headRel - $headSpent) : (float) ($h->released_balance ?? 0);
                                                        $billsByQ = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
                                                        foreach ($dept->bills->where('budget_head_id', $h->id)->where('status', '!=', 'cancelled') as $hb) {
                                                            if ($isSameHead && $bill && (int) $hb->id === (int) $bill->id) {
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
                                                            'released_budget' => $headRel,
                                                            'spent' => $headSpent,
                                                            'released_balance' => $headBal,
                                                            'quarter' => $primaryQtrLabel,
                                                            'max_one_bill_limit' => $h->max_one_bill_limit !== null ? (float) $h->max_one_bill_limit : null,
                                                            'quarters' => $h->quarters->mapWithKeys(function ($q) use ($h, $isSameHead, $billBackAmount, $editingQtrNum, $billsByQ, $headBal) {
                                                                $qn = (int) $q->quarter_number;
                                                                $qRel = (float) ($q->released_budget ?? 0);
                                                                $qSpent = max((float) ($q->expenditure ?? 0), (float) ($billsByQ[$qn] ?? 0.0));
                                                                $cumRelUpToQ = (float) $h->quarters->where('quarter_number', '<=', $qn)->sum('released_budget');
                                                                $cumStoredExpUpToQ = (float) $h->quarters->where('quarter_number', '<=', $qn)->sum('expenditure');
                                                                if ($isSameHead && $editingQtrNum !== null && $qn >= (int) $editingQtrNum) {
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
                                            @endphp
                                            <option value="{{ $dept->id }}"
                                                    data-name="{{ $dept->name }}"
                                                    data-code="{{ $dept->code }}"
                                                    data-cost-center="{{ $dept->cost_center ?? '' }}"
                                                    data-available="{{ $dept->availableReleasedBudget() }}"
                                                    data-comm-applicable="{{ $dept->commission_applicable ? '1' : '0' }}"
                                                    data-comm-type="{{ $dept->commission_type ?? 'percentage' }}"
                                                    data-comm-basis="{{ $dept->commission_basis ?? 'bill_amount' }}"
                                                    data-comm-rate="{{ (float) ($dept->commission_rate ?? 0) }}"
                                                    data-comm-fixed="{{ (float) ($dept->commission_fixed_amount ?? 0) }}"
                                                    data-heads='@json($polHeadsJson)'
                                                    {{ (string) old('department_id', $selectedDeptId) === (string) $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }} {{ $dept->code ? "({$dept->code})" : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Row 2: Quarter (same width as Cost Centre) + POL Account Head (same width as Organization) -->
                                <div class="pol-span-3">
                                    <label class="pol-field-label" for="quarter_select">Quarter</label>
                                    <select name="quarter" id="quarter_select" onchange="window.polQuarterManuallyChanged = true; refreshPolHeadOptions()" class="pol-select" style="font-size:12px;padding:0 20px 0 8px;">
                                        <option value="1st Qtr" {{ $initialQuarter === '1st Qtr' ? 'selected' : '' }}>1st Qtr</option>
                                        <option value="2nd Qtr" {{ $initialQuarter === '2nd Qtr' ? 'selected' : '' }}>2nd Qtr</option>
                                        <option value="3rd Qtr" {{ $initialQuarter === '3rd Qtr' ? 'selected' : '' }}>3rd Qtr</option>
                                        <option value="4th Qtr" {{ $initialQuarter === '4th Qtr' ? 'selected' : '' }}>4th Qtr</option>
                                    </select>
                                </div>
                                <div class="pol-span-9">
                                    <label class="pol-field-label" for="budget_head_select">POL Account Head</label>
                                    <select name="budget_head_id" id="budget_head_select" onchange="handleBudgetHeadChange()" class="pol-select">
                                        <option value="">-- Optional Head --</option>
                                    </select>
                                </div>

                                <!-- Row 3: Vendor Name + Bill # * + Bill Date * -->
                                <div class="pol-span-6">
                                    <label class="pol-field-label" for="company_select">Vendor Name</label>
                                    <select name="company_id" id="company_select" onchange="updatePolCompanyContext(true)" class="pol-select">
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}"
                                                    data-name="{{ $company->name }}"
                                                    data-template-key="{{ $company->original_template_key ?? ($company->invoice_template ?? '') }}"
                                                    data-vendor-type="{{ $company->vendor_type ?? (!empty($company->vendor_no) ? 'AGPR' : (!empty($company->vendor_ag_sindh) ? 'AG Sindh' : 'ASPR')) }}"
                                                    data-vendor-no="{{ $company->vendor_no ?? ($company->vendor_ag_sindh ?? '') }}"
                                                    data-ntn="{{ $company->ntn ?? '' }}"
                                                    data-strn="{{ $company->gst ?? '' }}"
                                                    data-sst="{{ $company->sst ?? '' }}"
                                                    {{ (string) $selectedCompanyId === (string) $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="pol-span-3">
                                    <label class="pol-field-label" for="bill_number_input" style="display:flex;align-items:center;justify-content:flex-start;gap:5px;min-height:18px;">
                                        <span id="pol_company_serial_status" class="pol-serial-tip-wrap"></span>
                                        <span>Bill # <span class="text-red-600">*</span></span>
                                    </label>
                                    <input type="text" name="bill_number" id="bill_number_input" required
                                           placeholder="Auto #"
                                           value="{{ old('bill_number', $isEdit ? ($bill->bill_number ?? '') : ($suggestedBillNumber ?? '')) }}" class="pol-input text-center {{ trim((string) old('bill_number', $isEdit ? ($bill->bill_number ?? '') : ($suggestedBillNumber ?? ''))) !== '' ? 'is-bill-has-no' : 'is-bill-empty' }}">
                                </div>
                                <div class="pol-span-3">
                                    <label class="pol-field-label" for="invoice_date_input">Bill Date <span class="text-red-600">*</span></label>
                                    <input type="date" name="invoice_date" id="invoice_date_input" required
                                           value="{{ $initialInvoiceDate }}" onchange="handlePolBillDateChange(this.value)"
                                           style="font-size:12px;padding:0 7px;" class="pol-input">
                                </div>
                                <div class="pol-span-5">
                                    <label class="pol-field-label" style="display:flex;align-items:center;min-height:18px;">Bill Status</label>
                                    <div class="pol-status-wrap" role="group" aria-label="Bill Status">
                                        <button type="button" id="pol_status_btn_approved"
                                                onclick="setPolBillStatus('approved')"
                                                class="pol-status-btn {{ $initialBillStatus !== 'pending' ? 'active-generated' : '' }}">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Generated</span>
                                        </button>
                                        <button type="button" id="pol_status_btn_pending"
                                                onclick="setPolBillStatus('pending')"
                                                class="pol-status-btn {{ $initialBillStatus === 'pending' ? 'active-pending' : '' }}">
                                            <i class="fa-solid fa-clock"></i>
                                            <span>Pending</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Lock PDF Budget Compliance Cards -->
                    <div class="pol-card" id="budget-alert-box">
                        <div class="pol-section-bar">
                            <div class="pol-tab-left">
                                <div class="pol-curved-tab">
                                    <span class="pol-tab-circle"><i class="fa-solid fa-layer-group"></i></span>
                                    <span>Budget Compliance</span>
                                </div>
                                <svg class="pol-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                                </svg>
                            </div>
                        </div>

                        <div class="pol-card-body flex flex-col justify-between gap-2.5">
                            <div id="budget-alert-banner" class="bill-comp-alert-box">
                                <span id="budget-alert-text">Please select a target organization to verify available Released Budget.</span>
                            </div>

                            <div class="bill-comp-grid" style="margin-top: 0;">
                                <div class="bill-comp-tile bill-comp-blue">
                                    <div class="bill-comp-icon" aria-hidden="true"><i class="fa-solid fa-landmark"></i></div>
                                    <span class="bill-comp-k text-[#173870]">Released Budget</span>
                                    <span id="comp-avail" class="bill-comp-v text-[#0b2863] tabular-nums">PKR 0.00</span>
                                    <svg class="bill-comp-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                                    </svg>
                                </div>
                                <div class="bill-comp-tile bill-comp-amber">
                                    <div class="bill-comp-icon" aria-hidden="true"><i class="fa-solid fa-gas-pump"></i></div>
                                    <span class="bill-comp-k text-[#B94E00]">This POL Bill</span>
                                    <span id="comp-bill" class="bill-comp-v text-[#7C2D12] tabular-nums">PKR 0.00</span>
                                    <svg class="bill-comp-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.65"/>
                                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.95"/>
                                    </svg>
                                </div>
                                <div id="comp-rem-tile" class="bill-comp-tile bill-comp-green">
                                    <div class="bill-comp-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></div>
                                    <span id="comp-rem-label" class="bill-comp-k text-[#315D32]">Remaining Budget</span>
                                    <span id="comp-rem" class="bill-comp-v text-[#1B4332] tabular-nums">PKR 0.00</span>
                                    <svg id="comp-rem-wave" class="bill-comp-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                                    </svg>
                                </div>
                            </div>

                            @include('bills.partials.commission_and_limit_widget')
                        </div>
                    </div>
                </div>

                <!-- Standalone POL Sheet Card -->
                <div class="mb-4">
                    @include('bills.partials.pol_invoice_sheet', ['standalonePolMode' => true])
                </div>

                <!-- Bottom Action Bar (Save Draft / Approve & Submit / Print) -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <a href="{{ route('bills.ready-to-print') }}"
                       style="background:#ffffff;border:1.5px solid #9DC0EC;color:#0B2863;border-radius:10px;padding:10px 18px;font-size:13.5px;font-weight:700;display:inline-flex;align-items:center;gap:8px;text-decoration:none;box-shadow:0 2px 6px rgba(11,40,99,0.08);">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Cancel &amp; Return</span>
                    </a>

                    <div class="flex flex-wrap items-center gap-2.5">
                        @if($returnTo === 'print_studio' && $isEdit)
                            <a href="{{ route('bills.invoice-design', $bill) }}"
                               style="background:#FFFFFF;border:1.5px solid #9DC0EC;color:#0B2863;border-radius:10px;padding:10px 18px;font-size:13px;font-weight:800;display:inline-flex;align-items:center;gap:7px;text-decoration:none;">
                                <i class="fa-solid fa-print"></i>
                                <span>Back to Print Studio</span>
                            </a>
                        @else
                            <button type="button" onclick="submitPolWithStatus('pending')"
                                    style="background:#FFFFFF;border:1.5px solid #F59E0B;color:#B45309;border-radius:10px;padding:10px 18px;font-size:13px;font-weight:800;display:inline-flex;align-items:center;gap:7px;cursor:pointer;">
                                <i class="fa-solid fa-clock"></i>
                                <span>Save Draft</span>
                            </button>
                        @endif
                        <button type="button" onclick="submitPolWithStatus(document.getElementById('bill_status_input')?.value || 'approved')" id="pol_approve_btn"
                                style="background:linear-gradient(180deg,#16A34A 0%,#15803D 100%);border:1.5px solid #166534;color:#FFFFFF;border-radius:10px;padding:10px 22px;font-size:13.5px;font-weight:800;display:inline-flex;align-items:center;gap:8px;cursor:pointer;box-shadow:0 4px 12px rgba(21,128,61,0.28);">
                            <i class="fa-solid fa-check"></i>
                            <span>{{ $returnTo === 'print_studio' && $isEdit ? 'Save & Return to Print Studio' : ($isEdit ? 'Update POL Bill' : 'Approve & Submit POL Bill') }}</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const polIsEditMode = @json($isEdit);
        window.polQuarterManuallyChanged = Boolean(polIsEditMode);
        const polCompanySerialMap = @json($companySerialMap ?? []);
        let currentGross = 0;
        let lastGstSource = 'rate';
        let lastDeductionSource = 'amount';
        let activeHeadBalance = null;

        function fmtMoney(n) {
            const v = Number(n || 0);
            const r = v < 0 ? -Math.round(Math.abs(v)) : Math.round(v);
            return r.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        }

        function handlePolBillDateChange(dateStr) {
            if (!dateStr) return;
            const d = new Date(dateStr + 'T00:00:00');
            if (isNaN(d.getTime())) return;
            if (!window.polQuarterManuallyChanged) {
                const m = d.getMonth() + 1;
                let q = '4th Qtr';
                if (m >= 7 && m <= 9) q = '1st Qtr';
                else if (m >= 10 && m <= 12) q = '2nd Qtr';
                else if (m >= 1 && m <= 3) q = '3rd Qtr';
                const qSel = document.getElementById('quarter_select');
                if (qSel) qSel.value = q;
            }
            if (typeof refreshPolHeadOptions === 'function') refreshPolHeadOptions(true);
        }

        function parsePolQuarterNum(raw) {
            const qStr = String(raw || '').toLowerCase().trim();
            if (!qStr) return null;
            if (qStr.includes('1st') || qStr.includes('q1') || qStr === '1') return 1;
            if (qStr.includes('2nd') || qStr.includes('q2') || qStr === '2') return 2;
            if (qStr.includes('3rd') || qStr.includes('q3') || qStr === '3') return 3;
            if (qStr.includes('4th') || qStr.includes('q4') || qStr === '4') return 4;
            return null;
        }

        function getPolHeadMetricsForQuarter(h, qNum) {
            const qMap = h && h.quarters ? h.quarters : null;
            const hasQuarterMap = Boolean(qMap && Object.keys(qMap).length > 0);
            const rel = Number(h.released_budget ?? h.allocated_budget ?? 0);
            const spent = Number(h.spent || 0);
            const bal = h.released_balance !== undefined ? Math.max(0, Number(h.released_balance || 0)) : Math.max(0, rel - spent);

            if (qNum !== null) {
                if (hasQuarterMap) {
                    const qData = qMap[qNum] ?? qMap[String(qNum)] ?? null;
                    if (qData) {
                        const qRel = Number(qData.released_budget || 0);
                        const qSpent = Number(qData.spent || 0);
                        const qBal = Math.min(bal, Math.max(0, qData.released_balance !== undefined ? Number(qData.released_balance || 0) : (qRel - qSpent)));
                        return { rel: qRel, spent: qSpent, bal: qBal, hasQuarterEntry: qRel > 0.009 || qBal > 0.009 };
                    }
                    // POL Head has budgets recorded in OTHER quarter(s), not in selected quarter -> PKR 0
                    return { rel: 0, spent: 0, bal: 0, hasQuarterEntry: false };
                }

                const pqNum = parsePolQuarterNum(h.quarter);
                if (pqNum !== null && pqNum !== qNum) {
                    return { rel: 0, spent: 0, bal: 0, hasQuarterEntry: false };
                }
            }
            return { rel, spent, bal, hasQuarterEntry: rel > 0.009 || bal > 0.009 };
        }

        function getPolHeadMetrics(h) {
            const qNum = parsePolQuarterNum(document.getElementById('quarter_select')?.value || '');
            return getPolHeadMetricsForQuarter(h, qNum);
        }

        function populatePolHeadOptions(preserveSelection = false) {
            const deptSel = document.getElementById('department_select');
            const headSel = document.getElementById('budget_head_select');
            if (!deptSel || !headSel) return;
            const prevVal = preserveSelection ? (headSel.value || '') : '';
            const opt = deptSel.options[deptSel.selectedIndex];
            const activeQtrLabel = document.getElementById('quarter_select')?.value || 'Selected Quarter';
            headSel.innerHTML = '<option value="">-- Optional Head --</option>';

            if (opt && opt.value) {
                let heads = [];
                try { heads = JSON.parse(opt.getAttribute('data-heads') || '[]'); } catch (e) { heads = []; }
                let qtrPoolTotal = 0;
                heads.forEach(h => {
                    const m = getPolHeadMetrics(h);
                    qtrPoolTotal += Math.max(0, m.bal);
                    const o = document.createElement('option');
                    o.value = h.id;
                    if (m.bal <= 0.009) {
                        o.style.color = '#DC2626';
                        o.textContent = `🔒 ` + (h.code ? `[${h.code}] ` : '') + (h.name || 'Budget Head') + ` (No Budget in ${activeQtrLabel} — PKR 0)`;
                    } else {
                        o.textContent = (h.code ? `[${h.code}] ` : '') + (h.name || 'Budget Head') + ` — Avail: PKR ${fmtMoney(m.bal)}`;
                    }
                    o.setAttribute('data-code', h.code || '');
                    o.setAttribute('data-name', h.name || '');
                    o.setAttribute('data-released', m.rel);
                    o.setAttribute('data-spent', m.spent);
                    o.setAttribute('data-balance', m.bal);
                    o.setAttribute('data-quarter', h.quarter || '');
                    o.setAttribute('data-max-bill-limit', h.max_one_bill_limit ?? '');
                    if (prevVal && String(h.id) === String(prevVal)) o.selected = true;
                    headSel.appendChild(o);
                });
                window.polQuarterTotalPool = heads.length > 0 ? qtrPoolTotal : null;
            } else {
                window.polQuarterTotalPool = null;
            }
            handleBudgetHeadChange();
        }

        function refreshPolHeadOptions(preserveSelection = true) {
            populatePolHeadOptions(preserveSelection);
        }

        function updateDepartmentDetails(isInitialHydrate = false) {
            const deptSel = document.getElementById('department_select');
            const ccInput = document.getElementById('cost_center_input');
            const opt = deptSel?.options[deptSel.selectedIndex];
            activeHeadBalance = null;
            if (opt && opt.value) {
                const cc = opt.getAttribute('data-cost-center') || opt.getAttribute('data-code') || '';
                if (ccInput && cc) ccInput.value = cc;

                const shouldPreserveQuarter = (isInitialHydrate && (polIsEditMode || @json(!empty(old('quarter'))))) || window.polQuarterManuallyChanged;
                if (!shouldPreserveQuarter) {
                    let heads = [];
                    try { heads = JSON.parse(opt.getAttribute('data-heads') || '[]'); } catch (e) { heads = []; }
                    const qSel = document.getElementById('quarter_select');
                    if (qSel && heads.length > 0) {
                        const quarterOrder = [
                            { num: 1, label: '1st Qtr' },
                            { num: 2, label: '2nd Qtr' },
                            { num: 3, label: '3rd Qtr' },
                            { num: 4, label: '4th Qtr' },
                        ];
                        const firstActiveQ = quarterOrder.find(q =>
                            heads.some(h => getPolHeadMetricsForQuarter(h, q.num).bal > 0.009)
                        ) || quarterOrder.find(q =>
                            heads.some(h => getPolHeadMetricsForQuarter(h, q.num).hasQuarterEntry)
                        );
                        if (firstActiveQ) {
                            qSel.value = firstActiveQ.label;
                        }
                    }
                }
            }
            populatePolHeadOptions(false);
            if (typeof syncOrganizationBadgeFromDept === 'function') syncOrganizationBadgeFromDept();
            if (typeof calcTotals === 'function') calcTotals();
        }

        function handleBudgetHeadChange() {
            const headSel = document.getElementById('budget_head_select');
            const opt = headSel?.options[headSel.selectedIndex];
            const codeEl = document.getElementById('head_code_input');
            const descEl = document.getElementById('head_description_input');
            const subjEl = document.getElementById('head_of_account_hidden');
            if (opt && opt.value) {
                const rel = parseFloat(opt.getAttribute('data-released') || '0') || 0;
                const spent = parseFloat(opt.getAttribute('data-spent') || '0') || 0;
                const balAttr = opt.getAttribute('data-balance');
                activeHeadBalance = balAttr !== null && balAttr !== '' ? Math.max(0, parseFloat(balAttr) || 0) : Math.max(0, rel - spent);
                const hc = opt.getAttribute('data-code') || '';
                const hn = opt.getAttribute('data-name') || 'POL (Petrol, Oil & Lubricants)';
                if (codeEl) codeEl.value = hc;
                if (descEl) descEl.value = hn;
                if (subjEl) subjEl.value = hc ? `${hc} - ${hn}` : hn;
            } else {
                activeHeadBalance = null;
                if (codeEl) codeEl.value = '';
                if (descEl) descEl.value = 'POL (Petrol, Oil & Lubricants)';
                if (subjEl) subjEl.value = 'POL (Petrol, Oil & Lubricants)';
            }
            if (typeof calcTotals === 'function') calcTotals();
        }

        function applyPolBillNoFieldStyle(billEl) {
            if (!billEl) return;
            const hasVal = (billEl.value || '').trim().length > 0;
            billEl.style.borderColor = '';
            billEl.classList.toggle('is-bill-has-no', hasVal);
            billEl.classList.toggle('is-bill-empty', !hasVal);
        }

        function syncPolCompanySerialStatus(companyId, isUserChange = true) {
            const billEl = document.getElementById('bill_number_input');
            const inlineEl = document.getElementById('pol_inline_bill_no');
            const statusEl = document.getElementById('pol_company_serial_status');
            if (!billEl || !statusEl) return;

            if (polIsEditMode) {
                statusEl.innerHTML = '<span class="pol-serial-tip-btn is-muted"><i class="fa-solid fa-lock"></i><span class="pol-serial-tip-pop">Edit Mode (Existing Bill #)</span></span>';
                applyPolBillNoFieldStyle(billEl);
                return;
            }

            const info = companyId ? (polCompanySerialMap[String(companyId)] || null) : null;
            if (!info) {
                if (isUserChange) billEl.value = '';
                statusEl.innerHTML = '<span class="pol-serial-tip-btn is-muted"><i class="fa-solid fa-circle-info"></i><span class="pol-serial-tip-pop">Select POL company to load free Bill No.</span></span>';
                applyPolBillNoFieldStyle(billEl);
                return;
            }

            const freeNos = Array.isArray(info.free_bill_nos) ? info.free_bill_nos : [];
            if ((info.free_count || 0) <= 0) {
                if (isUserChange || !freeNos.includes(billEl.value.trim())) {
                    billEl.value = '';
                }
                if (inlineEl) inlineEl.value = billEl.value;
                statusEl.innerHTML = '<a href="{{ route('bill-serials.index') }}" class="pol-serial-tip-btn is-danger" title="0 free Bill No. — Click to Add Serials"><i class="fa-solid fa-triangle-exclamation"></i><span class="pol-serial-tip-pop"><strong style="color:#FCA5A5;">0 Free Bill No.</strong><br>Click icon to add serials in Master Data.</span></a>';
                applyPolBillNoFieldStyle(billEl);
                return;
            }

            const curVal = billEl.value.trim();
            if (isUserChange || !curVal || !freeNos.includes(curVal)) {
                billEl.value = info.next_bill_no || freeNos[0] || '';
            }
            if (inlineEl) inlineEl.value = billEl.value;
            statusEl.innerHTML = '<span class="pol-serial-tip-btn is-ok"><i class="fa-solid fa-circle-check"></i><span class="pol-serial-tip-pop"><strong style="color:#86EFAC;">Free: ' + info.free_count + '</strong> &bull; Next Serial: ' + (info.next_serial_no || '-') + '</span></span>';
            applyPolBillNoFieldStyle(billEl);
        }

        function updatePolCompanyContext(isUserChange = true) {
            const sel = document.getElementById('company_select');
            const opt = sel?.options[sel.selectedIndex];
            if (!opt) return;
            const vNo = opt.getAttribute('data-vendor-no') || '';
            const vType = opt.getAttribute('data-vendor-type') || 'AGPR';
            document.getElementById('company_vendor_type').value = vType;
            document.getElementById('company_vendor_no').value = vNo;
            document.getElementById('company_agpr_no').value = vNo;
            document.getElementById('company_ntn').value = opt.getAttribute('data-ntn') || '';
            document.getElementById('company_strn').value = opt.getAttribute('data-strn') || '';
            document.getElementById('company_sst').value = opt.getAttribute('data-sst') || '';
            syncPolCompanySerialStatus(opt.value || '', isUserChange);
            if (typeof syncPolHeaderMirrors === 'function') syncPolHeaderMirrors();
        }

        function checkBudgetCompliance(netBill) {
            const deptSel = document.getElementById('department_select');
            const opt = deptSel?.options[deptSel.selectedIndex];
            const availEl = document.getElementById('comp-avail');
            const billEl = document.getElementById('comp-bill');
            const remEl = document.getElementById('comp-rem');
            const remTile = document.getElementById('comp-rem-tile');
            const remLabel = document.getElementById('comp-rem-label');
            const remWave = document.getElementById('comp-rem-wave');
            const alertBanner = document.getElementById('budget-alert-banner');
            const alertText = document.getElementById('budget-alert-text');

            if (billEl) billEl.textContent = 'PKR ' + fmtMoney(netBill);

            if (!opt || !opt.value) {
                if (availEl) availEl.textContent = 'PKR 0.00';
                if (remEl) remEl.textContent = 'PKR 0.00';
                if (alertBanner) alertBanner.className = 'bill-comp-alert-box';
                if (alertText) alertText.textContent = 'Please select a target organization to verify available Released Budget.';
                return;
            }

            const deptAvail = parseFloat(opt.getAttribute('data-available') || '0') || 0;
            const activeQtrLabel = document.getElementById('quarter_select')?.value || 'Selected Quarter';
            const qtrTotalPool = (window.polQuarterTotalPool !== undefined && window.polQuarterTotalPool !== null)
                ? window.polQuarterTotalPool
                : null;
            const releasedPool = activeHeadBalance !== null
                ? Math.min(activeHeadBalance, deptAvail)
                : (qtrTotalPool !== null ? Math.min(qtrTotalPool, deptAvail) : deptAvail);
            const remaining = releasedPool - netBill;
            window.currentPolNetPayable = netBill;
            window.currentPolReleasedPool = releasedPool;

            if (availEl) availEl.textContent = 'PKR ' + fmtMoney(releasedPool);
            if (remEl) remEl.textContent = (remaining < 0 ? '-PKR ' : 'PKR ') + fmtMoney(Math.abs(remaining));

            if (remaining < -0.009 || releasedPool <= 0.009) {
                remTile.className = 'bill-comp-tile bill-comp-red';
                remLabel.className = 'bill-comp-k text-[#881E3F]';
                remEl.className = 'bill-comp-v text-[#881E3F] tabular-nums';
                if (remWave) remWave.innerHTML = '<path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F5C2D1" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F5C2D1" fill-opacity="0.95"/>';
                alertBanner.className = 'bill-comp-alert-box is-error';
                alertText.textContent = releasedPool <= 0.009
                    ? `No Budget in ${activeQtrLabel} (PKR 0): Is quarter (${activeQtrLabel}) mein selected POL head / department ke liye koi bhi budget available nahi hai.`
                    : `Budget Exceeded (${activeQtrLabel}): POL bill total exceeds available Released Budget.`;
            } else {
                remTile.className = 'bill-comp-tile bill-comp-green';
                remLabel.className = 'bill-comp-k text-[#315D32]';
                remEl.className = 'bill-comp-v text-[#1B4332] tabular-nums';
                if (remWave) remWave.innerHTML = '<path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>';
                alertBanner.className = 'bill-comp-alert-box is-ok';
                alertText.textContent = `Within Budget (${activeQtrLabel}): Sufficient Released Budget Balance available for this POL invoice.`;
            }

            if (typeof window.erpEvalCommissionAndLimit === 'function') {
                window.erpEvalCommissionAndLimit(netBill);
            }
        }

        function setPolBillStatus(statusVal) {
            const statusInput = document.getElementById('bill_status_input');
            const btnGen = document.getElementById('pol_status_btn_approved');
            const btnPen = document.getElementById('pol_status_btn_pending');
            if (statusInput) statusInput.value = statusVal;
            if (btnGen) btnGen.classList.toggle('active-generated', statusVal !== 'pending');
            if (btnPen) btnPen.classList.toggle('active-pending', statusVal === 'pending');
        }

        function submitPolWithStatus(statusVal) {
            setPolBillStatus(statusVal);
            const afterInput = document.getElementById('after_action_input');
            if (afterInput) afterInput.value = '';
            document.getElementById('bill-form')?.requestSubmit();
        }

        function validateAndSubmitPol(e) {
            if (!polIsEditMode) {
                const compSel = document.getElementById('company_select');
                const compId = compSel?.value || '';
                const serialInfo = compId ? (polCompanySerialMap[String(compId)] || null) : null;
                const billEl = document.getElementById('bill_number_input');
                const billNoVal = (billEl?.value || '').trim();
                if (!compId || !serialInfo) {
                    e.preventDefault();
                    window.erpPopup.warning('Please select a Vendor Name first.', {
                        onClose: () => compSel?.focus()
                    });
                    return false;
                }
                if ((serialInfo.free_count || 0) <= 0) {
                    e.preventDefault();
                    window.erpPopup.warning(`Cannot create POL bill: No available Bill & Serial Numbers exist for "${serialInfo.company_name}". Please add Bill & Serial Numbers first in Master Data > Bill & Serial Number Management.`);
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
            if (typeof currentPolTableType !== 'undefined' && currentPolTableType === 'table_03') {
                const hasValidT3 = Array.from(document.querySelectorAll('#pol-t3-items-body tr.pol-t3-row')).some(tr => {
                    return (parseFloat(tr.querySelector('.pol-t3-amt-input')?.value) || 0) > 0;
                });
                if (!hasValidT3) {
                    e.preventDefault();
                    window.erpPopup.warning('Please enter at least one Lubricant row with a valid Amount before submitting.');
                    return false;
                }
            } else {
                const missingRateRow = Array.from(document.querySelectorAll('#pol-items-body tr.pol-item-row')).some(tr => {
                    const dt = tr.querySelector('.pol-date-iso')?.value;
                    const qty = parseFloat(tr.querySelector('.pol-qty-input')?.value) || 0;
                    const rate = parseFloat(tr.querySelector('.pol-rate-input')?.value) || 0;
                    return dt && qty > 0 && rate <= 0;
                });
                if (missingRateRow) {
                    e.preventDefault();
                    window.erpPopup.warning('Is date ka rate maujood nahi. Please pick a date with a configured fuel rate or enter the rate before submitting.');
                    return false;
                }
            }
            const btn = document.getElementById('pol_approve_btn');
            if (btn) btn.disabled = true;
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updatePolCompanyContext(false);
            updateDepartmentDetails(true);
            const initHeadId = @json((string) ($initialBudgetHeadId ?? ''));
            const headSel = document.getElementById('budget_head_select');
            if (headSel && initHeadId) {
                headSel.value = initHeadId;
                handleBudgetHeadChange();
            }
            const initCcVal = @json(old('cost_center', $isEdit ? ($bill->cost_center ?? '') : ''));
            const ccInput = document.getElementById('cost_center_input');
            if (ccInput && initCcVal) ccInput.value = initCcVal;

            const billNoField = document.getElementById('bill_number_input');
            if (billNoField) {
                billNoField.addEventListener('input', () => applyPolBillNoFieldStyle(billNoField));
                billNoField.addEventListener('change', () => applyPolBillNoFieldStyle(billNoField));
                applyPolBillNoFieldStyle(billNoField);
            }
        });
    </script>

    @include('bills.partials.pol_billing_engine')
</x-app-layout>
