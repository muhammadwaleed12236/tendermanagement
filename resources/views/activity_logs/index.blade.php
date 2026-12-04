<x-app-layout>
    <style>
        .act-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .act-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .act-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .act-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }
        .act-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .act-breadcrumb a:hover { text-decoration: underline; }
        .act-title {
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
        .act-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .act-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .act-btn {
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
        .act-btn-white {
            background: #ffffff;
            border-color: #cfd9e6;
            color: #0e2443;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .act-btn-white:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .act-btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .act-btn-navy:hover { background: #0e2443; }
        .act-btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24);
        }
        .act-btn-primary:hover { background: #1851b5; }

        /* 4 Summary Cards (Department & Cost Centers Style) */
        .act-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1024px) { .act-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .act-stats-grid { grid-template-columns: 1fr; } }
        .act-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .act-stat-card.is-green { border-bottom-color: #059669; }
        .act-stat-card.is-indigo { border-bottom-color: #4f46e5; }
        .act-stat-card.is-navy { border-bottom-color: #0e2443; }
        .act-stat-label {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5b6b82;
        }
        .act-stat-val {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.15;
            margin: 5px 0 3px;
        }
        .act-stat-sub {
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
        }
        .act-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .act-stat-icon.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
        .act-stat-icon.is-indigo { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }
        .act-stat-icon.is-navy { background: #eef2f7; border-color: #cbd5e1; color: #0e2443; }

        /* Main Table Section Card */
        .act-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .act-card-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .act-card-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .act-filter-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 10px;
        }
        .act-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .act-field-label {
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }
        .act-search-wrap {
            position: relative;
            width: 240px;
            max-width: 100%;
        }
        .act-search-input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 34px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.8rem;
            color: #0e2443;
            background: #ffffff;
            outline: none;
        }
        .act-search-input:focus,
        .act-select:focus,
        .act-date-input:focus {
            border-color: #1f62d6 !important;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
            outline: none;
        }
        .act-select {
            height: 36px;
            padding: 0 28px 0 10px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.8rem;
            font-weight: 600;
            color: #0e2443;
            background-color: #ffffff;
            min-width: 138px;
        }
        .act-date-input {
            height: 36px;
            padding: 0 10px !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.8rem;
            font-weight: 600;
            color: #0e2443;
            background-color: #ffffff;
        }

        /* Navy Header Data Table */
        .act-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .act-table thead tr {
            background-color: #0e2443;
            color: #ffffff;
        }
        .act-table thead th {
            padding: 12px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff;
            white-space: nowrap;
        }
        .act-table tbody tr:nth-child(odd) { background: #ffffff; }
        .act-table tbody tr:nth-child(even) { background: #f8fafd; }
        .act-table tbody tr:hover { background: #f1f6fc; }
        .act-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.82rem;
            color: #1e293b;
            vertical-align: middle;
        }

        .act-avatar {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #132c52;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.76rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .act-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 9999px;
            font-size: 0.71rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .act-pill-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .act-pill-blue { background: #e8f1ff; color: #1f62d6; border: 1px solid #bfdbfe; }
        .act-pill-amber { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
        .act-pill-rose { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
        .act-pill-navy { background: #eef2f7; color: #0e2443; border: 1px solid #cbd5e1; }
        .act-pill-indigo { background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; }
        .act-pill-slate { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* Compact Icon-Only Actions */
        .act-icon-btn {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            border: 1px solid #d5e0ec;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .act-icon-btn:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #1f62d6;
        }

        /* Modal */
        .act-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(14, 36, 67, 0.56);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .act-modal-backdrop.hidden {
            display: none;
        }
        .act-modal-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 24px 48px rgba(14, 36, 67, 0.24);
            width: 100%;
            max-width: 680px;
            overflow: hidden;
        }
        .act-modal-head {
            background: #0e2443;
            color: #ffffff;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .act-modal-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            max-height: 75vh;
            overflow-y: auto;
        }
        .act-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        @media (max-width: 560px) { .act-meta-grid { grid-template-columns: 1fr; } }
        .act-meta-box {
            background: #f8fafd;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 10px 12px;
        }
        .act-meta-label {
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 3px;
        }
        .act-meta-value {
            font-size: 0.82rem;
            font-weight: 700;
            color: #0e2443;
            word-break: break-word;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm 10mm 14mm 10mm;
            }
            html, body, body > div {
                background: #ffffff !important;
                min-height: auto !important;
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            nav, header, .nav-top-bar, .nav-tier2-bar, .no-print, .print\:hidden {
                display: none !important;
            }
            .act-shell {
                background: #ffffff !important;
                padding: 0 !important;
                min-height: auto !important;
            }
            .act-container {
                max-width: 100% !important;
                display: block !important;
                gap: 0 !important;
            }
            .print\:block, .act-print-header {
                display: block !important;
            }
            .act-card {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                overflow: visible !important;
            }
            .act-table-wrap {
                overflow: visible !important;
            }
            .act-table {
                width: 100% !important;
                table-layout: fixed !important;
                border-collapse: collapse !important;
                border: 1px solid #cbd5e1 !important;
            }
            .act-table thead {
                display: table-header-group;
            }
            .act-table thead tr {
                background-color: #0e2443 !important;
                color: #ffffff !important;
            }
            .act-table thead th {
                padding: 7px 6px !important;
                font-size: 8.5px !important;
                white-space: normal !important;
                vertical-align: middle !important;
            }
            .act-table tbody td {
                padding: 6px 6px !important;
                font-size: 9px !important;
                line-height: 1.35 !important;
                white-space: normal !important;
                word-break: break-word !important;
                overflow-wrap: anywhere !important;
                vertical-align: top !important;
                max-width: none !important;
                border-bottom: 1px solid #cbd5e1 !important;
            }
            .act-table tbody tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .act-table th:nth-child(1), .act-table td:nth-child(1) { width: 5% !important; }
            .act-table th:nth-child(2), .act-table td:nth-child(2) { width: 13% !important; }
            .act-table th:nth-child(3), .act-table td:nth-child(3) { width: 16% !important; }
            .act-table th:nth-child(4), .act-table td:nth-child(4) { width: 10% !important; }
            .act-table th:nth-child(5), .act-table td:nth-child(5) { width: 13% !important; }
            .act-table th:nth-child(6), .act-table td:nth-child(6) { width: 30% !important; }
            .act-table th:nth-child(7), .act-table td:nth-child(7) { width: 13% !important; }
            .act-avatar {
                display: none !important;
            }
            .act-pill {
                padding: 2px 5px !important;
                font-size: 8px !important;
                white-space: normal !important;
            }
        }
    </style>

    <div class="act-shell">
        <div class="act-container">

            <!-- Breadcrumb & Header -->
            <div class="act-header-row print:hidden">
                <div>
                    <nav class="act-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <span>/</span>
                        <span>Master Data Management</span>
                        <span>/</span>
                        <span style="color: #0e2443;">Activity Log</span>
                    </nav>
                    <h1 class="act-title">
                        Activity Log & Audit Trail
                    </h1>
                    <p class="act-subtitle">Immutable operational history of user sign-ins, record modifications, approvals, exports, and system events.</p>
                </div>

                <div class="act-actions">
                    <button type="button" onclick="window.print()" class="act-btn act-btn-white">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/>
                        </svg>
                        Print Audit Sheet
                    </button>
                    @if(auth()->user()->hasPermission('users.view'))
                        <a href="{{ route('users.index') }}" class="act-btn act-btn-navy">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                            </svg>
                            Users & Permissions
                        </a>
                    @endif
                </div>
            </div>

            <!-- Printable Header -->
            <div class="hidden print:block act-print-header mb-4 border-b-2 border-[#0e2443] pb-3">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px;">
                    <div>
                        <h1 style="font-size: 16px; font-weight: 800; color: #0e2443; text-transform: uppercase; letter-spacing: 0.04em; margin: 0;">System Activity &amp; Audit Log Report</h1>
                        <p style="font-size: 10.5px; color: #475569; margin: 4px 0 0;">Tender Management System &mdash; Printed by: {{ auth()->user()->name }}</p>
                    </div>
                    <div style="text-align: right; font-size: 10px; color: #475569;">
                        <div>Generated: {{ now()->format('d M, Y h:i A') }}</div>
                        <div>Filtered Records: {{ $logs->total() }} (Showing {{ $logs->count() }} on sheet)</div>
                    </div>
                </div>
            </div>

            <!-- 4 KPI Summary Cards -->
            <div class="act-stats-grid print:hidden">
                <div class="act-stat-card">
                    <div>
                        <div class="act-stat-label">Total Actions Logged</div>
                        <div class="act-stat-val">{{ number_format($totalCount) }}</div>
                        <div class="act-stat-sub">Complete historical audit log</div>
                    </div>
                    <div class="act-stat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h4"/>
                        </svg>
                    </div>
                </div>

                <div class="act-stat-card is-green">
                    <div>
                        <div class="act-stat-label">Today's Activities</div>
                        <div class="act-stat-val" style="color: #047857;">{{ number_format($todayCount) }}</div>
                        <div class="act-stat-sub">{{ now()->format('d M, Y') }}</div>
                    </div>
                    <div class="act-stat-icon is-green">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                </div>

                <div class="act-stat-card is-indigo">
                    <div>
                        <div class="act-stat-label">Active Operators</div>
                        <div class="act-stat-val" style="color: #4338ca;">{{ number_format($uniqueUsersCount) }}</div>
                        <div class="act-stat-sub">Distinct accounts recorded</div>
                    </div>
                    <div class="act-stat-icon is-indigo">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>
                </div>

                <div class="act-stat-card is-navy">
                    <div>
                        <div class="act-stat-label">Primary Work Area</div>
                        @php
                            $topModuleName = is_object($topModule) ? ($topModule->module ?? 'System') : ($topModule ?: 'System');
                            $topModuleEvents = is_object($topModule) ? (int) ($topModule->count ?? ($topModule->total ?? 0)) : (int) ($topModuleCount ?? 0);
                        @endphp
                        <div class="act-stat-val" style="font-size: 1.2rem; line-height: 1.35;">
                            {{ ucfirst(str_replace('_', ' ', (string) $topModuleName)) }}
                        </div>
                        <div class="act-stat-sub">
                            {{ $topModuleEvents > 0 ? number_format($topModuleEvents) . ' recorded events' : 'Most active system module' }}
                        </div>
                    </div>
                    <div class="act-stat-icon is-navy">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 17V9M13 17V5M8 17v-3"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Main Audit Table Card -->
            <div class="act-card">
                <!-- Filters -->
                <div class="act-card-head print:hidden">
                    <div class="act-card-title-row">
                        <div>
                            <h2 style="font-size: 1rem; font-weight: 800; color: #0e2443; margin: 0;">Audit Trail Feed</h2>
                            <p style="font-size: 0.78rem; color: #64748b; margin: 2px 0 0;">Showing {{ number_format($logs->total()) }} matching {{ Str::plural('event', $logs->total()) }}</p>
                        </div>
                    </div>

                    <form action="{{ route('activity-logs.index') }}" method="GET" class="act-filter-row">
                        <div class="act-field">
                            <label for="act-search" class="act-field-label">Search</label>
                            <div class="act-search-wrap">
                                <svg style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#64748b; pointer-events:none;" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                                </svg>
                                <input id="act-search" type="text" name="search" value="{{ request('search') }}" placeholder="Description, user, or IP..." class="act-search-input">
                            </div>
                        </div>

                        <div class="act-field">
                            <label for="act-user" class="act-field-label">User</label>
                            <select id="act-user" name="user_id" class="act-select">
                                <option value="">All Users</option>
                                @foreach($usersList as $u)
                                    <option value="{{ $u->id }}" {{ (string) request('user_id') === (string) $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="act-field">
                            <label for="act-module" class="act-field-label">Module</label>
                            <select id="act-module" name="module" class="act-select">
                                <option value="">All Modules</option>
                                @foreach($modulesList as $mod)
                                    <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $mod)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="act-field">
                            <label for="act-action" class="act-field-label">Action</label>
                            <select id="act-action" name="action" class="act-select">
                                <option value="">All Actions</option>
                                @foreach($actionsList as $act)
                                    <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $act)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="act-field">
                            <label for="act-date-from" class="act-field-label">Date From</label>
                            <input id="act-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="act-date-input">
                        </div>

                        <div class="act-field">
                            <label for="act-date-to" class="act-field-label">Date To</label>
                            <input id="act-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="act-date-input">
                        </div>

                        <button type="submit" class="act-btn act-btn-primary" style="height: 36px; padding: 0 14px;">
                            Filter
                        </button>

                        @if(request()->hasAny(['search', 'user_id', 'module', 'action', 'date_from', 'date_to']))
                            <a href="{{ route('activity-logs.index') }}" class="act-btn act-btn-white" style="height: 36px; padding: 0 12px;">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto act-table-wrap">
                    <table class="act-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th style="width: 155px;">Timestamp</th>
                                <th style="width: 210px;">User / Actor</th>
                                <th style="width: 120px;">Action</th>
                                <th style="width: 150px;">Module</th>
                                <th>Detailed Description</th>
                                <th style="width: 165px;">IP & Device</th>
                                <th style="width: 72px; text-align: right;" class="print:hidden">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $index => $log)
                                @php
                                    $rowNum = $logs->total() - (($logs->currentPage() - 1) * $logs->perPage()) - $index;
                                    $cleanDescription = html_entity_decode(strip_tags((string) $log->description), ENT_QUOTES, 'UTF-8');
                                    $actorName = $log->user_name ?: ($log->user?->name ?? 'System');
                                    $initials = collect(explode(' ', trim($actorName)))
                                        ->filter()
                                        ->map(fn ($word) => strtoupper(mb_substr($word, 0, 1)))
                                        ->take(2)
                                        ->implode('') ?: 'SY';

                                    $actionLower = strtolower((string) $log->action);
                                    $actionPillClass = match ($actionLower) {
                                        'create', 'created', 'store', 'import' => 'act-pill-green',
                                        'update', 'updated', 'edit', 'status_change' => 'act-pill-amber',
                                        'delete', 'deleted', 'destroy', 'purge' => 'act-pill-rose',
                                        'login', 'view' => 'act-pill-blue',
                                        'logout' => 'act-pill-slate',
                                        'export', 'print', 'download' => 'act-pill-indigo',
                                        default => 'act-pill-navy',
                                    };

                                    $ua = (string) $log->user_agent;
                                    $shortDevice = 'System / CLI';
                                    if ($ua !== '') {
                                        $browser = str_contains($ua, 'Edg') ? 'Edge'
                                            : (str_contains($ua, 'Chrome') ? 'Chrome'
                                            : (str_contains($ua, 'Firefox') ? 'Firefox'
                                            : (str_contains($ua, 'Safari') ? 'Safari' : 'Browser')));
                                        $os = str_contains($ua, 'Windows') ? 'Windows'
                                            : (str_contains($ua, 'Mac') ? 'macOS'
                                            : (str_contains($ua, 'Linux') ? 'Linux' : 'Client'));
                                        $shortDevice = $browser . ' · ' . $os;
                                    }

                                    $detailPayload = [
                                        'id' => $log->id,
                                        'timestamp' => $log->created_at ? $log->created_at->format('d M, Y h:i:s A') : '—',
                                        'relative' => $log->created_at ? $log->created_at->diffForHumans() : '',
                                        'user_name' => $actorName,
                                        'user_role' => $log->user_role ?: 'Staff',
                                        'action' => ucfirst(str_replace('_', ' ', (string) $log->action)),
                                        'module' => ucfirst(str_replace('_', ' ', (string) $log->module)),
                                        'description' => $cleanDescription,
                                        'ip_address' => $log->ip_address ?: '127.0.0.1',
                                        'user_agent' => $ua !== '' ? $ua : 'Unknown / Internal Event',
                                        'subject' => $log->subject_type ? class_basename($log->subject_type) . ($log->subject_id ? ' #' . $log->subject_id : '') : null,
                                        'properties' => $log->properties,
                                    ];
                                @endphp
                                <tr>
                                    <td style="font-weight: 700; color: #64748b;">{{ $rowNum }}</td>
                                    <td>
                                        <div style="font-weight: 700; color: #0e2443;">{{ $log->created_at ? $log->created_at->format('d M, Y') : '—' }}</div>
                                        <div style="font-size: 0.72rem; color: #64748b; margin-top: 2px;">
                                            {{ $log->created_at ? $log->created_at->format('h:i:s A') : '' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div class="act-avatar">{{ $initials }}</div>
                                            <div>
                                                <div style="font-weight: 700; color: #0e2443;">{{ $actorName }}</div>
                                                <div style="font-size: 0.72rem; color: #64748b; font-weight: 600;">
                                                    {{ ucfirst((string) ($log->user_role ?: 'User')) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="act-pill {{ $actionPillClass }}">
                                            {{ ucfirst(str_replace('_', ' ', (string) $log->action)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="act-pill act-pill-navy">
                                            {{ ucfirst(str_replace('_', ' ', (string) $log->module)) }}
                                        </span>
                                    </td>
                                    <td style="max-width: 390px;">
                                        <div style="color: #1e293b; font-weight: 600; line-height: 1.4;">{{ $cleanDescription }}</div>
                                        @if($log->subject_type)
                                            <div style="font-size: 0.71rem; color: #64748b; margin-top: 3px;">
                                                Record: {{ class_basename($log->subject_type) }}@if($log->subject_id) #{{ $log->subject_id }}@endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.76rem; font-weight: 700; color: #0e2443;">
                                            {{ $log->ip_address ?: '127.0.0.1' }}
                                        </div>
                                        <div style="font-size: 0.71rem; color: #64748b; margin-top: 2px;" title="{{ $ua }}">
                                            {{ $shortDevice }}
                                        </div>
                                    </td>
                                    <td style="text-align: right;" class="print:hidden">
                                        <button type="button"
                                                class="act-icon-btn"
                                                title="View Change Details"
                                                aria-label="View Change Details"
                                                data-log="{{ json_encode($detailPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) }}"
                                                onclick="openLogDetailsModal(this)">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                                <circle cx="12" cy="12" r="10"/>
                                                <path stroke-linecap="round" d="M12 16v-4M12 8h.01"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 48px 20px; color: #64748b;">
                                        <div style="font-weight: 700; color: #0e2443; font-size: 0.95rem;">No activity records matched your filter criteria</div>
                                        <div style="font-size: 0.8rem; margin-top: 4px;">Try clearing the date range, module, or search filter.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div style="padding: 14px 20px; background: #f8fafd; border-top: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;" class="print:hidden">
                        <div style="font-size: 0.78rem; color: #5b6b82; font-weight: 600;">
                            Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} entries
                        </div>
                        <div>
                            {{ $logs->withQueryString()->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Audit Detail Modal -->
    <div id="log-details-modal" class="act-modal-backdrop hidden print:hidden" role="dialog" aria-modal="true" aria-labelledby="modal-log-title" onclick="if (event.target === this) closeLogDetailsModal();">
        <div class="act-modal-card">
            <div class="act-modal-head">
                <div>
                    <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #93c5fd;">Audit Event Record</div>
                    <h3 id="modal-log-title" style="font-size: 1.05rem; font-weight: 800; margin: 2px 0 0;">Event Details</h3>
                </div>
                <button type="button" onclick="closeLogDetailsModal()" aria-label="Close modal" style="width: 30px; height: 30px; border-radius: 7px; border: 1px solid rgba(255,255,255,0.22); background: rgba(255,255,255,0.08); color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="act-modal-body">
                <div class="act-meta-grid">
                    <div class="act-meta-box">
                        <div class="act-meta-label">Operator</div>
                        <div id="modal-log-user" class="act-meta-value">—</div>
                    </div>
                    <div class="act-meta-box">
                        <div class="act-meta-label">Timestamp</div>
                        <div id="modal-log-time" class="act-meta-value">—</div>
                    </div>
                    <div class="act-meta-box">
                        <div class="act-meta-label">Module & Action</div>
                        <div id="modal-log-mod-act" class="act-meta-value">—</div>
                    </div>
                    <div class="act-meta-box">
                        <div class="act-meta-label">IP Address</div>
                        <div id="modal-log-ip" class="act-meta-value" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace;">—</div>
                    </div>
                </div>

                <div>
                    <div class="act-meta-label">Action Description</div>
                    <div id="modal-log-desc" style="background: #f8fafd; border: 1px solid #e2e8f0; border-radius: 9px; padding: 12px 14px; font-size: 0.84rem; font-weight: 600; color: #0e2443; line-height: 1.45;">—</div>
                </div>

                <div id="modal-log-subject-wrap" class="hidden">
                    <div class="act-meta-label">Affected Record</div>
                    <div id="modal-log-subject" style="background: #f8fafd; border: 1px solid #e2e8f0; border-radius: 9px; padding: 10px 14px; font-size: 0.8rem; font-weight: 700; color: #0e2443;"></div>
                </div>

                <div>
                    <div class="act-meta-label">Browser / Client Agent</div>
                    <div id="modal-log-ua" style="background: #f8fafd; border: 1px solid #e2e8f0; border-radius: 9px; padding: 10px 14px; font-size: 0.76rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; color: #475569; word-break: break-all;">—</div>
                </div>

                <div id="modal-log-props-wrap" class="hidden">
                    <div class="act-meta-label">Recorded Snapshot / Metadata</div>
                    <pre id="modal-log-props" style="background: #0e2443; color: #dbeafe; border-radius: 9px; padding: 12px 14px; font-size: 0.75rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; overflow-x: auto; max-height: 220px; margin: 0;"></pre>
                </div>
            </div>

            <div style="background: #f8fafd; border-top: 1px solid #e2e8f0; padding: 12px 20px; display: flex; justify-content: flex-end;">
                <button type="button" onclick="closeLogDetailsModal()" class="act-btn act-btn-navy" style="height: 36px;">
                    Close Details
                </button>
            </div>
        </div>
    </div>

    <script>
        function openLogDetailsModal(buttonEl) {
            const raw = buttonEl.getAttribute('data-log');
            if (!raw) return;

            let data = {};
            try {
                data = JSON.parse(raw);
            } catch (err) {
                return;
            }

            document.getElementById('modal-log-title').textContent = 'Audit Event #' + (data.id || '');
            document.getElementById('modal-log-user').textContent = (data.user_name || 'System') + ' (' + (data.user_role || 'Staff') + ')';
            document.getElementById('modal-log-time').textContent = (data.timestamp || '—') + (data.relative ? ' (' + data.relative + ')' : '');
            document.getElementById('modal-log-mod-act').textContent = (data.module || 'System') + ' · ' + (data.action || 'Action');
            document.getElementById('modal-log-ip').textContent = data.ip_address || '127.0.0.1';
            document.getElementById('modal-log-desc').textContent = data.description || '—';
            document.getElementById('modal-log-ua').textContent = data.user_agent || 'Unknown / Internal Event';

            const subjectWrap = document.getElementById('modal-log-subject-wrap');
            if (data.subject) {
                document.getElementById('modal-log-subject').textContent = data.subject;
                subjectWrap.classList.remove('hidden');
            } else {
                subjectWrap.classList.add('hidden');
            }

            const propsWrap = document.getElementById('modal-log-props-wrap');
            const propsEl = document.getElementById('modal-log-props');
            if (data.properties && Object.keys(data.properties).length > 0) {
                propsEl.textContent = JSON.stringify(data.properties, null, 2);
                propsWrap.classList.remove('hidden');
            } else {
                propsWrap.classList.add('hidden');
            }

            document.getElementById('log-details-modal').classList.remove('hidden');
        }

        function closeLogDetailsModal() {
            document.getElementById('log-details-modal').classList.add('hidden');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeLogDetailsModal();
            }
        });
    </script>
</x-app-layout>
