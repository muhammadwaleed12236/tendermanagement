<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM — SYSTEM NOTIFICATION CENTER
           Font Family: Inter / Dynamic Theme Variable Support
           ========================================================================= */
        .ntf-shell,
        .ntf-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: var(--erp-font-family, 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif) !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .ntf-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .ntf-shell {
            background: var(--erp-page-bg, linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%));
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
            overflow-x: clip;
        }
        .ntf-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Breadcrumb */
        .ntf-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }
        .ntf-breadcrumb a {
            color: var(--erp-accent-link, #0052B4);
            text-decoration: none;
        }
        .ntf-breadcrumb a:hover { text-decoration: underline; }

        /* Flash Alert */
        .ntf-flash {
            padding: 11px 16px;
            border-radius: 12px;
            background: #ECFDF5;
            border: 1.5px solid #6EE7B7;
            color: #065F46;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 9px;
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.12);
        }

        /* Master Header Banner (Lock PDF Standard) */
        .ntf-banner {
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
        .ntf-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .ntf-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 320px;
        }
        .ntf-banner-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ntf-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 15px;
            flex-shrink: 0;
        }
        .ntf-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
        }
        .ntf-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
        }
        .ntf-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.01em;
        }
        .ntf-status-pill.is-unread {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FCD34D;
        }
        .ntf-status-pill.is-clear {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #86EFAC;
        }
        .ntf-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            color: #E3F2FD;
            line-height: 1.35;
        }
        .ntf-banner-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            position: relative;
            z-index: 3;
            flex-wrap: wrap;
        }

        .ntf-btn {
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
        .ntf-btn-white {
            background: #FFFFFF;
            border-color: #BFDBFE;
            color: #0B2863;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.10);
        }
        .ntf-btn-white:hover { background: #EFF6FF; color: #0052B4; }
        .ntf-btn-danger-outline {
            background: #FEF2F2;
            border-color: #FCA5A5;
            color: #B91C1C;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }
        .ntf-btn-danger-outline:hover { background: #FEE2E2; }
        .ntf-btn-primary {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border-color: #0052B4;
            color: #FFFFFF !important;
        }
        .ntf-btn-primary:hover { filter: brightness(1.06); }

        /* 4 Locked Wave KPI Cards (Left Icon Box + Center Text) */
        .ntf-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1180px) { .ntf-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .ntf-stats-grid { grid-template-columns: 1fr; } }

        .ntf-wave-kpi {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FF 100%);
            border: 2px solid #93C5FD;
            border-radius: 18px;
            padding: 13px 14px 20px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            min-height: 94px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.06);
        }
        .ntf-wave-kpi.is-active {
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.25), 0 8px 18px rgba(15, 23, 42, 0.12);
        }
        .ntf-wave-kpi.kpi-blue  { background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FF 100%); border-color: #60A5FA; --kw-icon: #1D4ED8; --kw-icon-bot: #07255E; --kw-icon-shadow: rgba(29, 78, 216, 0.32); --kw-w1: #DBEAFE; --kw-w2: #BFDBFE; }
        .ntf-wave-kpi.kpi-amber { background: linear-gradient(180deg, #FFFFFF 0%, #FFF7ED 100%); border-color: #FBBF24; --kw-icon: #D97706; --kw-icon-bot: #92400E; --kw-icon-shadow: rgba(217, 119, 6, 0.32); --kw-w1: #FEF3C7; --kw-w2: #FDE68A; }
        .ntf-wave-kpi.kpi-green { background: linear-gradient(180deg, #FFFFFF 0%, #E9FBF0 100%); border-color: #4ADE80; --kw-icon: #16A34A; --kw-icon-bot: #064E3B; --kw-icon-shadow: rgba(22, 163, 74, 0.32); --kw-w1: #DCFCE7; --kw-w2: #BBF7D0; }
        .ntf-wave-kpi.kpi-red   { background: linear-gradient(180deg, #FFFFFF 0%, #FFF1F2 100%); border-color: #F87171; --kw-icon: #DC2626; --kw-icon-bot: #991B1B; --kw-icon-shadow: rgba(220, 38, 38, 0.32); --kw-w1: #FFE4E6; --kw-w2: #FECDD3; }

        .ntf-wave-ico {
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--kw-icon);
            color: #FFFFFF;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid var(--kw-icon-bot);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px var(--kw-icon-shadow);
        }
        .ntf-wave-body {
            position: relative;
            z-index: 2;
            min-width: 0;
            flex: 1;
            text-align: center;
        }
        .ntf-stat-label {
            font-size: 13.5px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.25;
        }
        .ntf-stat-val {
            font-size: 24px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.12;
            margin-top: 2px;
            font-variant-numeric: tabular-nums;
        }
        .ntf-stat-sub {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-top: 2px;
        }
        .ntf-wave-svg {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 22px;
            pointer-events: none;
            z-index: 1;
        }

        /* Curved-Tab Section Card */
        .ntf-lock-card {
            border: 2px solid var(--erp-border-line, #1565C0);
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            display: flex;
            flex-direction: column;
        }
        .ntf-section-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid var(--erp-border-line, #1565C0);
            min-height: 46px;
            padding-right: 16px;
        }
        .ntf-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .ntf-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            padding: 7px 14px;
            white-space: nowrap;
        }
        .ntf-tab-ico {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #FFFFFF;
            color: var(--erp-icon-color, #0866D9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }
        .ntf-curved-cap {
            width: 34px;
            min-height: 46px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .ntf-bar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 6px 0;
        }

        /* Filters & Search Row */
        .ntf-filter-bar {
            padding: 12px 16px;
            background: #F8FBFF;
            border-bottom: 1.5px solid #D5E5F7;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .ntf-status-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #EFF5FD;
            border: 1.5px solid #BFDBFE;
            padding: 3px;
            border-radius: 10px;
        }
        .ntf-status-tab {
            padding: 5px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            color: #334155;
            transition: all 0.14s ease;
            white-space: nowrap;
        }
        .ntf-status-tab:hover { background: #DBEAFE; color: #0B2863; }
        .ntf-status-tab.is-active {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(8, 102, 217, 0.25);
        }

        .ntf-cat-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }
        .ntf-cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            color: #334155;
            transition: all 0.14s ease;
            white-space: nowrap;
        }
        .ntf-cat-pill:hover { background: #EFF6FF; border-color: #93C5FD; color: #0B2863; }
        .ntf-cat-pill.is-active {
            background: #DBEAFE;
            border-color: #0866D9;
            color: #00449E;
            font-weight: 800;
        }
        .ntf-cat-pill.is-active.is-alert {
            background: #FEE2E2;
            border-color: #DC2626;
            color: #991B1B;
        }

        .ntf-search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1 1 100%;
            width: 100%;
            max-width: 100%;
        }
        .ntf-search-wrap {
            position: relative;
            flex: 1;
            min-width: 0;
        }
        .ntf-search-input {
            width: 100%;
            height: 34px;
            padding: 0 10px 0 32px;
            border-radius: 8px;
            border: 1.5px solid #9DC0EC;
            background: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
            color: #0B2863;
            outline: none;
        }
        .ntf-search-input:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }

        /* Notification Feed List */
        .ntf-feed-wrap {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .ntf-item-card {
            background: #FFFFFF;
            border: 1.5px solid #C5DDF7;
            border-left-width: 4px;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            transition: transform 0.14s ease, box-shadow 0.14s ease;
        }
        .ntf-item-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 41, 74, 0.09);
            background: #FAFCFF;
        }
        .ntf-item-card.is-unread {
            background: #F4F9FF;
            border-color: #60A5FA;
            box-shadow: 0 4px 12px rgba(8, 102, 217, 0.09);
        }
        .ntf-item-card.lvl-info    { border-left-color: #0866D9; }
        .ntf-item-card.lvl-success { border-left-color: #16A34A; }
        .ntf-item-card.lvl-warning { border-left-color: #D97706; }
        .ntf-item-card.lvl-danger  { border-left-color: #DC2626; }

        .ntf-item-left {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            flex: 1 1 360px;
            min-width: 0;
        }
        .ntf-item-ico {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
            border: 1px solid transparent;
        }
        .ntf-item-ico.lvl-info    { background: #DBEAFE; color: #1D4ED8; border-color: #93C5FD; }
        .ntf-item-ico.lvl-success { background: #DCFCE7; color: #15803D; border-color: #86EFAC; }
        .ntf-item-ico.lvl-warning { background: #FEF3C7; color: #B45309; border-color: #FCD34D; }
        .ntf-item-ico.lvl-danger  { background: #FEE2E2; color: #B91C1C; border-color: #FCA5A5; }

        .ntf-item-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
        }
        .ntf-type-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            border-radius: 9999px;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: capitalize;
            border: 1px solid transparent;
        }
        .ntf-type-badge.lvl-info    { background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE; }
        .ntf-type-badge.lvl-success { background: #DCFCE7; color: #15803D; border-color: #86EFAC; }
        .ntf-type-badge.lvl-warning { background: #FEF3C7; color: #B45309; border-color: #FCD34D; }
        .ntf-type-badge.lvl-danger  { background: #FEE2E2; color: #B91C1C; border-color: #FCA5A5; }

        .ntf-new-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 8px;
            border-radius: 9999px;
            background: #DBEAFE;
            color: #00449E;
            border: 1px solid #93C5FD;
            font-size: 10.5px;
            font-weight: 800;
        }
        .ntf-time-text {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748B;
        }
        .ntf-item-title {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.3;
        }
        .ntf-item-msg {
            margin: 3px 0 0;
            font-size: 12.5px;
            font-weight: 500;
            color: #334155;
            line-height: 1.45;
        }

        .ntf-item-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .ntf-circle-act {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .ntf-circle-act:hover { transform: scale(1.08); filter: brightness(0.95); }
        .ntf-circle-read { background: #DCFCE7; border-color: #86EFAC; color: #15803D; }
        .ntf-circle-del  { background: #FEE2E2; border-color: #FCA5A5; color: #DC2626; }

        /* Empty State */
        .ntf-empty {
            padding: 46px 20px;
            text-align: center;
        }
        .ntf-empty-ico {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: #EFF6FF;
            border: 1.5px solid #BFDBFE;
            color: var(--erp-icon-color, #0866D9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 12px;
            box-shadow: 0 6px 16px rgba(8, 102, 217, 0.12);
        }
        .ntf-empty-title {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #0B2863;
        }
        .ntf-empty-sub {
            margin: 5px auto 0;
            max-width: 440px;
            font-size: 12.5px;
            font-weight: 500;
            color: #475569;
        }

        .ntf-pagi-bar {
            padding: 10px 16px 14px;
            border-top: 1.5px solid #D5E5F7;
            background: #F8FBFF;
        }
    </style>

    <div class="ntf-shell">
        <div class="ntf-container">

            <!-- Breadcrumb -->
            <div class="ntf-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house mr-1"></i>Dashboard</a>
                <span>/</span>
                <span>System</span>
                <span>/</span>
                <span style="color:#0B2863;">Notification Center</span>
            </div>

            <!-- Flash Success Message -->
            @if(session('success'))
                <div class="ntf-flash">
                    <i class="fa-solid fa-circle-check" style="color:#16A34A;font-size:16px;" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Locked Master Header Banner -->
            <div class="ntf-banner">
                <svg class="ntf-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="ntf-banner-left">
                    <div class="ntf-banner-icon" aria-hidden="true">
                        <x-master-icon type="notifications" />
                    </div>
                    <div class="ntf-banner-divider" aria-hidden="true"></div>
                    <div style="min-width:0;">
                        <div class="ntf-title-row">
                            <h1 class="ntf-title">Notification Center</h1>
                            @if($unreadCount > 0)
                                <span class="ntf-status-pill is-unread">
                                    <i class="fa-solid fa-circle" style="font-size:7px;"></i>
                                    {{ $unreadCount }} Unread
                                </span>
                            @else
                                <span class="ntf-status-pill is-clear">
                                    <i class="fa-solid fa-check"></i>
                                    All Caught Up
                                </span>
                            @endif
                        </div>
                        <p class="ntf-subtitle">Real-time system alerts for Tenders, Stage evaluations, Bid security expiries, Bills, Cheques &amp; Budget releases.</p>
                    </div>
                </div>

                <div class="ntf-banner-actions">
                    @if($unreadCount > 0)
                        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                            @csrf
                            <button type="submit" class="ntf-btn ntf-btn-white">
                                <i class="fa-solid fa-check-double" style="color:#0052B4;"></i>
                                <span>Mark All as Read</span>
                            </button>
                        </form>
                    @endif

                    @if($readCount > 0)
                        <form action="{{ route('notifications.clear-read') }}" method="POST" data-confirm-delete="Are you sure you want to clear all read notifications?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ntf-btn ntf-btn-danger-outline">
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Clear Read</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- 4 Lock PDF Wave KPI Cards (Left Icon Box + Center Text) -->
            <div class="ntf-stats-grid">
                <a href="{{ route('notifications.index', ['status' => 'all', 'category' => 'all']) }}"
                   class="ntf-wave-kpi kpi-blue {{ $status === 'all' && $category === 'all' ? 'is-active' : '' }}">
                    <div class="ntf-wave-ico" aria-hidden="true"><i class="fa-solid fa-bell"></i></div>
                    <div class="ntf-wave-body">
                        <div class="ntf-stat-label">Total Notifications</div>
                        <div class="ntf-stat-val">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="ntf-stat-sub">All Recorded System Alerts</div>
                    </div>
                    <svg class="ntf-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </a>

                <a href="{{ route('notifications.index', ['status' => 'unread', 'category' => $category]) }}"
                   class="ntf-wave-kpi kpi-amber {{ $status === 'unread' ? 'is-active' : '' }}">
                    <div class="ntf-wave-ico" aria-hidden="true"><i class="fa-solid fa-envelope"></i></div>
                    <div class="ntf-wave-body">
                        <div class="ntf-stat-label" style="color:#B45309;">Unread Alerts</div>
                        <div class="ntf-stat-val" style="color:#B45309;">{{ str_pad((string) $unreadCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="ntf-stat-sub">Awaiting Review</div>
                    </div>
                    <svg class="ntf-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </a>

                <a href="{{ route('notifications.index', ['status' => 'read', 'category' => $category]) }}"
                   class="ntf-wave-kpi kpi-green {{ $status === 'read' ? 'is-active' : '' }}">
                    <div class="ntf-wave-ico" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="ntf-wave-body">
                        <div class="ntf-stat-label" style="color:#15803D;">Read Notifications</div>
                        <div class="ntf-stat-val" style="color:#15803D;">{{ str_pad((string) $readCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="ntf-stat-sub">Reviewed &amp; Cleared</div>
                    </div>
                    <svg class="ntf-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </a>

                <a href="{{ route('notifications.index', ['status' => $status, 'category' => 'alerts']) }}"
                   class="ntf-wave-kpi kpi-red {{ $category === 'alerts' ? 'is-active' : '' }}">
                    <div class="ntf-wave-ico" aria-hidden="true"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div class="ntf-wave-body">
                        <div class="ntf-stat-label" style="color:#B91C1C;">Urgent Alerts</div>
                        <div class="ntf-stat-val" style="color:#B91C1C;">{{ str_pad((string) $urgentCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="ntf-stat-sub">Deadlines &amp; High Priority</div>
                    </div>
                    <svg class="ntf-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </a>
            </div>

            <!-- Lock PDF Curved-Tab Notifications Feed -->
            <div class="ntf-lock-card">
                <div class="ntf-section-bar">
                    <div class="ntf-tab-group">
                        <div class="ntf-section-tab">
                            <span class="ntf-tab-ico"><i class="fa-solid fa-bell"></i></span>
                            <span>System Alerts &amp; Notifications Feed</span>
                        </div>
                        <svg class="ntf-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="ntf-bar-right">
                        <span style="font-size:12.5px;font-weight:700;color:#475569;">
                            Showing <strong style="color:#0B2863;">{{ number_format($notifications->total()) }}</strong> matching {{ Str::plural('alert', $notifications->total()) }}
                        </span>
                    </div>
                </div>

                <!-- Filters & Search Toolbar -->
                <div class="ntf-filter-bar">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                        <div class="ntf-status-group">
                            <a href="{{ route('notifications.index', ['status' => 'all', 'category' => $category, 'search' => $search]) }}"
                               class="ntf-status-tab {{ $status === 'all' ? 'is-active' : '' }}">
                                All ({{ $totalCount }})
                            </a>
                            <a href="{{ route('notifications.index', ['status' => 'unread', 'category' => $category, 'search' => $search]) }}"
                               class="ntf-status-tab {{ $status === 'unread' ? 'is-active' : '' }}">
                                Unread ({{ $unreadCount }})
                            </a>
                            <a href="{{ route('notifications.index', ['status' => 'read', 'category' => $category, 'search' => $search]) }}"
                               class="ntf-status-tab {{ $status === 'read' ? 'is-active' : '' }}">
                                Read ({{ $readCount }})
                            </a>
                        </div>

                        <div class="ntf-cat-group">
                            <a href="{{ route('notifications.index', ['status' => $status, 'category' => 'all', 'search' => $search]) }}"
                               class="ntf-cat-pill {{ $category === 'all' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-layer-group"></i>
                                <span>All Types</span>
                            </a>
                            <a href="{{ route('notifications.index', ['status' => $status, 'category' => 'tenders', 'search' => $search]) }}"
                               class="ntf-cat-pill {{ $category === 'tenders' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-file-contract"></i>
                                <span>Tenders &amp; CDR</span>
                            </a>
                            <a href="{{ route('notifications.index', ['status' => $status, 'category' => 'bills', 'search' => $search]) }}"
                               class="ntf-cat-pill {{ $category === 'bills' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                <span>Bills &amp; Invoices</span>
                            </a>
                            <a href="{{ route('notifications.index', ['status' => $status, 'category' => 'cheques', 'search' => $search]) }}"
                               class="ntf-cat-pill {{ $category === 'cheques' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-money-check-dollar"></i>
                                <span>Cheques</span>
                            </a>
                            <a href="{{ route('notifications.index', ['status' => $status, 'category' => 'alerts', 'search' => $search]) }}"
                               class="ntf-cat-pill is-alert {{ $category === 'alerts' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Urgent Alerts</span>
                            </a>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('notifications.index') }}" class="ntf-search-form">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <input type="hidden" name="category" value="{{ $category }}">
                        <div class="ntf-search-wrap">
                            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#64748B;font-size:12px;pointer-events:none;"></i>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search alerts, titles, details..." class="ntf-search-input">
                        </div>
                        <button type="submit" class="ntf-btn ntf-btn-primary" style="height:34px;padding:0 12px;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Search</span>
                        </button>
                    </form>
                </div>

                <!-- Notifications List / Empty State -->
                @if($notifications->count() > 0)
                    <div class="ntf-feed-wrap">
                        @foreach($notifications as $n)
                            @php
                                $data = $n->data;
                                $isUnread = is_null($n->read_at);
                                $level = in_array($data['level'] ?? 'info', ['info', 'success', 'warning', 'danger'], true)
                                    ? ($data['level'] ?? 'info')
                                    : 'info';
                                $lvlClass = 'lvl-' . $level;
                                $icoClass = match ($level) {
                                    'danger' => 'fa-triangle-exclamation',
                                    'warning' => 'fa-circle-exclamation',
                                    'success' => 'fa-circle-check',
                                    default => 'fa-circle-info',
                                };
                            @endphp

                            <div class="ntf-item-card {{ $lvlClass }} {{ $isUnread ? 'is-unread' : '' }}">
                                <div class="ntf-item-left">
                                    <div class="ntf-item-ico {{ $lvlClass }}" aria-hidden="true">
                                        <i class="fa-solid {{ $icoClass }}"></i>
                                    </div>

                                    <div style="min-width:0;flex:1;">
                                        <div class="ntf-item-meta">
                                            <span class="ntf-type-badge {{ $lvlClass }}">
                                                {{ str_replace('_', ' ', $data['type'] ?? 'Alert') }}
                                            </span>

                                            @if($isUnread)
                                                <span class="ntf-new-badge">
                                                    <i class="fa-solid fa-circle" style="font-size:6px;"></i>
                                                    New
                                                </span>
                                            @endif

                                            <span class="ntf-time-text">
                                                <i class="fa-regular fa-clock mr-1"></i>
                                                {{ $n->created_at->diffForHumans() }} ({{ $n->created_at->format('d M Y, h:i A') }})
                                            </span>
                                        </div>

                                        <h3 class="ntf-item-title">{{ $data['title'] ?? 'System Notification' }}</h3>
                                        @if(!empty($data['message']))
                                            <p class="ntf-item-msg">{{ $data['message'] }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="ntf-item-actions">
                                    @if(!empty($data['action_url']))
                                        <form action="{{ route('notifications.read', $n->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <button type="submit" class="ntf-btn ntf-btn-primary" style="height:32px;padding:0 13px;font-size:12px;">
                                                <span>{{ $data['action_text'] ?? 'View Details' }}</span>
                                                <i class="fa-solid fa-chevron-right" style="font-size:10.5px;"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($isUnread)
                                        <form action="{{ route('notifications.read', $n->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="stay" value="1">
                                            <button type="submit" title="Mark as read" class="ntf-circle-act ntf-circle-read">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('notifications.destroy', $n->id) }}" method="POST" style="margin:0;" data-confirm-delete="Are you sure you want to delete this notification?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete notification" class="ntf-circle-act ntf-circle-del">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($notifications->hasPages())
                        <div class="ntf-pagi-bar">
                            <x-erp-pagination :paginator="$notifications" label="notifications" />
                        </div>
                    @endif
                @else
                    <div class="ntf-empty">
                        <div class="ntf-empty-ico" aria-hidden="true">
                            <i class="fa-solid fa-bell-slash"></i>
                        </div>
                        <h3 class="ntf-empty-title">No Notifications Found</h3>
                        <p class="ntf-empty-sub">
                            @if($status === 'unread')
                                You have no unread notifications right now. Everything is up to date!
                            @else
                                No notifications match your current filter selection.
                            @endif
                        </p>
                        @if($status !== 'all' || $category !== 'all' || $search !== '')
                            <div style="margin-top:14px;">
                                <a href="{{ route('notifications.index') }}" class="ntf-btn ntf-btn-primary">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    <span>Reset Filters</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
