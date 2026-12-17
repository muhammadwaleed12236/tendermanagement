<x-app-layout>
    <style>
        .dcc-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 40px;
            color: #0e2443;
        }
        .dcc-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .dcc-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08);
        }
        .dcc-alert-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(244, 63, 94, 0.08);
        }
        .dcc-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 16px;
        }
        .dcc-header-left {
            flex: 1 1 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
        .dcc-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .dcc-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0 0;
        }
        .dcc-controls-bar {
            margin-top: 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .dcc-search-wrap {
            position: relative;
            width: 300px;
            max-width: 100%;
        }
        .dcc-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #7b8ba1;
            pointer-events: none;
        }
        .dcc-search-input {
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
        .dcc-search-input:focus {
            border-color: #1f62d6 !important;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .dcc-select {
            height: 38px;
            padding: 0 34px 0 12px !important;
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.85rem;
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
        .dcc-btn-reset {
            height: 38px;
            padding: 0 12px;
            display: inline-flex;
            align-items: center;
            background-color: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .dcc-btn-reset:hover {
            background-color: #f8fafc;
            color: #0e2443;
        }
        .dcc-toggle-group {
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
        .dcc-toggle-btn {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dcc-toggle-btn.is-active {
            background-color: #1f62d6;
            color: #ffffff;
            box-shadow: 0 1px 3px rgba(31, 98, 214, 0.3);
        }
        .dcc-toggle-btn:not(.is-active) {
            background-color: transparent;
            color: #64748b;
        }
        .dcc-toggle-btn:not(.is-active):hover {
            background-color: #f1f5f9;
            color: #0e2443;
        }
        .dcc-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            background-color: #1f62d6 !important;
            color: #ffffff !important;
            border: 1px solid #1a54bd;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.28);
            cursor: pointer;
            transition: background-color 0.15s ease;
            white-space: nowrap;
        }
        .dcc-btn-primary:hover {
            background-color: #1851b5 !important;
        }
        .dcc-btn-doc {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            color: #475569;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            text-decoration: none;
        }
        .dcc-btn-doc:hover {
            background-color: #f8fafc;
            color: #1f62d6;
        }
        .dcc-summary-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 18px 20px;
            flex: 0 0 calc(25% - 12px);
            width: calc(25% - 12px);
            min-height: 158px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.07);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 1180px) {
            .dcc-header-left {
                flex: 1 1 100%;
            }
            .dcc-summary-card {
                flex: 0 0 calc(50% - 8px);
                width: calc(50% - 8px);
                min-width: 260px;
            }
        }
        @media (max-width: 640px) {
            .dcc-summary-card {
                flex: 1 1 100%;
                width: 100%;
            }
        }
        .dcc-summary-label {
            font-size: 0.88rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0e2443;
            text-align: center;
            margin-bottom: 12px;
        }
        .dcc-summary-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .dcc-summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background-color: #1f62d6;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(31, 98, 214, 0.25);
            flex-shrink: 0;
        }
        .dcc-summary-count {
            font-size: 2.15rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1;
            text-align: center;
        }
        .dcc-summary-sub {
            font-size: 0.94rem;
            color: #334155;
            font-weight: 600;
            margin-top: 5px;
            text-align: center;
        }
        .dcc-ring-wrap {
            position: relative;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .dcc-ring-text {
            position: absolute;
            font-size: 0.84rem;
            font-weight: 800;
            color: #0e2443;
        }
        .dcc-cards-section {
            position: relative;
        }
        .dcc-carousel-arrow {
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
        .dcc-carousel-arrow:hover {
            color: #0e2443;
            background: #f8fafc;
        }
        .dcc-carousel-arrow.left { left: -12px; }
        .dcc-carousel-arrow.right { right: -12px; }
        .dcc-cards-strip {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 2px 0 4px;
        }
        .dcc-cards-strip::-webkit-scrollbar { display: none; }
        .dcc-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 1180px) {
            .dcc-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .dcc-cards-grid { grid-template-columns: 1fr; }
        }
        .dcc-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .dcc-card:hover {
            box-shadow: 0 6px 16px rgba(14, 36, 67, 0.09);
        }
        .dcc-card-carousel-item {
            flex: 0 0 calc(25% - 12px);
            min-width: 265px;
        }
        .dcc-border-blue { border-bottom: 3.5px solid #1f62d6; }
        .dcc-border-purple { border-bottom: 3.5px solid #9b51e0; }
        .dcc-border-navy { border-bottom: 3.5px solid #0e2443; }
        .dcc-border-violet { border-bottom: 3.5px solid #7c3aed; }
        .dcc-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .dcc-cc-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .dcc-cc-blue { background-color: #e8f1ff; color: #1f62d6; }
        .dcc-cc-purple { background-color: #f3e8ff; color: #7e22ce; }
        .dcc-cc-navy { background-color: #ebf0f6; color: #0e2443; }
        .dcc-cc-violet { background-color: #ede9fe; color: #6d28d9; }
        .dcc-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .dcc-status-active { background-color: #dcfce7; color: #15803d; }
        .dcc-status-inactive { background-color: #fee2e2; color: #b91c1c; }
        .dcc-status-dot { width: 6px; height: 6px; border-radius: 9999px; }
        .dcc-dot-active { background-color: #16a34a; }
        .dcc-dot-inactive { background-color: #dc2626; }
        .dcc-card-title {
            margin: 12px 0 0 0;
            font-size: 1rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.3;
        }
        .dcc-card-title a { color: inherit; text-decoration: none; }
        .dcc-card-title a:hover { color: #1f62d6; }
        .dcc-card-meta {
            margin-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 0.8rem;
            color: #475569;
        }
        .dcc-card-meta strong { color: #0e2443; font-weight: 700; }
        .dcc-card-grid-actions {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid #eef2f7;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .dcc-table-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .dcc-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .dcc-table thead tr {
            background-color: #0e2443 !important;
            color: #ffffff !important;
        }
        .dcc-table thead th {
            padding: 13px 16px;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff !important;
            white-space: nowrap;
        }
        .dcc-table tbody tr:nth-child(odd) { background-color: #ffffff; }
        .dcc-table tbody tr:nth-child(even) { background-color: #f8fafd; }
        .dcc-table tbody tr:hover { background-color: #f1f6fc; }
        .dcc-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.84rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .dcc-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: 1px solid transparent;
            background: transparent;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dcc-action-edit:hover {
            background-color: #e8f1ff;
            border-color: #bfdbfe;
            color: #1f62d6;
        }
        .dcc-action-delete:hover {
            background-color: #fee2e2;
            border-color: #fecaca;
            color: #dc2626;
        }
        .dcc-table-footer {
            padding: 12px 18px;
            background-color: #f8fafd;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.8rem;
            color: #475569;
        }
        .dcc-pagination {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
        }
        .dcc-page-item {
            padding: 6px 11px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            border-left: 1px solid #e2e8f0;
        }
        .dcc-page-item:first-child { border-left: none; }
        .dcc-page-item:hover:not(.is-disabled):not(.is-current) { background: #f1f5f9; }
        .dcc-page-item.is-current { background: #0e2443; color: #ffffff; font-weight: 700; }
        .dcc-page-item.is-disabled { color: #94a3b8; cursor: not-allowed; }
        .dcc-btn-secondary-sm {
            padding: 5px 12px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.76rem;
            font-weight: 700;
            color: #1e293b;
            text-decoration: none;
            cursor: pointer;
        }
        .dcc-btn-secondary-sm:hover { background: #e8f1ff; border-color: #93c5fd; color: #1f62d6; }
        .dcc-btn-danger-sm {
            padding: 5px 12px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 6px;
            font-size: 0.76rem;
            font-weight: 700;
            color: #be123c;
            cursor: pointer;
        }
        .dcc-btn-danger-sm:hover { background: #ffe4e6; }
        [x-cloak] { display: none !important; }
        .dcc-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
    </style>

    <div class="dcc-shell"
         x-data="{
            viewMode: 'list',
            totalCards: {{ $cardDepartments->count() }},
            deleteModalOpen: false,
            deleteAction: '',
            deleteDeptName: '',
            confirmDelete(action, name) {
                this.deleteAction = action;
                this.deleteDeptName = name;
                if (typeof window.openConfirmDeleteModal === 'function') {
                    const self = this;
                    window.openConfirmDeleteModal('Are you sure you want to delete this record?', function () {
                        const f = self.$refs.deptDeleteForm;
                        if (f) f.submit();
                    });
                    return;
                }
                this.deleteModalOpen = true;
            },
            scrollCarousel(dir) {
                const container = this.$refs.cardStrip;
                if (!container) return;
                const step = container.clientWidth * 0.75;
                container.scrollBy({ left: dir * step, behavior: 'smooth' });
            }
         }">
        <div class="dcc-container">

            <!-- Alerts -->
            @if(session('success'))
                <div class="dcc-alert-success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Top Header & TOTAL DEPARTMENTS Summary Card -->
            <div class="dcc-header-row">
                <div class="dcc-header-left">
                    <h1 class="dcc-title">Departments &amp; Cost Centres Details</h1>
                    <p class="dcc-subtitle">Manage departmental budget allocations, cost centers, and disbursement tracking</p>

                    <form method="GET" action="{{ route('departments.index') }}" class="dcc-controls-bar">
                        <input type="hidden" name="per_page" value="{{ $perPage }}">

                        <div class="dcc-search-wrap">
                            <svg class="dcc-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Search departments or cost center..."
                                   class="dcc-search-input">
                        </div>

                        <select name="status" onchange="this.form.submit()" class="dcc-select">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Status: All Statuses</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Status: Active</option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Status: Inactive</option>
                        </select>

                        @if($search !== '' || $status !== 'all')
                            <a href="{{ route('departments.index') }}" class="dcc-btn-reset">Reset</a>
                        @endif

                        <div class="dcc-toggle-group">
                            <button type="button" @click="viewMode = 'grid'"
                                    :class="viewMode === 'grid' ? 'is-active' : ''"
                                    class="dcc-toggle-btn" title="Grid View">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            </button>
                            <button type="button" @click="viewMode = 'list'"
                                    :class="viewMode === 'list' ? 'is-active' : ''"
                                    class="dcc-toggle-btn" title="List View">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            </button>
                        </div>

                        @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                            <a href="{{ route('departments.create') }}" class="dcc-btn-primary">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>Add Department</span>
                            </a>
                        @endif

                        <a href="{{ route('department-budgets.index') }}" class="dcc-btn-doc" title="Department Budget Allocations">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </a>
                    </form>
                </div>

                <!-- TOTAL DEPARTMENTS Summary Card -->
                <div class="dcc-summary-card">
                    <div class="dcc-summary-body">
                        <div class="dcc-summary-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <div class="dcc-summary-label">TOTAL DEPARTMENTS</div>
                            <div class="dcc-summary-count">{{ str_pad((string) $totalDepartments, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="dcc-summary-sub">Active Departments</div>
                        </div>
                        <div class="dcc-ring-wrap">
                            @php
                                $circumference = 2 * pi() * 23;
                                $dashOffset = $circumference * (1 - ($activeTrackingPct / 100));
                            @endphp
                            <svg width="60" height="60" style="transform: rotate(-90deg);" viewBox="0 0 54 54">
                                <circle cx="27" cy="27" r="23" fill="none" stroke="#e2e8f0" stroke-width="4.5"></circle>
                                <circle cx="27" cy="27" r="23" fill="none" stroke="#1f62d6" stroke-width="4.5"
                                        stroke-dasharray="{{ round($circumference, 2) }}"
                                        stroke-dashoffset="{{ round($dashOffset, 2) }}"
                                        stroke-linecap="round"></circle>
                            </svg>
                            <span class="dcc-ring-text">{{ $activeTrackingPct }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Summary Cards -->
            @if($cardDepartments->isNotEmpty())
                @php
                    $borderThemes = ['dcc-border-blue', 'dcc-border-purple', 'dcc-border-navy', 'dcc-border-violet'];
                    $pillThemes = ['dcc-cc-blue', 'dcc-cc-purple', 'dcc-cc-navy', 'dcc-cc-violet'];
                @endphp

                <div class="dcc-cards-section">
                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(-1)" class="dcc-carousel-arrow left">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div x-ref="cardStrip" :class="viewMode === 'grid' ? 'dcc-cards-grid' : 'dcc-cards-strip'">
                        @foreach($cardDepartments as $idx => $dept)
                            @php
                                $bClass = $borderThemes[$idx % count($borderThemes)];
                                $pClass = $pillThemes[$idx % count($pillThemes)];
                            @endphp
                            <div :class="viewMode === 'grid' ? 'dcc-card {{ $bClass }}' : 'dcc-card dcc-card-carousel-item {{ $bClass }}'">
                                <div>
                                    <div class="dcc-card-top">
                                        <span class="dcc-cc-pill {{ $pClass }}">Cost Center: {{ $dept->code }}</span>
                                        <span class="dcc-status-pill {{ $dept->status === 'active' ? 'dcc-status-active' : 'dcc-status-inactive' }}">
                                            <span class="dcc-status-dot {{ $dept->status === 'active' ? 'dcc-dot-active' : 'dcc-dot-inactive' }}"></span>
                                            {{ ucfirst($dept->status) }}
                                        </span>
                                    </div>

                                    <h3 class="dcc-card-title">
                                        <a href="{{ route('departments.show', $dept) }}">{{ $dept->name }}</a>
                                    </h3>

                                    <div class="dcc-card-meta">
                                        <div>Contact Person: <strong>{{ $dept->head_of_department ?: 'Unassigned' }}</strong></div>
                                        <div>Contact No: <strong>{{ $dept->contact_no ?: 'N/A' }}</strong></div>
                                        <div>Office Location: <strong>{{ $dept->city ?: 'N/A' }}</strong></div>
                                    </div>
                                </div>

                                <div x-show="viewMode === 'grid'" class="dcc-card-grid-actions">
                                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                        <a href="{{ route('departments.edit', $dept) }}" class="dcc-btn-secondary-sm">Edit</a>
                                        <button type="button"
                                                data-action="{{ route('departments.destroy', $dept) }}"
                                                data-name="{{ $dept->name }}"
                                                @click="confirmDelete($el.dataset.action, $el.dataset.name)"
                                                class="dcc-btn-danger-sm">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(1)" class="dcc-carousel-arrow right">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            @endif

            <!-- Department Details Table -->
            <div x-show="viewMode === 'list'" class="dcc-table-card">
                <div style="overflow-x: auto;">
                    <table class="dcc-table">
                        <thead>
                            <tr>
                                <th>S.NO.</th>
                                <th>COST CENTER</th>
                                <th>DEPARTMENT NAME</th>
                                <th>OFFICE LOCATION</th>
                                <th>CONTACT PERSON</th>
                                <th>CONTACT NO</th>
                                <th style="text-align: center;">STATUS</th>
                                <th style="text-align: center;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $index => $dept)
                                @php
                                    $sno = ($departments->currentPage() - 1) * $departments->perPage() + $index + 1;
                                @endphp
                                <tr>
                                    <td style="font-weight: 600; color: #64748b;">{{ str_pad((string) $sno, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td style="font-weight: 700; color: #0e2443;">{{ $dept->code }}</td>
                                    <td style="font-weight: 600; color: #0e2443;">
                                        <a href="{{ route('departments.show', $dept) }}" style="color: inherit; text-decoration: none;">
                                            {{ $dept->name }}
                                        </a>
                                    </td>
                                    <td>{{ $dept->city ?: '—' }}</td>
                                    <td>{{ $dept->head_of_department ?: 'Unassigned' }}</td>
                                    <td>{{ $dept->contact_no ?: '—' }}</td>
                                    <td style="text-align: center;">
                                        <span class="dcc-status-pill {{ $dept->status === 'active' ? 'dcc-status-active' : 'dcc-status-inactive' }}">
                                            {{ ucfirst($dept->status) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: inline-flex; align-items: center; gap: 4px;">
                                            @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                                <a href="{{ route('departments.edit', $dept) }}" class="dcc-action-btn dcc-action-edit" title="Edit Department">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </a>
                                                <button type="button"
                                                        data-action="{{ route('departments.destroy', $dept) }}"
                                                        data-name="{{ $dept->name }}"
                                                        @click="confirmDelete($el.dataset.action, $el.dataset.name)"
                                                        class="dcc-action-btn dcc-action-delete"
                                                        title="Delete Department">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            @else
                                                <a href="{{ route('departments.show', $dept) }}" class="dcc-action-btn dcc-action-edit" title="View Department">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="padding: 36px 16px; text-align: center; color: #64748b;">
                                        No departments found matching your criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="dcc-table-footer">
                    <div>
                        @if($departments->total() > 0)
                            Showing {{ $departments->firstItem() }}-{{ $departments->lastItem() }} of {{ $departments->total() }} departments
                        @else
                            Showing 0 departments
                        @endif
                    </div>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 16px;">
                        <form method="GET" action="{{ route('departments.index') }}" style="display: flex; align-items: center; gap: 8px;">
                            <input type="hidden" name="search" value="{{ $search }}">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <span>Show</span>
                            <select name="per_page" onchange="this.form.submit()" class="dcc-select" style="height: 32px; padding: 0 28px 0 10px !important; font-size: 0.78rem;">
                                @foreach([10, 25, 50, 100] as $size)
                                    <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
                                @endforeach
                            </select>
                            <span>per page</span>
                        </form>

                        @if($departments->hasPages())
                            <div class="dcc-pagination">
                                @if($departments->onFirstPage())
                                    <span class="dcc-page-item is-disabled">&lsaquo; Prev</span>
                                @else
                                    <a href="{{ $departments->previousPageUrl() }}" class="dcc-page-item">&lsaquo; Prev</a>
                                @endif

                                @foreach($departments->getUrlRange(max(1, $departments->currentPage() - 2), min($departments->lastPage(), $departments->currentPage() + 2)) as $page => $url)
                                    @if($page == $departments->currentPage())
                                        <span class="dcc-page-item is-current">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="dcc-page-item">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($departments->hasMorePages())
                                    <a href="{{ $departments->nextPageUrl() }}" class="dcc-page-item">Next &rsaquo;</a>
                                @else
                                    <span class="dcc-page-item is-disabled">Next &rsaquo;</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="deleteModalOpen"
             x-cloak
             @keydown.escape.window="deleteModalOpen = false"
             class="dcc-modal-backdrop">
            <div @click.outside="deleteModalOpen = false"
                 style="background: #ffffff; border: 1px solid #d5e0ec; border-radius: 16px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 20px 40px rgba(14, 36, 67, 0.22);">
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 1rem; font-weight: 800; color: #0e2443;">Confirm Department Deletion</h3>
                        <p style="margin: 6px 0 0; font-size: 0.85rem; color: #475569; line-height: 1.45;">
                            Are you sure you want to delete <strong x-text="deleteDeptName"></strong>? Departments with associated budget allocations, releases, bills, or tenders cannot be deleted.
                        </p>
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" @click="deleteModalOpen = false"
                            style="padding: 8px 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; font-weight: 700; color: #334155; cursor: pointer;">
                        Cancel
                    </button>
                    <form x-ref="deptDeleteForm" :action="deleteAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="padding: 8px 16px; background: #dc2626; border: 1px solid #b91c1c; border-radius: 8px; font-size: 0.85rem; font-weight: 700; color: #ffffff; cursor: pointer;">
                            Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
