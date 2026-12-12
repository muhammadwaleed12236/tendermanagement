@props([
    'title' => 'Cheque Details & Deductions Registry',
    'subtitle' => null,
    'periodLabel' => null,
    'backUrl' => null,
    'backLabel' => null,
])

<x-app-layout>
    <style>
        .chq-page-wrap {
            background: #eef4fb;
            min-height: calc(100vh - 64px);
            padding: 16px 20px 36px;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #0f172a;
        }
        .chq-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .chq-topbar {
            background: linear-gradient(90deg, #093270 0%, #154ca0 60%, #1d5ec2 100%);
            color: #ffffff;
            border-radius: 10px;
            padding: 12px 18px;
            box-shadow: 0 6px 16px rgba(9, 50, 112, 0.16);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .chq-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .chq-topbar-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .chq-topbar-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.01em;
            line-height: 1.25;
            color: #ffffff;
            margin: 0;
        }
        .chq-topbar-sub {
            font-size: 11.5px;
            font-weight: 500;
            color: #cfe1ff;
            margin: 2px 0 0;
        }
        .chq-topbar-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .chq-top-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #dbe6f4;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .15s ease;
        }
        .chq-top-pill:hover {
            background: #f1f5f9;
        }
        .chq-top-pill-glass {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.28);
            text-decoration: none;
            white-space: nowrap;
            transition: background .15s ease;
        }
        .chq-top-pill-glass:hover {
            background: rgba(255, 255, 255, 0.24);
        }
        .chq-section-card {
            background: #ffffff;
            border: 1px solid #c9dcf5;
            border-radius: 11px;
            box-shadow: 0 2px 10px rgba(15, 41, 74, 0.05);
            overflow: hidden;
        }
        .chq-section-bar {
            background: linear-gradient(90deg, #0d62d9 0%, #2f7ef2 100%);
            color: #ffffff;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .chq-section-bar-purple {
            background: linear-gradient(90deg, #6d28d9 0%, #8b5cf6 100%);
            color: #ffffff;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .chq-section-bar-navy {
            background: linear-gradient(90deg, #093270 0%, #14499b 100%);
            color: #ffffff;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .chq-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 9999px;
            background: #ffffff;
            color: #0d62d9;
            font-size: 11.5px;
            font-weight: 900;
            flex-shrink: 0;
        }
        .chq-card-body {
            padding: 14px 16px;
        }
        .chq-kpi-grid-7 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        @media (min-width: 768px) {
            .chq-kpi-grid-7 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        @media (min-width: 1200px) {
            .chq-kpi-grid-7 { grid-template-columns: repeat(7, minmax(0, 1fr)); }
        }
        .chq-kpi-grid-6 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        @media (min-width: 768px) {
            .chq-kpi-grid-6 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 1150px) {
            .chq-kpi-grid-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        }
        .chq-kpi-grid-5 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        @media (min-width: 768px) {
            .chq-kpi-grid-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 1100px) {
            .chq-kpi-grid-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        }
        .chq-kpi-box {
            border-radius: 10px;
            padding: 12px 12px;
            border: 1px solid #dbe6f4;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(15, 41, 74, 0.04);
        }
        .chq-page-wrap select {
            appearance: auto !important;
            -webkit-appearance: auto !important;
            background-image: none !important;
            padding-right: 20px;
        }
        .chq-input {
            width: 100%;
            height: 35px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
        }
        .chq-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }
        .chq-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .chq-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #ffffff !important;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.12);
            transition: filter .15s ease, transform .1s ease;
        }
        .chq-btn:hover { filter: brightness(0.93); }
        .chq-btn-green { background: #16a34a !important; }
        .chq-btn-emerald { background: #0f766e !important; }
        .chq-btn-blue { background: #0d62d9 !important; }
        .chq-btn-purple { background: #7c3aed !important; }
        .chq-btn-orange { background: #ea580c !important; }
        .chq-btn-amber { background: #f59e0b !important; color: #ffffff !important; }
        .chq-btn-navy { background: #0a3678 !important; }
        .chq-btn-red { background: #dc2626 !important; }
        .chq-btn-gray { background: #64748b !important; }
        .chq-btn-light {
            background: #f1f5f9 !important;
            color: #1e293b !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: none;
        }
        .chq-table-navy {
            width: 100%;
            border-collapse: collapse;
        }
        .chq-table-navy thead th {
            background: #0a3678;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            padding: 9px 10px;
            border-right: 1px solid rgba(255, 255, 255, 0.14);
            border-bottom: 1px solid #072656;
            white-space: nowrap;
        }
        .chq-table-navy thead th:last-child {
            border-right: none;
        }
        .chq-table-navy tbody tr {
            background: #ffffff;
        }
        .chq-table-navy tbody tr:nth-child(even) {
            background: #f8fbff;
        }
        .chq-table-navy tbody tr:hover {
            background: #eef5ff;
        }
        .chq-table-navy tbody td {
            padding: 8px 10px;
            font-size: 12px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #e8eef6;
            vertical-align: middle;
        }
        .chq-table-navy tfoot td {
            background: #eef4fb;
            font-weight: 800;
            padding: 9px 10px;
            font-size: 12px;
            border-top: 2px solid #94a3b8;
            border-right: 1px solid #dce6f2;
        }
        .chq-net-cell {
            background: #fef9c3 !important;
            color: #713f12 !important;
            font-weight: 800;
        }
        .chq-grid-input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 4px 6px;
            font-size: 12px;
            background: #ffffff;
        }
        .chq-grid-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.14);
        }
        .chq-bottom-5 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        @media (min-width: 900px) {
            .chq-bottom-5 {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }
        @media print {
            .no-print, nav, header { display: none !important; }
            .chq-page-wrap { background: #ffffff !important; padding: 0 !important; }
            .chq-section-card { box-shadow: none !important; border-color: #cbd5e1 !important; }
            .chq-table-navy thead th, .chq-section-bar, .chq-section-bar-purple, .chq-section-bar-navy {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .chq-net-cell {
                background: #fef9c3 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <div class="chq-page-wrap">
        <div class="chq-container">
            <!-- Top Reference Header Bar (No 6-pill sub-navigation strip; exact per-screen controls) -->
            <div class="chq-topbar no-print">
                <div class="chq-topbar-left">
                    <div class="chq-topbar-icon">
                        @if(isset($icon))
                            {{ $icon }}
                        @else
                            <svg style="width:20px;height:20px;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <h1 class="chq-topbar-title">{{ $title }}</h1>
                        @if($subtitle)
                            <p class="chq-topbar-sub">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>

                <div class="chq-topbar-right">
                    @isset($headerRight)
                        {{ $headerRight }}
                    @endisset

                    @if($periodLabel)
                        <span class="chq-top-pill">
                            <svg style="width:14px;height:14px;color:#0d62d9;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Period: {{ $periodLabel }}</span>
                        </span>
                    @endif

                    @if($backUrl && $backLabel)
                        <a href="{{ $backUrl }}" class="chq-top-pill-glass">&larr; {{ $backLabel }}</a>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="no-print" style="padding:10px 14px;border-radius:9px;background:#ecfdf5;border:1px solid #6ee7b7;color:#065f46;font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;">
                    <svg style="width:18px;height:18px;color:#059669;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="no-print" style="padding:10px 14px;border-radius:9px;background:#fff1f2;border:1px solid #fda4af;color:#9f1239;font-size:13px;font-weight:600;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</x-app-layout>
