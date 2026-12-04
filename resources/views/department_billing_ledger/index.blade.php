<x-app-layout>
    <style>
        .dbl-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .dbl-container {
            max-width: 1480px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .dbl-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .dbl-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }
        .dbl-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .dbl-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dbl-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .dbl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 15px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .dbl-btn-white {
            background: #ffffff;
            border-color: #cfd9e6;
            color: #0e2443;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .dbl-btn-white:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .dbl-btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24);
        }
        .dbl-btn-primary:hover {
            background: #1851b5;
        }
        .dbl-btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .dbl-btn-navy:hover {
            background: #0e2443;
        }

        /* 3 Summary Cards (Matched to Department & Cost Centers Theme) */
        .dbl-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 960px) {
            .dbl-stats-grid { grid-template-columns: 1fr; }
        }
        .dbl-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 18px 22px;
            min-height: 124px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .dbl-stat-card.is-navy { border-bottom-color: #0e2443; }
        .dbl-stat-card.is-teal { border-bottom-color: #059669; }
        .dbl-stat-label {
            font-size: 0.84rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #0e2443;
        }
        .dbl-stat-val {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.1;
            margin: 5px 0 3px;
        }
        .dbl-stat-sub {
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
        }
        .dbl-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .dbl-stat-icon.is-navy {
            background: #eef2f7;
            border-color: #cbd5e1;
            color: #0e2443;
        }
        .dbl-stat-icon.is-teal {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #059669;
        }

        /* Directory Card & Controls */
        .dbl-dir-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            overflow: visible;
        }
        .dbl-dir-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 12px 12px 0 0;
            padding: 16px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .dbl-filter-bar {
            padding: 14px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .dbl-filter-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
        }
        .dbl-search-wrap {
            position: relative;
            width: 280px;
            max-width: 100%;
        }
        .dbl-search-input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 34px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.82rem;
            color: #0e2443;
            outline: none;
        }
        .dbl-search-input:focus {
            border-color: #1f62d6 !important;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .dbl-select {
            height: 36px;
            padding: 0 30px 0 10px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.8rem;
            font-weight: 600;
            color: #0e2443;
            background-color: #ffffff;
        }

        /* Data Table */
        .dbl-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .dbl-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .dbl-table thead tr {
            background-color: #0e2443;
            color: #ffffff;
        }
        .dbl-table thead th {
            padding: 11px 12px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff;
            white-space: nowrap;
            position: relative;
            vertical-align: middle;
        }
        .dbl-th-inner {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .dbl-col-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dbl-col-filter-btn:hover,
        .dbl-col-filter-btn.is-filtered {
            background: #1f62d6;
            border-color: #60a5fa;
            color: #ffffff;
        }
        .dbl-table tbody tr:nth-child(odd) { background: #ffffff; }
        .dbl-table tbody tr:nth-child(even) { background: #f8fafd; }
        .dbl-table tbody tr:hover { background: #f1f6fc; }
        .dbl-table tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.79rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .dbl-icon-btn {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            border: 1px solid #d5e0ec;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dbl-icon-btn:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #1f62d6;
        }
        .dbl-icon-btn-danger:hover {
            border-color: #fecdd3;
            background: #fff1f2;
            color: #be123c;
        }

        /* Excel-Style Header Filter Popover */
        .dbl-filter-popover {
            position: fixed;
            z-index: 80;
            width: 255px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 14px 32px rgba(14, 36, 67, 0.22);
            color: #0e2443;
            padding: 10px;
            text-transform: none;
            letter-spacing: normal;
            font-weight: 500;
        }
        .dbl-sort-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: #0e2443;
            font-size: 0.77rem;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
        }
        .dbl-sort-btn:hover {
            background: #eff6ff;
            color: #1f62d6;
        }
        .dbl-pop-list {
            max-height: 175px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 6px;
            margin: 8px 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            background: #f8fafd;
        }
        .dbl-pop-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.76rem;
            color: #1e293b;
            padding: 3px 4px;
            border-radius: 5px;
            cursor: pointer;
        }
        .dbl-pop-item:hover { background: #e8f1ff; }

        /* Modals & Toast */
        .dbl-toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 95;
            background: #0e2443;
            color: #ffffff;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 25px rgba(14, 36, 67, 0.25);
        }
        .dbl-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 75;
            background: rgba(14, 36, 67, 0.56);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .dbl-modal-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 22px 45px rgba(14, 36, 67, 0.25);
            width: 100%;
            max-height: calc(100vh - 36px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        [x-cloak] { display: none !important; }
    </style>

    @php
        $exportUrl = route('department-billing-ledger.export', request()->query());
    @endphp

    <div class="dbl-shell"
         x-data="departmentBillingLedger({
             distinctOptions: @js($distinctOptions),
             activeColFilters: @js($colFilters),
             sortBy: @js($sortBy),
             sortDir: @js($sortDir)
         })">
        <div class="dbl-container">

            <!-- Page Header -->
            <div class="dbl-header-row">
                <div>
                    <div class="dbl-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <span>Master Data Management</span>
                        <span>/</span>
                        <span style="color: #0e2443;">Department Billing Ledger</span>
                    </div>
                    <h1 class="dbl-title">
                        <svg width="26" height="26" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Department Billing Ledger</span>
                    </h1>
                    <p class="dbl-subtitle">
                        Track quarterly bills, cost centers, vendor allocations, item descriptions, and tax rates across departments.
                    </p>
                </div>

                <div>
                    <a href="{{ $exportUrl }}" id="btn_export_ledger_excel" class="dbl-btn dbl-btn-primary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span>Export Ledger (Excel)</span>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px; padding: 12px 16px; font-weight: 700; font-size: 0.85rem;">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; padding: 12px 16px; font-weight: 700; font-size: 0.85rem;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- 3 Summary Cards -->
            <div class="dbl-stats-grid">
                <div class="dbl-stat-card">
                    <div>
                        <div class="dbl-stat-label">Total Billed Entries</div>
                        <div class="dbl-stat-val">{{ number_format($totalBilledEntries) }}</div>
                        <div class="dbl-stat-sub">Active departmental billing records</div>
                    </div>
                    <div class="dbl-stat-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                </div>

                <div class="dbl-stat-card is-navy">
                    <div>
                        <div class="dbl-stat-label">Active Cost Centers</div>
                        <div class="dbl-stat-val">{{ number_format($activeCostCenters) }}</div>
                        <div class="dbl-stat-sub">Mapped to departmental cost centers</div>
                    </div>
                    <div class="dbl-stat-icon is-navy">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                </div>

                <div class="dbl-stat-card is-teal">
                    <div>
                        <div class="dbl-stat-label">Last Invoice Data Import</div>
                        <div class="dbl-stat-val" style="font-size: 1.45rem;">
                            {{ $lastImportDate ? $lastImportDate->format('M d, Y') : 'Not Imported Yet' }}
                        </div>
                        <div class="dbl-stat-sub">{{ $lastImportSub }}</div>
                    </div>
                    <div class="dbl-stat-icon is-teal">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    </div>
                </div>
            </div>

            <!-- Billing Ledger Directory Card -->
            <div class="dbl-dir-card">
                <div class="dbl-dir-head">
                    <div>
                        <h2 style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin: 0;">Department Billing Ledger Directory</h2>
                        <p style="font-size: 0.78rem; color: #5b6b82; margin: 2px 0 0;">Search, filter, copy line descriptions, or bulk import departmental ledger records</p>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <button type="button" id="btn_open_ledger_bulk_import" @click="bulkModalOpen = true" class="dbl-btn dbl-btn-navy">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                            <span>Bulk Import</span>
                        </button>
                    </div>
                </div>

                <!-- Search & Dropdown Filter Bar -->
                <form id="ledger-filter-form" method="GET" action="{{ route('department-billing-ledger.index') }}" class="dbl-filter-bar">
                    <input type="hidden" name="sort_by" :value="sortBy">
                    <input type="hidden" name="sort_dir" :value="sortDir">

                    <!-- Preserve Active Header Column Multi-Filters -->
                    <template x-for="(vals, field) in activeColFilters" :key="field">
                        <div>
                            <template x-for="val in vals" :key="val">
                                <input type="hidden" :name="'col_filter[' + field + '][]'" :value="val">
                            </template>
                        </div>
                    </template>

                    <div class="dbl-filter-controls">
                        <div class="dbl-search-wrap">
                            <svg style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: #7b8ba1; pointer-events: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search description, vendor, cost center, head..." class="dbl-search-input">
                        </div>

                        <select name="cost_center" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Cost Centers</option>
                            @foreach($distinctOptions['cost_center'] as $cc)
                                <option value="{{ $cc }}" {{ $selectedCostCenter === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                            @endforeach
                        </select>

                        <select name="quarter" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Quarters</option>
                            @foreach($distinctOptions['quarter'] as $qtr)
                                <option value="{{ $qtr }}" {{ $selectedQuarter === $qtr ? 'selected' : '' }}>{{ $qtr }}</option>
                            @endforeach
                        </select>

                        <select name="vendor" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Vendors</option>
                            @foreach($distinctOptions['vendor_name'] as $vName)
                                <option value="{{ $vName }}" {{ $selectedVendor === $vName ? 'selected' : '' }}>{{ $vName }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="dbl-btn dbl-btn-white" style="height: 36px; padding: 0 12px;">Search</button>

                        @if($search !== '' || $selectedCostCenter !== '' || $selectedQuarter !== '' || $selectedVendor !== '' || !empty($colFilters) || $sortBy !== '')
                            <a href="{{ route('department-billing-ledger.index') }}" class="dbl-btn dbl-btn-white" style="height: 36px; padding: 0 12px; color: #be123c;">Reset Filters</a>
                        @endif
                    </div>

                    <div style="font-size: 0.78rem; font-weight: 700; color: #5b6b82;">
                        Showing {{ $ledgerRows->firstItem() ?? 0 }}&ndash;{{ $ledgerRows->lastItem() ?? 0 }} of {{ number_format($ledgerRows->total()) }} items
                    </div>
                </form>

                <!-- Main Ledger Table -->
                <div class="dbl-table-wrap">
                    <table class="dbl-table">
                        <thead>
                            <tr>
                                @php
                                    $headerCols = [
                                        ['key' => 'financial_year', 'label' => 'Years'],
                                        ['key' => 'cost_center', 'label' => 'Cost Center'],
                                        ['key' => 'short_name', 'label' => 'Short Name'],
                                        ['key' => 'head_of_account', 'label' => 'Head of Account'],
                                        ['key' => 'head_description', 'label' => 'Head Description'],
                                        ['key' => 'organization', 'label' => 'Organization'],
                                        ['key' => 'quarter', 'label' => 'Quarter'],
                                        ['key' => 'description', 'label' => 'Description'],
                                        ['key' => 'quantity', 'label' => 'Qty', 'align' => 'right'],
                                        ['key' => 'rate', 'label' => 'Rate', 'align' => 'right'],
                                        ['key' => 'vendor_name', 'label' => 'Vendor Name'],
                                        ['key' => 'tax_info', 'label' => 'Tax %'],
                                    ];
                                @endphp

                                @foreach($headerCols as $col)
                                    <th style="{{ ($col['align'] ?? '') === 'right' ? 'text-align: right;' : '' }}">
                                        <span class="dbl-th-inner">
                                            <span>{{ $col['label'] }}</span>
                                            <button type="button"
                                                    @click.stop="openColumnFilter('{{ $col['key'] }}', '{{ $col['label'] }}', $event)"
                                                    :class="isColFiltered('{{ $col['key'] }}') ? 'is-filtered' : ''"
                                                    class="dbl-col-filter-btn"
                                                    title="Filter / Sort {{ $col['label'] }}">
                                                <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                                            </button>
                                        </span>
                                    </th>
                                @endforeach
                                <th style="text-align: center; width: 108px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ledgerRows as $row)
                                <tr>
                                    <td style="white-space: nowrap; font-weight: 600; color: #334155;">{{ $row['financial_year'] }}</td>
                                    <td style="white-space: nowrap;">
                                        @if($row['cost_center'] !== '-')
                                            <span style="padding: 2px 7px; border-radius: 5px; background: #e8f1ff; color: #1f62d6; font-weight: 800; font-size: 0.72rem;">{{ $row['cost_center'] }}</span>
                                        @else
                                            <span style="color: #94a3b8;">-</span>
                                        @endif
                                    </td>
                                    <td style="font-weight: 600; color: #0e2443;">{{ $row['short_name'] }}</td>
                                    <td style="white-space: nowrap; font-family: monospace; font-weight: 700; color: #0e2443;">{{ $row['head_of_account'] }}</td>
                                    <td style="color: #334155;">{{ $row['head_description'] }}</td>
                                    <td style="color: #334155; max-width: 220px;">{{ $row['organization'] }}</td>
                                    <td style="white-space: nowrap;">
                                        @if($row['quarter'] !== '-')
                                            <span style="padding: 2px 8px; border-radius: 9999px; background: #f1f6fb; border: 1px solid #d5e0ec; color: #0e2443; font-weight: 700; font-size: 0.71rem;">{{ $row['quarter'] }}</span>
                                        @else
                                            <span style="color: #94a3b8;">-</span>
                                        @endif
                                    </td>
                                    <td style="font-weight: 600; color: #0e2443; min-width: 200px;">{{ $row['description'] }}</td>
                                    <td style="text-align: right; font-family: monospace; font-weight: 700;">{{ rtrim(rtrim(number_format((float) $row['quantity'], 2), '0'), '.') }}</td>
                                    <td style="text-align: right; font-family: monospace; font-weight: 700; color: #0e2443;">{{ number_format((float) $row['rate'], 2) }}</td>
                                    <td style="font-weight: 600; color: #0e2443;">{{ $row['vendor_name'] }}</td>
                                    <td style="white-space: nowrap;">
                                        <span style="padding: 2px 7px; border-radius: 5px; background: #f1f6fb; color: #132c52; font-weight: 700; font-size: 0.72rem;">{{ $row['tax_info'] }}</span>
                                    </td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <div style="display: inline-flex; align-items: center; gap: 5px;">
                                            <!-- Copy Description ONLY Icon -->
                                            <button type="button"
                                                    @click="copyDescriptionOnly({{ Js::from($row['description']) }})"
                                                    class="dbl-icon-btn"
                                                    data-action="copy-description"
                                                    title="Copy Description">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                                            </button>

                                            <!-- Edit Icon -->
                                            <button type="button"
                                                    @click="openEditModal({{ Js::from($row) }})"
                                                    class="dbl-icon-btn"
                                                    title="Edit Record">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                            </button>

                                            <!-- Delete Icon -->
                                            <form method="POST"
                                                  action="{{ route('department-billing-ledger.destroy', [$row['source_type'], $row['source_id']]) }}"
                                                  onsubmit="return confirm('Delete this ledger entry?');"
                                                  style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dbl-icon-btn dbl-icon-btn-danger" title="Delete Record">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" style="padding: 36px 16px; text-align: center; color: #64748b; font-size: 0.85rem;">
                                        No billing ledger records match the current search or filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                @if($ledgerRows->hasPages() || $ledgerRows->total() > 0)
                    <div style="padding: 14px 20px; border-top: 1px solid #e2e8f0; background: #f8fafd; border-radius: 0 0 12px 12px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                        <div style="font-size: 0.78rem; font-weight: 700; color: #475569;">
                            Showing {{ $ledgerRows->firstItem() ?? 0 }}&ndash;{{ $ledgerRows->lastItem() ?? 0 }} of {{ number_format($ledgerRows->total()) }} records
                        </div>
                        <div>
                            {{ $ledgerRows->withQueryString()->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>

        <!-- Excel-Style Floating Column Filter Popover (image2.jpeg Structure + Dept Theme) -->
        <div x-show="filterPopover.open"
             x-cloak
             @click.outside="filterPopover.open = false"
             class="dbl-filter-popover"
             :style="{ top: filterPopover.top + 'px', left: filterPopover.left + 'px' }">
            <div style="font-size: 0.74rem; font-weight: 800; color: #0e2443; padding-bottom: 6px; margin-bottom: 6px; border-bottom: 1px solid #e2e8f0;"
                 x-text="'Filter & Sort: ' + filterPopover.label"></div>

            <button type="button" class="dbl-sort-btn" @click="applySort(filterPopover.field, 'asc')">
                <span>&uarr;&darr; Sort A to Z</span>
            </button>
            <button type="button" class="dbl-sort-btn" @click="applySort(filterPopover.field, 'desc')">
                <span>&darr;&uarr; Sort Z to A</span>
            </button>

            <div style="margin-top: 6px;">
                <input type="text"
                       x-model="filterPopover.search"
                       placeholder="Search values..."
                       style="width: 100%; height: 30px; padding: 0 9px; border: 1px solid #cfd9e6; border-radius: 6px; font-size: 0.76rem; outline: none;">
            </div>

            <div class="dbl-pop-list">
                <label class="dbl-pop-item" style="font-weight: 800; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px;">
                    <input type="checkbox"
                           :checked="allPopoverSelected"
                           @change="togglePopoverSelectAll($event.target.checked)"
                           style="accent-color: #1f62d6;">
                    <span>(Select All)</span>
                </label>

                <template x-for="opt in filteredPopoverValues" :key="opt">
                    <label class="dbl-pop-item">
                        <input type="checkbox"
                               :value="opt"
                               x-model="filterPopover.selected"
                               style="accent-color: #1f62d6;">
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" x-text="opt"></span>
                    </label>
                </template>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px; padding-top: 4px;">
                <button type="button" @click="clearColumnFilter()" style="border: none; background: transparent; color: #be123c; font-size: 0.74rem; font-weight: 700; cursor: pointer;">
                    Clear Filter
                </button>
                <div style="display: flex; align-items: center; gap: 6px;">
                    <button type="button" @click="filterPopover.open = false" class="dbl-btn dbl-btn-white" style="height: 28px; padding: 0 10px; font-size: 0.74rem;">Cancel</button>
                    <button type="button" @click="applyColumnFilter()" class="dbl-btn dbl-btn-primary" style="height: 28px; padding: 0 10px; font-size: 0.74rem;">Apply</button>
                </div>
            </div>
        </div>

        <!-- Bulk Import Modal (Matches Budget Allocation Excel Upload + Paste Workflow) -->
        <div x-show="bulkModalOpen" x-cloak class="dbl-modal-backdrop" style="display: none;">
            <div @click.outside="bulkModalOpen = false" class="dbl-modal-card" style="max-width: 980px;">
                <div style="background: #f8fafd; border-bottom: 1px solid #d5e0ec; padding: 16px 22px; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 1.08rem; font-weight: 800; color: #0e2443; margin: 0;">Bulk Import — Department Billing Ledger</h3>
                        <p style="font-size: 0.78rem; color: #5b6b82; margin: 2px 0 0;">Upload an Excel (.xlsx / .csv) file or paste tab-separated ledger rows below.</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <a href="{{ route('department-billing-ledger.sample-excel') }}" class="dbl-btn dbl-btn-white" style="height: 32px; font-size: 0.75rem;">Sample Excel</a>
                        <button type="button" @click="bulkModalOpen = false" style="width: 30px; height: 30px; border-radius: 7px; border: 1px solid #d5e0ec; background: #fff; font-size: 1rem; cursor: pointer;">&times;</button>
                    </div>
                </div>

                <div style="padding: 18px 22px; overflow-y: auto; flex: 1 1 auto; display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 12px 14px; background: #f1f6fb; border: 1px solid #d5e0ec; border-radius: 10px;">
                        <label style="font-size: 0.78rem; font-weight: 800; color: #0e2443;">Upload Excel (.xlsx / .csv):</label>
                        <input type="file" accept=".xlsx,.csv,.txt,.tsv" @change="handleExcelUpload($event)" class="text-xs text-slate-600">
                        <span x-show="excelParsing" style="font-size: 0.76rem; font-weight: 700; color: #1f62d6;">Parsing spreadsheet...</span>
                    </div>

                    <div x-show="parseError" style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; padding: 10px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;" x-text="parseError"></div>

                    <div>
                        <label style="display: block; font-size: 0.76rem; font-weight: 800; color: #0e2443; margin-bottom: 5px;">
                            Or Paste Tab-Separated Rows (Years | Cost Center | Short Name | Head of Account | Head Description | Organization | Quarter | Description | Qty | Rate | Vendor Name | Tax %):
                        </label>
                        <textarea x-model="rawPasteText"
                                  @input="parseRawPaste()"
                                  rows="4"
                                  placeholder="2026-2027&#9;KA-8919&#9;Post Office&#9;A03302&#9;Water&#9;Office of the Korangi GPO&#9;1st Qtr&#9;Water Tanker&#9;1&#9;6500&#9;Hayah Enterprises&#9;15% SST"
                                  style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; font-family: monospace; font-size: 0.75rem;"></textarea>
                    </div>

                    <!-- Preview Table -->
                    <div x-show="parsedRows.length > 0" style="border: 1px solid #d5e0ec; border-radius: 10px; overflow: hidden;">
                        <div style="background: #f8fafd; padding: 8px 12px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; font-size: 0.76rem; font-weight: 800; color: #0e2443;">
                            <span x-text="parsedRows.length + ' Row(s) Ready for Preview'"></span>
                            <span style="color: #059669;" x-text="validRows.length + ' Valid'"></span>
                        </div>
                        <div style="max-height: 220px; overflow: auto;">
                            <table class="dbl-table" style="font-size: 0.74rem;">
                                <thead>
                                    <tr>
                                        <th>Years</th>
                                        <th>Cost Center</th>
                                        <th>Head</th>
                                        <th>Quarter</th>
                                        <th>Description</th>
                                        <th style="text-align: right;">Qty</th>
                                        <th style="text-align: right;">Rate</th>
                                        <th>Vendor Name</th>
                                        <th>Tax %</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(r, idx) in parsedRows" :key="idx">
                                        <tr :style="r._raw_invalid ? 'background: #fff1f2;' : ''">
                                            <td x-text="r.financial_year || '-'"></td>
                                            <td x-text="r.cost_center || '-'"></td>
                                            <td x-text="r.head_of_account || '-'"></td>
                                            <td x-text="r.quarter || '-'"></td>
                                            <td x-text="r.description || '(MISSING)'"></td>
                                            <td style="text-align: right;" x-text="r.quantity"></td>
                                            <td style="text-align: right;" x-text="Number(r.rate || 0).toFixed(2)"></td>
                                            <td x-text="r.vendor_name || '-'"></td>
                                            <td x-text="r.tax_info || '-'"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('department-billing-ledger.bulk-import.store') }}"
                      style="background: #f8fafd; border-top: 1px solid #d5e0ec; padding: 14px 22px; display: flex; justify-content: flex-end; gap: 10px;">
                    @csrf
                    <input type="hidden" name="rows_json" :value="JSON.stringify(validRows)">
                    <button type="button" @click="bulkModalOpen = false" class="dbl-btn dbl-btn-white">Cancel</button>
                    <button type="submit" :disabled="validRows.length === 0" class="dbl-btn dbl-btn-primary">
                        <span>Import <span x-text="validRows.length"></span> Valid Record(s)</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Edit Ledger Entry Modal -->
        <div x-show="editModalOpen" x-cloak class="dbl-modal-backdrop" style="display: none;">
            <div @click.outside="editModalOpen = false" class="dbl-modal-card" style="max-width: 680px;">
                <div style="background: #f8fafd; border-bottom: 1px solid #d5e0ec; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <h3 style="font-size: 1rem; font-weight: 800; color: #0e2443; margin: 0;">Edit Ledger Record</h3>
                    <button type="button" @click="editModalOpen = false" style="width: 28px; height: 28px; border-radius: 7px; border: 1px solid #d5e0ec; background: #fff; cursor: pointer;">&times;</button>
                </div>

                <form :action="'{{ url('/department-billing-ledger') }}/' + editRow.source_type + '/' + editRow.source_id" method="POST">
                    @csrf
                    @method('PUT')
                    <div style="padding: 18px 20px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                        <template x-if="editRow.source_type === 'ledger_entry'">
                            <div style="display: contents;">
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Years</label>
                                    <input type="text" name="financial_year" x-model="editRow.financial_year" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Cost Center</label>
                                    <input type="text" name="cost_center" x-model="editRow.cost_center" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Short Name</label>
                                    <input type="text" name="short_name" x-model="editRow.short_name" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Head of Account</label>
                                    <input type="text" name="head_of_account" x-model="editRow.head_of_account" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Head Description</label>
                                    <input type="text" name="head_description" x-model="editRow.head_description" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Quarter</label>
                                    <input type="text" name="quarter" x-model="editRow.quarter" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Organization</label>
                                    <input type="text" name="organization" x-model="editRow.organization" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Vendor Name</label>
                                    <input type="text" name="vendor_name" x-model="editRow.vendor_name" style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                                </div>
                            </div>
                        </template>

                        <div style="grid-column: span 2;">
                            <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Description *</label>
                            <textarea name="description" x-model="editRow.description" rows="2" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 7px; padding: 8px 10px; font-size: 0.8rem;"></textarea>
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Quantity *</label>
                            <input type="number" step="0.01" min="0.01" name="quantity" x-model="editRow.quantity" required style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.74rem; font-weight: 700; margin-bottom: 4px;">Rate *</label>
                            <input type="number" step="0.01" min="0" name="rate" x-model="editRow.rate" required style="width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 0.8rem;">
                        </div>
                    </div>

                    <div style="background: #f8fafd; border-top: 1px solid #d5e0ec; padding: 12px 20px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button type="button" @click="editModalOpen = false" class="dbl-btn dbl-btn-white">Cancel</button>
                        <button type="submit" class="dbl-btn dbl-btn-primary">Update Record</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Copy Description Toast -->
        <div x-show="toastMessage !== ''" x-cloak x-transition class="dbl-toast" id="ledger-copy-toast">
            <svg width="16" height="16" style="color: #34d399;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span x-text="toastMessage"></span>
        </div>
    </div>

    <script>
        function departmentBillingLedger(config) {
            return {
                distinctOptions: config.distinctOptions || {},
                activeColFilters: config.activeColFilters || {},
                sortBy: config.sortBy || '',
                sortDir: config.sortDir || 'asc',

                filterPopover: {
                    open: false,
                    field: '',
                    label: '',
                    top: 120,
                    left: 40,
                    search: '',
                    allValues: [],
                    selected: []
                },

                bulkModalOpen: false,
                excelParsing: false,
                parseError: '',
                rawPasteText: '',
                parsedRows: [],

                editModalOpen: false,
                editRow: { source_type: '', source_id: '', financial_year: '', cost_center: '', short_name: '', head_of_account: '', head_description: '', organization: '', quarter: '', description: '', quantity: 1, rate: 0, vendor_name: '', tax_info: '' },

                toastMessage: '',
                toastTimer: null,

                get validRows() {
                    return this.parsedRows.filter(r => r.description && String(r.description).trim() !== '' && !r._raw_invalid);
                },

                get filteredPopoverValues() {
                    const q = (this.filterPopover.search || '').toLowerCase().trim();
                    if (!q) return this.filterPopover.allValues;
                    return this.filterPopover.allValues.filter(v => String(v).toLowerCase().includes(q));
                },

                get allPopoverSelected() {
                    const visible = this.filteredPopoverValues;
                    return visible.length > 0 && visible.every(v => this.filterPopover.selected.includes(v));
                },

                isColFiltered(field) {
                    const f = this.activeColFilters[field];
                    return (Array.isArray(f) && f.length > 0) || this.sortBy === field;
                },

                openColumnFilter(field, label, event) {
                    const rect = event.currentTarget.getBoundingClientRect();
                    const values = (this.distinctOptions[field] || []).map(v => String(v));
                    const current = this.activeColFilters[field];
                    this.filterPopover.field = field;
                    this.filterPopover.label = label;
                    this.filterPopover.allValues = values;
                    this.filterPopover.selected = (Array.isArray(current) && current.length > 0) ? [...current] : [...values];
                    this.filterPopover.search = '';
                    this.filterPopover.top = Math.min(window.innerHeight - 360, rect.bottom + 6);
                    this.filterPopover.left = Math.min(window.innerWidth - 270, Math.max(12, rect.left - 180));
                    this.filterPopover.open = true;
                },

                togglePopoverSelectAll(checked) {
                    const visible = this.filteredPopoverValues;
                    if (checked) {
                        this.filterPopover.selected = Array.from(new Set([...this.filterPopover.selected, ...visible]));
                    } else {
                        this.filterPopover.selected = this.filterPopover.selected.filter(v => !visible.includes(v));
                    }
                },

                applySort(field, dir) {
                    this.sortBy = field;
                    this.sortDir = dir;
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
                },

                applyColumnFilter() {
                    const field = this.filterPopover.field;
                    if (this.filterPopover.selected.length === this.filterPopover.allValues.length || this.filterPopover.selected.length === 0) {
                        delete this.activeColFilters[field];
                    } else {
                        this.activeColFilters[field] = [...this.filterPopover.selected];
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
                },

                clearColumnFilter() {
                    const field = this.filterPopover.field;
                    delete this.activeColFilters[field];
                    if (this.sortBy === field) {
                        this.sortBy = '';
                        this.sortDir = 'asc';
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
                },

                copyDescriptionOnly(descriptionText) {
                    const textToCopy = String(descriptionText ?? '');
                    const showNotice = () => {
                        this.toastMessage = 'Description copied successfully.';
                        if (this.toastTimer) clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => { this.toastMessage = ''; }, 2600);
                    };

                    window.__lastCopiedText = textToCopy;

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(textToCopy).then(showNotice).catch(() => {
                            this.fallbackCopy(textToCopy);
                            showNotice();
                        });
                    } else {
                        this.fallbackCopy(textToCopy);
                        showNotice();
                    }
                },

                fallbackCopy(text) {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(ta);
                },

                openEditModal(row) {
                    this.editRow = Object.assign({}, row);
                    this.editModalOpen = true;
                },

                parseRawPaste() {
                    this.parseError = '';
                    const lines = (this.rawPasteText || '').split(/\r\n|\r|\n/).map(l => l.trim()).filter(Boolean);
                    if (!lines.length) {
                        this.parsedRows = [];
                        return;
                    }
                    const rows = [];
                    lines.forEach((line, idx) => {
                        const cols = line.includes('\t') ? line.split('\t') : line.split(',');
                        const c = cols.map(x => String(x || '').trim());
                        const lower0 = (c[0] || '').toLowerCase();
                        if (idx === 0 && (lower0 === 'year' || lower0 === 'years' || c.join(' ').toLowerCase().includes('head of account'))) {
                            return;
                        }
                        const desc = c[7] || '';
                        const qty = parseFloat((c[8] || '1').replace(/[^0-9.-]/g, ''));
                        const rate = parseFloat((c[9] || '0').replace(/[^0-9.-]/g, ''));
                        rows.push({
                            financial_year: c[0] || '',
                            cost_center: (c[1] || '').toUpperCase(),
                            short_name: c[2] || '',
                            head_of_account: (c[3] || '').toUpperCase(),
                            head_description: c[4] || '',
                            organization: c[5] || '',
                            quarter: c[6] || '',
                            description: desc,
                            quantity: isNaN(qty) ? 1 : qty,
                            rate: isNaN(rate) ? 0 : rate,
                            vendor_name: c[10] || '',
                            tax_info: c[11] || '',
                            _raw_invalid: (!desc || isNaN(qty) || qty <= 0 || isNaN(rate) || rate < 0)
                        });
                    });
                    this.parsedRows = rows;
                },

                async handleExcelUpload(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.excelParsing = true;
                    this.parseError = '';

                    const fd = new FormData();
                    fd.append('excel_file', file);
                    fd.append('_token', '{{ csrf_token() }}');

                    try {
                        const res = await fetch('{{ route("department-billing-ledger.parse-excel") }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.parseError = data.message || 'Unable to parse spreadsheet.';
                        } else {
                            this.parsedRows = data.rows || [];
                        }
                    } catch (err) {
                        this.parseError = 'Network error while reading file.';
                    } finally {
                        this.excelParsing = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>
