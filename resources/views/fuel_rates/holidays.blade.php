<x-app-layout>
    <style>
        .hl-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 16px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
        }
        .hl-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) { font-style: normal !important; }
        .hl-shell { max-width: 1400px; margin: 0 auto; display: flex; flex-direction: column; gap: 14px; }
        .hl-master-banner {
            width: 100%; min-height: 84px; padding: 14px 22px; border-radius: 14px; border: 2px solid #fff;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16); position: relative; overflow: hidden;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;
        }
        .hl-banner-waves { position: absolute; right: 0; top: 0; bottom: 0; width: 520px; max-width: 65%; pointer-events: none; z-index: 1; }
        .hl-banner-icon {
            width: 46px; height: 46px; border-radius: 11px; background: #FFFFFF; border: 1.5px solid #DBEAFE;
            color: #0052B4; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            font-size: 20px; box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .hl-hbtn-white {
            background: #FFFFFF; border: 1.5px solid rgba(255, 255, 255, 0.9); color: #0B2863; border-radius: 9px;
            padding: 8px 14px; font-size: 12.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px;
            text-decoration: none; box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }
        .hl-hbtn-white:hover { background: #EFF6FF; }
        .hl-main-grid {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; align-items: start;
        }
        @media (min-width: 1024px) {
            .hl-main-grid { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); }
        }
        .hl-form-grid {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 12px;
        }
        @media (min-width: 640px) {
            .hl-form-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        .hl-card { background: #fff; border: 2px solid #1565C0; border-radius: 14px; box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10); overflow: hidden; }
        .hl-section-bar { background: #F5F8FE; border-bottom: 2px solid #1565C0; display: flex; align-items: stretch; justify-content: space-between; min-height: 42px; overflow: hidden; }
        .hl-curved-tab {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #fff;
            font-size: 13px; font-weight: 800; white-space: nowrap;
        }
        .hl-tab-ico {
            width: 26px; height: 26px; border-radius: 50%; background: #FFFFFF; color: #0866D9;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 11.5px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.18);
        }
        .hl-input {
            width: 100%; height: 36px; border: 1.5px solid #9DC0EC; border-radius: 9px;
            padding: 0 10px; font-size: 12.5px; font-weight: 600; color: #0F172A; background: #fff;
        }
        .tr-table-wrap { border: 1.5px solid #5B9BD5; border-radius: 14px; padding: 5px; overflow-x: auto; background: #fff; }
        .tr-table { width: 100%; border-collapse: separate; border-spacing: 3px 3px; text-align: center; }
        .tr-table th { background: #E3F2FD; padding: 8px 8px; font-size: 12px; font-weight: 700; color: #111827; border: 1px solid #C5DDF7; border-radius: 7px; white-space: nowrap; }
        .tr-table td { background: #FFFFFF; padding: 7px 8px; font-size: 12px; font-weight: 500; color: #111827; border: 1px solid #E3F2FD; border-radius: 6px; vertical-align: middle; text-align: center; }
        .tr-act-btn { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; }
        .tr-act-edit { background: #FEF9C3; color: #B45309; }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 5px; text-align: center; }
        .cal-cell { height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; }
        .cal-sat { background: #DBEAFE; color: #1D4ED8; }
        .cal-sun { background: #FEF3C7; color: #B45309; }
        .cal-hol { background: #DC2626; color: #FFFFFF; box-shadow: 0 2px 6px rgba(220,38,38,0.3); }
    </style>

    @php
        $offDays = $fuelSettings['weekly_off_days'] ?? ['Saturday', 'Sunday'];
    @endphp

    <div class="hl-page">
        <div class="hl-shell">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i> <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex items-center gap-2 text-xs font-bold text-blue-800">
                <a href="{{ route('dashboard') }}" class="hover:underline"><i class="fa-solid fa-house mr-1"></i>Home</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('fuel-rates.index') }}" class="hover:underline">Fuel Management</a>
                <span class="text-slate-400">/</span>
                <span class="text-[#0B2863]">Manage Holidays</span>
            </div>

            <div class="hl-master-banner">
                <svg class="hl-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="flex items-center gap-3.5 relative z-10">
                    <div class="hl-banner-icon" aria-hidden="true">
                        <x-master-icon type="fuel_holidays" />
                    </div>
                    <div class="w-0.5 h-9 bg-white/55"></div>
                    <div>
                        <h1 class="text-xl font-extrabold text-white m-0">Manage Holidays</h1>
                        <p class="text-xs text-[#DCEEFF] m-0">Add and Manage Holidays, Weekends and Leave for Fuel Rate / Transaction Settings</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 relative z-10">
                    <a href="{{ route('fuel-rates.index') }}" class="hl-hbtn-white">
                        <i class="fa-solid fa-arrow-left text-blue-700"></i> Daily Fuel Rates
                    </a>
                    <a href="{{ route('fuel-rates.settings') }}" class="hl-hbtn-white">
                        <i class="fa-solid fa-gear text-blue-700"></i> Settings
                    </a>
                </div>
            </div>

            <div class="hl-main-grid">
                <!-- Left Column: Add Form + Holiday List -->
                <div class="space-y-4">
                    <div class="hl-card">
                        <div class="hl-section-bar">
                            <div class="flex items-stretch">
                                <div class="hl-curved-tab">
                                    <span class="hl-tab-ico"><i class="fa-solid fa-calendar-plus"></i></span>
                                    <span>Add Holiday / Leave</span>
                                </div>
                                <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                            </div>
                        </div>
                        <form action="{{ route('fuel-rates.holidays.store') }}" method="POST" class="p-4 space-y-3">
                            @csrf
                            <div class="hl-form-grid">
                                <div>
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Date <span class="text-red-600">*</span></label>
                                    <input type="date" name="holiday_date" id="hl_date" required value="{{ old('holiday_date', date('Y-m-d')) }}" class="hl-input">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Type <span class="text-red-600">*</span></label>
                                    <select name="holiday_name" id="hl_name" required class="hl-input">
                                        <option value="Holiday">Holiday</option>
                                        <option value="Gazetted Holiday">Gazetted Holiday</option>
                                        <option value="Special Leave">Special Leave</option>
                                        <option value="Weekly Off">Weekly Off</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Remarks</label>
                                    <input type="text" name="remarks" id="hl_remarks" placeholder="e.g. Christmas Holiday" class="hl-input">
                                </div>
                            </div>
                            <div class="flex items-center justify-center gap-3 pt-1">
                                <button type="submit" style="height:36px;padding:0 18px;border-radius:9px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);color:#FFF;font-size:12.5px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                                    <i class="fa-solid fa-plus"></i> Add Holiday
                                </button>
                                <button type="reset" style="height:36px;padding:0 16px;border-radius:9px;background:#EFF5FD;border:1.5px solid #C7D9F2;color:#0B2863;font-size:12.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                                    <i class="fa-solid fa-rotate-right"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="hl-card">
                        <div class="hl-section-bar">
                            <div class="flex items-stretch">
                                <div class="hl-curved-tab">
                                    <span class="hl-tab-ico"><i class="fa-solid fa-list-ul"></i></span>
                                    <span>Holiday List</span>
                                </div>
                                <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                            </div>
                            <div class="px-3 flex items-center gap-2 flex-wrap">
                                <form method="GET" action="{{ route('fuel-rates.holidays') }}" class="flex items-center gap-1.5" style="margin:0;">
                                    <div class="relative">
                                        <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10.5px]"></i>
                                        <input type="text" name="search" value="{{ $search }}" placeholder="Search..." style="height:29px;border-radius:8px;border:1.5px solid #9DC0EC;padding:0 8px 0 24px;font-size:11.5px;font-weight:600;">
                                    </div>
                                </form>
                                @if(Auth::user()?->isAdmin() && $holidays->count() > 0)
                                    <button type="button"
                                            class="erp-bulk-del-btn"
                                            style="height:29px;padding:0 11px;font-size:11px;border-radius:8px;"
                                            data-erp-bulk-btn
                                            data-target="#fuelHolidaysTable"
                                            data-action="{{ route('fuel-rates.holidays.bulk-destroy') }}"
                                            data-label="holiday date(s)">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span class="erp-bulk-btn-label">Bulk Delete</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="p-3.5 space-y-3">
                            <div class="tr-table-wrap">
                                <table id="fuelHolidaysTable" class="tr-table">
                                    <thead>
                                        <tr>
                                            <th class="erp-bulk-cell" style="display:none;width:40px;">
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                            </th>
                                            <th style="width:64px;white-space:nowrap;">Sr. No.</th>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Remarks</th>
                                            <th>Added On</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $srStart = $holidays->firstItem() ? ($holidays->firstItem() - 1) : 0; @endphp
                                        @forelse($holidays as $idx => $h)
                                            @php
                                                $dayName = $h->rate_date->format('l');
                                                $badgeClass = $dayName === 'Saturday'
                                                    ? 'bg-blue-100 text-blue-700 border-blue-200'
                                                    : ($dayName === 'Sunday' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-red-100 text-red-700 border-red-200');
                                            @endphp
                                            <tr>
                                                <td class="erp-bulk-cell" style="display:none;">
                                                    <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $h->id }}">
                                                </td>
                                                <td class="font-semibold">{{ str_pad((string) ($srStart + $idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="font-semibold whitespace-nowrap">{{ $h->rate_date->format('d-m-Y') }}</td>
                                                <td>
                                                    <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $badgeClass }}">
                                                        {{ in_array($dayName, $offDays, true) ? 'Weekly Off' : 'Holiday' }}
                                                    </span>
                                                </td>
                                                <td>{{ $h->remarks ?: '-' }}</td>
                                                <td class="whitespace-nowrap text-[11px]">{{ $h->created_at?->format('d-m-Y h:i A') }}</td>
                                                <td>
                                                    <div class="inline-flex items-center gap-1.5">
                                                        <button type="button" onclick="editHolidayForm('{{ $h->rate_date->toDateString() }}', @js($h->remarks ?? ''))" class="tr-act-btn tr-act-edit" title="Edit">
                                                            <i class="fa-solid fa-pen text-[11px]"></i>
                                                        </button>
                                                        <form action="{{ route('fuel-rates.holidays.destroy', $h) }}" method="POST"
                                                              onsubmit="return window.confirmDelete(this, 'Remove this holiday date?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="tr-act-btn tr-act-delete" title="Delete">
                                                                <i class="fa-solid fa-trash-can text-[12px]"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td data-base-colspan="6" colspan="6" class="py-6 text-slate-500">No holidays added yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <x-erp-pagination :paginator="$holidays" label="entries" />
                        </div>
                    </div>
                </div>

                <!-- Right Column: Live Accurate Holiday Calendar & Note -->
                <div class="space-y-4">
                    <div class="hl-card">
                        <div class="hl-section-bar">
                            <div class="flex items-stretch">
                                <div class="hl-curved-tab">
                                    <span class="hl-tab-ico"><i class="fa-solid fa-calendar"></i></span>
                                    <span>Holiday Calendar</span>
                                </div>
                                <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                            </div>
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <button type="button" onclick="shiftHlCal(-1)" class="w-8 h-8 rounded-lg border border-blue-200 bg-blue-50 font-black cursor-pointer">&lsaquo;</button>
                                <span id="hl_cal_title" class="text-sm font-extrabold text-[#0B2863]"></span>
                                <button type="button" onclick="shiftHlCal(1)" class="w-8 h-8 rounded-lg border border-blue-200 bg-blue-50 font-black cursor-pointer">&rsaquo;</button>
                            </div>
                            <div class="cal-grid text-[11px] font-extrabold text-slate-600 pb-1 border-b border-slate-100">
                                <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                            </div>
                            <div id="hl_cal_grid" class="cal-grid"></div>
                            <div class="flex items-center justify-center gap-4 pt-2 border-t border-slate-100 text-xs font-bold flex-wrap">
                                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-600"></span> Saturday</span>
                                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Sunday</span>
                                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-600"></span> Holiday</span>
                                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-600"></span> Working Override</span>
                            </div>
                        </div>
                    </div>

                    <div class="hl-card">
                        <div class="hl-section-bar">
                            <div class="flex items-stretch">
                                <div class="hl-curved-tab">
                                    <span class="hl-tab-ico"><i class="fa-solid fa-circle-info"></i></span>
                                    <span>Important Note</span>
                                </div>
                                <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                            </div>
                        </div>
                        <div class="p-4 flex items-start gap-3 text-xs font-semibold text-slate-700 leading-relaxed">
                            <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0"><i class="fa-solid fa-info"></i></span>
                            <p class="m-0">On selected holidays and weekly offs, fuel rates will not be added in bills or transactions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const holidayMap = @json($allHolidayDates);
        const workingOverrideSet = new Set(@json($workingOverrideDates ?? []));
        const hlWeeklyOffs = @json($offDays);
        let hlCalYear = new Date().getFullYear();
        let hlCalMonth = new Date().getMonth();

        function editHolidayForm(isoDate, remarks) {
            document.getElementById('hl_date').value = isoDate;
            document.getElementById('hl_remarks').value = remarks;
            document.getElementById('hl_remarks').focus();
        }

        function shiftHlCal(d) {
            hlCalMonth += d;
            if (hlCalMonth < 0) { hlCalMonth = 11; hlCalYear--; }
            if (hlCalMonth > 11) { hlCalMonth = 0; hlCalYear++; }
            renderHlCal();
        }

        function renderHlCal() {
            const first = new Date(hlCalYear, hlCalMonth, 1);
            document.getElementById('hl_cal_title').textContent = first.toLocaleString('en-US', { month: 'long', year: 'numeric' });
            const startDow = first.getDay();
            const daysInMonth = new Date(hlCalYear, hlCalMonth + 1, 0).getDate();
            let html = '';
            for (let i = 0; i < startDow; i++) html += `<div class="cal-cell"></div>`;
            for (let d = 1; d <= daysInMonth; d++) {
                const iso = `${hlCalYear}-${String(hlCalMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                const dayName = new Date(hlCalYear, hlCalMonth, d).toLocaleString('en-US', { weekday: 'long' });
                const hol = holidayMap[iso];
                const isWkOverride = workingOverrideSet.has(iso);
                let cls = 'cal-cell text-slate-800 bg-slate-50';
                let title = '';
                if (hol) {
                    cls = 'cal-cell cal-hol';
                    title = hol.remarks || 'Holiday';
                } else if (isWkOverride) {
                    cls = 'cal-cell bg-emerald-100 text-emerald-800 border border-emerald-400';
                    title = 'Working Day (Override)';
                } else if (dayName === 'Saturday' || (hlWeeklyOffs.includes(dayName) && dayName !== 'Sunday')) {
                    cls = 'cal-cell cal-sat';
                } else if (dayName === 'Sunday' || hlWeeklyOffs.includes(dayName)) {
                    cls = 'cal-cell cal-sun';
                }
                html += `<div class="${cls}" title="${title}">${d}</div>`;
            }
            document.getElementById('hl_cal_grid').innerHTML = html;
        }
        document.addEventListener('DOMContentLoaded', renderHlCal);
    </script>
</x-app-layout>
