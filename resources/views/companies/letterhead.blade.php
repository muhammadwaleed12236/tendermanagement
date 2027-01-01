@php
    $googleFontsToLoad = [];
    if (!empty($lhdTplFonts)) {
        foreach ($lhdTplFonts as $fk => $fm) {
            if (in_array($fk, \App\Services\ErpThemeService::googleFontFamilies(), true)) {
                $googleFontsToLoad[] = str_replace(' ', '+', $fk) . ':wght@400;500;600;700;800';
            }
        }
    }
    $companyBillsList = $companyBills ?? collect();
@endphp

<x-app-layout :hideSidebar="true">
    @if(!empty($googleFontsToLoad))
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ implode('&family=', $googleFontsToLoad) }}&display=swap">
    @endif

    @if(!empty($lhdCustomFonts))
        <style>
            @foreach($lhdCustomFonts as $cf)
                @font-face {
                    font-family: '{{ $cf['name'] }}';
                    src: url('{{ asset($cf['file_path']) }}') format('{{ $cf['format'] ?? 'truetype' }}');
                    font-weight: 100 900;
                    font-style: normal;
                }
            @endforeach
        </style>
    @endif

    <style>
        .dds-shell {
            width: 100%;
            min-height: calc(100vh - 66px);
            background: var(--erp-page-bg, #F4F7FC);
            padding: 12px 16px 18px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .dds-topbar {
            background: linear-gradient(135deg, var(--erp-primary-deep, #073884) 0%, var(--erp-primary, #0866D9) 100%);
            border-radius: 12px;
            padding: 11px 16px;
            color: #FFFFFF;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 8px 22px rgba(8, 102, 217, 0.18);
            border: 1px solid rgba(147, 197, 253, 0.35);
        }
        .dds-topbar-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .dds-topbar-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #FFFFFF;
            flex-shrink: 0;
        }
        .dds-title {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #FFFFFF !important;
            line-height: 1.2;
        }
        .dds-subtitle {
            font-size: 11.5px;
            color: rgba(226, 232, 240, 0.92);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 2px;
            flex-wrap: wrap;
        }
        .dds-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }
        .dds-status-pill.is-locked {
            background: rgba(255, 255, 255, 0.18);
            color: #E0F2FE;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dds-status-pill.is-custom {
            background: #10B981;
            color: #FFFFFF;
            border: 1px solid #6EE7B7;
        }
        .dds-status-pill.is-dirty {
            background: #F59E0B;
            color: #0F172A;
            border: 1px solid #FDE68A;
        }
        .dds-topbar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .dds-top-select {
            height: 34px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.96);
            color: #0F172A;
            font-size: 12px;
            font-weight: 700;
            padding: 0 28px 0 10px;
            cursor: pointer;
            max-width: 240px;
        }
        .dds-btn {
            height: 34px;
            padding: 0 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
            text-decoration: none;
        }
        .dds-btn-ghost {
            background: rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.32);
        }
        .dds-btn-ghost:hover {
            background: rgba(255, 255, 255, 0.25);
        }
        .dds-btn-reset {
            background: #FFFFFF;
            color: #DC2626;
            border-color: #FCA5A5;
        }
        .dds-btn-reset:hover {
            background: #FEF2F2;
        }
        .dds-btn-save {
            background: #16A34A;
            color: #FFFFFF;
            border-color: #15803D;
            box-shadow: 0 3px 10px rgba(22, 163, 74, 0.32);
        }
        .dds-btn-save:hover {
            background: #15803D;
        }
        .dds-btn-save:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        /* Document Selector Strip */
        .dds-docbar {
            background: #FFFFFF;
            border: 1px solid #D5E0EC;
            border-radius: 11px;
            padding: 7px 12px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .dds-doc-tabs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }
        .dds-doc-tab {
            height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #334155;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .dds-doc-tab:hover {
            border-color: #60A5FA;
            color: #0052B4;
            background: #EFF6FF;
        }
        .dds-doc-tab.is-active {
            background: var(--erp-primary, #0866D9);
            color: #FFFFFF;
            border-color: var(--erp-primary, #0866D9);
            box-shadow: 0 3px 10px rgba(8, 102, 217, 0.24);
        }
        .dds-doc-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #10B981;
            display: inline-block;
            flex-shrink: 0;
        }
        .dds-doc-tab.is-active .dds-doc-dot {
            background: #6EE7B7;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.35);
        }
        .dds-view-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .dds-seg {
            display: inline-flex;
            background: #F1F5F9;
            padding: 3px;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
        }
        .dds-seg-btn {
            height: 26px;
            padding: 0 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            border: 0;
            background: transparent;
            color: #475569;
            cursor: pointer;
        }
        .dds-seg-btn.is-active {
            background: #FFFFFF;
            color: var(--erp-primary, #0866D9);
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.12);
        }

        /* 3-Panel Studio Workspace */
        .dds-workspace {
            display: grid;
            grid-template-columns: 310px minmax(0, 1fr) 300px;
            gap: 12px;
            align-items: start;
            flex: 1 1 auto;
        }
        @media (max-width: 1279px) {
            .dds-workspace {
                grid-template-columns: 280px minmax(0, 1fr);
            }
            .dds-right-col {
                grid-column: 1 / -1;
            }
        }
        @media (max-width: 900px) {
            .dds-workspace {
                grid-template-columns: 1fr;
            }
        }

        .dds-side-panel {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: calc(100vh - 190px);
            overflow-y: auto;
            padding-right: 4px;
        }
        /* Software-themed slim custom scrollbars for Left Panel, Center Canvas & Right Panel */
        .dds-side-panel,
        .dds-stage {
            scrollbar-width: thin;
            scrollbar-color: var(--erp-primary, #0866D9) rgba(219, 234, 254, 0.7);
        }
        .dds-side-panel::-webkit-scrollbar,
        .dds-stage::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        .dds-side-panel::-webkit-scrollbar-track,
        .dds-stage::-webkit-scrollbar-track {
            background: rgba(219, 234, 254, 0.55);
            border-radius: 999px;
            border: 1px solid rgba(191, 219, 254, 0.7);
        }
        .dds-side-panel::-webkit-scrollbar-thumb,
        .dds-stage::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--erp-primary, #0866D9) 0%, var(--erp-primary-deep, #0052B4) 100%);
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.65);
        }
        .dds-side-panel::-webkit-scrollbar-thumb:hover,
        .dds-stage::-webkit-scrollbar-thumb:hover {
            background: var(--erp-primary-deep, #0052B4);
        }
        .dds-card {
            background: #FFFFFF;
            border: 2px solid var(--erp-primary-deep, #1565C0);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            flex-shrink: 0;
        }
        .dds-card-head {
            width: 100%;
            border: 0;
            text-align: left;
            padding: 10px 13px;
            background: linear-gradient(90deg, var(--erp-primary-deep, #0052B4) 0%, var(--erp-primary, #0866D9) 100%);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            user-select: none;
            transition: filter 0.15s ease;
        }
        .dds-card-head:hover {
            filter: brightness(1.06);
        }
        .dds-card-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
            flex: 1 1 auto;
        }
        .dds-card-title > span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dds-card-title i {
            color: #FFFFFF;
            font-size: 12px;
            flex-shrink: 0;
        }
        .dds-head-right {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }
        .dds-head-badge {
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 800;
            white-space: nowrap;
            letter-spacing: 0.02em;
        }
        .dds-head-chevron {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.92);
            transition: transform 0.18s ease;
            flex-shrink: 0;
        }
        .dds-card-head.is-open .dds-head-chevron {
            transform: rotate(180deg);
        }
        .dds-card-body {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            border-top: 1px solid #DCE7F5;
        }
        [x-cloak] {
            display: none !important;
        }
        .dds-target-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 9px;
            border-radius: 8px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
        }
        .dds-target-name {
            font-size: 11px;
            font-weight: 800;
            color: #0B2863;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dds-clear-btn {
            font-size: 10px;
            font-weight: 800;
            color: #DC2626;
            background: #FFFFFF;
            border: 1px solid #FCA5A5;
            border-radius: 6px;
            padding: 3px 9px;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            line-height: 1.2;
        }
        .dds-clear-btn:hover {
            background: #FEF2F2;
        }
        .dds-lbl {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 4px;
        }
        .dds-input, .dds-select, .dds-textarea {
            width: 100%;
            border-radius: 7px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #0F172A;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 9px;
            box-sizing: border-box;
        }
        .dds-input:focus, .dds-select:focus, .dds-textarea:focus {
            outline: none;
            border-color: var(--erp-primary, #0866D9);
            box-shadow: 0 0 0 2px rgba(8, 102, 217, 0.14);
        }
        .dds-btn-group {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: 1fr;
            gap: 4px;
        }
        .dds-mini-btn {
            height: 29px;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 0 6px;
        }
        .dds-mini-btn:hover {
            border-color: #60A5FA;
            color: #0052B4;
        }
        .dds-mini-btn.is-active {
            background: var(--erp-primary, #0866D9);
            border-color: var(--erp-primary, #0866D9);
            color: #FFFFFF;
        }
        .dds-swatch-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .dds-swatch {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            border: 1.5px solid rgba(15, 23, 42, 0.18);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            transition: transform 0.1s;
        }
        .dds-swatch:hover { transform: scale(1.1); }
        .dds-swatch.is-active {
            outline: 2px solid var(--erp-primary, #0866D9);
            outline-offset: 1px;
        }
        .dds-color-input {
            width: 28px;
            height: 22px;
            padding: 0;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            cursor: pointer;
            background: transparent;
        }
        .dds-stepper {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .dds-step-btn {
            width: 28px;
            height: 29px;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #F1F5F9;
            color: #0F172A;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            flex-shrink: 0;
        }
        .dds-step-btn:hover { background: #E2E8F0; }

        /* Center Canvas */
        .dds-canvas-panel {
            background: #FFFFFF;
            border: 1px solid #D5E0EC;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
        }
        .dds-canvas-bar {
            padding: 8px 14px;
            background: #F8FBFF;
            border-bottom: 1px solid #DCE7F5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
        }
        .dds-hint-chips {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .dds-hint-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 999px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #0052B4;
            font-size: 10.5px;
            font-weight: 700;
        }
        .dds-stage {
            background: #E2E8F0;
            padding: 18px 16px 26px;
            overflow: auto;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: calc(100vh - 235px);
            max-height: calc(100vh - 235px);
        }
        .dds-viewport {
            position: relative;
            transform-origin: top center;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.18);
            background: #FFFFFF;
            border-radius: 2px;
        }
        .dds-a4-sheet {
            width: 794px;
            min-height: 1123px;
            background: #FFFFFF;
            transform-origin: top left;
            position: relative;
        }
        /* Hide official letterhead header & footer banners cleanly when Body Only mode is selected */
        .dds-a4-sheet.is-body-only thead.lh-official-header,
        .dds-a4-sheet.is-body-only thead.lh-official-header *,
        .dds-a4-sheet.is-body-only tfoot.lh-official-footer,
        .dds-a4-sheet.is-body-only tfoot.lh-official-footer *,
        .dds-a4-sheet.is-body-only .lh-plate-img,
        .dds-a4-sheet.is-body-only .lh-print-header-band,
        .dds-a4-sheet.is-body-only .lh-print-footer-band,
        .dds-a4-sheet.is-body-only .inv-letterhead-banner,
        .dds-a4-sheet.is-body-only .inv-letterhead-footer,
        .dds-a4-sheet.is-body-only .orig-full-lh-bg {
            display: none !important;
        }
        .dds-a4-sheet.is-body-only .lh-print-frame {
            min-height: auto !important;
        }
        .dds-a4-sheet.is-body-only .lh-print-frame > tbody.lh-body-frame > tr > td > div:not(.tpl-comparative-white) {
            padding: 36px 36px 32px;
        }
        .dds-a4-sheet.is-hide-stamp .orig-stamp-img,
        .dds-a4-sheet.is-hide-stamp .erp-stamp-overlay-img,
        .dds-a4-sheet.is-hide-stamp img[src*="stamp"] {
            visibility: hidden !important;
            opacity: 0 !important;
        }

        /* Right Panel Element Rows */
        .dds-layer-btn {
            width: 100%;
            text-align: left;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            transition: all 0.12s ease;
        }
        .dds-layer-btn:hover {
            border-color: #93C5FD;
            background: #F8FBFF;
        }
        .dds-layer-btn.is-selected {
            background: #EFF6FF;
            border-color: var(--erp-primary, #0866D9);
            color: #0052B4;
            box-shadow: 0 0 0 2px rgba(8, 102, 217, 0.12);
        }
        .dds-layer-tag {
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            background: #F1F5F9;
            color: #64748B;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .dds-layer-btn.is-selected .dds-layer-tag {
            background: #DBEAFE;
            color: #0052B4;
        }
        .dds-doc-row-card {
            width: 100%;
            text-align: left;
            padding: 7px 10px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #1E293B;
            font-size: 11.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .dds-doc-row-card:hover {
            border-color: #93C5FD;
            background: #F8FBFF;
        }
        .dds-doc-row-card.is-selected {
            background: #EFF6FF;
            border-color: var(--erp-primary, #0866D9);
            color: #0052B4;
            box-shadow: 0 0 0 2px rgba(8, 102, 217, 0.12);
        }
        .dds-doc-row-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            flex: 1 1 auto;
        }
        .dds-doc-row-ico {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: #F1F5F9;
            color: var(--erp-primary, #0866D9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            flex-shrink: 0;
        }
        .dds-doc-row-card.is-selected .dds-doc-row-ico {
            background: var(--erp-primary, #0866D9);
            color: #FFFFFF;
        }
        .dds-doc-row-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.2;
        }
    </style>

    <div class="dds-shell"
         x-data="docStudioController()"
         x-init="initStudio()">

        <!-- Top Studio Control Bar -->
        <div class="dds-topbar">
            <div class="dds-topbar-left">
                <div class="dds-topbar-ico">
                    <i class="fa-solid fa-paintbrush"></i>
                </div>
                <div style="min-width: 0;">
                    <div class="dds-title">{{ $company->company_name }} — Document Template Studio</div>
                    <div class="dds-subtitle">
                        <span>Visual per-document customization across Bills, Sales Tax Invoices, Quotations, Challans &amp; Certificates</span>
                        <template x-if="isDirtyDoc(activeDoc)">
                            <span class="dds-status-pill is-dirty"><i class="fa-solid fa-pen"></i> Unsaved Changes</span>
                        </template>
                        <template x-if="!isDirtyDoc(activeDoc) && savedStatus[activeDoc]">
                            <span class="dds-status-pill is-custom"><i class="fa-solid fa-circle-check"></i> Custom Saved Active</span>
                        </template>
                        <template x-if="!isDirtyDoc(activeDoc) && !savedStatus[activeDoc]">
                            <span class="dds-status-pill is-locked"><i class="fa-solid fa-lock"></i> Locked Original Default</span>
                        </template>
                    </div>
                </div>
            </div>

            <div class="dds-topbar-actions">
                <!-- Company Switcher -->
                <select class="dds-top-select"
                        aria-label="Switch Company"
                        @change="window.location.href = $event.target.value">
                    @foreach($allCompanies as $c)
                        <option value="{{ route('companies.letterhead', ['company' => $c->id, 'doc_type' => $activeDocType]) }}"
                                {{ $c->id === $company->id ? 'selected' : '' }}>
                            Company: {{ $c->company_name }}
                        </option>
                    @endforeach
                </select>

                <!-- Sample Bill Data Switcher -->
                @if($companyBillsList->isNotEmpty())
                    <select class="dds-top-select"
                            aria-label="Preview Bill Record"
                            x-model="selectedBillId"
                            @change="loadSampleBillPreview()">
                        @foreach($companyBillsList as $bOpt)
                            <option value="{{ $bOpt->id }}">
                                Data: Bill #{{ $bOpt->bill_number }} (PKR {{ number_format((float) $bOpt->net_amount, 0) }})
                            </option>
                        @endforeach
                    </select>
                @endif

                <button type="button" class="dds-btn dds-btn-ghost" @click="uploadDrawerOpen = true">
                    <i class="fa-solid fa-image"></i>
                    <span>Letterhead Images</span>
                </button>

                @if(($sampleBill->id ?? 0) > 0)
                    <a href="{{ route('bills.invoice-design', ['bill' => $sampleBill->id, 'doc_type' => $activeDocType, 'company_id' => $company->id]) }}"
                       target="_blank"
                       class="dds-btn dds-btn-ghost">
                        <i class="fa-solid fa-print"></i>
                        <span>Print Preview</span>
                    </a>
                @endif

                <button type="button" class="dds-btn dds-btn-reset" @click="resetActiveDocument()" :disabled="busy">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset to Default</span>
                </button>

                <button type="button" class="dds-btn dds-btn-save" @click="saveAllDesigns()" :disabled="busy">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span x-text="busy ? 'Saving...' : 'Save Template'">Save Template</span>
                </button>
            </div>
        </div>

        <!-- Document Type Tabs + Paper Mode Switch Strip -->
        <div class="dds-docbar">
            <div class="dds-doc-tabs">
                @foreach($availableDocs as $docKey => $docMeta)
                    <button type="button"
                            class="dds-doc-tab"
                            :class="activeDoc === '{{ $docKey }}' ? 'is-active' : ''"
                            @click="switchDocument('{{ $docKey }}')">
                        <span class="dds-doc-dot" x-show="savedStatus['{{ $docKey }}'] || isDirtyDoc('{{ $docKey }}')"></span>
                        <span>{{ $docMeta['short'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="dds-view-controls">
                <div class="dds-seg">
                    <button type="button" class="dds-seg-btn" :class="paperMode === 'body' ? 'is-active' : ''" @click="paperMode = 'body'">Body Only</button>
                    <button type="button" class="dds-seg-btn" :class="paperMode === 'letterhead' ? 'is-active' : ''" @click="paperMode = 'letterhead'">With Letterhead</button>
                </div>
                <div class="dds-seg">
                    <button type="button" class="dds-seg-btn" :class="showStamp ? 'is-active' : ''" @click="showStamp = !showStamp">
                        <i class="fa-solid fa-stamp mr-1"></i>Stamp: <span x-text="showStamp ? 'ON' : 'OFF'"></span>
                    </button>
                </div>
                <div class="dds-seg">
                    <button type="button" class="dds-seg-btn" :class="zoomMode === 'fit' ? 'is-active' : ''" @click="zoomMode = 'fit'; rescaleCanvas()">Fit Width</button>
                    <button type="button" class="dds-seg-btn" :class="zoomMode === 'actual' ? 'is-active' : ''" @click="zoomMode = 'actual'; rescaleCanvas()">100%</button>
                </div>
            </div>
        </div>

        <!-- 3-Panel Visual Editor Body -->
        <div class="dds-workspace">

            <!-- LEFT PANEL: Clean FAQ-Style Collapsible Inspector (All Off by Default; Auto-Opens on Block Select) -->
            <div class="dds-side-panel">

                <!-- 1. TEXT & FONT (Typography + Alignment + Fill) -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.typography ? 'is-open' : ''"
                            @click="togglePanel('typography')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-font"></i>
                            <span>Text &amp; Font</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="blockShortLabels[selectedBlock] || 'Full Doc'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" x-show="openPanels.typography" x-cloak>
                        <div class="dds-target-strip">
                            <span class="dds-target-name">Target: <span x-text="blockLabels[selectedBlock] || 'Full Document'"></span></span>
                            <button type="button"
                                    x-show="selectedBlock !== 'global'"
                                    @click="resetSelectedBlock()"
                                    class="dds-clear-btn">
                                Clear Block
                            </button>
                        </div>

                        <!-- Font Family (Global) -->
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                                <label class="dds-lbl" style="margin: 0;">Font Family (Document)</label>
                                @if($lhdCanUploadFont)
                                    <button type="button" @click="uploadFontModalOpen = true"
                                            style="font-size: 10px; font-weight: 800; color: #0052B4; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 5px; padding: 1px 6px; cursor: pointer; white-space: nowrap;">
                                        + Upload Font
                                    </button>
                                @endif
                            </div>
                            <select class="dds-select" x-model="designs[activeDoc].font_family" @change="applyLive()">
                                <option value="">Locked Template Default Font</option>
                                @foreach($lhdTplFonts as $fontKey => $fontMeta)
                                    <option value="{{ $fontMeta['css'] }}">{{ $fontMeta['label'] }}</option>
                                @endforeach
                                <template x-for="cf in uploadedCustomFonts" :key="cf.slug">
                                    <option :value="'\'' + cf.name + '\', Arial, sans-serif'" x-text="cf.name + ' (Uploaded)'"></option>
                                </template>
                            </select>
                        </div>

                        <!-- Size & Line Height -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                            <div>
                                <label class="dds-lbl" x-text="(selectedBlock === 'global' ? 'Base' : 'Block') + ' Size (px)'"></label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepActiveFontSize(-1)">−</button>
                                    <input type="number" step="0.5" min="7" max="36"
                                           class="dds-input"
                                           style="text-align: center; padding: 4px;"
                                           placeholder="Auto"
                                           :value="getActiveFontSize() ?? ''"
                                           @input="setActiveFontSize($event.target.value)">
                                    <button type="button" class="dds-step-btn" @click="stepActiveFontSize(1)">+</button>
                                </div>
                            </div>

                            <div>
                                <label class="dds-lbl">Line Height</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepLineHeight(-0.05)">−</button>
                                    <input type="number" step="0.05" min="0.9" max="2.4"
                                           class="dds-input"
                                           style="text-align: center; padding: 4px;"
                                           placeholder="Auto"
                                           x-model.number="designs[activeDoc].line_height"
                                           @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepLineHeight(0.05)">+</button>
                                </div>
                            </div>
                        </div>

                        <!-- Boldness & Alignment (Shown for targeted blocks) -->
                        <div x-show="selectedBlock !== 'global'">
                            <label class="dds-lbl">Font Weight (Boldness)</label>
                            <div class="dds-btn-group">
                                <button type="button" class="dds-mini-btn" :class="getActiveBold() === '' ? 'is-active' : ''" @click="setActiveBold('')">Auto</button>
                                <button type="button" class="dds-mini-btn" :class="getActiveBold() === '400' ? 'is-active' : ''" @click="setActiveBold('400')">Normal</button>
                                <button type="button" class="dds-mini-btn" :class="getActiveBold() === '600' ? 'is-active' : ''" @click="setActiveBold('600')">Semi</button>
                                <button type="button" class="dds-mini-btn" :class="getActiveBold() === '700' ? 'is-active' : ''" @click="setActiveBold('700')">Bold</button>
                                <button type="button" class="dds-mini-btn" :class="getActiveBold() === '800' ? 'is-active' : ''" @click="setActiveBold('800')">Heavy</button>
                            </div>
                        </div>

                        <div x-show="selectedBlock !== 'global' && selectedBlock !== 'stamp'">
                            <label class="dds-lbl">Text Alignment</label>
                            <div class="dds-btn-group">
                                <button type="button" class="dds-mini-btn" :class="getActiveAlign() === '' ? 'is-active' : ''" @click="setActiveAlign('')">Auto</button>
                                <button type="button" class="dds-mini-btn" :class="getActiveAlign() === 'left' ? 'is-active' : ''" @click="setActiveAlign('left')"><i class="fa-solid fa-align-left"></i></button>
                                <button type="button" class="dds-mini-btn" :class="getActiveAlign() === 'center' ? 'is-active' : ''" @click="setActiveAlign('center')"><i class="fa-solid fa-align-center"></i></button>
                                <button type="button" class="dds-mini-btn" :class="getActiveAlign() === 'right' ? 'is-active' : ''" @click="setActiveAlign('right')"><i class="fa-solid fa-align-right"></i></button>
                                <button type="button" class="dds-mini-btn" :class="getActiveAlign() === 'justify' ? 'is-active' : ''" @click="setActiveAlign('justify')"><i class="fa-solid fa-align-justify"></i></button>
                            </div>
                        </div>

                        <!-- Block Fill (Title / Party) -->
                        <div x-show="selectedBlock === 'title' || selectedBlock === 'party'" style="padding-top: 6px; border-top: 1px dashed #E2E8F0;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="dds-lbl" style="margin: 0;">Block Background Fill</label>
                                <button type="button" x-show="getActiveBlockBg()" @click="setActiveBlockBg('')" style="font-size: 10px; color: #64748B; background: none; border: 0; cursor: pointer; font-weight: 700;">Reset</button>
                            </div>
                            <div class="dds-swatch-row">
                                @foreach(['#1E293B', '#0052B4', '#E5E7EB', '#F8FAFC', '#DCFCE7', '#FEF3C7'] as $clr)
                                    <button type="button"
                                            class="dds-swatch"
                                            :class="getActiveBlockBg() === '{{ $clr }}' ? 'is-active' : ''"
                                            style="background: {{ $clr }};"
                                            @click="setActiveBlockBg('{{ $clr }}')"></button>
                                @endforeach
                                <input type="color" class="dds-color-input"
                                       :value="getActiveBlockBg() || '#E5E7EB'"
                                       @input="setActiveBlockBg($event.target.value.toUpperCase())">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. TABLE COLORS, BORDERS & SPACING -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.table_style ? 'is-open' : ''"
                            @click="togglePanel('table_style')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-table"></i>
                            <span>Table Design &amp; Borders</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="(designs[activeDoc]?.table?.th_bg || designs[activeDoc]?.table?.border_color || designs[activeDoc]?.table?.row_pad_y !== null) ? 'Edited' : 'Default'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" x-show="openPanels.table_style" x-cloak>
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="dds-lbl" style="margin: 0;">Table Header (TH) Color</label>
                                <button type="button" x-show="designs[activeDoc].table.th_bg" @click="designs[activeDoc].table.th_bg = ''; applyLive()" style="font-size: 10px; color: #64748B; background: none; border: 0; cursor: pointer; font-weight: 700;">Reset</button>
                            </div>
                            <div class="dds-swatch-row">
                                @foreach(['#1E293B', '#0052B4', '#0F172A', '#334155', '#E5E7EB', '#F1F5F9', '#0F766E', '#7C2D12'] as $clr)
                                    <button type="button"
                                            class="dds-swatch"
                                            :class="designs[activeDoc].table.th_bg === '{{ $clr }}' ? 'is-active' : ''"
                                            style="background: {{ $clr }};"
                                            @click="designs[activeDoc].table.th_bg = '{{ $clr }}'; applyLive()"
                                            title="{{ $clr }}"></button>
                                @endforeach
                                <input type="color" class="dds-color-input"
                                       :value="designs[activeDoc].table.th_bg || '#1E293B'"
                                       @input="designs[activeDoc].table.th_bg = $event.target.value.toUpperCase(); applyLive()">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 110px; gap: 8px; align-items: end;">
                            <div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                                    <label class="dds-lbl" style="margin: 0;">Table Border Color</label>
                                    <button type="button" x-show="designs[activeDoc].table.border_color" @click="designs[activeDoc].table.border_color = ''; applyLive()" style="font-size: 10px; color: #64748B; background: none; border: 0; cursor: pointer; font-weight: 700;">Reset</button>
                                </div>
                                <div class="dds-swatch-row">
                                    @foreach(['#000000', '#1E293B', '#64748B', '#94A3B8', '#CBD5E1'] as $clr)
                                        <button type="button"
                                                class="dds-swatch"
                                                :class="designs[activeDoc].table.border_color === '{{ $clr }}' ? 'is-active' : ''"
                                                style="background: {{ $clr }};"
                                                @click="designs[activeDoc].table.border_color = '{{ $clr }}'; applyLive()"></button>
                                    @endforeach
                                    <input type="color" class="dds-color-input"
                                           :value="designs[activeDoc].table.border_color || '#111827'"
                                           @input="designs[activeDoc].table.border_color = $event.target.value.toUpperCase(); applyLive()">
                                </div>
                            </div>
                            <div>
                                <label class="dds-lbl">Border Width</label>
                                <select class="dds-select" style="padding: 4px 6px;" x-model="designs[activeDoc].table.border_width" @change="applyLive()">
                                    <option value="">Default</option>
                                    <option value="0">0 px</option>
                                    <option value="0.75">0.75 px</option>
                                    <option value="1">1 px</option>
                                    <option value="1.5">1.5 px</option>
                                    <option value="2">2 px</option>
                                </select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding-top: 4px; border-top: 1px dashed #E2E8F0;">
                            <div>
                                <label class="dds-lbl">Header Padding Y (px)</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepTableNum('header_pad_y', -1, 0, 28)">−</button>
                                    <input type="number" min="0" max="28" placeholder="Auto"
                                           class="dds-input" style="text-align: center; padding: 4px;"
                                           x-model.number="designs[activeDoc].table.header_pad_y" @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepTableNum('header_pad_y', 1, 0, 28)">+</button>
                                </div>
                            </div>
                            <div>
                                <label class="dds-lbl">Row Spacing Y (px)</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepTableNum('row_pad_y', -1, 0, 38)">−</button>
                                    <input type="number" min="0" max="38" placeholder="Auto"
                                           class="dds-input" style="text-align: center; padding: 4px;"
                                           x-model.number="designs[activeDoc].table.row_pad_y" @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepTableNum('row_pad_y', 1, 0, 38)">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. TOTALS / SUMMARY BOX (Up/Down Y px + Width % + Total Row Fill) -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.summary_box ? 'is-open' : ''"
                            @click="togglePanel('summary_box')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-calculator"></i>
                            <span>Totals / Summary Box</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="(isBlockCustomized('summary') || designs[activeDoc]?.table?.total_bg) ? 'Edited' : 'Y & Width'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" x-show="openPanels.summary_box" x-cloak style="display: none;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                            <div>
                                <label class="dds-lbl">Up / Down (Y px)</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepSummaryOffset(-5)">↑</button>
                                    <input type="number" min="-160" max="220"
                                           class="dds-input" style="text-align: center; padding: 4px;"
                                           x-model.number="designs[activeDoc].blocks.summary.offset_y" @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepSummaryOffset(5)">↓</button>
                                </div>
                            </div>
                            <div>
                                <label class="dds-lbl">Totals Width (%)</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepSummaryWidth(-5)">−</button>
                                    <input type="number" min="25" max="100" placeholder="Auto"
                                           class="dds-input" style="text-align: center; padding: 4px;"
                                           x-model.number="designs[activeDoc].blocks.summary.width" @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepSummaryWidth(5)">+</button>
                                </div>
                            </div>
                        </div>

                        <div style="padding-top: 6px; border-top: 1px dashed #E2E8F0;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <label class="dds-lbl" style="margin: 0;">Grand Total Row Fill</label>
                                <button type="button" x-show="designs[activeDoc].table.total_bg" @click="designs[activeDoc].table.total_bg = ''; applyLive()" style="font-size: 10px; color: #64748B; background: none; border: 0; cursor: pointer; font-weight: 700;">Reset</button>
                            </div>
                            <div class="dds-swatch-row">
                                @foreach(['#111827', '#0052B4', '#E5E7EB', '#DBEAFE', '#DCFCE7', '#FEF3C7'] as $clr)
                                    <button type="button"
                                            class="dds-swatch"
                                            :class="designs[activeDoc].table.total_bg === '{{ $clr }}' ? 'is-active' : ''"
                                            style="background: {{ $clr }};"
                                            @click="designs[activeDoc].table.total_bg = '{{ $clr }}'; applyLive()"
                                            title="{{ $clr }}"></button>
                                @endforeach
                                <input type="color" class="dds-color-input"
                                       :value="designs[activeDoc].table.total_bg || '#E5E7EB'"
                                       @input="designs[activeDoc].table.total_bg = $event.target.value.toUpperCase(); applyLive()">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. STAMP & SIGNATURE POSITIONING -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.stamp_box ? 'is-open' : ''"
                            @click="togglePanel('stamp_box')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-stamp"></i>
                            <span>Stamp &amp; Signature</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="designs[activeDoc]?.blocks?.stamp?.visible === false ? 'Hidden' : (isBlockCustomized('stamp') ? 'Moved' : 'Default')"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" x-show="openPanels.stamp_box" x-cloak style="display: none;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <label class="dds-lbl" style="margin: 0;">Stamp &amp; Signature Position</label>
                            <label style="display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: #334155; cursor: pointer;">
                                <input type="checkbox" x-model="designs[activeDoc].blocks.stamp.visible" @change="applyLive()" style="accent-color: #0866D9;">
                                <span>Visible</span>
                            </label>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                            <div>
                                <label class="dds-lbl">Up / Down (Y px)</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepStampOffset('offset_y', -5)">↑</button>
                                    <input type="number" min="-160" max="220"
                                           class="dds-input" style="text-align: center; padding: 4px;"
                                           x-model.number="designs[activeDoc].blocks.stamp.offset_y" @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepStampOffset('offset_y', 5)">↓</button>
                                </div>
                            </div>
                            <div>
                                <label class="dds-lbl">Left / Right (X px)</label>
                                <div class="dds-stepper">
                                    <button type="button" class="dds-step-btn" @click="stepStampOffset('offset_x', -5)">←</button>
                                    <input type="number" min="-220" max="220"
                                           class="dds-input" style="text-align: center; padding: 4px;"
                                           x-model.number="designs[activeDoc].blocks.stamp.offset_x" @input="applyLive()">
                                    <button type="button" class="dds-step-btn" @click="stepStampOffset('offset_x', 5)">→</button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="dds-lbl">Stamp / Checked By Box Outline</label>
                            <select class="dds-select" x-model="designs[activeDoc].blocks.stamp.border_style" @change="applyLive()">
                                <option value="">Template Default</option>
                                <option value="dashed">Dashed Box Border</option>
                                <option value="solid">Solid 1.5px Box Border</option>
                                <option value="bold_solid">Bold Solid 2px Box</option>
                                <option value="none">No Border</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 5. DATE BOX, TERMS & PAGE MARGINS -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.page_extras ? 'is-open' : ''"
                            @click="togglePanel('page_extras')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-sliders"></i>
                            <span>Date, Terms &amp; Margins</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="(isBlockCustomized('meta_date') || isBlockCustomized('terms') || designs[activeDoc]?.margins?.top !== null) ? 'Edited' : 'Layout'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" x-show="openPanels.page_extras" x-cloak style="display: none;">
                        <div>
                            <label class="dds-lbl">Date Box Height (px)</label>
                            <div class="dds-stepper">
                                <button type="button" class="dds-step-btn" @click="stepMetaHeight(-2)">−</button>
                                <input type="number" min="18" max="200" placeholder="Auto"
                                       class="dds-input" style="text-align: center; padding: 4px;"
                                       x-model.number="designs[activeDoc].blocks.meta_date.height" @input="applyLive()">
                                <button type="button" class="dds-step-btn" @click="stepMetaHeight(2)">+</button>
                            </div>
                        </div>

                        <div style="padding-top: 6px; border-top: 1px dashed #E2E8F0;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                                <label class="dds-lbl" style="margin: 0;">Terms &amp; Conditions Override</label>
                                <label style="display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: #334155; cursor: pointer;">
                                    <input type="checkbox" x-model="designs[activeDoc].blocks.terms.visible" @change="applyLive()" style="accent-color: #0866D9;">
                                    <span>Visible</span>
                                </label>
                            </div>
                            <textarea rows="3"
                                      class="dds-textarea"
                                      placeholder="Leave blank to keep locked default lines, or enter custom lines (one per line)..."
                                      x-model="designs[activeDoc].blocks.terms.custom_text"
                                      @input="applyLive()"></textarea>
                        </div>

                        <div style="padding-top: 6px; border-top: 1px dashed #E2E8F0;">
                            <label class="dds-lbl">Body Margins Override (px — blank = default)</label>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px;">
                                <input type="number" min="0" max="450" placeholder="Top"
                                       class="dds-input" style="padding: 4px; text-align: center;"
                                       x-model.number="designs[activeDoc].margins.top" @input="applyLive()">
                                <input type="number" min="0" max="350" placeholder="Bottom"
                                       class="dds-input" style="padding: 4px; text-align: center;"
                                       x-model.number="designs[activeDoc].margins.bottom" @input="applyLive()">
                                <input type="number" min="0" max="120" placeholder="Side"
                                       class="dds-input" style="padding: 4px; text-align: center;"
                                       x-model.number="designs[activeDoc].margins.side" @input="applyLive()">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CENTER PANEL: Interactive Live Real-Time A4 Document Canvas -->
            <div class="dds-canvas-panel">
                <div class="dds-canvas-bar">
                    <div class="dds-hint-chips">
                        <span class="dds-hint-chip"><i class="fa-solid fa-mouse-pointer"></i> Click section to edit</span>
                        <span class="dds-hint-chip"><i class="fa-solid fa-arrows-left-right"></i> Drag table vertical borders</span>
                        <span class="dds-hint-chip"><i class="fa-solid fa-arrows-up-down"></i> Drag row/date/stamp spacing</span>
                    </div>
                    <span style="font-family: monospace; color: #0052B4;" x-text="docLabels[activeDoc] || activeDoc"></span>
                </div>

                <div class="dds-stage" id="ddsStage">
                    <div class="dds-viewport" id="ddsViewport">
                        <div class="dds-a4-sheet"
                             id="ddsA4Sheet"
                             :class="[
                                 paperMode === 'body' ? 'is-body-only body-only-mode' : '',
                                 !showStamp ? 'is-hide-stamp' : 'show-stamp-mode'
                             ]">
                            @foreach($documentsHtml as $docKey => $docMarkup)
                                <div x-show="activeDoc === '{{ $docKey }}'"
                                     id="designer-panel-{{ $docKey }}"
                                     data-doc-container="{{ $docKey }}">
                                    {!! $docMarkup !!}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT PANEL: FAQ Accordion Cards for Document Elements, Col Widths & Documents -->
            <div class="dds-side-panel dds-right-col">

                <!-- Document Components Quick Select -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.elements ? 'is-open' : ''"
                            @click="togglePanel('elements')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Document Elements</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="elementList.length + ' Blocks'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" style="gap: 6px;" x-show="openPanels.elements" x-cloak>
                        <template x-for="el in elementList" :key="el.key">
                            <button type="button"
                                    class="dds-layer-btn"
                                    :class="selectedBlock === el.key ? 'is-selected' : ''"
                                    @click="selectBlock(el.key)">
                                <span style="display: inline-flex; align-items: center; gap: 7px;">
                                    <i :class="el.icon" style="width: 14px; text-align: center;"></i>
                                    <span x-text="el.label"></span>
                                </span>
                                <span class="dds-layer-tag" x-text="isBlockCustomized(el.key) ? 'Edited' : 'Default'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Table Column Widths (%) -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.col_widths ? 'is-open' : ''"
                            @click="togglePanel('col_widths')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-table-columns"></i>
                            <span>Table Column Widths (%)</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="activeColWidths.length + ' Cols'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" x-show="openPanels.col_widths" x-cloak>
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px;">
                            <p style="font-size: 11px; color: #64748B; margin: 0;">
                                Drag table vertical borders or adjust % below:
                            </p>
                            <button type="button"
                                    x-show="(designs[activeDoc]?.table?.col_widths || []).length > 0"
                                    @click="resetColumnWidths()"
                                    style="font-size: 10px; font-weight: 800; color: #0052B4; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 5px; padding: 2px 8px; cursor: pointer; white-space: nowrap; flex-shrink: 0;">
                                Reset Cols
                            </button>
                        </div>
                        <template x-if="activeColWidths.length > 0">
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <template x-for="(colPct, cIdx) in activeColWidths" :key="cIdx">
                                    <div style="display: grid; grid-template-columns: 1fr 78px; align-items: center; gap: 6px;">
                                        <span style="font-size: 11.5px; font-weight: 700; color: #1E293B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                              x-text="(activeColNames[cIdx] || ('Col ' + (cIdx + 1)))"></span>
                                        <div style="display: flex; align-items: center; gap: 3px;">
                                            <input type="number" step="0.5" min="4" max="85"
                                                   class="dds-input"
                                                   style="padding: 3px 5px; text-align: right;"
                                                   :value="colPct"
                                                   @input="setColumnWidth(cIdx, $event.target.value)">
                                            <span style="font-size: 11px; font-weight: 700; color: #64748B;">%</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <template x-if="activeColWidths.length === 0">
                            <div style="font-size: 11px; color: #64748B;">No table detected on active preview.</div>
                        </template>
                    </div>
                </div>

                <!-- Company Document Status List -->
                <div class="dds-card">
                    <button type="button"
                            class="dds-card-head"
                            :class="openPanels.documents ? 'is-open' : ''"
                            @click="togglePanel('documents')">
                        <span class="dds-card-title">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Company Documents</span>
                        </span>
                        <span class="dds-head-right">
                            <span class="dds-head-badge" x-text="Object.keys(savedStatus).length + '/' + Object.keys(docLabels).length + ' Custom'"></span>
                            <i class="fa-solid fa-chevron-down dds-head-chevron"></i>
                        </span>
                    </button>
                    <div class="dds-card-body" style="gap: 6px; display: none;" x-show="openPanels.documents" x-cloak>
                        @php
                            $studioDocIcons = [
                                'invoice' => 'fa-solid fa-file-invoice',
                                'sales_tax_invoice' => 'fa-solid fa-receipt',
                                'sindh_sales_tax_invoice' => 'fa-solid fa-file-invoice-dollar',
                                'quotation' => 'fa-solid fa-file-lines',
                                'delivery_challan' => 'fa-solid fa-truck',
                                'work_completion' => 'fa-solid fa-certificate',
                                'comparative_statement' => 'fa-solid fa-scale-balanced',
                            ];
                            $studioDocCardTitles = [
                                'invoice' => ($availableDocs['invoice']['label'] ?? 'Bill / Cash Memo'),
                                'sales_tax_invoice' => 'GST Invoice (18%)',
                                'sindh_sales_tax_invoice' => 'SST Invoice (15%)',
                                'quotation' => 'Quotation / Estimate',
                                'delivery_challan' => 'Delivery Challan',
                                'work_completion' => 'Work Completion',
                                'comparative_statement' => 'Comparative Sheet',
                            ];
                        @endphp
                        @foreach($availableDocs as $docKey => $docMeta)
                            <button type="button"
                                    @click="switchDocument('{{ $docKey }}')"
                                    title="{{ $docMeta['label'] }}"
                                    class="dds-doc-row-card"
                                    :class="activeDoc === '{{ $docKey }}' ? 'is-selected' : ''">
                                <span class="dds-doc-row-left">
                                    <span class="dds-doc-row-ico">
                                        <i class="{{ $studioDocIcons[$docKey] ?? 'fa-solid fa-file-lines' }}"></i>
                                    </span>
                                    <span class="dds-doc-row-name">{{ $studioDocCardTitles[$docKey] ?? $docMeta['short'] }}</span>
                                </span>
                                <span class="dds-layer-tag"
                                      :style="savedStatus['{{ $docKey }}'] ? 'background: #DCFCE7; color: #166534;' : (activeDoc === '{{ $docKey }}' ? 'background: #DBEAFE; color: #0052B4;' : 'background: #F1F5F9; color: #64748B;')"
                                      x-text="savedStatus['{{ $docKey }}'] ? 'Custom' : 'Locked'">Locked</span>
                            </button>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <!-- Secondary Modal: Manage Letterhead Header/Footer/Full-Page Images -->
        <div x-show="uploadDrawerOpen"
             x-cloak
             @click.self="uploadDrawerOpen = false"
             style="display: none; position: fixed; inset: 0; z-index: 60; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 16px;"
             :style="uploadDrawerOpen ? 'display: flex;' : 'display: none;'">
            <div style="width: 100%; max-width: 540px; background: #FFFFFF; border: 2px solid #0866D9; border-radius: 14px; overflow: hidden; box-shadow: 0 22px 50px rgba(11, 40, 99, 0.3);">
                <div style="padding: 13px 18px; background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 14px; font-weight: 800;"><i class="fa-solid fa-image mr-1.5"></i> Manage Company Letterhead Graphics</span>
                    <button type="button" @click="uploadDrawerOpen = false" style="background: rgba(255,255,255,0.2); border: 0; color: #FFFFFF; width: 26px; height: 26px; border-radius: 999px; font-weight: 700; cursor: pointer;">&times;</button>
                </div>
                <form action="{{ route('companies.letterhead.update', $company) }}" method="POST" enctype="multipart/form-data" style="padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                    @csrf
                    <div>
                        <label class="dds-lbl">Letterhead Mode</label>
                        <select name="letterhead_type" class="dds-select">
                            <option value="system_default" {{ $company->letterhead_type === 'system_default' ? 'selected' : '' }}>Official Built-in Template</option>
                            <option value="header_footer" {{ $company->letterhead_type === 'header_footer' ? 'selected' : '' }}>Header &amp; Footer Banners</option>
                            <option value="full_page" {{ $company->letterhead_type === 'full_page' ? 'selected' : '' }}>Full A4 Sheet Image</option>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label class="dds-lbl">Header Banner Image</label>
                            <input type="file" name="header_image_file" accept="image/*" class="dds-input" style="font-size: 11px;">
                        </div>
                        <div>
                            <label class="dds-lbl">Footer Banner Image</label>
                            <input type="file" name="footer_image_file" accept="image/*" class="dds-input" style="font-size: 11px;">
                        </div>
                    </div>
                    <div>
                        <label class="dds-lbl">Full-Page A4 Letterhead Background</label>
                        <input type="file" name="full_letterhead_image_file" accept="image/*" class="dds-input" style="font-size: 11px;">
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                        <div>
                            <label class="dds-lbl">Top Margin (px)</label>
                            <input type="number" name="body_top_margin" value="{{ $company->body_top_margin }}" class="dds-input">
                        </div>
                        <div>
                            <label class="dds-lbl">Bottom Margin (px)</label>
                            <input type="number" name="body_bottom_margin" value="{{ $company->body_bottom_margin }}" class="dds-input">
                        </div>
                        <div>
                            <label class="dds-lbl">Side Margin (px)</label>
                            <input type="number" name="body_side_margin" value="{{ $company->body_side_margin }}" class="dds-input">
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: 8px; padding-top: 8px; border-top: 1px solid #E2E8F0;">
                        <button type="button" @click="uploadDrawerOpen = false" class="dds-btn dds-btn-reset" style="color: #475569; border-color: #CBD5E1;">Cancel</button>
                        <button type="submit" class="dds-btn dds-btn-save">Save Graphics</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Custom Font Upload Modal -->
        <div x-show="uploadFontModalOpen"
             x-cloak
             @click.self="uploadFontModalOpen = false"
             style="display: none; position: fixed; inset: 0; z-index: 65; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 16px;"
             :style="uploadFontModalOpen ? 'display: flex;' : 'display: none;'">
            <div style="width: 100%; max-width: 420px; background: #FFFFFF; border: 2px solid #1565C0; border-radius: 14px; overflow: hidden;">
                <div style="padding: 13px 18px; background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 14px; font-weight: 800;"><i class="fa-solid fa-font mr-1.5"></i> Upload Downloaded Font</span>
                    <button type="button" @click="uploadFontModalOpen = false" style="background: rgba(255,255,255,0.2); border: 0; color: #FFFFFF; width: 26px; height: 26px; border-radius: 999px; cursor: pointer;">&times;</button>
                </div>
                <div style="padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                    <div x-show="uploadFontErr" style="padding: 8px 10px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FCA5A5; color: #B91C1C; font-size: 11.5px; font-weight: 700;" x-text="uploadFontErr"></div>
                    <div>
                        <label class="dds-lbl">Font Name (Optional)</label>
                        <input type="text" x-model="newFontName" placeholder="e.g. Montserrat" class="dds-input">
                    </div>
                    <div>
                        <label class="dds-lbl">Font File (.ttf, .otf, .woff, .woff2)</label>
                        <input type="file" id="lhdCustomFontInput" accept=".ttf,.otf,.woff,.woff2" style="width: 100%; font-size: 12px;">
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: 8px; padding-top: 8px; border-top: 1px solid #E2E8F0;">
                        <button type="button" @click="uploadFontModalOpen = false" class="dds-btn dds-btn-reset" style="color:#475569; border-color:#CBD5E1;">Cancel</button>
                        <button type="button" @click="submitCustomFontUpload()" :disabled="uploadFontBusy" class="dds-btn dds-btn-save" x-text="uploadFontBusy ? 'Uploading...' : 'Upload Font'"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function docStudioController() {
            const initialDesigns = @js($designsPayload);
            const defaultTemplate = @js($defaultSettings);
            const clone = (o) => JSON.parse(JSON.stringify(o));

            return {
                activeDoc: '{{ $activeDocType }}',
                selectedBlock: 'global',
                paperMode: 'letterhead',
                showStamp: true,
                zoomMode: 'fit',
                busy: false,
                uploadDrawerOpen: false,
                uploadFontModalOpen: false,
                uploadFontBusy: false,
                uploadFontErr: '',
                newFontName: '',
                selectedBillId: '{{ $sampleBill->id ?? 0 }}',
                uploadedCustomFonts: @js($lhdCustomFonts),
                savedStatus: @js($savedStatusMap),
                designs: clone(initialDesigns),
                savedSnapshot: clone(initialDesigns),
                docLabels: @js(collect($availableDocs)->mapWithKeys(fn($d, $k) => [$k => $d['label']])->all()),
                activeColWidths: [],
                activeColNames: [],
                openPanels: {
                    typography: true,
                    table_style: true,
                    summary_box: false,
                    stamp_box: false,
                    page_extras: false,
                    elements: true,
                    col_widths: true,
                    documents: false
                },
                blockLabels: {
                    global: 'Full Document',
                    title: 'Header / Title',
                    party: 'Party Details',
                    meta_date: 'Date / Meta Box',
                    table_header: 'Table Header',
                    table_body: 'Table Rows',
                    table: 'Items Table',
                    summary: 'Totals / Summary',
                    terms: 'Terms',
                    stamp: 'Stamp & Sign'
                },
                blockShortLabels: {
                    global: 'Full Doc',
                    title: 'Header',
                    party: 'Party',
                    meta_date: 'Date Box',
                    table_header: 'TH Header',
                    table_body: 'Table Rows',
                    table: 'Table',
                    summary: 'Totals Box',
                    terms: 'Terms',
                    stamp: 'Stamp'
                },
                elementList: [
                    { key: 'global', label: 'Full Document', icon: 'fa-solid fa-file-lines' },
                    { key: 'title', label: 'Header / Title', icon: 'fa-solid fa-heading' },
                    { key: 'party', label: 'Party Details', icon: 'fa-solid fa-address-card' },
                    { key: 'meta_date', label: 'Date / Meta Box', icon: 'fa-solid fa-calendar-days' },
                    { key: 'table_header', label: 'Table Header (TH)', icon: 'fa-solid fa-table-list' },
                    { key: 'table_body', label: 'Table Rows (TD)', icon: 'fa-solid fa-table-cells' },
                    { key: 'summary', label: 'Totals Box', icon: 'fa-solid fa-calculator' },
                    { key: 'terms', label: 'Terms & Conditions', icon: 'fa-solid fa-list-check' },
                    { key: 'stamp', label: 'Stamp & Signature', icon: 'fa-solid fa-stamp' }
                ],

                togglePanel(key) {
                    if (Object.prototype.hasOwnProperty.call(this.openPanels, key)) {
                        this.openPanels[key] = !this.openPanels[key];
                    }
                },

                openRelevantPanelsForBlock(bk) {
                    this.openPanels.typography = false;
                    this.openPanels.table_style = false;
                    this.openPanels.summary_box = false;
                    this.openPanels.stamp_box = false;
                    this.openPanels.page_extras = false;
                    this.openPanels.col_widths = false;

                    if (bk === 'summary') {
                        this.openPanels.summary_box = true;
                        this.openPanels.typography = true;
                    } else if (bk === 'stamp') {
                        this.openPanels.stamp_box = true;
                        this.openPanels.typography = true;
                    } else if (bk === 'table_header' || bk === 'table_body' || bk === 'table') {
                        this.openPanels.table_style = true;
                        this.openPanels.col_widths = true;
                        this.openPanels.typography = true;
                    } else if (bk === 'meta_date' || bk === 'terms') {
                        this.openPanels.page_extras = true;
                        this.openPanels.typography = true;
                    } else if (bk === 'title' || bk === 'party') {
                        this.openPanels.typography = true;
                    } else {
                        this.openPanels.typography = true;
                        this.openPanels.page_extras = true;
                    }
                },

                getActiveBlockBg() {
                    const b = this.designs[this.activeDoc]?.blocks?.[this.selectedBlock];
                    return b ? (b.bg || '') : '';
                },

                setActiveBlockBg(clr) {
                    const b = this.designs[this.activeDoc]?.blocks?.[this.selectedBlock];
                    if (b && Object.prototype.hasOwnProperty.call(b, 'bg')) {
                        b.bg = clr || '';
                        this.applyLive();
                    }
                },

                initStudio() {
                    this.$nextTick(() => {
                        this.applyAllTabs();
                        this.refreshColumnList();
                        this.rescaleCanvas();
                    });
                    window.addEventListener('resize', () => this.rescaleCanvas());
                    if (typeof ResizeObserver !== 'undefined') {
                        const st = document.getElementById('ddsStage');
                        if (st) new ResizeObserver(() => this.rescaleCanvas()).observe(st);
                    }
                },

                getActiveScope() {
                    return document.querySelector('#designer-panel-' + this.activeDoc + ' .orig-doc-wrap');
                },

                switchDocument(docKey) {
                    this.activeDoc = docKey;
                    this.$nextTick(() => {
                        this.applyLive();
                        this.refreshColumnList();
                    });
                },

                selectBlock(blockKey) {
                    this.selectedBlock = blockKey === 'table' ? 'table_body' : blockKey;
                    this.openRelevantPanelsForBlock(this.selectedBlock);
                    const scope = this.getActiveScope();
                    if (scope && window.erpSelectDocumentBlock) {
                        const target = (this.selectedBlock === 'table_header' || this.selectedBlock === 'table_body') ? 'table' : this.selectedBlock;
                        window.erpSelectDocumentBlock(scope, target === 'global' ? null : target);
                    }
                },

                isDirtyDoc(docKey) {
                    return JSON.stringify(this.designs[docKey] || {}) !== JSON.stringify(this.savedSnapshot[docKey] || {});
                },

                isBlockCustomized(blockKey) {
                    const d = this.designs[this.activeDoc] || {};
                    if (blockKey === 'global') return Boolean(d.font_family || d.base_font_size || d.line_height || d.margins?.top || d.margins?.bottom || d.margins?.side);
                    if (blockKey === 'table_header') return Boolean(d.table?.th_bg || d.table?.header_font_size || d.table?.header_bold || d.table?.header_align || d.table?.header_pad_y !== null);
                    if (blockKey === 'table_body') return Boolean(d.table?.body_font_size || d.table?.body_align || d.table?.row_pad_y !== null || d.table?.border_color || d.table?.border_width !== null || (d.table?.col_widths || []).length > 0);
                    const b = d.blocks?.[blockKey] || {};
                    return Boolean(b.font_size || b.bold || b.align || b.bg || b.height || b.width || (b.offset_y && b.offset_y !== 0) || (b.offset_x && b.offset_x !== 0) || b.border_style || (b.custom_text && b.custom_text.trim()) || b.visible === false);
                },

                applyAllTabs() {
                    Object.keys(this.designs).forEach((dk) => {
                        const scope = document.querySelector('#designer-panel-' + dk + ' .orig-doc-wrap');
                        if (!scope || !window.erpApplyDocumentDesign) return;
                        this.applyScopeForKey(dk, scope);
                    });
                },

                applyScopeForKey(dk, scope) {
                    window.erpApplyDocumentDesign(scope, this.designs[dk], {
                        interactive: true,
                        injectDynamicCss: true,
                        selectedBlock: (this.selectedBlock === 'table_header' || this.selectedBlock === 'table_body') ? 'table' : (this.selectedBlock === 'global' ? null : this.selectedBlock),
                        onSelectBlock: (bk) => {
                            this.selectedBlock = bk === 'table' ? 'table_body' : bk;
                            this.openRelevantPanelsForBlock(this.selectedBlock);
                        },
                        onColsChange: (widths) => {
                            this.designs[dk].table.col_widths = widths;
                            this.activeColWidths = widths.slice();
                        },
                        onRowPadChange: (pad) => {
                            this.designs[dk].table.row_pad_y = pad;
                            this.applyScopeForKey(dk, scope);
                        },
                        onMetaHeightChange: (h) => {
                            this.designs[dk].blocks.meta_date.height = h;
                            this.applyScopeForKey(dk, scope);
                        },
                        onSummaryMove: (oy) => {
                            if (!this.designs[dk].blocks.summary) this.designs[dk].blocks.summary = {};
                            this.designs[dk].blocks.summary.offset_y = oy;
                            this.applyScopeForKey(dk, scope);
                        },
                        onStampMove: (ox, oy) => {
                            this.designs[dk].blocks.stamp.offset_x = ox;
                            this.designs[dk].blocks.stamp.offset_y = oy;
                            this.applyScopeForKey(dk, scope);
                        }
                    });
                },

                applyLive() {
                    const scope = this.getActiveScope();
                    if (scope) {
                        this.applyScopeForKey(this.activeDoc, scope);
                    }
                },

                refreshColumnList() {
                    const scope = this.getActiveScope();
                    if (!scope) {
                        this.activeColWidths = [];
                        this.activeColNames = [];
                        return;
                    }
                    const tbl = scope.querySelector('table.orig-items-table, table.cs-table');
                    if (!tbl) {
                        this.activeColWidths = [];
                        this.activeColNames = [];
                        return;
                    }
                    const thead = tbl.querySelector('thead');
                    const leaves = thead
                        ? Array.from(thead.querySelectorAll('th'))
                            .filter((th) => parseInt(th.getAttribute('colspan') || '1', 10) <= 1)
                            .map((th) => ({ th, left: th.getBoundingClientRect().left, name: (th.innerText || th.textContent || '').replace(/\s+/g, ' ').trim() }))
                            .sort((a, b) => a.left - b.left)
                        : [];

                    this.activeColNames = leaves.map((x, idx) => x.name || ('Column ' + (idx + 1)));
                    const savedCols = this.designs[this.activeDoc]?.table?.col_widths || [];
                    if (savedCols.length === leaves.length && savedCols.length > 0) {
                        this.activeColWidths = savedCols.slice();
                    } else if (window.erpReadTableColumnWidths) {
                        this.activeColWidths = window.erpReadTableColumnWidths(scope);
                    } else {
                        this.activeColWidths = [];
                    }
                },

                setColumnWidth(idx, val) {
                    const num = parseFloat(val);
                    if (isNaN(num)) return;
                    const clamped = Math.max(4, Math.min(85, Math.round(num * 100) / 100));
                    const next = this.activeColWidths.slice();
                    next[idx] = clamped;
                    this.activeColWidths = next;
                    this.designs[this.activeDoc].table.col_widths = next;
                    this.applyLive();
                },

                resetColumnWidths() {
                    this.designs[this.activeDoc].table.col_widths = [];
                    const scope = this.getActiveScope();
                    if (scope) {
                        if (window.erpResetTableColumnWidths) {
                            window.erpResetTableColumnWidths(scope);
                        } else {
                            const tbl = scope.querySelector('table.orig-items-table, table.cs-table');
                            if (tbl) {
                                tbl.style.removeProperty('table-layout');
                                tbl.querySelectorAll('colgroup[data-erp-colgroup="1"]').forEach((c) => c.remove());
                                tbl.querySelectorAll('th').forEach((th) => {
                                    th.style.removeProperty('min-width');
                                });
                            }
                        }
                    }
                    this.applyLive();
                    this.$nextTick(() => this.refreshColumnList());
                },

                getActiveFontSize() {
                    const d = this.designs[this.activeDoc];
                    if (!d) return null;
                    if (this.selectedBlock === 'global') return d.base_font_size;
                    if (this.selectedBlock === 'table_header') return d.table.header_font_size;
                    if (this.selectedBlock === 'table_body' || this.selectedBlock === 'table') return d.table.body_font_size;
                    return d.blocks[this.selectedBlock]?.font_size ?? null;
                },

                setActiveFontSize(val) {
                    const v = (val === '' || val === null) ? null : parseFloat(val);
                    const d = this.designs[this.activeDoc];
                    if (this.selectedBlock === 'global') d.base_font_size = v;
                    else if (this.selectedBlock === 'table_header') d.table.header_font_size = v;
                    else if (this.selectedBlock === 'table_body' || this.selectedBlock === 'table') d.table.body_font_size = v;
                    else if (d.blocks[this.selectedBlock]) d.blocks[this.selectedBlock].font_size = v;
                    this.applyLive();
                },

                stepActiveFontSize(delta) {
                    const cur = parseFloat(this.getActiveFontSize() ?? 12);
                    const next = Math.max(7, Math.min(36, Math.round((cur + delta) * 10) / 10));
                    this.setActiveFontSize(next);
                },

                stepLineHeight(delta) {
                    const cur = parseFloat(this.designs[this.activeDoc].line_height ?? 1.35);
                    this.designs[this.activeDoc].line_height = Math.max(0.9, Math.min(2.4, Math.round((cur + delta) * 100) / 100));
                    this.applyLive();
                },

                getActiveBold() {
                    const d = this.designs[this.activeDoc];
                    if (this.selectedBlock === 'table_header') return d.table.header_bold || '';
                    return d.blocks[this.selectedBlock]?.bold || '';
                },

                setActiveBold(val) {
                    const d = this.designs[this.activeDoc];
                    if (this.selectedBlock === 'table_header') d.table.header_bold = val;
                    else if (d.blocks[this.selectedBlock]) d.blocks[this.selectedBlock].bold = val;
                    this.applyLive();
                },

                getActiveAlign() {
                    const d = this.designs[this.activeDoc];
                    if (this.selectedBlock === 'table_header') return d.table.header_align || '';
                    if (this.selectedBlock === 'table_body' || this.selectedBlock === 'table') return d.table.body_align || '';
                    return d.blocks[this.selectedBlock]?.align || '';
                },

                setActiveAlign(val) {
                    const d = this.designs[this.activeDoc];
                    if (this.selectedBlock === 'table_header') d.table.header_align = val;
                    else if (this.selectedBlock === 'table_body' || this.selectedBlock === 'table') d.table.body_align = val;
                    else if (d.blocks[this.selectedBlock]) d.blocks[this.selectedBlock].align = val;
                    this.applyLive();
                },

                stepTableNum(field, delta, minV, maxV) {
                    const cur = parseInt(this.designs[this.activeDoc].table[field] ?? 6, 10);
                    this.designs[this.activeDoc].table[field] = Math.max(minV, Math.min(maxV, cur + delta));
                    this.applyLive();
                },

                stepMetaHeight(delta) {
                    const cur = parseInt(this.designs[this.activeDoc].blocks.meta_date.height ?? 28, 10);
                    this.designs[this.activeDoc].blocks.meta_date.height = Math.max(18, Math.min(200, cur + delta));
                    this.applyLive();
                },

                stepSummaryWidth(delta) {
                    const cur = parseInt(this.designs[this.activeDoc].blocks.summary.width ?? 50, 10);
                    this.designs[this.activeDoc].blocks.summary.width = Math.max(25, Math.min(100, cur + delta));
                    this.applyLive();
                },

                stepSummaryOffset(delta) {
                    if (!this.designs[this.activeDoc].blocks.summary) this.designs[this.activeDoc].blocks.summary = {};
                    const cur = parseInt(this.designs[this.activeDoc].blocks.summary.offset_y ?? 0, 10);
                    this.designs[this.activeDoc].blocks.summary.offset_y = Math.max(-160, Math.min(220, cur + delta));
                    this.applyLive();
                },

                stepStampOffset(axis, delta) {
                    const cur = parseInt(this.designs[this.activeDoc].blocks.stamp[axis] ?? 0, 10);
                    this.designs[this.activeDoc].blocks.stamp[axis] = cur + delta;
                    this.applyLive();
                },

                resetSelectedBlock() {
                    const d = this.designs[this.activeDoc];
                    const def = clone(defaultTemplate);
                    if (this.selectedBlock === 'table_header') {
                        d.table.th_bg = '';
                        d.table.header_font_size = null;
                        d.table.header_bold = '';
                        d.table.header_align = '';
                        d.table.header_pad_y = null;
                    } else if (this.selectedBlock === 'table_body' || this.selectedBlock === 'table') {
                        d.table.body_font_size = null;
                        d.table.body_align = '';
                        d.table.row_pad_y = null;
                        d.table.border_color = '';
                        d.table.border_width = null;
                        d.table.col_widths = [];
                    } else if (d.blocks[this.selectedBlock]) {
                        d.blocks[this.selectedBlock] = clone(def.blocks[this.selectedBlock]);
                    }
                    this.applyLive();
                    this.$nextTick(() => this.refreshColumnList());
                },

                rescaleCanvas() {
                    const sheet = document.getElementById('ddsA4Sheet');
                    const vp = document.getElementById('ddsViewport');
                    const stage = document.getElementById('ddsStage');
                    if (!sheet || !vp || !stage) return;
                    const avail = Math.max(300, stage.clientWidth - 40);
                    const scale = this.zoomMode === 'actual' ? 1 : Math.max(0.45, Math.min(1, avail / 794));
                    sheet.style.transform = 'scale(' + scale + ')';
                    vp.style.width = Math.round(794 * scale) + 'px';
                    vp.style.height = Math.round(1123 * scale) + 'px';
                },

                async loadSampleBillPreview() {
                    try {
                        const url = '{{ route("companies.letterhead.preview", $company) }}?bill_id=' + encodeURIComponent(this.selectedBillId);
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        if (data.success && data.documents_html) {
                            Object.keys(data.documents_html).forEach((dk) => {
                                const panel = document.getElementById('designer-panel-' + dk);
                                if (panel) panel.innerHTML = data.documents_html[dk];
                            });
                            this.$nextTick(() => {
                                this.applyAllTabs();
                                this.refreshColumnList();
                            });
                        }
                    } catch (e) {
                        window.erpPopup.error('Failed to load bill preview: ' + e.message);
                    }
                },

                async saveAllDesigns() {
                    this.busy = true;
                    try {
                        const res = await fetch('{{ route("companies.letterhead.design.save", $company) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                document_type: this.activeDoc,
                                designs: this.designs
                            })
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            window.erpPopup.error(data.message || 'Unable to save template customization.');
                            return;
                        }
                        this.savedStatus = data.saved_status_map || {};
                        this.savedSnapshot = clone(this.designs);
                        window.erpPopup.success(data.message || 'Template saved across the entire software.');
                    } catch (e) {
                        window.erpPopup.error('Save failed: ' + e.message);
                    } finally {
                        this.busy = false;
                    }
                },

                async resetActiveDocument() {
                    const label = this.docLabels[this.activeDoc] || this.activeDoc;
                    const ok = await window.erpPopup.confirm(
                        'Restore Locked Default?',
                        `Reset "${label}" for {{ $company->company_name }} back to its original locked template? All custom fonts, column widths, spacing & color edits for this document will be removed.`,
                        { confirmText: 'Restore Default', tone: 'danger' }
                    );
                    if (!ok) return;

                    this.busy = true;
                    try {
                        const res = await fetch('{{ route("companies.letterhead.design.reset", $company) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ document_type: this.activeDoc })
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            window.erpPopup.error(data.message || 'Reset failed.');
                            return;
                        }
                        this.designs[this.activeDoc] = clone(data.default_settings || defaultTemplate);
                        this.savedSnapshot[this.activeDoc] = clone(this.designs[this.activeDoc]);
                        this.savedStatus = data.saved_status_map || {};
                        this.resetColumnWidths();
                        this.applyLive();
                        this.$nextTick(() => this.refreshColumnList());
                        window.erpPopup.success(data.message || 'Document restored to locked default.');
                    } catch (e) {
                        window.erpPopup.error('Reset failed: ' + e.message);
                    } finally {
                        this.busy = false;
                    }
                },

                async submitCustomFontUpload() {
                    const input = document.getElementById('lhdCustomFontInput');
                    const file = input?.files?.[0];
                    if (!file) {
                        this.uploadFontErr = 'Please select a .ttf, .otf, .woff, or .woff2 file.';
                        return;
                    }
                    this.uploadFontErr = '';
                    this.uploadFontBusy = true;
                    const fd = new FormData();
                    fd.append('font_name', this.newFontName || '');
                    fd.append('font_file', file);
                    try {
                        const res = await fetch('{{ route("settings.font-system.upload") }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: fd
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.uploadFontErr = data.message || 'Upload failed.';
                            return;
                        }
                        if (data.font) {
                            const fUrl = '{{ url('/') }}/' + String(data.font.file_path || '').replace(/^\/+/, '');
                            const st = document.createElement('style');
                            st.textContent = `@font-face { font-family: '${data.font.name}'; src: url('${fUrl}') format('${data.font.format || 'truetype'}'); font-weight: 100 900; font-style: normal; }`;
                            document.head.appendChild(st);
                            this.uploadedCustomFonts = this.uploadedCustomFonts.filter((x) => x.name !== data.font.name);
                            this.uploadedCustomFonts.push(data.font);
                            this.designs[this.activeDoc].font_family = "'" + data.font.name + "', Arial, sans-serif";
                            this.applyLive();
                        }
                        this.newFontName = '';
                        if (input) input.value = '';
                        this.uploadFontModalOpen = false;
                        window.erpPopup.success('Font uploaded and applied to preview.');
                    } catch (e) {
                        this.uploadFontErr = 'Upload error: ' + e.message;
                    } finally {
                        this.uploadFontBusy = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>
