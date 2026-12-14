<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .tdl-page,
        .tdl-page * {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .tdl-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }
        .tdl-shell {
            max-width: 1220px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        /* Master Layered Blue-Wave Banner */
        .tdl-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(105deg, #003A9B 0%, #0052B4 58%, #0284C7 100%);
            padding: 15px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .tdl-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 340px;
            opacity: 0.35;
            pointer-events: none;
        }
        .tdl-banner-left {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }
        .tdl-banner-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .tdl-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
        }

        .tdl-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 4 Summary Cards */
        .tdl-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 920px) {
            .tdl-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .tdl-cards-grid { grid-template-columns: 1fr; }
        }
        .tdl-stat-card {
            border-radius: 13px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            border: 1.5px solid transparent;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
            transition: transform 0.14s ease;
        }
        .tdl-stat-card:hover { transform: translateY(-2px); }
        .tdl-card-blue  { background: #EAF3FF; border-color: #93C5FD; }
        .tdl-card-green { background: #E9FBF0; border-color: #86EFAC; }
        .tdl-card-amber { background: #FFF8E1; border-color: #FCD34D; }
        .tdl-card-red   { background: #FFEBEE; border-color: #FCA5A5; }

        .tdl-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tdl-card-blue  .tdl-stat-icon { background: #CFE2FF; color: #1D4ED8; }
        .tdl-card-green .tdl-stat-icon { background: #22C55E; color: #FFFFFF; }
        .tdl-card-amber .tdl-stat-icon { background: #F59E0B; color: #FFFFFF; }
        .tdl-card-red   .tdl-stat-icon { background: #EF4444; color: #FFFFFF; }

        .tdl-stat-label { font-size: 13px; font-weight: 700; color: #0B2863; line-height: 1.2; }
        .tdl-card-green .tdl-stat-label { color: #14532D; }
        .tdl-card-amber .tdl-stat-label { color: #78350F; }
        .tdl-card-red   .tdl-stat-label { color: #991B1B; }

        .tdl-stat-val { font-size: 27px; font-weight: 800; color: #0B2863; line-height: 1.1; margin-top: 2px; text-align: center; }
        .tdl-card-green .tdl-stat-val { color: #064E3B; }
        .tdl-card-amber .tdl-stat-val { color: #78350F; }
        .tdl-card-red   .tdl-stat-val { color: #7F1D1D; }

        /* Toolbar */
        .tdl-toolbar {
            display: grid;
            grid-template-columns: auto 1fr 1fr 1fr 1.35fr;
            gap: 10px;
            align-items: center;
        }
        @media (max-width: 1020px) {
            .tdl-toolbar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .tdl-toolbar { grid-template-columns: 1fr; }
        }
        .tdl-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.25);
            white-space: nowrap;
        }
        .tdl-btn-add:hover { filter: brightness(1.06); }

        .tdl-ctrl-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            height: 40px;
            padding: 0 12px;
        }
        .tdl-ctrl-icon { color: #0B2863; flex-shrink: 0; margin-right: 8px; }
        .tdl-select,
        .tdl-search {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            padding: 0;
        }
        .tdl-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 2px center;
            padding-right: 22px;
            cursor: pointer;
        }

        /* LOCKED GLOBAL MASTER TABLE DESIGN */
        .tdl-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
        }
        .tdl-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
            background: #FFFFFF;
        }
        .tdl-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12.5px;
            font-weight: 600;
            padding: 12px 12px;
            text-align: center;
            border: 1px solid #CBD5E1;
            white-space: nowrap;
        }
        .tdl-table thead th.left,
        .tdl-table tbody td.left { text-align: left; }
        .tdl-table tbody td {
            background: #FFFFFF;
            padding: 12px 12px;
            font-size: 13px;
            font-weight: 500;
            color: #1F2937;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #E3F2FD;
        }
        .tdl-table tbody tr:hover td { background: #F8FBFF; }

        /* Priority & Status Badges (PDF Section 6) */
        .tdl-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .tdl-prio-high   { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
        .tdl-prio-medium { background: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE; }
        .tdl-prio-low    { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }

        .tdl-st-progress  { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
        .tdl-st-pending   { background: #EFF6FF; color: #334155; border: 1px solid #CBD5E1; }
        .tdl-st-completed { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .tdl-st-overdue   { background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5; }

        /* Circular Master Action Buttons */
        .tdl-act-group { display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
        .tdl-circle-btn {
            width: 31px;
            height: 31px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }
        .tdl-circle-edit { background: #FFF8E1; border: 1px solid #FFE082; color: #F57F17; }
        .tdl-circle-del  { background: #FFEBEE; border: 1px solid #EF9A9A; color: #C62828; }

        /* Page 12 Locked Pagination */
        .tdl-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 2px;
            font-size: 13px;
            font-weight: 600;
            color: #1E293B;
        }
        .tdl-pagination { display: inline-flex; align-items: center; gap: 6px; }
        .tdl-pg-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 6px;
            border: 1px solid #D1D5DB;
            background: #FFFFFF;
            color: #374151;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .tdl-pg-btn.active { background: #1565C0; border-color: #1565C0; color: #FFFFFF; }
        .tdl-pg-btn.disabled { color: #9CA3AF; background: #F9FAFB; pointer-events: none; }
    </style>

    <div class="tdl-page">
        <div class="tdl-shell">

            {{-- 1. MASTER LAYERED WAVE BANNER --}}
            <div class="tdl-banner">
                <div class="tdl-banner-left">
                    <div class="tdl-banner-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <rect x="3" y="4" width="18" height="17" rx="3"/>
                            <path d="M8 2v4M16 2v4M3 9h18M9 15l2 2 4-4"/>
                        </svg>
                    </div>
                    <h1 class="tdl-banner-title">To-Do List</h1>
                </div>
                <svg class="tdl-banner-wave" viewBox="0 0 400 90" preserveAspectRatio="none">
                    <path d="M40 90 C130 20, 250 75, 400 10 L400 90 Z" fill="#38BDF8"/>
                </svg>
            </div>

            <div class="tdl-body">

                @if(session('success'))
                    <div style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:10px 15px; border-radius:9px; font-size:13px; font-weight:600; display:flex; justify-content:space-between; align-items:center;">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                    </div>
                @endif

                @if(session('warning'))
                    <div style="background:#FFFBEB; border:1px solid #FDE68A; color:#92400E; padding:10px 15px; border-radius:9px; font-size:13px; font-weight:600;">
                        {{ session('warning') }}
                    </div>
                @endif

                {{-- 2. FOUR SUMMARY CARDS (2-DIGIT FORMAT) --}}
                <div class="tdl-cards-grid">
                    <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}" class="tdl-stat-card tdl-card-blue">
                        <div class="tdl-stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M9 3h6v2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3V3zm0 8 2 2 4-4-1.4-1.4-2.6 2.6-.6-.6L9 11z"/></svg>
                        </div>
                        <div>
                            <div class="tdl-stat-label">Total Tasks</div>
                            <div class="tdl-stat-val">{{ str_pad((string) ($counts['all'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>

                    <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'completed'])) }}" class="tdl-stat-card tdl-card-green">
                        <div class="tdl-stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <div class="tdl-stat-label">Completed</div>
                            <div class="tdl-stat-val">{{ str_pad((string) ($counts['completed'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>

                    <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'in_progress'])) }}" class="tdl-stat-card tdl-card-amber">
                        <div class="tdl-stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v4c0 2.2-1.2 4.1-3 5.2l-1.5.8 1.5.8c1.8 1.1 3 3 3 5.2v4H6v-4c0-2.2 1.2-4.1 3-5.2l1.5-.8L9 11.2C7.2 10.1 6 8.2 6 6V2z"/></svg>
                        </div>
                        <div>
                            <div class="tdl-stat-label">In Progress</div>
                            <div class="tdl-stat-val">{{ str_pad((string) ($counts['in_progress'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>

                    <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'overdue'])) }}" class="tdl-stat-card tdl-card-red">
                        <div class="tdl-stat-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
                        </div>
                        <div>
                            <div class="tdl-stat-label">Overdue</div>
                            <div class="tdl-stat-val">{{ str_pad((string) ($counts['overdue'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </a>
                </div>

                {{-- 3. TOOLBAR (ADD BUTTON + 3 FILTERS + SEARCH) --}}
                <form method="GET" action="{{ route('todos.index') }}" id="tdlFilterForm" class="tdl-toolbar">
                    <a href="{{ route('todos.create') }}" class="tdl-btn-add">+ Add New Task</a>

                    <div class="tdl-ctrl-wrap">
                        <svg class="tdl-ctrl-icon" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M3 4h18l-7 8v6l-4 2v-8L3 4z"/></svg>
                        <select name="status" class="tdl-select" onchange="this.form.submit()">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>

                    <div class="tdl-ctrl-wrap">
                        <svg class="tdl-ctrl-icon" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M4 3v18h2v-7h12l-2.5-4.5L18 5H6V3H4z"/></svg>
                        <select name="priority" class="tdl-select" onchange="this.form.submit()">
                            <option value="all" {{ $priority === 'all' ? 'selected' : '' }}>All Priority</option>
                            <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>High</option>
                            <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>

                    <div class="tdl-ctrl-wrap">
                        <svg class="tdl-ctrl-icon" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                        <select name="type" class="tdl-select" onchange="this.form.submit()">
                            <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All Types</option>
                            @foreach($taskTypes as $tKey => $tLabel)
                                <option value="{{ $tKey }}" {{ $type === $tKey ? 'selected' : '' }}>{{ $tLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="tdl-ctrl-wrap">
                        <svg class="tdl-ctrl-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search Task..." class="tdl-search" oninput="tdlDebouncedSearch()">
                    </div>
                </form>

                {{-- 4. TASK TABLE --}}
                <div class="tdl-table-wrap">
                    <table class="tdl-table">
                        <thead>
                            <tr>
                                <th style="width:65px;">#</th>
                                <th class="left">Task / Activity</th>
                                <th style="width:120px;">Task Type</th>
                                <th style="width:130px;">Priority</th>
                                <th style="width:145px;">Due Date</th>
                                <th style="width:150px;">Status</th>
                                <th style="width:120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todos as $idx => $todo)
                                @php
                                    $serial = ($todos->firstItem() ?? 1) + $idx;
                                    $effStatus = $todo->effective_status;
                                    $prio = strtolower((string) $todo->priority);
                                @endphp
                                <tr>
                                    <td style="font-weight:700; color:#0B2863;">{{ str_pad((string) $serial, 2, '0', STR_PAD_LEFT) }}</td>

                                    <td class="left" style="font-weight:600; color:#0F172A;">
                                        <div>{{ $todo->title }}</div>
                                        @if($todo->assignee)
                                            <div style="font-size:11px; color:#64748B; margin-top:2px;">Assigned: {{ $todo->assignee->name }}</div>
                                        @endif
                                    </td>

                                    <td>
                                        <span style="padding:3px 9px; border-radius:6px; background:#F1F5F9; border:1px solid #CBD5E1; font-size:11.5px; font-weight:600; color:#334155;">
                                            {{ $todo->category_label }}
                                        </span>
                                    </td>

                                    <td>
                                        @if(in_array($prio, ['high', 'urgent'], true))
                                            <span class="tdl-badge tdl-prio-high">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M7 11l5-5 5 5M7 18l5-5 5 5"/></svg>
                                                <span>High</span>
                                            </span>
                                        @elseif($prio === 'low')
                                            <span class="tdl-badge tdl-prio-low">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M7 10l5 5 5-5"/></svg>
                                                <span>Low</span>
                                            </span>
                                        @else
                                            <span class="tdl-badge tdl-prio-medium">
                                                <span style="font-weight:800;">=</span>
                                                <span>Medium</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td style="font-weight:600; color:#0F172A;">
                                        {{ $todo->due_date ? $todo->due_date->format('d-M-Y') : '—' }}
                                    </td>

                                    <td>
                                        @if($effStatus === 'completed')
                                            <span class="tdl-badge tdl-st-completed">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8"><path d="M5 13l4 4L19 7"/></svg>
                                                <span>Completed</span>
                                            </span>
                                        @elseif($effStatus === 'overdue')
                                            <span class="tdl-badge tdl-st-overdue">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
                                                <span>Overdue</span>
                                            </span>
                                        @elseif($effStatus === 'in_progress')
                                            <span class="tdl-badge tdl-st-progress">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M21 12a9 9 0 1 1-3.2-6.9M21 4v5h-5"/></svg>
                                                <span>In Progress</span>
                                            </span>
                                        @else
                                            <span class="tdl-badge tdl-st-pending">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 11h-4v-2h2V6h2v7z"/></svg>
                                                <span>Pending</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="tdl-act-group">
                                            <a href="{{ route('todos.edit', $todo) }}" class="tdl-circle-btn tdl-circle-edit" title="Edit Task">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                            </a>

                                            <form method="POST" action="{{ route('todos.destroy', $todo) }}" onsubmit="return confirm('Are you sure you want to delete this task?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="tdl-circle-btn tdl-circle-del" title="Delete Task" style="border:1px solid #EF9A9A;">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M9 3v1H4v2h16V4h-5V3H9zM6 8v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8H6zm3 3h2v8H9v-8zm4 0h2v8h-2v-8z"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding:32px; color:#64748B; font-weight:600;">No tasks found matching the selected filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 5. FOOTER & LOCKED PAGINATION --}}
                <div class="tdl-footer">
                    <div>
                        @if($todos->total() > 0)
                            Showing {{ $todos->firstItem() }} to {{ $todos->lastItem() }} of {{ $todos->total() }} tasks
                        @else
                            Showing 0 tasks
                        @endif
                    </div>

                    @if($todos->lastPage() >= 1)
                        <div class="tdl-pagination">
                            <a href="{{ $todos->onFirstPage() ? '#' : $todos->url(1) }}" class="tdl-pg-btn {{ $todos->onFirstPage() ? 'disabled' : '' }}">&laquo;</a>
                            <a href="{{ $todos->previousPageUrl() ?: '#' }}" class="tdl-pg-btn {{ $todos->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
                            @for($p = 1; $p <= $todos->lastPage(); $p++)
                                <a href="{{ $todos->url($p) }}" class="tdl-pg-btn {{ $p === $todos->currentPage() ? 'active' : '' }}">{{ $p }}</a>
                            @endfor
                            <a href="{{ $todos->nextPageUrl() ?: '#' }}" class="tdl-pg-btn {{ !$todos->hasMorePages() ? 'disabled' : '' }}">&rsaquo;</a>
                            <a href="{{ !$todos->hasMorePages() ? '#' : $todos->url($todos->lastPage()) }}" class="tdl-pg-btn {{ !$todos->hasMorePages() ? 'disabled' : '' }}">&raquo;</a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <script>
        var tdlTimer = null;
        function tdlDebouncedSearch() {
            clearTimeout(tdlTimer);
            tdlTimer = setTimeout(function () {
                document.getElementById('tdlFilterForm').submit();
            }, 450);
        }
    </script>
</x-app-layout>
