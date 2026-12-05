<x-app-layout>
    <style>
        .pic-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .pic-container {
            max-width: 1480px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .pic-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .pic-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }
        .pic-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .pic-title {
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
        .pic-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .pic-btn {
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
        .pic-btn-white {
            background: #ffffff;
            border-color: #cfd9e6;
            color: #0e2443;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .pic-btn-white:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .pic-btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24);
        }
        .pic-btn-primary:hover {
            background: #1851b5;
        }
        .pic-btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .pic-btn-navy:hover {
            background: #0e2443;
        }

        /* 3 Summary Cards */
        .pic-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 960px) {
            .pic-stats-grid { grid-template-columns: 1fr; }
        }
        .pic-stat-card {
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
        .pic-stat-card.is-navy { border-bottom-color: #0e2443; }
        .pic-stat-card.is-teal { border-bottom-color: #059669; }
        .pic-stat-label {
            font-size: 0.84rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #0e2443;
        }
        .pic-stat-val {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.1;
            margin: 5px 0 3px;
        }
        .pic-stat-sub {
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
        }
        .pic-stat-icon {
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
        .pic-stat-icon.is-navy {
            background: #eef2f7;
            border-color: #cbd5e1;
            color: #0e2443;
        }
        .pic-stat-icon.is-teal {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #059669;
        }

        /* 2-Column Main Grid: Left Quick Add + Bulk Import | Right Catalog Directory */
        .pic-workspace {
            display: grid;
            grid-template-columns: 360px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 1080px) {
            .pic-workspace { grid-template-columns: 1fr; }
        }
        .pic-left-col {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .pic-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            overflow: visible;
        }
        .pic-card-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 12px 12px 0 0;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .pic-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            color: #0e2443;
            margin-bottom: 4px;
        }
        .pic-input, .pic-select, .pic-textarea {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            font-size: 0.8rem;
            color: #0e2443;
            padding: 7px 10px;
            outline: none;
        }
        .pic-input:focus, .pic-select:focus, .pic-textarea:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }

        /* Table Styling */
        .pic-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .pic-table thead tr {
            background-color: #0e2443;
            color: #ffffff;
        }
        .pic-table thead th {
            padding: 11px 12px;
            font-size: 0.71rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff;
            white-space: nowrap;
        }
        .pic-th-inner {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .pic-col-filter-btn {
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
        .pic-col-filter-btn:hover,
        .pic-col-filter-btn.is-filtered {
            background: #1f62d6;
            border-color: #60a5fa;
            color: #ffffff;
        }
        .pic-table tbody tr:nth-child(odd) { background: #ffffff; }
        .pic-table tbody tr:nth-child(even) { background: #f8fafd; }
        .pic-table tbody tr:hover { background: #f1f6fc; }
        .pic-table tbody td {
            padding: 11px 12px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.8rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .pic-icon-btn {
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
        .pic-icon-btn:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #1f62d6;
        }
        .pic-icon-btn-danger:hover {
            border-color: #fecdd3;
            background: #fff1f2;
            color: #be123c;
        }

        /* Excel-style Column Filter Popover */
        .pic-filter-popover {
            position: fixed;
            z-index: 80;
            width: 255px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 14px 32px rgba(14, 36, 67, 0.22);
            color: #0e2443;
            padding: 10px;
        }
        .pic-sort-btn {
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
        .pic-sort-btn:hover { background: #eff6ff; color: #1f62d6; }
        .pic-pop-list {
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
        .pic-pop-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.76rem;
            color: #1e293b;
            padding: 3px 4px;
            border-radius: 5px;
            cursor: pointer;
        }
        .pic-pop-item:hover { background: #e8f1ff; }

        /* Modals & Toast */
        .pic-modal-backdrop {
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
        .pic-modal-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 22px 45px rgba(14, 36, 67, 0.25);
            width: 100%;
            overflow: hidden;
        }
        .pic-toast {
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
        [x-cloak] { display: none !important; }
    </style>

    @php
        $exportCatalogUrl = route('products.export', request()->query());
    @endphp

    <div class="pic-shell"
         x-data="productCatalogApp({
             distinctOptions: @js($distinctOptions),
             activeColFilters: @js($colFilters),
             sortBy: @js($sortBy),
             sortDir: @js($sortDir),
             headAccounts: @js($headAccountMap)
         })">
        <div class="pic-container">

            <!-- Page Header -->
            <div class="pic-header-row">
                <div>
                    <div class="pic-breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <span>Master Data Management</span>
                        <span>/</span>
                        <span style="color: #0e2443;">Product Catalog</span>
                    </div>
                    <h1 class="pic-title">
                        <svg width="26" height="26" style="color: #1f62d6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Product &amp; Item Catalog</span>
                    </h1>
                    <p class="pic-subtitle">
                        Manage standardized procurement products, categories, account heads, and unit rates.
                    </p>
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                    <a href="{{ $exportCatalogUrl }}" id="btn_export_catalog_excel" class="pic-btn pic-btn-white">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span>Export Catalog (Excel)</span>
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
            @if($errors->any())
                <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; padding: 12px 16px; font-weight: 600; font-size: 0.84rem;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <!-- 3 Dynamic Summary Cards -->
            <div class="pic-stats-grid">
                <div class="pic-stat-card">
                    <div>
                        <div class="pic-stat-label">Total Catalog Items</div>
                        <div class="pic-stat-val">{{ number_format($totalCount) }}</div>
                        <div class="pic-stat-sub">Active standardized products &amp; rates</div>
                    </div>
                    <div class="pic-stat-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                </div>

                <div class="pic-stat-card is-navy">
                    <div>
                        <div class="pic-stat-label">Active Account Heads</div>
                        <div class="pic-stat-val">{{ number_format($activeHeadsCount) }}</div>
                        <div class="pic-stat-sub">Mapped object heads &amp; {{ $categories->count() }} categories</div>
                    </div>
                    <div class="pic-stat-icon is-navy">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                    </div>
                </div>

                <div class="pic-stat-card is-teal">
                    <div>
                        <div class="pic-stat-label">Last Bulk Import</div>
                        <div class="pic-stat-val" style="font-size: 1.45rem;">
                            {{ $lastImportDate ? $lastImportDate->format('M d, Y') : 'Not Imported Yet' }}
                        </div>
                        <div class="pic-stat-sub">{{ $lastImportSub }}</div>
                    </div>
                    <div class="pic-stat-icon is-teal">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    </div>
                </div>
            </div>

            <!-- Main Workspace: Left Quick Add + Bulk Import | Right Catalog Directory -->
            <div class="pic-workspace">

                <!-- LEFT COLUMN -->
                <div class="pic-left-col">

                    <!-- 1. Quick Add Product -->
                    <div class="pic-card">
                        <div class="pic-card-head">
                            <div>
                                <div style="font-size: 0.82rem; font-weight: 800; color: #0e2443; text-transform: uppercase; letter-spacing: 0.04em;">Quick Add Product</div>
                                <div style="font-size: 0.72rem; color: #5b6b82;">Head of Account, Desc, Product, Qty &amp; Rate</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('products.store') }}" style="padding: 16px 18px; display: flex; flex-direction: column; gap: 11px;">
                            @csrf

                            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px;">
                                <div>
                                    <label for="head_of_account" class="pic-label">Head of Account</label>
                                    <input type="text" name="head_of_account" id="head_of_account" list="catalog-head-list" value="{{ old('head_of_account') }}"
                                           placeholder="e.g. A03901" class="pic-input" style="font-family: monospace;"
                                           @input="applyHeadAccount()" @change="applyHeadAccount()">
                                    <datalist id="catalog-head-list">
                                        @foreach($allAccountHeads as $hCode)
                                            <option value="{{ $hCode }}">
                                        @endforeach
                                    </datalist>
                                </div>

                                <div>
                                    <label for="head_description" class="pic-label">Head Description</label>
                                    <input type="text" name="head_description" id="head_description" value="{{ old('head_description') }}"
                                           placeholder="e.g. Stationery" class="pic-input">
                                </div>
                            </div>

                            @if($categories->isNotEmpty())
                                <div>
                                    <label for="category_id" class="pic-label">Category (Optional)</label>
                                    <select name="category_id" id="category_id" class="pic-select">
                                        <option value="">Select Category (Optional)</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}{{ $cat->head_of_account ? ' (' . $cat->head_of_account . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div>
                                <label for="description" class="pic-label">Product Description <span style="color: #be123c;">*</span></label>
                                <textarea name="description" id="description" rows="2" required
                                          placeholder="e.g. A4 Offset Printing Paper 80gsm - Ream"
                                          class="pic-textarea">{{ old('description') }}</textarea>
                            </div>

                            <div style="display: grid; grid-template-columns: 80px 1fr 95px; gap: 8px;">
                                <div>
                                    <label for="quantity" class="pic-label">Qty</label>
                                    <input type="number" step="0.01" min="0.01" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" class="pic-input" style="text-align: center;">
                                </div>
                                <div>
                                    <label for="default_price" class="pic-label">Rate (PKR)</label>
                                    <input type="number" step="0.01" min="0" name="default_price" id="default_price" value="{{ old('default_price', '0.00') }}" class="pic-input" style="font-family: monospace; text-align: right; font-weight: 700;">
                                </div>
                                <div>
                                    <label for="unit" class="pic-label">Unit</label>
                                    <select name="unit" id="unit" class="pic-select">
                                        @foreach(['Nos', 'Units', 'Pcs', 'Box', 'Pack', 'Ream', 'Roll', 'Kg', 'Meters', 'Set', 'LumpSum'] as $uOpt)
                                            <option value="{{ $uOpt }}">{{ $uOpt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="pic-btn pic-btn-primary" style="width: 100%; margin-top: 4px;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Save Product</span>
                            </button>
                        </form>
                    </div>

                    <!-- 2. Bulk Import -->
                    <div class="pic-card" x-data="{ importTab: 'file' }">
                        <div class="pic-card-head">
                            <div>
                                <div style="font-size: 0.82rem; font-weight: 800; color: #0e2443; text-transform: uppercase; letter-spacing: 0.04em;">Bulk Import</div>
                                <div style="font-size: 0.72rem; color: #5b6b82;">Upload CSV / Excel or paste rows</div>
                            </div>
                        </div>

                        <div style="padding: 16px 18px;">
                            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 4px; padding: 3px; background: #ecf2f8; border-radius: 8px; margin-bottom: 12px;">
                                <button type="button" @click="importTab = 'file'"
                                        :style="importTab === 'file' ? 'background: #ffffff; color: #0e2443; font-weight: 800;' : 'background: transparent; color: #5b6b82; font-weight: 600;'"
                                        style="padding: 6px; border: none; border-radius: 6px; font-size: 0.75rem; cursor: pointer;">
                                    File Upload
                                </button>
                                <button type="button" @click="importTab = 'paste'"
                                        :style="importTab === 'paste' ? 'background: #ffffff; color: #0e2443; font-weight: 800;' : 'background: transparent; color: #5b6b82; font-weight: 600;'"
                                        style="padding: 6px; border: none; border-radius: 6px; font-size: 0.75rem; cursor: pointer;">
                                    Paste Text
                                </button>
                            </div>

                            <form method="POST" action="{{ route('products.import') }}" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 11px;">
                                @csrf

                                <div x-show="importTab === 'file'">
                                    <label class="pic-label">Choose File (.csv, .xlsx, .txt)</label>
                                    <input type="file" name="file" accept=".csv,.xlsx,.xls,.txt" class="pic-input" style="padding: 6px;">
                                    <div style="font-size: 0.68rem; color: #5b6b82; margin-top: 4px;">Cols: Description, Head of Account, Head Description, Qty, Rate, Unit</div>
                                </div>

                                <div x-show="importTab === 'paste'" style="display: none;">
                                    <label for="paste_text" class="pic-label">Paste from Excel (Desc, Head, Head Desc, Qty, Rate, Unit)</label>
                                    <textarea name="paste_text" id="paste_text" rows="4"
                                              placeholder="A4 Offset Paper&#9;A03901&#9;Stationery&#9;1&#9;1450&#9;Nos"
                                              class="pic-textarea" style="font-family: monospace; font-size: 0.74rem;"></textarea>
                                </div>

                                <div>
                                    <label for="default_unit" class="pic-label">Default Unit</label>
                                    <select name="default_unit" id="default_unit" class="pic-select">
                                        @foreach(['Nos', 'Units', 'Pcs', 'Box', 'Pack', 'Ream', 'Roll', 'Kg', 'Meters', 'Set', 'LumpSum'] as $uOpt)
                                            <option value="{{ $uOpt }}">{{ $uOpt }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="pic-btn pic-btn-navy" style="width: 100%;">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    <span>Import Products</span>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: CATALOG ITEMS DIRECTORY -->
                <div class="pic-card">
                    <div class="pic-card-head" style="flex-wrap: wrap;">
                        <div>
                            <h2 style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin: 0;">Catalog Items Directory</h2>
                            <p style="font-size: 0.78rem; color: #5b6b82; margin: 2px 0 0;">Search, filter by column, or copy complete catalog rows</p>
                        </div>
                        <div style="font-size: 0.78rem; font-weight: 700; color: #1f62d6;">
                            Showing {{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }} of {{ number_format($products->total()) }} items
                        </div>
                    </div>

                    <!-- Search & Toolbar Filters -->
                    <form id="catalog-filter-form" method="GET" action="{{ route('products.index') }}"
                          style="padding: 13px 18px; border-bottom: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                        <input type="hidden" name="sort_by" :value="sortBy">
                        <input type="hidden" name="sort_dir" :value="sortDir">

                        <template x-for="(vals, field) in activeColFilters" :key="field">
                            <div>
                                <template x-for="val in vals" :key="val">
                                    <input type="hidden" :name="'col_filter[' + field + '][]'" :value="val">
                                </template>
                            </div>
                        </template>

                        <div style="position: relative; width: 250px; max-width: 100%;">
                            <svg style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: #7b8ba1; pointer-events: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search product, account head, desc..."
                                   class="pic-input" style="height: 36px; padding-left: 32px;">
                        </div>

                        <select name="head_of_account" onchange="this.form.submit()" class="pic-select" style="width: auto; height: 36px;">
                            <option value="">All Account Heads</option>
                            @foreach($productHeads as $pHead)
                                <option value="{{ $pHead }}" {{ $selectedHead === $pHead ? 'selected' : '' }}>{{ $pHead }}</option>
                            @endforeach
                        </select>

                        @if($categories->isNotEmpty())
                            <select name="category_id" onchange="this.form.submit()" class="pic-select" style="width: auto; height: 36px;">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string) $selectedCategory === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        @endif

                        <select name="unit" onchange="this.form.submit()" class="pic-select" style="width: auto; height: 36px;">
                            <option value="">Unit: All</option>
                            @foreach($allUnits as $uVal)
                                <option value="{{ $uVal }}" {{ $selectedUnit === $uVal ? 'selected' : '' }}>{{ $uVal }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="pic-btn pic-btn-white" style="height: 36px; padding: 0 12px;">Search</button>

                        @if($search !== '' || $selectedHead !== '' || $selectedCategory !== '' || $selectedUnit !== '' || !empty($colFilters) || $sortBy !== '')
                            <a href="{{ route('products.index') }}" class="pic-btn pic-btn-white" style="height: 36px; padding: 0 12px; color: #be123c;">Clear</a>
                        @endif
                    </form>

                    <!-- Catalog Data Table -->
                    <div style="overflow-x: auto;">
                        <table class="pic-table">
                            <thead>
                                <tr>
                                    @php
                                        $catCols = [
                                            ['key' => 'head_of_account', 'label' => 'Head of Account'],
                                            ['key' => 'head_description', 'label' => 'Head Description'],
                                            ['key' => 'description', 'label' => 'Product Description'],
                                            ['key' => 'quantity', 'label' => 'Qty', 'align' => 'right'],
                                            ['key' => 'default_price', 'label' => 'Rate (PKR)', 'align' => 'right'],
                                            ['key' => 'unit', 'label' => 'Unit', 'align' => 'center'],
                                        ];
                                    @endphp

                                    @foreach($catCols as $col)
                                        <th style="{{ ($col['align'] ?? '') === 'right' ? 'text-align: right;' : (($col['align'] ?? '') === 'center' ? 'text-align: center;' : '') }}">
                                            <span class="pic-th-inner">
                                                <span>{{ $col['label'] }}</span>
                                                <button type="button"
                                                        @click.stop="openColumnFilter('{{ $col['key'] }}', '{{ $col['label'] }}', $event)"
                                                        :class="isColFiltered('{{ $col['key'] }}') ? 'is-filtered' : ''"
                                                        class="pic-col-filter-btn"
                                                        title="Filter / Sort {{ $col['label'] }}">
                                                    <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                                                </button>
                                            </span>
                                        </th>
                                    @endforeach
                                    <th style="text-align: center; width: 108px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $prod)
                                    @php
                                        $qtyFormatted = number_format((float) ($prod->quantity ?? 1), 0, '.', '');
                                        $rateFormatted = number_format((float) ($prod->default_price ?? 0), 0, '.', '');
                                        $unitFormatted = $prod->unit ?: 'Nos';
                                    @endphp
                                    <tr>
                                        <!-- NO Copy Icons beside normal data columns -->
                                        <td style="white-space: nowrap; font-family: monospace; font-weight: 700; color: #0e2443;">
                                            @if($prod->head_of_account)
                                                <span style="padding: 2px 7px; border-radius: 5px; background: #e8f1ff; color: #1f62d6; font-weight: 800; font-size: 0.74rem;">{{ $prod->head_of_account }}</span>
                                            @else
                                                <span style="color: #94a3b8;">-</span>
                                            @endif
                                        </td>

                                        <td style="font-weight: 600; color: #334155;">
                                            {{ $prod->head_description ?: ($prod->category?->name ?: '-') }}
                                        </td>

                                        <td style="font-weight: 600; color: #0e2443;">
                                            {{ $prod->description }}
                                        </td>

                                        <td style="text-align: right; font-family: monospace; font-weight: 700; color: #0e2443;">
                                            {{ $qtyFormatted }}
                                        </td>

                                        <td style="text-align: right; font-family: monospace; font-weight: 700; color: #0e2443;">
                                            {{ $rateFormatted }}
                                        </td>

                                        <td style="text-align: center; font-weight: 600; color: #475569;">
                                            {{ $unitFormatted }}
                                        </td>

                                        <!-- Compact Icon-Based Action Column -->
                                        <td style="text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 5px;">
                                                <!-- Copy ENTIRE Product Row Icon -->
                                                <button type="button"
                                                        @click="copyEntireProductRow({{ Js::from([
                                                            'head_of_account' => $prod->head_of_account ?: '-',
                                                            'head_description' => $prod->head_description ?: ($prod->category?->name ?: '-'),
                                                            'description' => $prod->description,
                                                            'quantity' => $qtyFormatted,
                                                            'rate' => number_format((float) ($prod->default_price ?? 0), 0, '.', ''),
                                                            'unit' => $unitFormatted,
                                                        ]) }})"
                                                        class="pic-icon-btn"
                                                        data-action="copy-product-row"
                                                        title="Copy Complete Row">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                </button>

                                                <!-- Edit Icon -->
                                                <button type="button"
                                                        @click="openEditModal({{ Js::from($prod) }})"
                                                        class="pic-icon-btn"
                                                        title="Edit Product">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </button>

                                                <!-- Delete Icon -->
                                                <form method="POST"
                                                      action="{{ route('products.destroy', $prod) }}"
                                                      onsubmit="return confirm('Delete this product item?');"
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="pic-icon-btn pic-icon-btn-danger" title="Delete Product">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="padding: 36px 16px; text-align: center; color: #64748b; font-size: 0.85rem;">
                                            No catalog products found. Use Quick Add Product or Bulk Import on the left to add items.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Bar -->
                    @if($products->hasPages() || $products->total() > 0)
                        <div style="padding: 13px 18px; border-top: 1px solid #e2e8f0; background: #f8fafd; border-radius: 0 0 12px 12px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                            <div style="font-size: 0.78rem; font-weight: 700; color: #475569;">
                                Showing {{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }} of {{ number_format($products->total()) }} products
                            </div>
                            <div>
                                {{ $products->links() }}
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        <!-- Column Filter Dropdown Popover (image2.jpeg Structure + Dept Theme) -->
        <div x-show="filterPopover.open"
             x-cloak
             @click.outside="filterPopover.open = false"
             class="pic-filter-popover"
             :style="{ top: filterPopover.top + 'px', left: filterPopover.left + 'px' }">
            <div style="font-size: 0.74rem; font-weight: 800; color: #0e2443; padding-bottom: 6px; margin-bottom: 6px; border-bottom: 1px solid #e2e8f0;"
                 x-text="'Filter & Sort: ' + filterPopover.label"></div>

            <button type="button" class="pic-sort-btn" @click="applySort(filterPopover.field, 'asc')">
                <span>&uarr;&darr; Sort A to Z</span>
            </button>
            <button type="button" class="pic-sort-btn" @click="applySort(filterPopover.field, 'desc')">
                <span>&darr;&uarr; Sort Z to A</span>
            </button>

            <div style="margin-top: 6px;">
                <input type="text"
                       x-model="filterPopover.search"
                       placeholder="Search values..."
                       style="width: 100%; height: 30px; padding: 0 9px; border: 1px solid #cfd9e6; border-radius: 6px; font-size: 0.76rem; outline: none;">
            </div>

            <div class="pic-pop-list">
                <label class="pic-pop-item" style="font-weight: 800; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px;">
                    <input type="checkbox"
                           :checked="allPopoverSelected"
                           @change="togglePopoverSelectAll($event.target.checked)"
                           style="accent-color: #1f62d6;">
                    <span>(Select All)</span>
                </label>

                <template x-for="opt in filteredPopoverValues" :key="opt">
                    <label class="pic-pop-item">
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
                    <button type="button" @click="filterPopover.open = false" class="pic-btn pic-btn-white" style="height: 28px; padding: 0 10px; font-size: 0.74rem;">Cancel</button>
                    <button type="button" @click="applyColumnFilter()" class="pic-btn pic-btn-primary" style="height: 28px; padding: 0 10px; font-size: 0.74rem;">Apply</button>
                </div>
            </div>
        </div>

        <!-- Add New Category Modal -->
        <div x-show="categoryModalOpen" x-cloak class="pic-modal-backdrop" style="display: none;">
            <div @click.outside="categoryModalOpen = false" class="pic-modal-card" style="max-width: 460px;">
                <div style="background: #f8fafd; border-bottom: 1px solid #d5e0ec; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <h3 style="font-size: 1rem; font-weight: 800; color: #0e2443; margin: 0;">Add New Product Category</h3>
                    <button type="button" @click="categoryModalOpen = false" style="width: 28px; height: 28px; border-radius: 7px; border: 1px solid #d5e0ec; background: #fff; cursor: pointer;">&times;</button>
                </div>

                <form method="POST" action="{{ route('product-categories.store') }}">
                    @csrf
                    <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
                        <div>
                            <label class="pic-label">Category Name <span style="color: #be123c;">*</span></label>
                            <input type="text" name="name" required placeholder="e.g. Stationery & Office Supplies" class="pic-input">
                        </div>
                        <div>
                            <label class="pic-label">Mapped Head of Account (Optional)</label>
                            <input type="text" name="head_of_account" placeholder="e.g. A03901" class="pic-input" style="font-family: monospace;">
                        </div>
                        <div>
                            <label class="pic-label">Description (Optional)</label>
                            <input type="text" name="description" placeholder="Short category notes" class="pic-input">
                        </div>
                    </div>

                    <div style="background: #f8fafd; border-top: 1px solid #d5e0ec; padding: 12px 20px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button type="button" @click="categoryModalOpen = false" class="pic-btn pic-btn-white">Cancel</button>
                        <button type="submit" class="pic-btn pic-btn-primary">Save Category</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div x-show="editModalOpen" x-cloak class="pic-modal-backdrop" style="display: none;">
            <div @click.outside="editModalOpen = false" class="pic-modal-card" style="max-width: 520px;">
                <div style="background: #f8fafd; border-bottom: 1px solid #d5e0ec; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <h3 style="font-size: 1rem; font-weight: 800; color: #0e2443; margin: 0;">Edit Catalog Product</h3>
                    <button type="button" @click="editModalOpen = false" style="width: 28px; height: 28px; border-radius: 7px; border: 1px solid #d5e0ec; background: #fff; cursor: pointer;">&times;</button>
                </div>

                <form :action="'{{ url('/products') }}/' + editProd.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 11px;">
                        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px;">
                            <div>
                                <label class="pic-label">Head of Account</label>
                                <input type="text" name="head_of_account" x-model="editProd.head_of_account" class="pic-input" style="font-family: monospace;">
                            </div>
                            <div>
                                <label class="pic-label">Head Description</label>
                                <input type="text" name="head_description" x-model="editProd.head_description" class="pic-input">
                            </div>
                        </div>

                        @if($categories->isNotEmpty())
                            <div>
                                <label class="pic-label">Category</label>
                                <select name="category_id" x-model="editProd.category_id" class="pic-select">
                                    <option value="">None</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="pic-label">Product Description <span style="color: #be123c;">*</span></label>
                            <textarea name="description" x-model="editProd.description" rows="2" required class="pic-textarea"></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 90px 1fr 110px; gap: 10px;">
                            <div>
                                <label class="pic-label">Qty</label>
                                <input type="number" step="0.01" min="0.01" name="quantity" x-model="editProd.quantity" class="pic-input" style="text-align: center;">
                            </div>
                            <div>
                                <label class="pic-label">Rate (PKR)</label>
                                <input type="number" step="0.01" min="0" name="default_price" x-model="editProd.default_price" class="pic-input" style="font-family: monospace; text-align: right;">
                            </div>
                            <div>
                                <label class="pic-label">Unit</label>
                                <select name="unit" x-model="editProd.unit" class="pic-select">
                                    @foreach(['Nos', 'Units', 'Pcs', 'Box', 'Pack', 'Ream', 'Roll', 'Kg', 'Meters', 'Set', 'LumpSum'] as $uOpt)
                                        <option value="{{ $uOpt }}">{{ $uOpt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="background: #f8fafd; border-top: 1px solid #d5e0ec; padding: 12px 20px; display: flex; justify-content: flex-end; gap: 8px;">
                        <button type="button" @click="editModalOpen = false" class="pic-btn pic-btn-white">Cancel</button>
                        <button type="submit" class="pic-btn pic-btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Copy Row Toast -->
        <div x-show="toastMessage !== ''" x-cloak x-transition class="pic-toast" id="catalog-copy-toast">
            <svg width="16" height="16" style="color: #34d399;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span x-text="toastMessage"></span>
        </div>
    </div>

    <script>
        function productCatalogApp(config) {
            return {
                distinctOptions: config.distinctOptions || {},
                activeColFilters: config.activeColFilters || {},
                sortBy: config.sortBy || '',
                sortDir: config.sortDir || 'asc',
                headAccounts: config.headAccounts || {},
                lastHeadAccount: '',

                categoryModalOpen: false,
                editModalOpen: false,
                editProd: { id: null, head_of_account: '', head_description: '', category_id: '', description: '', quantity: 1, default_price: 0, unit: 'Nos' },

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

                toastMessage: '',
                toastTimer: null,

                applyHeadAccount() {
                    const input = document.getElementById('head_of_account');
                    if (!input) return;

                    const key = (input.value || '').trim().toUpperCase();
                    const data = key ? this.headAccounts[key] : null;
                    const previousKey = (this.lastHeadAccount || '').toUpperCase();

                    if (!data) {
                        if (previousKey !== '' && previousKey !== key) {
                            this.lastHeadAccount = '';
                        }
                        return;
                    }

                    const isDifferent = key !== previousKey;
                    const headDesc = document.getElementById('head_description');
                    const categorySelect = document.getElementById('category_id');

                    if (headDesc && data.head_description) {
                        const canFill = headDesc.value.trim() === '' || headDesc.dataset.autoHead === 'true' || isDifferent;
                        if (canFill) {
                            headDesc.value = data.head_description;
                            headDesc.dataset.autoHead = 'true';
                        }
                    }

                    if (categorySelect && data.category_id) {
                        if (categorySelect.value === '' || isDifferent) {
                            categorySelect.value = String(data.category_id);
                        }
                    }

                    this.lastHeadAccount = key;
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
                    this.filterPopover.left = Math.min(window.innerWidth - 270, Math.max(12, rect.left - 120));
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
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                applyColumnFilter() {
                    const field = this.filterPopover.field;
                    if (this.filterPopover.selected.length === this.filterPopover.allValues.length || this.filterPopover.selected.length === 0) {
                        delete this.activeColFilters[field];
                    } else {
                        this.activeColFilters[field] = [...this.filterPopover.selected];
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                clearColumnFilter() {
                    const field = this.filterPopover.field;
                    delete this.activeColFilters[field];
                    if (this.sortBy === field) {
                        this.sortBy = '';
                        this.sortDir = 'asc';
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                openEditModal(prod) {
                    this.editProd = {
                        id: prod.id,
                        head_of_account: prod.head_of_account || '',
                        head_description: prod.head_description || '',
                        category_id: prod.category_id ? String(prod.category_id) : '',
                        description: prod.description || '',
                        quantity: prod.quantity || 1,
                        default_price: prod.default_price || 0,
                        unit: prod.unit || 'Nos'
                    };
                    this.editModalOpen = true;
                },

                copyEntireProductRow(row) {
                    const tsv = [
                        row.head_of_account ?? '-',
                        row.head_description ?? '-',
                        row.description ?? '',
                        row.quantity ?? '1',
                        row.rate ?? '0.00',
                        row.unit ?? 'Nos'
                    ].join('\t');

                    window.__lastCopiedProductRow = tsv;

                    const showNotice = () => {
                        this.toastMessage = 'Product row copied successfully.';
                        if (this.toastTimer) clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => { this.toastMessage = ''; }, 2600);
                    };

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(tsv).then(showNotice).catch(() => {
                            this.fallbackCopy(tsv);
                            showNotice();
                        });
                    } else {
                        this.fallbackCopy(tsv);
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
                }
            };
        }
    </script>
</x-app-layout>
