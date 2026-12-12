<x-app-layout>
    <style>
        /* =========================================================
           TO-DO LIST — PIXEL-PERFECT ENTERPRISE UI
           ========================================================= */
        .td-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #e9f2fc 50%, #f2f7fd 100%);
            min-height: calc(100vh - 64px);
            padding: 20px 22px 36px 22px;
            color: #0b2863;
        }
        .td-shell {
            max-width: 1380px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #c8ddf4;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(11, 40, 99, 0.10);
            overflow: hidden;
        }

        /* Top Royal-Blue Banner with Curved Wave */
        .td-banner {
            position: relative;
            background: linear-gradient(90deg, #062f78 0%, #0a43a3 55%, #115bd1 100%);
            padding: 15px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
            overflow: hidden;
        }
        .td-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 320px;
            pointer-events: none;
        }
        .td-banner-left {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 13px;
        }
        .td-banner-title {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            margin: 0;
            letter-spacing: -0.01em;
            line-height: 1.15;
        }

        .td-body {
            padding: 18px 20px 20px 20px;
        }

        /* Flash Alert */
        .td-alert-success {
            background: #ecfdf5;
            border: 1px solid #86efac;
            color: #065f46;
            border-radius: 10px;
            padding: 11px 16px;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 16px;
        }

        /* 4 Summary KPI Cards */
        .td-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        @media (max-width: 1024px) {
            .td-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .td-kpi-grid { grid-template-columns: 1fr; }
        }
        .td-kpi-card {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            padding: 15px 18px;
            border-radius: 12px;
            border: 1.5px solid transparent;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(11, 40, 99, 0.06);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .td-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(11, 40, 99, 0.10);
        }
        .td-kpi-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .td-kpi-label {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
        }
        .td-kpi-val {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.1;
            margin-top: 2px;
            font-variant-numeric: tabular-nums;
        }

        .td-kpi-blue {
            background: linear-gradient(135deg, #eef6ff 0%, #dcebff 100%);
            border-color: #9dc2f6;
            color: #0b2863;
        }
        .td-kpi-blue .td-kpi-icon-box { background: #c5defc; color: #1665dc; }

        .td-kpi-green {
            background: linear-gradient(135deg, #ecfdf5 0%, #d4f8e5 100%);
            border-color: #7ee2b0;
            color: #0b2863;
        }
        .td-kpi-green .td-kpi-icon-box { background: #10c45c; color: #ffffff; }

        .td-kpi-amber {
            background: linear-gradient(135deg, #fffbeb 0%, #fef0c3 100%);
            border-color: #f6cf65;
            color: #6b3800;
        }
        .td-kpi-amber .td-kpi-icon-box { background: #f59e0b; color: #ffffff; }

        .td-kpi-red {
            background: linear-gradient(135deg, #fff1f2 0%, #ffe0e3 100%);
            border-color: #f7a3aa;
            color: #7f1d1d;
        }
        .td-kpi-red .td-kpi-icon-box { background: #ef4444; color: #ffffff; }

        .td-kpi-active {
            box-shadow: 0 0 0 3px rgba(22, 101, 220, 0.22), 0 6px 14px rgba(11, 40, 99, 0.10);
        }

        /* 5-Control Toolbar */
        .td-toolbar {
            display: grid;
            grid-template-columns: auto 1fr 1fr 1fr 1.35fr;
            gap: 12px;
            align-items: center;
            margin-bottom: 16px;
        }
        @media (max-width: 1100px) {
            .td-toolbar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            .td-toolbar { grid-template-columns: 1fr; }
        }
        .td-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1b6be0 0%, #0b47ab 100%);
            border: 1px solid #093e99;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(11, 71, 171, 0.28);
            white-space: nowrap;
        }
        .td-btn-add:hover { filter: brightness(1.06); }

        .td-ctrl-box {
            display: flex;
            align-items: center;
            height: 42px;
            padding: 0 12px;
            background: #ffffff;
            border: 1px solid #bdd3f0;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.04);
        }
        .td-ctrl-box svg {
            color: #0b2863;
            flex-shrink: 0;
            margin-right: 8px;
        }
        .td-ctrl-input {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            font-size: 13.5px;
            font-weight: 700;
            color: #0b2863;
            padding: 0;
        }
        .td-ctrl-input::placeholder { color: #5b79b0; font-weight: 600; }

        /* Data Table */
        .td-table-wrap {
            border: 1px solid #c5daf5;
            border-radius: 12px;
            overflow-x: auto;
            background: #ffffff;
        }
        .td-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 860px;
        }
        .td-table thead th {
            background: linear-gradient(180deg, #165fd2 0%, #0a43a3 100%);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            padding: 12px 14px;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
            white-space: nowrap;
        }
        .td-table thead th:last-child { border-right: none; }
        .td-table thead th.left { text-align: left; }

        .td-table tbody tr {
            border-bottom: 1px solid #e1ecfa;
            background: #ffffff;
            transition: background 0.15s ease;
        }
        .td-table tbody tr:hover { background: #f5f9ff; }
        .td-table tbody tr.is-done { background: #f8fafd; }
        .td-table tbody td {
            padding: 12px 14px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0b2863;
            text-align: center;
            vertical-align: middle;
        }
        .td-table tbody td.left { text-align: left; }

        .td-task-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .td-check-btn {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            border: 1.5px solid #9ab9e6;
            background: #ffffff;
            color: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .td-check-btn:hover { border-color: #1665dc; }
        .td-check-btn.is-done {
            background: #10b981;
            border-color: #10b981;
            color: #ffffff;
        }
        .td-task-name {
            color: #0b2863;
            font-weight: 700;
            line-height: 1.3;
        }
        .td-task-name.is-done {
            text-decoration: line-through;
            color: #94a3b8;
        }
        .td-linked-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 4px;
        }
        .td-link-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
        }

        /* Priority & Status Badges */
        .td-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 800;
            min-width: 104px;
            white-space: nowrap;
        }
        .td-pri-high { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; }
        .td-pri-med { background: #dbeafe; border: 1px solid #93c5fd; color: #1d4ed8; }
        .td-pri-low { background: #dcfce7; border: 1px solid #86efac; color: #15803d; }

        .td-st-progress { background: #fef3c7; border: 1px solid #fcd34d; color: #92400e; min-width: 124px; }
        .td-st-pending { background: #e2e8f0; border: 1px solid #cbd5e1; color: #1e293b; min-width: 124px; }
        .td-st-completed { background: #dcfce7; border: 1px solid #86efac; color: #15803d; min-width: 124px; }
        .td-st-overdue { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; min-width: 124px; }

        /* Solid Action Buttons */
        .td-act-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .td-act-edit {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(180deg, #1b74ef 0%, #0d50c7 100%);
            color: #ffffff;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(13, 80, 199, 0.25);
        }
        .td-act-del {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(180deg, #f43f5e 0%, #dc2626 100%);
            color: #ffffff;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
        }

        /* Footer / Pagination */
        .td-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 14px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0b2863;
        }

        /* =========================================================
           PART B: ADD / EDIT TASK MODAL (PIXEL-PERFECT MATCH)
           ========================================================= */
        .td-modal-shell {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .td-modal-subhead {
            background: linear-gradient(90deg, #e7f1fe 0%, #f4f9ff 100%);
            border-bottom: 1px solid #d5e4f8;
            padding: 11px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .td-modal-subhead-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .td-plus-square {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(180deg, #1b6be0 0%, #0b47ab 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .td-modal-subhead-title {
            font-size: 17px;
            font-weight: 800;
            color: #0b2863;
            margin: 0;
        }
        .td-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 14px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #bdd3f0;
            color: #0b2863;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .td-modal-body {
            padding: 18px 22px;
        }
        .td-form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 22px;
        }
        @media (max-width: 720px) {
            .td-form-grid-2 { grid-template-columns: 1fr; }
        }
        .td-field-row {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }
        .td-field-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #edf4fe;
            border: 1px solid #c5daf5;
            color: #0b3a8c;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 4px;
        }
        .td-field-col {
            flex: 1;
            min-width: 0;
        }
        .td-field-label {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: #0b2863;
            margin-bottom: 5px;
        }
        .td-req { color: #e11d48; margin-left: 2px; }
        .td-form-input {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #bdd3f0;
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            color: #0b2863;
            outline: none;
        }
        .td-form-input:focus {
            border-color: #1665dc;
            box-shadow: 0 0 0 3px rgba(22, 101, 220, 0.14);
        }
        .td-form-textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #bdd3f0;
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            color: #0b2863;
            outline: none;
            resize: vertical;
        }
        .td-modal-footer {
            background: linear-gradient(90deg, #e7f1fe 0%, #f4f9ff 100%);
            border-top: 1px solid #d5e4f8;
            padding: 14px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .td-btn-save-green {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 20px;
            border-radius: 9px;
            background: linear-gradient(180deg, #16a328 0%, #0d7c1b 100%);
            border: 1px solid #0b6b17;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 124, 27, 0.25);
        }
        .td-btn-save-blue {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 20px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1b6be0 0%, #0b47ab 100%);
            border: 1px solid #093e99;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(11, 71, 171, 0.25);
        }
        .td-btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 20px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #bdd3f0;
            color: #0b2863;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }
    </style>

    <div class="td-page" x-data="todoApp()">
        <div class="td-shell">
            {{-- TOP ROYAL-BLUE BANNER WITH CURVED WAVE --}}
            <div class="td-banner">
                <svg class="td-banner-wave" viewBox="0 0 320 70" preserveAspectRatio="none">
                    <path d="M90,70 C160,55 210,12 320,0 L320,70 Z" fill="rgba(56, 189, 248, 0.25)"/>
                    <path d="M135,70 C205,52 250,18 320,10 L320,70 Z" fill="rgba(14, 165, 233, 0.35)"/>
                </svg>
                <div class="td-banner-left">
                    {{-- Solid Calendar-Checkmark Icon --}}
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9zm-3.3 2.7-4.4 4.4a1 1 0 0 1-1.4 0l-2.2-2.2a1 1 0 1 1 1.4-1.4l1.5 1.5 3.7-3.7a1 1 0 1 1 1.4 1.4z"/>
                    </svg>
                    <h1 class="td-banner-title">{{ __('To-Do List') }}</h1>
                </div>
            </div>

            <div class="td-body">
                {{-- Flash Message --}}
                @if(session('success'))
                    <div class="td-alert-success">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- 4 SUMMARY KPI CARDS --}}
                <div class="td-kpi-grid">
                    <a href="{{ route('todos.index', ['filter' => 'all']) }}" class="td-kpi-card td-kpi-blue {{ $filter === 'all' ? 'td-kpi-active' : '' }}">
                        <div class="td-kpi-icon-box">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 2a2 2 0 0 0-2 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h9.5a5.5 5.5 0 0 1-.4-2H5V6h2v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V6h2v6.1a5.5 5.5 0 0 1 2 .8V6a2 2 0 0 0-2-2h-2a2 2 0 0 0-2-2H9zm0 2h6v2H9V4zm6.5 7.5-4.8 4.8-2.2-2.2-1.4 1.4 3.6 3.6 6.2-6.2-1.4-1.4z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="td-kpi-label">Total Tasks</div>
                            <div class="td-kpi-val">{{ str_pad((string) $counts['all'], 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>

                    <a href="{{ route('todos.index', ['filter' => 'completed']) }}" class="td-kpi-card td-kpi-green {{ $filter === 'completed' ? 'td-kpi-active' : '' }}">
                        <div class="td-kpi-icon-box">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9.55 18.2a1 1 0 0 1-.71-.29l-4.5-4.5a1 1 0 1 1 1.42-1.42l3.79 3.8 8.74-8.75a1 1 0 0 1 1.42 1.42l-9.45 9.45a1 1 0 0 1-.71.29z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="td-kpi-label">Completed</div>
                            <div class="td-kpi-val">{{ str_pad((string) $counts['completed'], 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>

                    <a href="{{ route('todos.index', ['filter' => 'pending']) }}" class="td-kpi-card td-kpi-amber {{ $filter === 'pending' ? 'td-kpi-active' : '' }}">
                        <div class="td-kpi-icon-box">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6 2h12v3a6 6 0 0 1-2.4 4.8L13.5 12l2.1 2.2A6 6 0 0 1 18 19v3H6v-3a6 6 0 0 1 2.4-4.8L10.5 12 8.4 9.8A6 6 0 0 1 6 5V2zm2 2v1a4 4 0 0 0 1.6 3.2L12 10l2.4-1.8A4 4 0 0 0 16 5V4H8zm4 10-2.4 1.8A4 4 0 0 0 8 19v1h8v-1a4 4 0 0 0-1.6-3.2L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="td-kpi-label">In Progress / Pending</div>
                            <div class="td-kpi-val">{{ str_pad((string) $counts['pending'], 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>

                    <a href="{{ route('todos.index', ['filter' => 'overdue']) }}" class="td-kpi-card td-kpi-red {{ $filter === 'overdue' ? 'td-kpi-active' : '' }}">
                        <div class="td-kpi-icon-box">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm5 8a1 1 0 0 0-1 1v4a1 1 0 1 0 2 0v-4a1 1 0 0 0-1-1zm0 7.2a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="td-kpi-label">Overdue</div>
                            <div class="td-kpi-val">{{ str_pad((string) $counts['overdue'], 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>
                </div>

                {{-- 5-CONTROL TOOLBAR --}}
                <form action="{{ route('todos.index') }}" method="GET" class="td-toolbar">
                    <button type="button" @click="$dispatch('open-modal', 'create-task-modal')" class="td-btn-add">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/></svg>
                        <span>Add New Task</span>
                    </button>

                    <div class="td-ctrl-box">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 4h18l-7 8.5V19l-4 2v-8.5L3 4z"/></svg>
                        <select name="filter" onchange="this.form.submit()" class="td-ctrl-input">
                            <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Status ({{ $counts['all'] }})</option>
                            <option value="pending" {{ $filter === 'pending' ? 'selected' : '' }}>Pending ({{ $counts['pending'] }})</option>
                            <option value="due_today" {{ $filter === 'due_today' ? 'selected' : '' }}>Due Today ({{ $counts['due_today'] }})</option>
                            <option value="overdue" {{ $filter === 'overdue' ? 'selected' : '' }}>Overdue ({{ $counts['overdue'] }})</option>
                            <option value="completed" {{ $filter === 'completed' ? 'selected' : '' }}>Completed ({{ $counts['completed'] }})</option>
                        </select>
                    </div>

                    <div class="td-ctrl-box">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M5 3a1 1 0 0 1 1 1v1h11a1 1 0 0 1 .8 1.6L15.25 10l2.55 3.4A1 1 0 0 1 17 15H6v6a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1z"/></svg>
                        <select name="priority" onchange="this.form.submit()" class="td-ctrl-input">
                            <option value="all" {{ empty($priority) || $priority === 'all' ? 'selected' : '' }}>All Priority</option>
                            <option value="urgent" {{ $priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
                            <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>High</option>
                            <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>

                    <div class="td-ctrl-box">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 2 7l10 5 10-5-10-5zm0 12.2L4.2 10.3 2 11.4l10 5 10-5-2.2-1.1L12 14.2zm0 4L4.2 14.3 2 15.4l10 5 10-5-2.2-1.1L12 18.2z"/></svg>
                        <select name="category" onchange="this.form.submit()" class="td-ctrl-input">
                            <option value="all" {{ empty($category) || $category === 'all' ? 'selected' : '' }}>All Types</option>
                            <option value="tender" {{ $category === 'tender' ? 'selected' : '' }}>Tender Bid</option>
                            <option value="quotation" {{ $category === 'quotation' ? 'selected' : '' }}>Quotation</option>
                            <option value="bill_invoice" {{ $category === 'bill_invoice' ? 'selected' : '' }}>Bill &amp; Invoice</option>
                            <option value="cheque_agpr" {{ $category === 'cheque_agpr' ? 'selected' : '' }}>Cheque &amp; AGPR</option>
                            <option value="general" {{ $category === 'general' ? 'selected' : '' }}>General</option>
                        </select>
                    </div>

                    <div class="td-ctrl-box">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/></svg>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search Task..." class="td-ctrl-input">
                    </div>
                </form>

                {{-- TASK TABLE --}}
                <div class="td-table-wrap">
                    <table class="td-table">
                        <thead>
                            <tr>
                                <th style="width: 55px;">#</th>
                                <th class="left">Task / Activity</th>
                                <th style="width: 150px;">Priority</th>
                                <th style="width: 155px;">
                                    <span style="display:inline-flex;align-items:center;gap:6px;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z"/></svg>
                                        <span>Due Date</span>
                                    </span>
                                </th>
                                <th style="width: 165px;">Status</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todos as $index => $todo)
                                @php
                                    $rowNum = method_exists($todos, 'firstItem') && $todos->firstItem()
                                        ? $todos->firstItem() + $index
                                        : $index + 1;
                                @endphp
                                <tr class="{{ $todo->is_completed ? 'is-done' : '' }}" id="todo-row-{{ $todo->id }}">
                                    <td>{{ $rowNum }}</td>

                                    <td class="left">
                                        <div class="td-task-cell">
                                            <button type="button"
                                                    @click="toggleTodo({{ $todo->id }})"
                                                    class="td-check-btn {{ $todo->is_completed ? 'is-done' : '' }}"
                                                    title="{{ $todo->is_completed ? 'Mark Pending' : 'Mark Completed' }}">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>

                                            <div>
                                                <div class="td-task-name {{ $todo->is_completed ? 'is-done' : '' }}">{{ $todo->title }}</div>
                                                @if($todo->tender || $todo->bill || $todo->company)
                                                    <div class="td-linked-row">
                                                        @if($todo->tender)
                                                            <a href="{{ route('tenders.show', $todo->tender_id) }}" class="td-link-tag">
                                                                {{ $todo->tender->reference_no ?: Str::limit($todo->tender->title, 28) }}
                                                            </a>
                                                        @endif
                                                        @if($todo->bill)
                                                            <a href="{{ route('bills.show', $todo->bill_id) }}" class="td-link-tag">
                                                                Bill #{{ $todo->bill->bill_number }}
                                                            </a>
                                                        @endif
                                                        @if($todo->company)
                                                            <span class="td-link-tag">{{ $todo->company->company_name }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if($todo->priority === 'urgent' || $todo->priority === 'high')
                                            <span class="td-badge td-pri-high">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5 5.5 11l1.4 1.4L12 7.3l5.1 5.1 1.4-1.4L12 4.5zm0 6L5.5 17l1.4 1.4L12 13.3l5.1 5.1 1.4-1.4L12 10.5z"/></svg>
                                                <span>{{ ucfirst($todo->priority) }}</span>
                                            </span>
                                        @elseif($todo->priority === 'medium')
                                            <span class="td-badge td-pri-med">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M4 9h16v2.2H4V9zm0 4.5h16v2.2H4v-2.2z"/></svg>
                                                <span>Medium</span>
                                            </span>
                                        @else
                                            <span class="td-badge td-pri-low">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.5 5.5 11l1.4-1.4L12 14.7l5.1-5.1 1.4 1.4L12 17.5z"/></svg>
                                                <span>Low</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $todo->due_date ? $todo->due_date->format('d-M-Y') : '—' }}
                                    </td>

                                    <td>
                                        @if($todo->is_completed)
                                            <span class="td-badge td-st-completed">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/></svg>
                                                <span>Completed</span>
                                            </span>
                                        @elseif($todo->is_overdue)
                                            <span class="td-badge td-st-overdue">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 11h-2V7h2v6zm0 4h-2v-2h2v2z"/></svg>
                                                <span>Overdue</span>
                                            </span>
                                        @elseif($todo->is_due_today)
                                            <span class="td-badge td-st-progress">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-5.65 8H4.26A8 8 0 1 0 12 4z"/></svg>
                                                <span>In Progress</span>
                                            </span>
                                        @else
                                            <span class="td-badge td-st-pending">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 10.41 3.3 3.3-1.42 1.41L11 13.24V7h2v5.41z"/></svg>
                                                <span>Pending</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="td-act-wrap">
                                            <button type="button" @click="openEditModal({{ json_encode($todo) }})" class="td-act-edit" title="Edit Task">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                            </button>

                                            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Kya aap waqai delete karna chahte hain?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="td-act-del" title="Delete Task">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M9 3v1H4v2h16V4h-5V3H9zM6 8v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8H6zm3 3h2v8H9v-8zm4 0h2v8h-2v-8z"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 36px 16px; color: #0b2863; font-weight: 700;">
                                        No tasks found. Click <strong>+ Add New Task</strong> above to create one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER / PAGINATION --}}
                <div class="td-footer">
                    <div>
                        @if(method_exists($todos, 'firstItem') && $todos->total() > 0)
                            Showing {{ $todos->firstItem() }} to {{ $todos->lastItem() }} of {{ $todos->total() }} tasks
                        @else
                            Showing {{ count($todos) }} tasks
                        @endif
                    </div>
                    <div>
                        @if($todos->hasPages())
                            {{ $todos->withQueryString()->links() }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- PART B: CREATE NEW TASK MODAL --}}
        <x-modal name="create-task-modal" :show="false" maxWidth="2xl">
            <form action="{{ route('todos.store') }}" method="POST" class="td-modal-shell">
                @csrf
                <div class="td-banner">
                    <svg class="td-banner-wave" viewBox="0 0 320 70" preserveAspectRatio="none">
                        <path d="M90,70 C160,55 210,12 320,0 L320,70 Z" fill="rgba(56, 189, 248, 0.25)"/>
                    </svg>
                    <div class="td-banner-left">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z"/>
                        </svg>
                        <h3 class="td-banner-title" style="font-size:20px;">To-Do List</h3>
                    </div>
                </div>

                <div class="td-modal-subhead">
                    <div class="td-modal-subhead-left">
                        <div class="td-plus-square">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/></svg>
                        </div>
                        <h4 class="td-modal-subhead-title">Add New Task</h4>
                    </div>
                    <button type="button" @click="$dispatch('close-modal', 'create-task-modal')" class="td-btn-back">
                        <span>&larr; Back to To-Do List</span>
                    </button>
                </div>

                <div class="td-modal-body">
                    <div class="td-form-grid-2">
                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 2a2 2 0 0 0-2 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2a2 2 0 0 0-2-2H9zm0 2h6v2H9V4z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Task / Activity <span class="td-req">*</span></label>
                                <input type="text" name="title" required maxlength="150" placeholder="Enter task or activity title..." class="td-form-input">
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 2 7l10 5 10-5-10-5zm0 12.2L4.2 10.3 2 11.4l10 5 10-5-2.2-1.1L12 14.2z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Task Type <span class="td-req">*</span></label>
                                <select name="category" required class="td-form-input">
                                    <option value="">Select Task Type...</option>
                                    <option value="tender">Tender Bid</option>
                                    <option value="quotation">Quotation Follow-up</option>
                                    <option value="bill_invoice">Bill &amp; Invoice</option>
                                    <option value="cheque_agpr">Cheque &amp; AGPR</option>
                                    <option value="general" selected>General Task</option>
                                </select>
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M5 3a1 1 0 0 1 1 1v1h11a1 1 0 0 1 .8 1.6L15.25 10l2.55 3.4A1 1 0 0 1 17 15H6v6a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Priority <span class="td-req">*</span></label>
                                <select name="priority" required class="td-form-input">
                                    <option value="">Select Priority...</option>
                                    <option value="high">High</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="low">Low</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Linked Tender (Optional)</label>
                                <select name="tender_id" class="td-form-input">
                                    <option value="">-- Select Tender --</option>
                                    @foreach($tenders as $tender)
                                        <option value="{{ $tender->id }}">{{ $tender->reference_no ?: $tender->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Due Date <span class="td-req">*</span></label>
                                <input type="date" name="due_date" required value="{{ date('Y-m-d') }}" class="td-form-input">
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16H3v2h18v-2h-2z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Company / Bill (Optional)</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <select name="company_id" class="td-form-input">
                                        <option value="">Company</option>
                                        @foreach($companies as $comp)
                                            <option value="{{ $comp->id }}">{{ $comp->company_name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="bill_id" class="td-form-input">
                                        <option value="">Bill #</option>
                                        @foreach($bills as $bill)
                                            <option value="{{ $bill->id }}">Bill #{{ $bill->bill_number }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="td-field-row" style="margin-top: 16px;">
                        <div class="td-field-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm2 10h8v2H8v-2zm0 4h5v2H8v-2z"/></svg>
                        </div>
                        <div class="td-field-col">
                            <label class="td-field-label">Description / Details</label>
                            <textarea name="description" rows="3" placeholder="Enter task details, instructions or notes..." class="td-form-textarea"></textarea>
                        </div>
                    </div>
                </div>

                <div class="td-modal-footer">
                    <button type="submit" class="td-btn-save-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm3-10H5V5h10v4z"/></svg>
                        <span>Save Task</span>
                    </button>
                    <button type="button" @click="$dispatch('close-modal', 'create-task-modal')" class="td-btn-cancel">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="#dc2626"><path d="M18.3 5.7a1 1 0 0 0-1.4 0L12 10.6 7.1 5.7a1 1 0 0 0-1.4 1.4l4.9 4.9-4.9 4.9a1 1 0 1 0 1.4 1.4l4.9-4.9 4.9 4.9a1 1 0 0 0 1.4-1.4L13.4 12l4.9-4.9a1 1 0 0 0 0-1.4z"/></svg>
                        <span>Cancel</span>
                    </button>
                </div>
            </form>
        </x-modal>

        {{-- PART B: EDIT TASK MODAL --}}
        <x-modal name="edit-task-modal" :show="false" maxWidth="2xl">
            <form :action="'/todos/' + (activeTodo ? activeTodo.id : '')" method="POST" class="td-modal-shell">
                @csrf
                @method('PUT')
                <div class="td-banner">
                    <svg class="td-banner-wave" viewBox="0 0 320 70" preserveAspectRatio="none">
                        <path d="M90,70 C160,55 210,12 320,0 L320,70 Z" fill="rgba(56, 189, 248, 0.25)"/>
                    </svg>
                    <div class="td-banner-left">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"/>
                        </svg>
                        <h3 class="td-banner-title" style="font-size:20px;">Edit Task</h3>
                    </div>
                </div>

                <div class="td-modal-subhead">
                    <div class="td-modal-subhead-left">
                        <div class="td-plus-square">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"/></svg>
                        </div>
                        <h4 class="td-modal-subhead-title">Update Task Details</h4>
                    </div>
                    <button type="button" @click="$dispatch('close-modal', 'edit-task-modal')" class="td-btn-back">
                        <span>&larr; Back to To-Do List</span>
                    </button>
                </div>

                <div class="td-modal-body">
                    <div class="td-form-grid-2">
                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 2a2 2 0 0 0-2 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2a2 2 0 0 0-2-2H9z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Task / Activity <span class="td-req">*</span></label>
                                <input type="text" name="title" x-model="activeTodo.title" required maxlength="150" class="td-form-input">
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 2 7l10 5 10-5-10-5z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Task Type <span class="td-req">*</span></label>
                                <select name="category" x-model="activeTodo.category" required class="td-form-input">
                                    <option value="tender">Tender Bid</option>
                                    <option value="quotation">Quotation Follow-up</option>
                                    <option value="bill_invoice">Bill &amp; Invoice</option>
                                    <option value="cheque_agpr">Cheque &amp; AGPR</option>
                                    <option value="general">General Task</option>
                                </select>
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M5 3a1 1 0 0 1 1 1v1h11a1 1 0 0 1 .8 1.6L15.25 10l2.55 3.4A1 1 0 0 1 17 15H6v6a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Priority <span class="td-req">*</span></label>
                                <select name="priority" x-model="activeTodo.priority" required class="td-form-input">
                                    <option value="high">High</option>
                                    <option value="medium">Medium</option>
                                    <option value="low">Low</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Due Date <span class="td-req">*</span></label>
                                <input type="date" name="due_date" x-model="activeTodo.due_date" class="td-form-input">
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Linked Tender</label>
                                <select name="tender_id" x-model="activeTodo.tender_id" class="td-form-input">
                                    <option value="">-- None --</option>
                                    @foreach($tenders as $tender)
                                        <option value="{{ $tender->id }}">{{ $tender->reference_no ?: $tender->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="td-field-row">
                            <div class="td-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16H3v2h18v-2h-2z"/></svg>
                            </div>
                            <div class="td-field-col">
                                <label class="td-field-label">Company / Bill</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <select name="company_id" x-model="activeTodo.company_id" class="td-form-input">
                                        <option value="">Company</option>
                                        @foreach($companies as $comp)
                                            <option value="{{ $comp->id }}">{{ $comp->company_name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="bill_id" x-model="activeTodo.bill_id" class="td-form-input">
                                        <option value="">Bill #</option>
                                        @foreach($bills as $bill)
                                            <option value="{{ $bill->id }}">Bill #{{ $bill->bill_number }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="td-field-row" style="margin-top: 16px;">
                        <div class="td-field-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm2 10h8v2H8v-2zm0 4h5v2H8v-2z"/></svg>
                        </div>
                        <div class="td-field-col">
                            <label class="td-field-label">Description / Details</label>
                            <textarea name="description" x-model="activeTodo.description" rows="3" class="td-form-textarea"></textarea>
                        </div>
                    </div>
                </div>

                <div class="td-modal-footer">
                    <button type="submit" class="td-btn-save-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm3-10H5V5h10v4z"/></svg>
                        <span>Save Changes</span>
                    </button>
                    <button type="button" @click="$dispatch('close-modal', 'edit-task-modal')" class="td-btn-cancel">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="#dc2626"><path d="M18.3 5.7a1 1 0 0 0-1.4 0L12 10.6 7.1 5.7a1 1 0 0 0-1.4 1.4l4.9 4.9-4.9 4.9a1 1 0 1 0 1.4 1.4l4.9-4.9 4.9 4.9a1 1 0 0 0 1.4-1.4L13.4 12l4.9-4.9a1 1 0 0 0 0-1.4z"/></svg>
                        <span>Cancel</span>
                    </button>
                </div>
            </form>
        </x-modal>
    </div>

    <script>
        function todoApp() {
            return {
                activeTodo: {},
                openEditModal(todo) {
                    this.activeTodo = Object.assign({}, todo);
                    if (this.activeTodo.due_date) {
                        this.activeTodo.due_date = this.activeTodo.due_date.substring(0, 10);
                    }
                    this.$dispatch('open-modal', 'edit-task-modal');
                },
                toggleTodo(todoId) {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    fetch(`/todos/${todoId}/toggle`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(() => window.location.reload())
                    .catch(() => window.location.reload());
                }
            };
        }
    </script>
</x-app-layout>