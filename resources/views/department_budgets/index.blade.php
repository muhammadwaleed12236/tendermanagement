<x-app-layout>
    <style>
        .dba-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 40px;
            color: #0e2443;
        }
        .dba-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .dba-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dba-alert-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dba-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .dba-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0 0;
        }
        .dba-controls-row {
            margin-top: 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .dba-controls-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
        }
        .dba-controls-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dba-search-wrap {
            position: relative;
            width: 295px;
            max-width: 100%;
        }
        .dba-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #7b8ba1;
            pointer-events: none;
        }
        .dba-search-input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 38px !important;
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.85rem;
            color: #1e293b;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            outline: none;
        }
        .dba-search-input:focus {
            border-color: #1f62d6 !important;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .dba-select {
            height: 38px;
            padding: 0 34px 0 12px !important;
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.84rem;
            font-weight: 500;
            color: #1e293b;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-position: right 0.6rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
        }
        .dba-btn-reset {
            height: 38px;
            padding: 0 12px;
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
        }
        .dba-toggle-group {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            background: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            padding: 3px;
            height: 38px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .dba-toggle-btn {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }
        .dba-toggle-btn.is-active {
            background-color: #1f62d6;
            color: #ffffff;
            box-shadow: 0 1px 3px rgba(31, 98, 214, 0.3);
        }
        .dba-toggle-btn:not(.is-active) {
            background: transparent;
            color: #64748b;
        }
        .dba-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            background-color: #1f62d6 !important;
            color: #ffffff !important;
            border: 1px solid #1a54bd;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.28);
            cursor: pointer;
            white-space: nowrap;
        }
        .dba-btn-primary:hover { background-color: #1851b5 !important; }
        .dba-btn-doc {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            color: #475569;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            text-decoration: none;
        }
        .dba-btn-doc:hover { color: #1f62d6; background: #f8fafc; }

        /* 5 Summary Cards */
        .dba-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1200px) { .dba-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 768px) { .dba-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 520px) { .dba-stats-grid { grid-template-columns: 1fr; } }

        .dba-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .dba-stat-green { border-bottom: 3.5px solid #10b981; }
        .dba-stat-blue { border-bottom: 3.5px solid #1f62d6; }
        .dba-stat-purple { border-bottom: 3.5px solid #9b51e0; }
        .dba-stat-navy { border-bottom: 3.5px solid #0e2443; }

        .dba-stat-head {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            text-align: center;
        }
        .dba-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background-color: #132c52;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(14, 36, 67, 0.22);
        }
        .dba-stat-label {
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0e2443;
            line-height: 1.25;
            text-align: center;
        }
        .dba-stat-body {
            text-align: center;
            margin-top: 8px;
            width: 100%;
        }
        .dba-stat-value {
            font-size: 1.22rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.2;
        }
        .dba-stat-sub {
            font-size: 0.94rem;
            font-weight: 500;
            color: #475569;
            margin-top: 4px;
        }

        /* Department Budget Summary Cards */
        .dba-cards-section { position: relative; }
        .dba-carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 34px;
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(14, 36, 67, 0.08);
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
        }
        .dba-carousel-arrow.left { left: -12px; }
        .dba-carousel-arrow.right { right: -12px; }
        .dba-cards-strip {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 2px 0 4px;
        }
        .dba-cards-strip::-webkit-scrollbar { display: none; }
        .dba-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 1180px) { .dba-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .dba-cards-grid { grid-template-columns: 1fr; } }

        .dba-dept-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .dba-dept-carousel { flex: 0 0 calc(25% - 12px); min-width: 270px; }
        .dba-border-blue { border-bottom: 3.5px solid #1f62d6; }
        .dba-border-purple { border-bottom: 3.5px solid #9b51e0; }
        .dba-border-navy { border-bottom: 3.5px solid #0e2443; }
        .dba-border-violet { border-bottom: 3.5px solid #7c3aed; }

        .dba-cc-pill {
            display: inline-flex;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .dba-cc-blue { background: #e8f1ff; color: #1f62d6; }
        .dba-cc-purple { background: #f3e8ff; color: #7e22ce; }
        .dba-cc-navy { background: #ebf0f6; color: #0e2443; }
        .dba-cc-violet { background: #ede9fe; color: #6d28d9; }

        .dba-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 0.74rem;
            font-weight: 700;
        }
        .dba-status-active { background: #dcfce7; color: #15803d; }
        .dba-status-inactive { background: #f1f5f9; color: #475569; }
        .dba-status-over { background: #fee2e2; color: #b91c1c; }

        .dba-progress-track {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
            margin-top: 4px;
        }
        .dba-progress-fill { height: 100%; border-radius: 9999px; }
        .dba-bar-blue { background: #1f62d6; }
        .dba-bar-green { background: #10b981; }
        .dba-bar-orange { background: #f59e0b; }
        .dba-bar-red { background: #ef4444; }

        .dba-card-footer {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #eef2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dba-view-link {
            font-size: 0.78rem;
            font-weight: 700;
            color: #0e2443;
            text-decoration: none;
        }
        .dba-view-link:hover { color: #1f62d6; }
        .dba-card-edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: #f8fafc;
            border: 1px solid #d5e0ec;
            border-radius: 6px;
            color: #475569;
            text-decoration: none;
        }
        .dba-card-edit-btn:hover { background: #e8f1ff; color: #1f62d6; border-color: #93c5fd; }

        /* Table */
        .dba-table-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .dba-table { width: 100%; border-collapse: collapse; text-align: left; }
        .dba-table thead tr { background-color: #0e2443 !important; color: #ffffff !important; }
        .dba-table thead th {
            padding: 13px 14px;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff !important;
            white-space: nowrap;
            vertical-align: middle;
        }
        .dba-table tbody tr:nth-child(odd) { background-color: #ffffff; }
        .dba-table tbody tr:nth-child(even) { background-color: #f8fafd; }
        .dba-table tbody tr:hover { background-color: #f1f6fc; }
        .dba-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.83rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .dba-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            color: #334155;
            text-decoration: none;
        }
        .dba-action-btn:hover { background: #e8f1ff; color: #1f62d6; }
        .dba-table-footer {
            padding: 12px 18px;
            background: #f8fafd;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.8rem;
            color: #475569;
        }
        .dba-pagination {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
        }
        .dba-page-item {
            padding: 6px 11px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            border-left: 1px solid #e2e8f0;
        }
        .dba-page-item:first-child { border-left: none; }
        .dba-page-item.is-current { background: #0e2443; color: #ffffff; font-weight: 700; }
        .dba-page-item.is-disabled { color: #94a3b8; cursor: not-allowed; }

        /* Import Budget Modal */
        .dba-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(14, 36, 67, 0.55);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .dba-modal-backdrop.is-open {
            display: flex !important;
        }
        .dba-modal-box {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 16px;
            max-width: 680px;
            width: 100%;
            box-shadow: 0 24px 50px rgba(14, 36, 67, 0.25);
            overflow: hidden;
        }
        .dba-modal-header {
            background: #0e2443;
            color: #ffffff;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dba-modal-body {
            padding: 24px;
            background: #f8fafd;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        @media (max-width: 600px) { .dba-modal-body { grid-template-columns: 1fr; } }

        .dba-opt-bulk {
            background: #eff6ff;
            border: 2px solid #93c5fd;
            border-radius: 14px;
            padding: 22px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(31, 98, 214, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }
        .dba-opt-bulk:hover {
            transform: translateY(-2px);
            border-color: #1f62d6;
            box-shadow: 0 10px 22px rgba(31, 98, 214, 0.16);
        }
        .dba-opt-bulk-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #1f62d6;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(31, 98, 214, 0.28);
        }

        .dba-opt-ind {
            background: #ecfdf5;
            border: 2px solid #6ee7b7;
            border-radius: 14px;
            padding: 22px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }
        .dba-opt-ind:hover {
            transform: translateY(-2px);
            border-color: #059669;
            box-shadow: 0 10px 22px rgba(5, 150, 105, 0.16);
        }
        .dba-opt-ind-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #059669;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.28);
        }
    </style>

    <div class="dba-shell"
         x-data="{
            viewMode: 'list',
            importModalOpen: false,
            totalCards: {{ $sortedValues->count() }},
            scrollCarousel(dir) {
                const container = this.$refs.budgetCardStrip;
                if (!container) return;
                const step = container.clientWidth * 0.75;
                container.scrollBy({ left: dir * step, behavior: 'smooth' });
            }
         }">
        <div class="dba-container">

            @if(session('success'))
                <div class="dba-alert-success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="dba-alert-error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Heading & Top Controls -->
            <div>
                <h1 class="dba-title">Department Budget Allocations</h1>
                <p class="dba-subtitle">Manage departmental budget allocations, cost centers, and disbursement tracking</p>

                <form method="GET" action="{{ route('department-budgets.index') }}" class="dba-controls-row">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="dba-controls-left">
                        <div class="dba-search-wrap">
                            <svg class="dba-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Search departments or cost center..."
                                   class="dba-search-input">
                        </div>

                        <select name="status" onchange="this.form.submit()" class="dba-select">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Status: All Statuses</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Status: Active</option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Status: Inactive</option>
                            <option value="overutilized" {{ $status === 'overutilized' ? 'selected' : '' }}>Status: Overutilized</option>
                        </select>

                        <select name="sort" onchange="this.form.submit()" class="dba-select">
                            <option value="budget_desc" {{ $sort === 'budget_desc' ? 'selected' : '' }}>Sort by: Annual Budget (High to Low)</option>
                            <option value="budget_asc" {{ $sort === 'budget_asc' ? 'selected' : '' }}>Sort by: Annual Budget (Low to High)</option>
                            <option value="expenditure_desc" {{ $sort === 'expenditure_desc' ? 'selected' : '' }}>Sort by: Expenditure (High to Low)</option>
                            <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Sort by: Department Name (A-Z)</option>
                        </select>

                        @if($search !== '' || $status !== 'all')
                            <a href="{{ route('department-budgets.index') }}" class="dba-btn-reset">Reset</a>
                        @endif
                    </div>

                    <div class="dba-controls-right">
                        <div class="dba-toggle-group">
                            <button type="button" @click="viewMode = 'grid'"
                                    :class="viewMode === 'grid' ? 'is-active' : ''"
                                    class="dba-toggle-btn" title="Grid View">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            </button>
                            <button type="button" @click="viewMode = 'list'"
                                    :class="viewMode === 'list' ? 'is-active' : ''"
                                    class="dba-toggle-btn" title="List View">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            </button>
                        </div>

                        @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                            <button type="button" @click.stop="importModalOpen = true" class="dba-btn-primary">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>Import Budget</span>
                            </button>
                        @endif

                        <a href="{{ route('releases.index') }}" class="dba-btn-doc" title="Budget Releases Report">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </a>
                    </div>
                </form>
            </div>

            <!-- 5 Global Summary Cards -->
            <div class="dba-stats-grid">
                <!-- Card 1 -->
                <div class="dba-stat-card dba-stat-green">
                    <div class="dba-stat-head">
                        <div class="dba-stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="dba-stat-label">TOTAL DEPARTMENTS</div>
                    </div>
                    <div class="dba-stat-body">
                        <div class="dba-stat-value">{{ str_pad((string) $totalActiveDepartments, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="dba-stat-sub">Active Department</div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="dba-stat-card dba-stat-blue">
                    <div class="dba-stat-head">
                        <div class="dba-stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <div class="dba-stat-label">ORIGINAL BUDGET</div>
                    </div>
                    <div class="dba-stat-body">
                        <div class="dba-stat-value">PKR {{ number_format($totalOriginalBudget, 2) }}</div>
                        <div class="dba-stat-sub">Allocated budget</div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="dba-stat-card dba-stat-purple">
                    <div class="dba-stat-head">
                        <div class="dba-stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        </div>
                        <div class="dba-stat-label">TOTAL EXPENDITURE</div>
                    </div>
                    <div class="dba-stat-body">
                        <div class="dba-stat-value">PKR {{ number_format($totalExpenditure, 2) }}</div>
                        <div class="dba-stat-sub">Disbursed (Bills)</div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="dba-stat-card dba-stat-navy">
                    <div class="dba-stat-head">
                        <div class="dba-stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="dba-stat-label">TOTAL RELEASED BUDGET</div>
                    </div>
                    <div class="dba-stat-body">
                        <div class="dba-stat-value">{{ number_format($totalReleasedBudget, 2) }}</div>
                        <div class="dba-stat-sub">Released Funds</div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="dba-stat-card dba-stat-green">
                    <div class="dba-stat-head">
                        <div class="dba-stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="dba-stat-label">TOTAL RELEASED BUDGET BALANCE</div>
                    </div>
                    <div class="dba-stat-body">
                        <div class="dba-stat-value">{{ number_format($totalReleasedBalance, 2) }}</div>
                        <div class="dba-stat-sub">Available funds</div>
                    </div>
                </div>
            </div>

            <!-- Department Budget Summary Cards -->
            @if($sortedValues->isNotEmpty())
                @php
                    $borderThemes = ['dba-border-blue', 'dba-border-purple', 'dba-border-navy', 'dba-border-violet'];
                    $pillThemes = ['dba-cc-blue', 'dba-cc-purple', 'dba-cc-navy', 'dba-cc-violet'];
                @endphp

                <div class="dba-cards-section">
                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(-1)" class="dba-carousel-arrow left">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div x-ref="budgetCardStrip" :class="viewMode === 'grid' ? 'dba-cards-grid' : 'dba-cards-strip'">
                        @foreach($sortedValues as $idx => $item)
                            @php
                                $dept = $item['department'];
                                $bClass = $borderThemes[$idx % count($borderThemes)];
                                $pClass = $pillThemes[$idx % count($pillThemes)];
                                $pct = $item['utilization_pct'];
                                $barColor = $pct >= 80 ? 'dba-bar-red' : ($pct >= 20 ? 'dba-bar-orange' : 'dba-bar-green');
                                $pctColor = $pct >= 80 ? '#dc2626' : ($pct >= 20 ? '#d97706' : '#059669');
                            @endphp
                            <div :class="viewMode === 'grid' ? 'dba-dept-card {{ $bClass }}' : 'dba-dept-card dba-dept-carousel {{ $bClass }}'">
                                <div>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <span class="dba-cc-pill {{ $pClass }}">Cost Center: {{ $dept->code }}</span>
                                        @if($item['is_overutilized'])
                                            <span class="dba-status-pill dba-status-over">Overutilized</span>
                                        @else
                                            <span class="dba-status-pill {{ $dept->status === 'active' ? 'dba-status-active' : 'dba-status-inactive' }}">
                                                <span style="width: 6px; height: 6px; border-radius: 9999px; background: {{ $dept->status === 'active' ? '#16a34a' : '#64748b' }};"></span>
                                                {{ ucfirst($dept->status) }}
                                            </span>
                                        @endif
                                    </div>

                                    @php
                                        $currentReturnUrl = request()->getRequestUri();
                                        $primaryHeadId = $dept->budgetHeads->sortByDesc('updated_at')->sortByDesc('id')->first()?->id;
                                        $showDeptUrl = route('departments.show', ['department' => $dept, 'from' => 'allocations', 'return_to' => $currentReturnUrl]);
                                        $editHeadUrl = $primaryHeadId
                                            ? route('department-budgets.edit', ['department' => $dept, 'head_id' => $primaryHeadId, 'return_to' => $currentReturnUrl])
                                            : route('department-budgets.edit', ['department' => $dept, 'return_to' => $currentReturnUrl]);
                                    @endphp
                                    <h3 style="margin: 10px 0 0; font-size: 1rem; font-weight: 800; color: #0e2443; line-height: 1.3;">
                                        <a href="{{ $showDeptUrl }}" style="color: inherit; text-decoration: none;">{{ $dept->name }}</a>
                                    </h3>

                                    <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 4px; font-size: 0.78rem; color: #475569;">
                                        <div>Contact Person: <strong style="color: #0e2443;">{{ $dept->head_of_department ?: 'Unassigned' }}</strong></div>
                                        <div>Contact No: <strong style="color: #0e2443;">{{ $dept->contact_no ?: 'N/A' }}</strong></div>
                                        <div>Office Location: <strong style="color: #0e2443;">{{ $dept->city ?: 'N/A' }}</strong></div>
                                    </div>

                                    <div style="margin-top: 12px; padding-top: 10px; border-top: 1px solid #eef2f7; display: flex; flex-direction: column; gap: 8px;">
                                        <div>
                                            <div style="display: flex; justify-content: space-between; font-size: 0.77rem;">
                                                <span style="color: #475569;">Original Budget:</span>
                                                <strong style="color: #0e2443;">PKR {{ number_format($item['original_budget'], 2) }}</strong>
                                            </div>
                                            <div class="dba-progress-track">
                                                <div class="dba-progress-fill dba-bar-blue" style="width: {{ $item['original_budget'] > 0 ? 100 : 0 }}%;"></div>
                                            </div>
                                        </div>

                                        <div>
                                            <div style="display: flex; justify-content: space-between; font-size: 0.77rem;">
                                                <span style="color: #475569;">Total Expenditure (Bills):</span>
                                                <strong style="color: {{ $pctColor }};">PKR {{ number_format($item['expenditure'], 2) }} ({{ $pct }}%)</strong>
                                            </div>
                                            <div class="dba-progress-track">
                                                <div class="dba-progress-fill {{ $barColor }}" style="width: {{ min(100, $pct) }}%;"></div>
                                            </div>
                                        </div>

                                        <div style="display: flex; justify-content: space-between; font-size: 0.76rem; color: #475569;">
                                            <span>Remaining: <strong style="color: #0e2443;">PKR {{ number_format($item['released_balance'], 2) }}</strong></span>
                                            <span style="font-weight: 600;">{{ $item['invoices_count'] }} {{ Str::plural('Invoice', $item['invoices_count']) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="dba-card-footer">
                                    <a href="{{ $showDeptUrl }}" class="dba-view-link">
                                        View Details &amp; Bills &rarr;
                                    </a>
                                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                        <a href="{{ $editHeadUrl }}" class="dba-card-edit-btn" title="Edit Individual Budget">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(1)" class="dba-carousel-arrow right">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            @endif

            <!-- Budget Allocations Table -->
            <div x-show="viewMode === 'list'" class="dba-table-card">
                <div style="overflow-x: auto;">
                    <table class="dba-table">
                        <thead>
                            <tr>
                                <th>S.NO.</th>
                                <th>COST CENTER</th>
                                <th>DEPARTMENT NAME</th>
                                <th style="text-align: center; line-height: 1.35;">ORIGINAL BUDGET<br>(PKR)</th>
                                <th style="text-align: center; line-height: 1.35;">TOTAL EXPENDITURE<br>(PKR)</th>
                                <th style="text-align: center; line-height: 1.35;">TOTAL RELEASE BUDGET<br>BALANCE (PKR)</th>
                                <th>UTILIZATION</th>
                                <th style="text-align: center;">INVOICES</th>
                                <th style="text-align: center;">STATUS</th>
                                <th style="text-align: center;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paginatedDepartments as $idx => $item)
                                @php
                                    $dept = $item['department'];
                                    $sno = ($paginatedDepartments->currentPage() - 1) * $paginatedDepartments->perPage() + $idx + 1;
                                    $pct = $item['utilization_pct'];
                                    $barColor = $pct >= 80 ? 'dba-bar-red' : ($pct >= 20 ? 'dba-bar-orange' : 'dba-bar-green');
                                    $currentReturnUrl = request()->getRequestUri();
                                    $primaryHeadId = $dept->budgetHeads->sortByDesc('updated_at')->sortByDesc('id')->first()?->id;
                                    $showDeptUrl = route('departments.show', ['department' => $dept, 'from' => 'allocations', 'return_to' => $currentReturnUrl]);
                                    $editHeadUrl = $primaryHeadId
                                        ? route('department-budgets.edit', ['department' => $dept, 'head_id' => $primaryHeadId, 'return_to' => $currentReturnUrl])
                                        : route('department-budgets.edit', ['department' => $dept, 'return_to' => $currentReturnUrl]);
                                @endphp
                                <tr>
                                    <td style="font-weight: 600; color: #64748b;">{{ str_pad((string) $sno, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td style="font-weight: 700; color: #0e2443;">{{ $dept->code }}</td>
                                    <td style="font-weight: 600; color: #0e2443;">
                                        <a href="{{ $showDeptUrl }}" style="color: inherit; text-decoration: none;">
                                            {{ $dept->name }}
                                        </a>
                                    </td>
                                    <td style="text-align: right; font-weight: 600;">{{ number_format($item['original_budget'], 2) }}</td>
                                    <td style="text-align: right; font-weight: 600;">{{ number_format($item['expenditure'], 2) }}</td>
                                    <td style="text-align: right; font-weight: 700; color: #0e2443;">{{ number_format($item['released_balance'], 2) }}</td>
                                    <td style="min-width: 150px;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div class="dba-progress-track" style="margin-top: 0; flex: 1;">
                                                <div class="dba-progress-fill {{ $barColor }}" style="width: {{ min(100, $pct) }}%;"></div>
                                            </div>
                                            <span style="font-size: 0.76rem; font-weight: 700; color: #475569; width: 48px; text-align: right;">({{ $pct }}%)</span>
                                        </div>
                                    </td>
                                    <td style="text-align: center; font-weight: 600; white-space: nowrap;">{{ $item['invoices_count'] }} {{ Str::plural('Invoice', $item['invoices_count']) }}</td>
                                    <td style="text-align: center;">
                                        @if($item['is_overutilized'])
                                            <span class="dba-status-pill dba-status-over">Overutilized</span>
                                        @else
                                            <span class="dba-status-pill {{ $dept->status === 'active' ? 'dba-status-active' : 'dba-status-inactive' }}">{{ ucfirst($dept->status) }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: inline-flex; align-items: center; gap: 4px;">
                                            <a href="{{ $showDeptUrl }}" class="dba-action-btn" title="View Details">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                                <a href="{{ $editHeadUrl }}" class="dba-action-btn" title="Edit Individual Budget">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" style="padding: 36px 16px; text-align: center; color: #64748b;">
                                        No department budget allocations found matching your criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="dba-table-footer">
                    <div>
                        @if($paginatedDepartments->total() > 0)
                            Showing {{ $paginatedDepartments->firstItem() }}-{{ $paginatedDepartments->lastItem() }} of {{ $paginatedDepartments->total() }} departments
                        @else
                            Showing 0 departments
                        @endif
                    </div>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 16px;">
                        <form method="GET" action="{{ route('department-budgets.index') }}" style="display: flex; align-items: center; gap: 8px;">
                            <input type="hidden" name="search" value="{{ $search }}">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <span>Show</span>
                            <select name="per_page" onchange="this.form.submit()" class="dba-select" style="height: 32px; padding: 0 28px 0 10px !important; font-size: 0.78rem;">
                                @foreach([10, 25, 50, 100] as $size)
                                    <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
                                @endforeach
                            </select>
                            <span>per page</span>
                        </form>

                        @if($paginatedDepartments->hasPages())
                            <div class="dba-pagination">
                                @if($paginatedDepartments->onFirstPage())
                                    <span class="dba-page-item is-disabled">&lsaquo; Prev</span>
                                @else
                                    <a href="{{ $paginatedDepartments->previousPageUrl() }}" class="dba-page-item">&lsaquo; Prev</a>
                                @endif

                                @foreach($paginatedDepartments->getUrlRange(max(1, $paginatedDepartments->currentPage() - 2), min($paginatedDepartments->lastPage(), $paginatedDepartments->currentPage() + 2)) as $page => $url)
                                    @if($page == $paginatedDepartments->currentPage())
                                        <span class="dba-page-item is-current">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="dba-page-item">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($paginatedDepartments->hasMorePages())
                                    <a href="{{ $paginatedDepartments->nextPageUrl() }}" class="dba-page-item">Next &rsaquo;</a>
                                @else
                                    <span class="dba-page-item is-disabled">Next &rsaquo;</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Import Budget Popup Modal -->
        <div :class="importModalOpen ? 'dba-modal-backdrop is-open' : 'dba-modal-backdrop'"
             @click.self="importModalOpen = false"
             @keydown.escape.window="importModalOpen = false">
            <div class="dba-modal-box">
                <div class="dba-modal-header">
                    <div>
                        <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #ffffff;">Import Budget Allocation</h3>
                        <p style="margin: 3px 0 0; font-size: 0.78rem; color: #cbd5e1;">Choose how you want to import department budget heads</p>
                    </div>
                    <button type="button" @click="importModalOpen = false"
                            style="background: rgba(255,255,255,0.12); border: none; border-radius: 8px; padding: 6px; color: #ffffff; cursor: pointer;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="dba-modal-body">
                    <!-- Option 1: Bulk Import -->
                    <a href="{{ route('department-budgets.bulk-import', ['return_to' => request()->getRequestUri()]) }}" class="dba-opt-bulk">
                        <div>
                            <div class="dba-opt-bulk-icon">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </div>
                            <h4 style="margin: 14px 0 0; font-size: 1rem; font-weight: 800; color: #0e2443;">Bulk Import</h4>
                            <p style="margin: 6px 0 0; font-size: 0.8rem; color: #334155; line-height: 1.45;">
                                Import multiple budget heads using Excel copy-paste data.
                            </p>
                        </div>
                        <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #bfdbfe; font-size: 0.78rem; font-weight: 800; color: #1f62d6;">
                            Open Excel Paste Tool &rarr;
                        </div>
                    </a>

                    <!-- Option 2: Individual Import -->
                    <a href="{{ route('department-budgets.individual-import', ['return_to' => request()->getRequestUri()]) }}" class="dba-opt-ind">
                        <div>
                            <div class="dba-opt-ind-icon">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <h4 style="margin: 14px 0 0; font-size: 1rem; font-weight: 800; color: #0e2443;">Individual Import</h4>
                            <p style="margin: 6px 0 0; font-size: 0.8rem; color: #334155; line-height: 1.45;">
                                Add an individual budget allocation head manually.
                            </p>
                        </div>
                        <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #a7f3d0; font-size: 0.78rem; font-weight: 800; color: #059669;">
                            Open Manual Allocation Form &rarr;
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
