<x-app-layout>
    <style>
        .bi-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 22px 28px 42px;
            color: #0e2443;
        }
        .bi-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .bi-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .bi-breadcrumb {
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
        }
        .bi-breadcrumb a {
            color: #0e2443;
            text-decoration: none;
        }
        .bi-breadcrumb a:hover { color: #1f62d6; }
        .bi-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            text-decoration: none;
        }
        .bi-back-link:hover { color: #1f62d6; }
        .bi-title {
            font-size: 1.55rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 4px 0 0;
            line-height: 1.2;
        }
        .bi-subtitle {
            font-size: 0.85rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .bi-selectors {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .bi-selector-box {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 6px 14px;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.04);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .bi-selector-label {
            display: block;
            width: 100%;
            text-align: center;
            font-size: 0.68rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 1px;
        }
        .bi-selector-select {
            border: none !important;
            background: transparent !important;
            padding: 0 22px 0 6px !important;
            font-size: 0.86rem;
            font-weight: 800;
            color: #0e2443;
            text-align: center;
            text-align-last: center;
            width: auto;
            cursor: pointer;
            outline: none;
            box-shadow: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-position: right 2px center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
        }
        .bi-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(14, 36, 67, 0.06);
            overflow: hidden;
        }
        .bi-card-body {
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .bi-section-heading {
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0e2443;
            margin: 0;
        }
        .bi-textarea {
            width: 100%;
            min-height: 225px;
            padding: 14px 16px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.8rem;
            line-height: 1.5;
            color: #0f172a;
            box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.05);
            outline: none;
            resize: vertical;
        }
        .bi-textarea:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .bi-badge-success {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #dff5e6;
            border: 1px solid #9ae0b3;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #166534;
        }
        .bi-badge-error {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #9f1239;
        }
        .bi-table-wrap {
            border: 1px solid #d5e0ec;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
        }
        .bi-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .bi-table thead tr {
            background-color: #0e2443 !important;
            color: #ffffff !important;
        }
        .bi-table thead th {
            padding: 10px 8px;
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            color: #ffffff !important;
            white-space: nowrap;
        }
        .bi-table tbody tr:nth-child(odd) { background-color: #ffffff; }
        .bi-table tbody tr:nth-child(even) { background-color: #f8fafd; }
        .bi-table tbody tr.is-invalid { background-color: #fff1f2 !important; }
        .bi-table tbody td {
            padding: 8px 8px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.76rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .bi-footer {
            background: #eff4f9;
            border-top: 1px solid #dbe4ee;
            padding: 14px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .bi-totals-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .bi-total-pill {
            padding: 7px 14px;
            background: #dfe8f3;
            border: 1px solid #cbd8e8;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 400;
            color: #0e2443;
        }
        .bi-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 20px;
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #1e293b !important;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            cursor: pointer;
        }
        .bi-btn-cancel:hover { background-color: #f8fafc !important; }
        .bi-btn-import {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 20px;
            background-color: #1E4F80 !important;
            border: 1px solid #183f67 !important;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #ffffff !important;
            box-shadow: 0 3px 8px rgba(30, 79, 128, 0.24);
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .bi-btn-import:hover:not(:disabled) {
            background-color: #163d64 !important;
            border-color: #123354 !important;
        }
        .bi-btn-import:disabled { opacity: 0.5; cursor: not-allowed; }
    </style>

    <div class="bi-shell"
         x-data="bulkBudgetImporter({{ Js::from($departments->map(fn($d) => ['code' => strtoupper(trim($d->code)), 'name' => $d->name])) }})">
        <div class="bi-container">

            @if(session('error'))
                <div style="padding: 12px 16px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; font-size: 0.85rem; font-weight: 600;">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div style="padding: 12px 16px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                    @foreach($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            @php
                $backUrl = $backUrl ?? route('department-budgets.index');
            @endphp
            <!-- Breadcrumb, Title & Year/Quarter -->
            <div class="bi-header-row">
                <div>
                    <div class="bi-breadcrumb">
                        <a href="{{ $backUrl }}">Department Budget Allocations</a>
                        <span style="margin: 0 4px;">/</span>
                        <span>Bulk Import</span>
                    </div>
                    <div>
                        <a href="{{ $backUrl }}" class="bi-back-link">
                            <span>&larr;</span>
                            <span>Back to Department Budget Allocations</span>
                        </a>
                    </div>
                    <h1 class="bi-title">Bulk Import / Paste Budget Allocation from Excel</h1>
                    <p class="bi-subtitle">Select rows directly from your Excel sheet and paste below to auto parse Account Codes, Heads, Original Budget, and Released Balances.</p>
                </div>

                <div class="bi-selectors">
                    <div class="bi-selector-box">
                        <label class="bi-selector-label">Financial Year</label>
                        <select x-model="financialYear" class="bi-selector-select">
                            <option value="2025-2026">2025-2026</option>
                            <option value="2026-2027">2026-2027</option>
                            <option value="2027-2028">2027-2028</option>
                        </select>
                    </div>
                    <div class="bi-selector-box">
                        <label class="bi-selector-label">Quarter</label>
                        <select x-model="quarter" class="bi-selector-select">
                            <option value="1st Qtr">1st Qtr</option>
                            <option value="2nd Qtr">2nd Qtr</option>
                            <option value="3rd Qtr">3rd Qtr</option>
                            <option value="4th Qtr">4th Qtr</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Main White Card -->
            <div class="bi-card">
                <div class="bi-card-body">

                    <!-- 1. UPLOAD EXCEL FILE OR PASTE EXCEL DATA -->
                    <div>
                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px;">
                            <h2 class="bi-section-heading">1. UPLOAD EXCEL (.XLSX / .CSV) OR PASTE EXCEL DATA</h2>
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; color: #1f62d6; font-size: 0.78rem; font-weight: 700; cursor: pointer;">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    <span x-text="uploadingFile ? 'Parsing Excel...' : 'Choose Excel File (.xlsx / .csv)'">Choose Excel File (.xlsx / .csv)</span>
                                    <input type="file" accept=".xlsx,.csv,.txt,.tsv" @change="uploadExcelFile($event)" style="display: none;">
                                </label>
                                <span x-show="uploadedFileName !== ''" style="font-size: 0.76rem; font-weight: 700; color: #047857;" x-text="'Loaded: ' + uploadedFileName"></span>
                                <button type="button" x-show="rawText.length > 0 || rows.length > 0" @click="clearData()"
                                        style="background: none; border: none; color: #dc2626; font-size: 0.78rem; font-weight: 700; cursor: pointer;">
                                    Clear Data
                                </button>
                            </div>
                        </div>
                        <textarea x-model="rawText"
                                  @input="parseExcelData()"
                                  placeholder="Copy rows from Excel (Year, Quarter, Cost Center, Department Name, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance) and paste here (Ctrl+V), or choose an Excel file above..."
                                  class="bi-textarea"></textarea>
                    </div>

                    <!-- Parsed Indicator -->
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;" x-show="rows.length > 0 || structureError !== ''">
                        <div x-show="validRows.length > 0" class="bi-badge-success">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>
                                <span x-text="validRows.length"></span> Budget Heads Detected &amp; Parsed
                                <template x-if="ignoredTotalRows > 0">
                                    <span>(Total Row Ignored)</span>
                                </template>
                            </span>
                        </div>

                        <div x-show="invalidCount > 0" class="bi-badge-error">
                            <span>&#9888; <span x-text="invalidCount"></span> row(s) have validation errors and require fixing before import.</span>
                        </div>

                        <div x-show="structureError !== ''" class="bi-badge-error" x-text="structureError"></div>
                    </div>

                    <!-- 2. LIVE PARSED PREVIEW & MAPPING -->
                    <div>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <h2 class="bi-section-heading">2. LIVE PARSED PREVIEW &amp; MAPPING</h2>
                            <span style="font-size: 0.78rem; color: #64748b;" x-show="rows.length > 0">
                                Showing <span x-text="pagedRows.length"></span> of <span x-text="rows.length"></span> rows
                            </span>
                        </div>

                        <div class="bi-table-wrap">
                            <div style="overflow-x: auto;">
                                <table class="bi-table">
                                    <thead>
                                        <tr>
                                            <th>YEAR</th>
                                            <th>QUARTER</th>
                                            <th>COST CENTER</th>
                                            <th>DEPARTMENT NAME</th>
                                            <th>ACCOUNT HEAD</th>
                                            <th>HEAD DESCRIPTION</th>
                                            <th style="text-align: right;">ORIGINAL BUDGET (PKR)</th>
                                            <th style="text-align: right;">EXPENDITURE</th>
                                            <th style="text-align: right;">RELEASED BUDGET (PKR)</th>
                                            <th style="text-align: right;">RELEASED BUDGET BALANCE</th>
                                            <th style="text-align: center;">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-if="rows.length === 0">
                                            <tr>
                                                <td colspan="11" style="padding: 36px 16px; text-align: center; color: #64748b;">
                                                    Paste tab-separated rows from Excel above to preview parsed budget heads here.
                                                </td>
                                            </tr>
                                        </template>
                                        <template x-for="row in pagedRows" :key="row._id">
                                            <tr :class="row.error ? 'is-invalid' : ''">
                                                <td style="white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="row.year"></span></template>
                                                    <template x-if="row.editing"><input type="text" x-model="row.year" @input="validateRow(row)" style="width: 76px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem;"></template>
                                                </td>
                                                <td style="white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="row.quarter"></span></template>
                                                    <template x-if="row.editing"><input type="text" x-model="row.quarter" @input="validateRow(row)" style="width: 76px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem;"></template>
                                                </td>
                                                <td style="font-weight: 700; color: #0e2443; white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="row.cost_center"></span></template>
                                                    <template x-if="row.editing"><input type="text" x-model="row.cost_center" @input="validateRow(row)" style="width: 74px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem; text-transform: uppercase;"></template>
                                                </td>
                                                <td>
                                                    <template x-if="!row.editing"><span x-text="row.department_name"></span></template>
                                                    <template x-if="row.editing"><input type="text" x-model="row.department_name" style="width: 140px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem;"></template>
                                                </td>
                                                <td style="font-family: ui-monospace, monospace; font-weight: 700; white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="row.account_head"></span></template>
                                                    <template x-if="row.editing"><input type="text" x-model="row.account_head" @input="validateRow(row)" style="width: 90px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem; text-transform: uppercase;"></template>
                                                </td>
                                                <td>
                                                    <template x-if="!row.editing">
                                                        <div>
                                                            <div x-text="row.head_description"></div>
                                                            <div x-show="row.error" style="font-size: 0.72rem; font-weight: 700; color: #dc2626; margin-top: 2px;" x-text="row.error"></div>
                                                        </div>
                                                    </template>
                                                    <template x-if="row.editing"><input type="text" x-model="row.head_description" @input="validateRow(row)" style="width: 170px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem;"></template>
                                                </td>
                                                <td style="text-align: right; font-weight: 600; white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="formatNum(row.original_budget)"></span></template>
                                                    <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.original_budget" @input="validateRow(row)" style="width: 90px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem; text-align: right;"></template>
                                                </td>
                                                <td style="text-align: right; white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="formatNum(row.expenditure)"></span></template>
                                                    <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.expenditure" @input="recalcBalance(row)" style="width: 78px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem; text-align: right;"></template>
                                                </td>
                                                <td style="text-align: right; font-weight: 600; white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="formatNum(row.released_budget)"></span></template>
                                                    <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.released_budget" @input="recalcBalance(row)" style="width: 90px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem; text-align: right;"></template>
                                                </td>
                                                <td style="text-align: right; font-weight: 700; color: #0e2443; white-space: nowrap;">
                                                    <template x-if="!row.editing"><span x-text="formatNum(row.released_budget_balance)"></span></template>
                                                    <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.released_budget_balance" @input="row.has_explicit_balance = true; validateRow(row)" style="width: 90px; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.78rem; text-align: right;"></template>
                                                </td>
                                                <td style="text-align: center; white-space: nowrap;">
                                                    <div style="display: inline-flex; align-items: center; gap: 4px;">
                                                        <button type="button" @click="row.editing = !row.editing"
                                                                style="padding: 4px; border-radius: 5px; border: none; background: transparent; color: #334155; cursor: pointer;" title="Edit Row">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button type="button" @click="removeRow(row._id)"
                                                                style="padding: 4px; border-radius: 5px; border: none; background: transparent; color: #94a3b8; cursor: pointer;" title="Remove Row">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Preview Pagination -->
                        <div style="margin-top: 8px; display: flex; align-items: center; justify-content: space-between; font-size: 0.78rem; color: #64748b;" x-show="rows.length > pageSize">
                            <div>
                                <span x-show="rows.length > (currentPage * pageSize)">
                                    Show <span x-text="rows.length - (currentPage * pageSize)"></span> more rows...
                                </span>
                            </div>
                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                <button type="button" @click="if(currentPage > 1) currentPage--" :disabled="currentPage <= 1"
                                        style="width: 28px; height: 28px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer;">&lsaquo;</button>
                                <span style="font-weight: 700;">Page <span x-text="currentPage"></span> / <span x-text="totalPages"></span></span>
                                <button type="button" @click="if(currentPage < totalPages) currentPage++" :disabled="currentPage >= totalPages"
                                        style="width: 28px; height: 28px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer;">&rsaquo;</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Summary & Import Action Bar -->
                <form method="POST" action="{{ route('department-budgets.bulk-import.store') }}" @submit="prepareSubmit($event)" class="bi-footer">
                    @csrf
                    <input type="hidden" name="financial_year" :value="financialYear">
                    <input type="hidden" name="quarter" :value="quarter">
                    <input type="hidden" name="import_mode" :value="importMode">
                    <input type="hidden" name="return_to" value="{{ $backUrl }}">
                    <input type="hidden" name="rows_json" x-ref="rowsJsonInput">

                    <div class="bi-totals-row">
                        <span style="font-size: 0.86rem; font-weight: 800; color: #0e2443; margin-right: 4px;">
                            Total <span x-text="validRows.length"></span> Heads
                        </span>
                        <span class="bi-total-pill">
                            Original Budget: <span style="font-weight: 700;" x-text="'PKR ' + formatNum(totalOriginal)"></span>
                        </span>
                        <span class="bi-total-pill">
                            Total Released: <span style="font-weight: 700;" x-text="'PKR ' + formatNum(totalReleased)"></span>
                        </span>
                        <span class="bi-total-pill">
                            Released Budget Balance: <span style="font-weight: 700;" x-text="'PKR ' + formatNum(totalBalance)"></span>
                        </span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <a href="{{ $backUrl }}" class="bi-btn-cancel">Cancel</a>
                        <button type="submit" :disabled="validRows.length === 0 || invalidCount > 0" class="bi-btn-import">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Import &amp; Save <span x-text="validRows.length"></span> Budget Heads</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bulkBudgetImporter(departmentsList) {
            return {
                departments: departmentsList,
                financialYear: '2026-2027',
                quarter: '1st Qtr',
                importMode: 'cumulative_ytd',
                rawText: '',
                uploadedFileName: '',
                uploadingFile: false,
                rows: [],
                ignoredTotalRows: 0,
                structureError: '',
                currentPage: 1,
                pageSize: 6,
                nextId: 1,

                get deptMap() {
                    const map = {};
                    this.departments.forEach(d => { map[d.code] = d.name; });
                    return map;
                },
                get validRows() { return this.rows.filter(r => !r.error); },
                get invalidCount() { return this.rows.filter(r => !!r.error).length; },
                get totalPages() { return Math.max(1, Math.ceil(this.rows.length / this.pageSize)); },
                get pagedRows() {
                    const start = (this.currentPage - 1) * this.pageSize;
                    return this.rows.slice(start, start + this.pageSize);
                },
                get totalOriginal() { return this.validRows.reduce((sum, r) => sum + (Number(r.original_budget) || 0), 0); },
                get totalReleased() { return this.validRows.reduce((sum, r) => sum + (Number(r.released_budget) || 0), 0); },
                get totalBalance() { return this.validRows.reduce((sum, r) => sum + (Number(r.released_budget_balance) || 0), 0); },

                clearData() {
                    this.rawText = '';
                    this.uploadedFileName = '';
                    this.rows = [];
                    this.ignoredTotalRows = 0;
                    this.structureError = '';
                    this.currentPage = 1;
                },

                async uploadExcelFile(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploadingFile = true;
                    this.structureError = '';
                    this.uploadedFileName = file.name;

                    const formData = new FormData();
                    formData.append('excel_file', file);
                    formData.append('financial_year', this.financialYear);
                    formData.append('quarter', this.quarter);

                    try {
                        const res = await fetch('{{ route("department-budgets.parse-excel") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.structureError = data.message || 'Unable to parse Excel file.';
                            this.rows = [];
                            return;
                        }

                        this.rawText = '';
                        this.rows = [];
                        this.ignoredTotalRows = Number(data.ignored_totals || 0);
                        this.currentPage = 1;

                        (data.rows || []).forEach(r => {
                            const row = {
                                _id: this.nextId++,
                                year: r.year || this.financialYear,
                                quarter: r.quarter || this.quarter,
                                cost_center: (r.cost_center || '').toUpperCase(),
                                department_name: r.department_name || '',
                                account_head: (r.account_head || '').toUpperCase(),
                                head_description: r.head_description || '',
                                original_budget: Number(r.original_budget) || 0,
                                expenditure: Number(r.expenditure) || 0,
                                released_budget: Number(r.released_budget) || 0,
                                released_budget_balance: Number(r.released_budget_balance) || 0,
                                has_explicit_balance: Boolean(r.has_explicit_balance),
                                _rawInvalidNum: Boolean(r._raw_invalid_num),
                                _rawColCount: Number(r._raw_col_count || 10),
                                editing: false,
                                error: '',
                            };
                            this.validateRow(row);
                            this.rows.push(row);
                        });
                        this.flagDuplicateHeads();
                    } catch (err) {
                        this.structureError = 'Error reading Excel file: ' + err.message;
                    } finally {
                        this.uploadingFile = false;
                        event.target.value = '';
                    }
                },

                parseNumber(val) {
                    if (val === undefined || val === null) return 0;
                    const cleaned = String(val).replace(/,/g, '').replace(/PKR/gi, '').trim();
                    if (cleaned === '' || cleaned === '-') return 0;
                    const num = Number(cleaned);
                    return Number.isFinite(num) ? num : NaN;
                },

                formatNum(val) {
                    const num = Number(val) || 0;
                    return num.toLocaleString('en-US', { maximumFractionDigits: 2 });
                },

                parseExcelData() {
                    this.rows = [];
                    this.ignoredTotalRows = 0;
                    this.structureError = '';
                    this.currentPage = 1;

                    const text = this.rawText.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                    const lines = text.split('\n').filter(line => line.trim() !== '');
                    if (lines.length === 0) return;

                    lines.forEach((line, idx) => {
                        const cols = line.split('\t').map(c => c.trim());

                        if (idx === 0 && (
                            /^(year|fy)$/i.test(cols[0] || '') ||
                            /cost\s*center/i.test(cols[2] || '') ||
                            /account\s*head/i.test(cols[4] || '')
                        )) {
                            return;
                        }

                        const joinedFirstCols = cols.slice(0, 6).join(' ').toLowerCase();
                        if (/\b(total|grand total|sub total)\b/.test(joinedFirstCols) && (!cols[2] || !cols[4])) {
                            this.ignoredTotalRows++;
                            return;
                        }

                        if (cols.length < 9) {
                            this.structureError = 'Some pasted rows have fewer than 9 tab-separated columns. Ensure all Excel columns (Year through Released Budget) are copied.';
                        }

                        const orig = this.parseNumber(cols[6]);
                        const exp = this.parseNumber(cols[7] || '0');
                        const rel = this.parseNumber(cols[8]);
                        const hasExplicitBal = cols[9] !== undefined && cols[9].trim() !== '';
                        const bal = hasExplicitBal ? this.parseNumber(cols[9]) : (Number.isFinite(rel) && Number.isFinite(exp) ? Math.max(0, rel - exp) : NaN);
                        const cleanYear = String(cols[0] || this.financialYear).replace(/^\s*FY\s+/i, '').trim();

                        const row = {
                            _id: this.nextId++,
                            year: cleanYear || this.financialYear,
                            quarter: cols[1] || this.quarter,
                            cost_center: (cols[2] || '').toUpperCase(),
                            department_name: cols[3] || '',
                            account_head: (cols[4] || '').toUpperCase(),
                            head_description: cols[5] || '',
                            original_budget: Number.isFinite(orig) ? orig : 0,
                            expenditure: Number.isFinite(exp) ? exp : 0,
                            released_budget: Number.isFinite(rel) ? rel : 0,
                            released_budget_balance: Number.isFinite(bal) ? bal : 0,
                            has_explicit_balance: hasExplicitBal,
                            _rawInvalidNum: Number.isNaN(orig) || Number.isNaN(exp) || Number.isNaN(rel) || (hasExplicitBal && Number.isNaN(bal)),
                            _rawColCount: cols.length,
                            editing: false,
                            error: '',
                        };

                        this.validateRow(row);
                        this.rows.push(row);
                    });
                    this.flagDuplicateHeads();
                },

                flagDuplicateHeads() {
                    const seen = new Set();
                    this.rows.forEach(r => {
                        if (r.error && r.error.startsWith('Duplicate Account Head')) {
                            r.error = '';
                            this.validateRow(r);
                        }
                        if (!r.error) {
                            const y = String(r.year || '').replace(/^\s*FY\s+/i, '').trim().toUpperCase();
                            const h = String(r.account_head || '').replace(/[\s\-_]+/g, '').toUpperCase();
                            const key = `${r.cost_center}|${y}|${h}`;
                            if (seen.has(key)) {
                                r.error = `Duplicate Account Head "${r.account_head}" in uploaded rows.`;
                            } else {
                                seen.add(key);
                            }
                        }
                    });
                },

                recalcBalance(row) {
                    if (!row.has_explicit_balance) {
                        row.released_budget_balance = Math.max(0, (Number(row.released_budget) || 0) - (Number(row.expenditure) || 0));
                    }
                    this.validateRow(row);
                },

                validateRow(row) {
                    row.cost_center = (row.cost_center || '').toUpperCase().trim();
                    row.account_head = (row.account_head || '').toUpperCase().trim();

                    if (row._rawColCount < 9) {
                        row.error = 'Incomplete column structure (expected at least 9 columns).';
                        return;
                    }
                    if (!row.year || !row.quarter) {
                        row.error = 'Year and Quarter are required.';
                        return;
                    }
                    if (!row.cost_center || !this.deptMap[row.cost_center]) {
                        row.error = `Cost Center "${row.cost_center || '?'}" not found in Departments.`;
                        return;
                    }
                    if (!row.department_name) {
                        row.department_name = this.deptMap[row.cost_center];
                    }
                    if (!row.account_head || !row.head_description) {
                        row.error = 'Account Head and Head Description are required.';
                        return;
                    }
                    if (row._rawInvalidNum || row.original_budget < 0 || row.expenditure < 0 || row.released_budget < 0 || row.released_budget_balance < 0) {
                        row.error = 'Invalid or negative budget amount.';
                        return;
                    }
                    row.error = '';
                },

                removeRow(id) {
                    this.rows = this.rows.filter(r => r._id !== id);
                    if (this.currentPage > this.totalPages) {
                        this.currentPage = this.totalPages;
                    }
                },

                prepareSubmit(e) {
                    if (this.validRows.length === 0 || this.invalidCount > 0) {
                        e.preventDefault();
                        return;
                    }
                    const payload = this.validRows.map(r => ({
                        year: r.year,
                        quarter: r.quarter,
                        cost_center: r.cost_center,
                        department_name: r.department_name,
                        account_head: r.account_head,
                        head_description: r.head_description,
                        original_budget: r.original_budget,
                        expenditure: r.expenditure,
                        released_budget: r.released_budget,
                        released_budget_balance: r.released_budget_balance,
                        has_explicit_balance: Boolean(r.has_explicit_balance),
                    }));
                    this.$refs.rowsJsonInput.value = JSON.stringify(payload);
                }
            };
        }
    </script>
</x-app-layout>
