<x-app-layout>
    @php
        $offDays = $fuelSettings['weekly_off_days'] ?? ['Saturday', 'Sunday'];
        $excludeHolidays = (bool) ($fuelSettings['exclude_holidays_from_billing'] ?? true);
        $autoMarkOff = (bool) ($fuelSettings['auto_mark_off_days'] ?? true);
        $defFuel = $fuelSettings['default_fuel_type'] ?? 'Petrol';
        $allWeekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    @endphp

    <style>
        .fs-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 16px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
        }
        .fs-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) { font-style: normal !important; }
        .fs-shell { max-width: 1400px; margin: 0 auto; display: flex; flex-direction: column; gap: 14px; }
        .fs-master-banner {
            width: 100%; min-height: 84px; padding: 14px 22px; border-radius: 14px; border: 2px solid #fff;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16); position: relative; overflow: hidden;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;
        }
        .fs-banner-waves { position: absolute; right: 0; top: 0; bottom: 0; width: 520px; max-width: 65%; pointer-events: none; z-index: 1; }
        .fs-banner-icon {
            width: 46px; height: 46px; border-radius: 11px; background: #FFFFFF; border: 1.5px solid #DBEAFE;
            color: #0052B4; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            font-size: 20px; box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .fs-hbtn-white {
            background: #FFFFFF; border: 1.5px solid rgba(255, 255, 255, 0.9); color: #0B2863; border-radius: 9px;
            padding: 8px 14px; font-size: 12.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 7px;
            text-decoration: none; box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }
        .fs-hbtn-white:hover { background: #EFF6FF; }
        .fs-row-2col {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; align-items: stretch;
        }
        .fs-row-cal {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; align-items: stretch;
        }
        .fs-row-gen {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; align-items: stretch;
        }
        @media (min-width: 1024px) {
            .fs-row-2col { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }
            .fs-row-cal { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }
            .fs-row-gen { grid-template-columns: minmax(0, 8fr) minmax(0, 4fr); }
        }
        .fs-weekdays-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px; font-size: 12.5px; font-weight: 700;
        }
        @media (min-width: 640px) {
            .fs-weekdays-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .fs-holiday-fields {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 10px;
        }
        @media (min-width: 640px) {
            .fs-holiday-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .fs-general-grid {
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 16px; align-items: center;
        }
        @media (min-width: 768px) {
            .fs-general-grid { grid-template-columns: minmax(0, 1.2fr) minmax(0, 1.1fr) auto auto; justify-content: space-between; align-items: center; }
        }
        .fs-card { background: #fff; border: 2px solid #1565C0; border-radius: 14px; box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10); overflow: hidden; display: flex; flex-direction: column; }
        .fs-section-bar { background: #F5F8FE; border-bottom: 2px solid #1565C0; display: flex; align-items: stretch; justify-content: space-between; min-height: 42px; overflow: hidden; }
        .fs-curved-tab {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #fff;
            font-size: 13px; font-weight: 800; white-space: nowrap;
        }
        .fs-tab-ico {
            width: 26px; height: 26px; border-radius: 50%; background: #FFFFFF; color: #0866D9;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 11.5px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.18);
        }
        .fs-input { width: 100%; height: 36px; border: 1.5px solid #9DC0EC; border-radius: 9px; padding: 0 10px; font-size: 12.5px; font-weight: 600; color: #0F172A; background: #fff; }
        .tr-table-wrap { border: 1.5px solid #5B9BD5; border-radius: 14px; padding: 5px; overflow-x: auto; background: #fff; }
        .tr-table { width: 100%; border-collapse: separate; border-spacing: 3px 3px; text-align: center; }
        .tr-table th { background: #E3F2FD; padding: 8px; font-size: 12px; font-weight: 700; color: #111827; border: 1px solid #C5DDF7; border-radius: 7px; white-space: nowrap; }
        .tr-table td { background: #FFFFFF; padding: 7px 8px; font-size: 12px; font-weight: 500; color: #111827; border: 1px solid #E3F2FD; border-radius: 6px; vertical-align: middle; text-align: center; }
        .tr-act-btn { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 5px; text-align: center; }
        .cal-cell { height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; }
        .cal-sat { background: #DBEAFE; color: #1D4ED8; }
        .cal-sun { background: #FEF3C7; color: #B45309; }
        .cal-hol { background: #DC2626; color: #FFFFFF; }

        /* Clean Lock PDF Pill Toggle Switch */
        .fs-switch {
            position: relative;
            display: inline-block;
            width: 38px;
            height: 21px;
            flex-shrink: 0;
        }
        .fs-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .fs-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #CBD5E1;
            border-radius: 9999px;
            transition: .2s;
        }
        .fs-slider::before {
            position: absolute;
            content: "";
            height: 15px;
            width: 15px;
            left: 3px;
            bottom: 3px;
            background-color: #FFFFFF;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.25);
            transition: .2s;
        }
        .fs-switch input:checked + .fs-slider {
            background-color: #0866D9;
        }
        .fs-switch input:checked + .fs-slider::before {
            transform: translateX(17px);
        }
    </style>

    <div class="fs-page">
        <div class="fs-shell">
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
                <span class="text-[#0B2863]">Settings</span>
            </div>

            <div class="fs-master-banner">
                <svg class="fs-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="flex items-center gap-3.5 relative z-10">
                    <div class="fs-banner-icon" aria-hidden="true">
                        <x-master-icon type="fuel_settings" />
                    </div>
                    <div class="w-0.5 h-9 bg-white/55"></div>
                    <div>
                        <h1 class="text-xl font-extrabold text-white m-0">Settings</h1>
                        <p class="text-xs text-[#DCEEFF] m-0">Manage Weekly Offs, Holidays &amp; Fuel System Preferences</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 relative z-10">
                    <a href="{{ route('fuel-rates.index') }}" class="fs-hbtn-white">
                        <i class="fa-solid fa-arrow-left text-blue-700"></i> Daily Fuel Rates
                    </a>
                    <a href="{{ route('fuel-rates.holidays') }}" class="fs-hbtn-white">
                        <i class="fa-solid fa-calendar-day text-red-600"></i> Manage Holidays
                    </a>
                </div>
            </div>

            <!-- Row 1: Weekly Off Days + Add Holiday -->
            <div class="fs-row-2col">
                <div class="fs-card">
                    <div class="fs-section-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab">
                                <span class="fs-tab-ico"><i class="fa-solid fa-calendar-check"></i></span>
                                <span>Weekly Off Days</span>
                            </div>
                            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                        <div class="px-3 flex items-center">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500 text-white text-[11px] font-bold">&check; Active</span>
                        </div>
                    </div>
                    <form action="{{ route('fuel-rates.settings.save') }}" method="POST" class="p-4 space-y-3.5 flex-1 flex flex-col justify-between">
                        @csrf
                        <input type="hidden" name="scope" value="weekly_off">
                        <div class="space-y-3">
                            <div class="text-xs font-extrabold text-[#0B2863]">Select Weekly Off Days (Leaves)</div>
                            <div class="fs-weekdays-grid">
                                @foreach($allWeekdays as $day)
                                    <label class="inline-flex items-center gap-2 cursor-pointer {{ in_array($day, $offDays, true) ? 'text-blue-700' : 'text-slate-700' }}">
                                        <input type="checkbox" name="weekly_off_days[]" value="{{ $day }}"
                                               onchange="updateOffDaysPreview()"
                                               {{ in_array($day, $offDays, true) ? 'checked' : '' }} class="accent-blue-600 rounded">
                                        <span>{{ $day }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="rounded-xl bg-blue-50 border border-blue-200 px-3 py-2 text-xs font-bold text-[#0B2863] flex items-center gap-2">
                                <i class="fa-solid fa-circle-info text-blue-600"></i>
                                <span>Selected Off Days: <span id="selected_off_days_txt">{{ count($offDays) ? implode(', ', $offDays) : 'None' }}</span></span>
                            </div>
                        </div>
                        <div class="flex justify-end pt-1">
                            <button type="submit" style="height:36px;padding:0 18px;border-radius:9px;background:#0866D9;color:#FFF;font-size:12.5px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                                <i class="fa-solid fa-floppy-disk"></i> Save Settings
                            </button>
                        </div>
                    </form>
                </div>

                <div class="fs-card">
                    <div class="fs-section-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab">
                                <span class="fs-tab-ico"><i class="fa-solid fa-plus"></i></span>
                                <span>Add Holiday</span>
                            </div>
                            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <form action="{{ route('fuel-rates.holidays.store') }}" method="POST" class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                        @csrf
                        <div class="space-y-3">
                            <div class="fs-holiday-fields">
                                <div>
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Holiday Date:</label>
                                    <input type="date" name="holiday_date" required value="{{ date('Y-m-d') }}" class="fs-input">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Holiday Name:</label>
                                    <input type="text" name="holiday_name" required placeholder="e.g. Christmas Holiday" class="fs-input">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Remarks (Optional):</label>
                                <input type="text" name="remarks" placeholder="e.g. National Holiday" class="fs-input">
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button type="submit" style="height:36px;padding:0 16px;border-radius:9px;background:#0866D9;color:#FFF;font-size:12.5px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                                <i class="fa-solid fa-plus"></i> Add Holiday
                            </button>
                            <button type="reset" style="height:36px;padding:0 14px;border-radius:9px;background:#EFF5FD;border:1.5px solid #C7D9F2;color:#0B2863;font-size:12.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Row 2: Holiday Calendar & Unified Holiday List -->
            <div class="fs-row-cal">
                <div class="fs-card">
                    <div class="fs-section-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab">
                                <span class="hl-tab-ico fs-tab-ico"><i class="fa-solid fa-calendar"></i></span>
                                <span>Holiday Calendar</span>
                            </div>
                            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <button type="button" onclick="shiftFsCal(-1)" class="w-7 h-7 rounded border border-blue-200 bg-blue-50 font-black cursor-pointer">&lsaquo;</button>
                            <span id="fs_cal_title" class="text-sm font-extrabold text-[#0B2863]"></span>
                            <button type="button" onclick="shiftFsCal(1)" class="w-7 h-7 rounded border border-blue-200 bg-blue-50 font-black cursor-pointer">&rsaquo;</button>
                        </div>
                        <div class="cal-grid text-[11px] font-extrabold text-slate-600">
                            <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                        </div>
                        <div id="fs_cal_grid" class="cal-grid"></div>
                        <div class="flex items-center justify-center gap-3.5 pt-2 border-t border-slate-100 text-[11px] font-bold flex-wrap">
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Saturday</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Sunday</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-red-600"></span> Holiday</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Working Override</span>
                        </div>
                    </div>
                </div>

                <div class="fs-card">
                    <div class="fs-section-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab">
                                <span class="fs-tab-ico"><i class="fa-solid fa-calendar-day"></i></span>
                                <span>Holiday List</span>
                            </div>
                            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <div class="p-3.5">
                        <div class="tr-table-wrap">
                            <table class="tr-table">
                                <thead>
                                    <tr>
                                        <th style="width:64px;white-space:nowrap;">Sr. No.</th>
                                        <th>Date</th>
                                        <th>Holiday Name / Remarks</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($holidays as $idx => $h)
                                        <tr>
                                            <td class="font-semibold">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td class="font-semibold whitespace-nowrap">{{ $h->rate_date->format('d-m-Y') }}</td>
                                            <td>{{ $h->remarks ?: 'Holiday' }}</td>
                                            <td>
                                                <form action="{{ route('fuel-rates.holidays.destroy', $h) }}" method="POST"
                                                      onsubmit="return window.confirmDelete(this, 'Remove this holiday entry?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tr-act-btn tr-act-delete"><i class="fa-solid fa-trash-can text-[12px]"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="py-6 text-slate-500">No holidays configured yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: General Settings + Important Note -->
            <div class="fs-row-gen">
                <div class="fs-card">
                    <div class="fs-section-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab">
                                <span class="fs-tab-ico"><i class="fa-solid fa-sliders"></i></span>
                                <span>General Settings</span>
                            </div>
                            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <form action="{{ route('fuel-rates.settings.save') }}" method="POST"
                          data-confirm="Save all fuel management settings?" data-confirm-variant="confirm"
                          class="p-4 fs-general-grid text-xs flex-1">
                        @csrf
                        <input type="hidden" name="scope" value="general">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2 font-extrabold text-[#0B2863]">
                                <span>Exclude Holidays from Billing:</span>
                                <label class="fs-switch">
                                    <input type="checkbox" name="exclude_holidays_from_billing" value="1"
                                           onchange="document.getElementById('lbl_excl_state').textContent = this.checked ? 'On' : 'Off'"
                                           {{ $excludeHolidays ? 'checked' : '' }}>
                                    <span class="fs-slider"></span>
                                </label>
                            </div>
                            <div class="text-[11px] font-bold text-[#0B2863]">
                                Status: <span id="lbl_excl_state" class="text-blue-700">{{ $excludeHolidays ? 'On' : 'Off' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500">Holidays &amp; weekly off days will not be added in bills.</div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2 font-extrabold text-[#0B2863]">
                                <span>Auto Mark Off Days:</span>
                                <label class="fs-switch">
                                    <input type="checkbox" name="auto_mark_off_days" value="1"
                                           onchange="document.getElementById('lbl_auto_state').textContent = this.checked ? 'On' : 'Off'"
                                           {{ $autoMarkOff ? 'checked' : '' }}>
                                    <span class="fs-slider"></span>
                                </label>
                            </div>
                            <div class="text-[11px] font-bold text-[#0B2863]">
                                Auto Lock: <span id="lbl_auto_state" class="text-blue-700">{{ $autoMarkOff ? 'On' : 'Off' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500">Selected weekly off days are locked automatically.</div>
                        </div>

                        <div class="flex flex-col items-start">
                            <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1.5">Default Fuel Type:</label>
                            <div class="relative inline-flex items-center" style="width:128px;">
                                <i class="fa-solid fa-gas-pump pointer-events-none" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#0B2863;font-size:13px;z-index:2;"></i>
                                <select name="default_fuel_type" class="fs-input" style="width:128px;height:36px;padding:0 26px 0 31px;font-weight:800;font-size:13px;color:#0F172A;">
                                    <option value="Petrol" {{ $defFuel === 'Petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="Diesel" {{ $defFuel === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="CNG" {{ $defFuel === 'CNG' ? 'selected' : '' }}>CNG</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" style="height:38px;padding:0 18px;border-radius:9px;background:linear-gradient(180deg,#16A34A 0%,#15803D 100%);color:#FFF;font-size:12.5px;font-weight:700;border:none;cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:6px;">
                                <i class="fa-solid fa-floppy-disk"></i> Save All Settings
                            </button>
                        </div>
                    </form>
                </div>

                <div class="fs-card">
                    <div class="fs-section-bar">
                        <div class="flex items-stretch">
                            <div class="fs-curved-tab">
                                <span class="fs-tab-ico"><i class="fa-solid fa-circle-info"></i></span>
                                <span>Important Note</span>
                            </div>
                            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" style="margin-left:-1px;"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <div class="p-4 text-xs font-semibold text-slate-700 space-y-2.5 flex-1 flex flex-col justify-center">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                            <span>On selected holidays and weekly offs, fuel rates will not be added in bills or transactions.</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                            <span>You can add multiple holidays throughout the year.</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                            <span>Changes will be applied immediately after saving.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const fsHolMap = @json($allHolidayDates);
        const fsWorkingOverrideSet = new Set(@json($workingOverrideDates ?? []));
        const fsWeeklyOffs = @json($offDays);
        let fsCalY = new Date().getFullYear(), fsCalM = new Date().getMonth();

        function updateOffDaysPreview() {
            const vals = Array.from(document.querySelectorAll('input[name="weekly_off_days[]"]:checked')).map(c => c.value);
            document.getElementById('selected_off_days_txt').textContent = vals.length ? vals.join(', ') : 'None';
        }
        function shiftFsCal(d) {
            fsCalM += d;
            if (fsCalM < 0) { fsCalM = 11; fsCalY--; }
            if (fsCalM > 11) { fsCalM = 0; fsCalY++; }
            renderFsCal();
        }
        function renderFsCal() {
            const first = new Date(fsCalY, fsCalM, 1);
            document.getElementById('fs_cal_title').textContent = first.toLocaleString('en-US', { month: 'long', year: 'numeric' });
            const startDow = first.getDay();
            const days = new Date(fsCalY, fsCalM + 1, 0).getDate();
            let html = '';
            for (let i = 0; i < startDow; i++) html += `<div class="cal-cell"></div>`;
            for (let d = 1; d <= days; d++) {
                const iso = `${fsCalY}-${String(fsCalM + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                const dayName = new Date(fsCalY, fsCalM, d).toLocaleString('en-US', { weekday: 'long' });
                const hol = fsHolMap[iso];
                const isWkOverride = fsWorkingOverrideSet.has(iso);
                let cls = 'cal-cell text-slate-800 bg-slate-50';
                let title = '';
                if (hol) {
                    cls = 'cal-cell cal-hol';
                    title = hol.remarks || 'Holiday';
                } else if (isWkOverride) {
                    cls = 'cal-cell bg-emerald-100 text-emerald-800 border border-emerald-400';
                    title = 'Working Day (Override)';
                } else if (dayName === 'Saturday' || (fsWeeklyOffs.includes(dayName) && dayName !== 'Sunday')) {
                    cls = 'cal-cell cal-sat';
                } else if (dayName === 'Sunday' || fsWeeklyOffs.includes(dayName)) {
                    cls = 'cal-cell cal-sun';
                }
                html += `<div class="${cls}" title="${title}">${d}</div>`;
            }
            document.getElementById('fs_cal_grid').innerHTML = html;
        }
        document.addEventListener('DOMContentLoaded', renderFsCal);
    </script>
</x-app-layout>
