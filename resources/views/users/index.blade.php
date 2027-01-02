<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .usr-shell,
        .usr-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .usr-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .usr-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
            overflow-x: clip;
        }
        .usr-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .usr-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }
        .usr-breadcrumb a { color: #0052B4; text-decoration: none; }
        .usr-breadcrumb a:hover { text-decoration: underline; }

        .usr-alert-success {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            color: #14532D;
            border-radius: 11px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .usr-alert-error {
            background: #FEF2F2;
            border: 1.5px solid #FCA5A5;
            color: #991B1B;
            border-radius: 11px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* Lock PDF Master Header Banner */
        .usr-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 22px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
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
        .usr-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .usr-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 320px;
        }
        .usr-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            background: #FFFFFF;
            color: #0052B4;
            border: 1.5px solid #DBEAFE;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.16);
        }
        .usr-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 15px;
            flex-shrink: 0;
        }
        .usr-title { margin: 0; font-size: 22px; font-weight: 700; color: #FFFFFF; line-height: 28px; }
        .usr-subtitle { margin: 2px 0 0; font-size: 13px; font-weight: 400; color: #E3F2FD; line-height: 18px; }
        .usr-banner-actions { display: flex; align-items: center; gap: 9px; position: relative; z-index: 3; flex-wrap: wrap; }

        .usr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: all 0.14s ease;
            white-space: nowrap;
        }
        .usr-btn-white { background: #FFFFFF; border-color: #BFDBFE; color: #0B2863; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.10); }
        .usr-btn-white:hover { background: #EFF6FF; color: #0052B4; }
        .usr-btn-navy { background: #0F294A; border-color: #0B2863; color: #FFFFFF; }
        .usr-btn-navy:hover { background: #0B2863; }
        .usr-btn-primary {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border-color: #FFFFFF;
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(0, 82, 180, 0.28);
        }
        .usr-btn-primary:hover { filter: brightness(1.06); }

        /* 4 Lock PDF Wave KPI Cards */
        .usr-stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        @media (max-width: 1180px) { .usr-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .usr-stats-grid { grid-template-columns: 1fr; } }

        .usr-wave-kpi {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FF 100%);
            border: 2px solid #60A5FA;
            border-radius: 20px;
            padding: 15px 14px 22px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 11px;
            min-height: 100px;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.06);
        }
        .usr-wave-kpi.kpi-blue   { background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FF 100%); border-color: #60A5FA; --kw-icon: #1D4ED8; --kw-icon-bot: #07255E; --kw-icon-shadow: rgba(29, 78, 216, 0.35); --kw-w1: #DBEAFE; --kw-w2: #BFDBFE; }
        .usr-wave-kpi.kpi-green  { background: linear-gradient(180deg, #FFFFFF 0%, #E9FBF0 100%); border-color: #4ADE80; --kw-icon: #16A34A; --kw-icon-bot: #064E3B; --kw-icon-shadow: rgba(22, 163, 74, 0.35); --kw-w1: #DCFCE7; --kw-w2: #BBF7D0; }
        .usr-wave-kpi.kpi-amber  { background: linear-gradient(180deg, #FFFFFF 0%, #FFF7ED 100%); border-color: #FB923C; --kw-icon: #EA580C; --kw-icon-bot: #9A3412; --kw-icon-shadow: rgba(234, 88, 12, 0.35); --kw-w1: #FFEDD5; --kw-w2: #FED7AA; }
        .usr-wave-kpi.kpi-purple { background: linear-gradient(180deg, #FFFFFF 0%, #F4ECFF 100%); border-color: #A855F7; --kw-icon: #7C3AED; --kw-icon-bot: #4C1D95; --kw-icon-shadow: rgba(124, 58, 237, 0.35); --kw-w1: #EDE9FE; --kw-w2: #DDD6FE; }

        .usr-wave-body { position: relative; z-index: 2; min-width: 0; flex: 1; text-align: center; }
        .usr-stat-label { font-size: 13.5px; font-weight: 700; color: #0B2863; line-height: 1.25; }
        .usr-stat-val { font-size: 23px; font-weight: 800; color: #0B2863; line-height: 28px; margin-top: 2px; font-variant-numeric: tabular-nums; }
        .usr-stat-sub { font-size: 11.5px; font-weight: 600; color: #475569; margin-top: 2px; }
        .usr-wave-ico {
            position: relative;
            z-index: 2;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--kw-icon);
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid var(--kw-icon-bot, #07255E);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px var(--kw-icon-shadow, rgba(29, 78, 216, 0.35));
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .usr-wave-kpi:hover .usr-wave-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .usr-wave-svg { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 26px; pointer-events: none; z-index: 1; }

        /* Lock PDF Curved-Tab Section Card */
        .usr-lock-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            display: flex;
            flex-direction: column;
        }
        .usr-lock-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 16px;
        }
        .usr-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .usr-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 265px;
            white-space: nowrap;
        }
        .usr-tab-ico {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .usr-curved-cap { width: 34px; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }
        .usr-strip-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding: 6px 0; }

        .usr-search-wrap { position: relative; width: 240px; max-width: 100%; }
        .usr-search-input {
            width: 100%;
            height: 35px;
            padding: 0 12px 0 34px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0B2863;
            outline: none;
        }
        .usr-search-input:focus { border-color: #1565C0; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14); }
        .usr-select {
            height: 35px;
            padding: 0 30px 0 11px !important;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 9px center !important;
            border: 1.5px solid #9DC0EC !important;
            border-radius: 8px !important;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            -webkit-appearance: none !important;
            appearance: none !important;
            cursor: pointer;
        }

        /* Lock PDF Rounded Separated Center Table */
        .usr-table-wrap { padding: 14px 16px; }
        .usr-table-outer {
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 6px;
            background: #FFFFFF;
            overflow-x: auto;
        }
        .usr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px;
            font-size: 12.5px;
        }
        .usr-table th {
            background: #D6E7FA;
            color: #0B2863;
            font-weight: 700;
            font-size: 12px;
            text-align: center;
            padding: 9px 10px;
            border-radius: 7px;
            border: 1px solid #BBD6F2;
            vertical-align: middle;
            white-space: nowrap;
        }
        .usr-table td {
            background: #FFFFFF;
            color: #111827;
            font-weight: 500;
            text-align: center;
            padding: 9px 10px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }
        .usr-table tbody tr:hover td { background: #F5F9FF; }

        .usr-avatar {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, #0052B4 0%, #1D4ED8 100%);
            color: #FFFFFF;
            font-weight: 800;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .usr-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .usr-pill-blue   { background: #DBEAFE; color: #1D4ED8; border: 1px solid #93C5FD; }
        .usr-pill-amber  { background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; }
        .usr-pill-navy   { background: #EEF2F7; color: #0B2863; border: 1px solid #CBD5E1; }
        .usr-pill-active { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .usr-pill-inactive { background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5; }

        /* Pastel Circular Action Buttons (Matched to ERP Theme) */
        .usr-circle-act {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .usr-circle-act:hover { transform: scale(1.07); filter: brightness(0.95); }
        .usr-circle-edit       { background: #FEF9C3; color: #B45309; }
        .usr-circle-deactivate { background: #FFEDD5; color: #C2410C; }
        .usr-circle-activate   { background: #DCFCE7; color: #15803D; }
        .usr-circle-del        { background: #FEE2E2; color: #DC2626; }
    </style>

    <div class="usr-shell">
        <div class="usr-container">

            <!-- Breadcrumb -->
            <div class="usr-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <span>Master Data Management</span>
                <span>/</span>
                <span style="color: #0B2863;">Users &amp; Permissions</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="usr-banner">
                <svg class="usr-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="usr-banner-left">
                    <div class="usr-banner-icon" aria-hidden="true">
                        <x-master-icon type="users" />
                    </div>
                    <div class="usr-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="usr-title">User Accounts &amp; Role Permissions</h1>
                        <p class="usr-subtitle">Manage User Accounts, Assign Operational Roles, Customize Access &amp; Permissions &amp; Monitor Account Status</p>
                    </div>
                </div>

                <div class="usr-banner-actions">
                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('activity_logs.view'))
                        <a href="{{ route('activity-logs.index') }}" class="usr-btn usr-btn-white">
                            <i class="fa-solid fa-clock-rotate-left" style="color:#0052B4;"></i>
                            <span>View Activity Logs</span>
                        </a>
                    @endif
                    <a href="{{ route('roles.index') }}" class="usr-btn usr-btn-navy">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Role Permissions Matrix</span>
                    </a>
                    <a href="{{ route('users.create') }}" id="btn_add_new_user" class="usr-btn usr-btn-primary">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>+ Add New User</span>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="usr-alert-success">
                    <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="usr-alert-error">
                    <span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#991B1B;">&times;</button>
                </div>
            @endif

            <!-- 4 Lock PDF Wave KPI Cards (Icons Left-Aligned per Theme Standard) -->
            <div class="usr-stats-grid">
                <div class="usr-wave-kpi kpi-blue">
                    <div class="usr-wave-ico"><i class="fa-solid fa-users"></i></div>
                    <div class="usr-wave-body">
                        <div class="usr-stat-label">Total Accounts</div>
                        <div class="usr-stat-val">{{ str_pad((string) $totalUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Registered System Users</div>
                    </div>
                    <svg class="usr-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="usr-wave-kpi kpi-green">
                    <div class="usr-wave-ico"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="usr-wave-body">
                        <div class="usr-stat-label" style="color:#15803D;">Active Users</div>
                        <div class="usr-stat-val" style="color:#15803D;">{{ str_pad((string) $activeUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Active &bull; {{ str_pad((string) ($deactivatedUsers ?? 0), 2, '0', STR_PAD_LEFT) }} Deactivated</div>
                    </div>
                    <svg class="usr-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="usr-wave-kpi kpi-amber">
                    <div class="usr-wave-ico"><i class="fa-solid fa-user-shield"></i></div>
                    <div class="usr-wave-body">
                        <div class="usr-stat-label" style="color:#C2410C;">Admins &amp; Managers</div>
                        <div class="usr-stat-val" style="color:#C2410C;">{{ str_pad((string) $adminUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Users With Administrative Access</div>
                    </div>
                    <svg class="usr-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="usr-wave-kpi kpi-purple">
                    <div class="usr-wave-ico"><i class="fa-solid fa-briefcase"></i></div>
                    <div class="usr-wave-body">
                        <div class="usr-stat-label" style="color:#6D28D9;">Operational Staff</div>
                        <div class="usr-stat-val" style="color:#6D28D9;">{{ str_pad((string) $staffUsers, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="usr-stat-sub">Accountants, Operators, Auditors</div>
                    </div>
                    <svg class="usr-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>
            </div>

            <!-- Lock PDF Curved-Tab Users Registry Card -->
            <div class="usr-lock-card">
                <div class="usr-lock-strip">
                    <div class="usr-tab-group">
                        <div class="usr-section-tab">
                            <span class="usr-tab-ico"><i class="fa-solid fa-users-gear"></i></span>
                            <span>Team Members &amp; Assigned Roles</span>
                        </div>
                        <svg class="usr-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="usr-strip-right">
                        <form method="GET" action="{{ route('users.index') }}" style="margin:0;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <div class="usr-search-wrap">
                                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#64748B;font-size:12.5px;pointer-events:none;"></i>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Name, Email, Phone..." class="usr-search-input">
                            </div>

                            <select name="role" onchange="this.form.submit()" class="usr-select">
                                <option value="">All Roles</option>
                                @foreach($roles as $key => $roleData)
                                    <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $roleData['name'] }}</option>
                                @endforeach
                            </select>

                            <select name="status" onchange="this.form.submit()" class="usr-select">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Deactivated Only</option>
                            </select>

                            <button type="submit" class="usr-btn usr-btn-navy" style="height:35px;">
                                <i class="fa-solid fa-filter"></i><span>Filter</span>
                            </button>

                            @if(request('search') || request('role') || request('status'))
                                <a href="{{ route('users.index') }}" class="usr-btn usr-btn-white" style="height:35px;color:#DC2626;border-color:#FCA5A5;">
                                    <i class="fa-solid fa-rotate-left"></i><span>Reset</span>
                                </a>
                            @endif
                        </form>
                        @php
                            $hasDeletableUsers = $users->contains(function ($item) {
                                return $item->id !== Auth::id() && !(Auth::user()?->isSecondaryAdmin() && $item->isPrimaryAdmin());
                            });
                        @endphp
                        @if((Auth::user()->isAdmin() || Auth::user()->hasPermission('users.manage')) && $hasDeletableUsers)
                            <button type="button"
                                    class="erp-bulk-del-btn"
                                    style="height:35px;padding:0 12px;font-size:12px;border-radius:8px;"
                                    data-erp-bulk-btn
                                    data-target="#usersRegistryTable"
                                    data-action="{{ route('users.bulk-destroy') }}"
                                    data-label="user account(s)">
                                <i class="fa-solid fa-trash-can"></i>
                                <span class="erp-bulk-btn-label">Bulk Delete</span>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="usr-table-wrap">
                    <div class="usr-table-outer">
                        <table id="usersRegistryTable" class="usr-table">
                            <thead>
                                <tr>
                                    <th class="erp-bulk-cell" style="display:none;width:40px;">
                                        <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                    </th>
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th>User / Contact Details</th>
                                    <th>Assigned Role</th>
                                    <th>Permissions Status</th>
                                    <th>Account Status</th>
                                    <th>Last Login</th>
                                    <th style="width:124px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $u)
                                    @php
                                        $badge = $u->getRoleBadge();
                                        $rowNum = ($users->firstItem() ?? 1) + $index;
                                    @endphp
                                    <tr>
                                        <td class="erp-bulk-cell" style="display:none;">
                                            @if($u->id !== Auth::id() && !(Auth::user()?->isSecondaryAdmin() && $u->isPrimaryAdmin()))
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $u->id }}">
                                            @endif
                                        </td>
                                        <td style="font-weight:700;color:#475569;">{{ str_pad((string) $rowNum, 2, '0', STR_PAD_LEFT) }}</td>

                                        <td style="text-align:left;">
                                            <div style="display:flex;align-items:center;gap:11px;">
                                                <div class="usr-avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                                <div>
                                                    <div style="font-weight:800;color:#0B2863;font-size:13.5px;display:flex;align-items:center;gap:6px;">
                                                        <span>{{ $u->name }}</span>
                                                        @if($u->id === Auth::id())
                                                            <span class="usr-pill usr-pill-blue" style="padding:1px 7px;font-size:10px;">You</span>
                                                        @endif
                                                    </div>
                                                    <div style="font-size:11.5px;color:#475569;font-family:ui-monospace,monospace;">{{ $u->email }}</div>
                                                    @if($u->company_name)
                                                        <div style="font-size:11.5px;color:#0052B4;font-weight:700;margin-top:1px;">{{ $u->company_name }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $badge['badge'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                                <span>{{ $badge['name'] }}</span>
                                            </span>
                                            <div style="font-size:11px;color:#64748B;margin-top:3px;max-width:240px;margin-inline:auto;">{{ $badge['description'] }}</div>
                                        </td>

                                        <td>
                                            @if($u->isAdmin())
                                                <span class="usr-pill usr-pill-blue">Full System Access</span>
                                            @elseif(!empty($u->custom_permissions))
                                                <span class="usr-pill usr-pill-amber" title="{{ implode(', ', $u->custom_permissions) }}">
                                                    Custom Permissions ({{ count($u->custom_permissions) }})
                                                </span>
                                            @else
                                                <span class="usr-pill usr-pill-navy">Standard Role Defaults</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($u->isActive())
                                                <span class="usr-pill usr-pill-active">
                                                    <i class="fa-solid fa-circle-check" style="font-size:10px;"></i>
                                                    <span>Active</span>
                                                </span>
                                            @else
                                                <span class="usr-pill usr-pill-inactive">
                                                    <i class="fa-solid fa-ban" style="font-size:10px;"></i>
                                                    <span>Deactivated</span>
                                                </span>
                                            @endif
                                        </td>

                                        <td style="font-family:ui-monospace,monospace;font-size:12px;color:#334155;">
                                            @if($u->last_login_at)
                                                <div style="font-weight:700;color:#0B2863;">{{ $u->last_login_at->format('d-M-Y h:i A') }}</div>
                                                <div style="font-size:11px;color:#64748B;font-family:'Inter',sans-serif;">({{ $u->last_login_ip ?: '127.0.0.1' }} &ndash; Web Login)</div>
                                            @else
                                                <span style="color:#94A3B8;font-family:'Inter',sans-serif;">Never logged in</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                                                <a href="{{ route('users.edit', $u) }}" class="usr-circle-act usr-circle-edit" title="Edit User">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                @if(Auth::user()->isAdmin() && $u->id !== Auth::id() && (!$u->isPrimaryAdmin() || Auth::user()->isPrimaryAdmin()))
                                                    <form id="toggle-usr-{{ $u->id }}" method="POST" action="{{ route('users.toggle-status', $u) }}" style="display:inline;margin:0;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="{{ $u->isActive() ? 'inactive' : 'active' }}">
                                                        @if($u->isActive())
                                                            <button type="button"
                                                                    onclick="confirmToggleUserStatus('toggle-usr-{{ $u->id }}', '{{ addslashes($u->name) }}', true)"
                                                                    class="usr-circle-act usr-circle-deactivate"
                                                                    aria-label="Deactivate User"
                                                                    title="Deactivate User &amp; Force Logout">
                                                                <i class="fa-solid fa-user-slash"></i>
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                    onclick="confirmToggleUserStatus('toggle-usr-{{ $u->id }}', '{{ addslashes($u->name) }}', false)"
                                                                    class="usr-circle-act usr-circle-activate"
                                                                    aria-label="Activate User"
                                                                    title="Activate User Account">
                                                                <i class="fa-solid fa-user-check"></i>
                                                            </button>
                                                        @endif
                                                    </form>
                                                @endif

                                                @if($u->id !== Auth::id())
                                                    <form id="del-usr-{{ $u->id }}" method="POST" action="{{ route('users.destroy', $u) }}" style="display:inline;margin:0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                onclick="confirmDeleteUser('del-usr-{{ $u->id }}', '{{ addslashes($u->name) }}')"
                                                                class="usr-circle-act usr-circle-del"
                                                                title="Delete User">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td data-base-colspan="7" colspan="7" style="padding:36px 16px;color:#64748B;font-size:13.5px;">
                                            No users matching criteria found. Click "+ Add New User" above to register team members.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top:14px;">
                        <x-erp-pagination :paginator="$users" label="user account(s)" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDeleteUser(formId, userName) {
            window.openConfirmDeleteModal('Are you sure you want to delete user account "' + userName + '"?', function () {
                document.getElementById(formId)?.submit();
            });
        }

        function confirmToggleUserStatus(formId, userName, isCurrentlyActive) {
            const form = document.getElementById(formId);
            if (!form) return;

            if (isCurrentlyActive) {
                window.erpPopup.warning(
                    'Deactivate "' + userName + '"? If this user is currently logged in, their session will be logged out immediately and portal login will be blocked until reactivated.',
                    {
                        title: 'Deactivate User Account',
                        showCancel: true,
                        confirmText: 'Yes, Deactivate',
                        cancelText: 'Cancel',
                        onConfirm: function () {
                            form.submit();
                        }
                    }
                );
            } else {
                window.erpPopup.confirm(
                    'Activate "' + userName + '"? This user will immediately regain portal login access.',
                    function () {
                        form.submit();
                    },
                    {
                        title: 'Activate User Account',
                        confirmText: 'Yes, Activate',
                        cancelText: 'Cancel'
                    }
                );
            }
        }
    </script>
</x-app-layout>
