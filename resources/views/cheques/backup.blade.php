@component('cheques._layout', [
    'title' => 'Data Backup & Restore',
    'subtitle' => 'Create, download, restore and schedule automated Cheque Management database backups',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Cheque List',
])
    @slot('icon')
        <x-master-icon type="data_backup" />
    @endslot

    <!-- Top 4 Quick Action Cards (7 Colorful ERP Data Backup Dashboard) -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
        <form action="{{ route('cheques.backup.create') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="width:100%;text-align:left;padding:14px 16px;border-radius:14px;border:2px solid #173870;background:linear-gradient(180deg,#FFFFFF 0%,#EAF0FA 100%);display:flex;align-items:center;gap:12px;cursor:pointer;box-shadow:0 4px 10px rgba(15,23,42,0.06);">
                <div style="width:44px;height:44px;border-radius:12px;background:#1565C0;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <div>
                    <div style="font-size:14px;font-weight:800;color:#0b2863;">Create New Backup</div>
                    <div style="font-size:11px;font-weight:600;color:#475569;">Take full cheque data snapshot now</div>
                </div>
            </button>
        </form>

        @php $latestFile = $files->first()['name'] ?? null; @endphp
        <a href="{{ $latestFile ? route('cheques.backup.download', $latestFile) : '#backup-history' }}"
           style="text-decoration:none;padding:14px 16px;border-radius:14px;border:2px solid #315D32;background:linear-gradient(180deg,#FFFFFF 0%,#EDF5E9 100%);display:flex;align-items:center;gap:12px;box-shadow:0 4px 10px rgba(15,23,42,0.06);">
            <div style="width:44px;height:44px;border-radius:12px;background:#16A34A;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                <i class="fa-solid fa-download"></i>
            </div>
            <div>
                <div style="font-size:14px;font-weight:800;color:#1B4332;">Download Backup</div>
                <div style="font-size:11px;font-weight:600;color:#475569;">Download latest backup file</div>
            </div>
        </a>

        <a href="#restore-section"
           style="text-decoration:none;padding:14px 16px;border-radius:14px;border:2px solid #B94E00;background:linear-gradient(180deg,#FFFFFF 0%,#FFF0DF 100%);display:flex;align-items:center;gap:12px;box-shadow:0 4px 10px rgba(15,23,42,0.06);">
            <div style="width:44px;height:44px;border-radius:12px;background:#EA580C;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                <i class="fa-solid fa-rotate-left"></i>
            </div>
            <div>
                <div style="font-size:14px;font-weight:800;color:#7C2D12;">Restore Backup</div>
                <div style="font-size:11px;font-weight:600;color:#475569;">Restore from a previous backup</div>
            </div>
        </a>

        <a href="#auto-settings-section"
           style="text-decoration:none;padding:14px 16px;border-radius:14px;border:2px solid #0866D9;background:linear-gradient(180deg,#FFFFFF 0%,#EFF6FF 100%);display:flex;align-items:center;gap:12px;box-shadow:0 4px 10px rgba(15,23,42,0.06);">
            <div style="width:44px;height:44px;border-radius:12px;background:#0866D9;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                <i class="fa-solid fa-gear"></i>
            </div>
            <div>
                <div style="font-size:14px;font-weight:800;color:#0B2863;">Backup Settings</div>
                <div style="font-size:11px;font-weight:600;color:#475569;">Configure automatic backup</div>
            </div>
        </a>
    </div>

    <!-- Main Split: History + Summary/Settings -->
    <div style="display:grid;grid-template-columns:1fr;gap:14px;">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            <!-- Left 8 Cols: Backup History + Restore -->
            <div class="lg:col-span-8 space-y-4">
                <div id="backup-history" class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-blue">
                                <span class="chq-tab-ico"><i class="fa-solid fa-clock-rotate-left"></i></span>
                                <span>Backup History</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                        <span style="font-size:11.5px;font-weight:800;background:#DBEAFE;border:1px solid #93C5FD;color:#0052B4;padding:3px 11px;border-radius:9999px;">{{ $files->count() }} Saved Files</span>
                    </div>
                    <div class="chq-card-body">
                        <div class="tr-table-wrap">
                            <table class="chq-table-navy">
                                <thead>
                                    <tr>
                                        <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                        <th>Backup File Name</th>
                                        <th>Backup Date &amp; Time</th>
                                        <th>File Size</th>
                                        <th>Type</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($files as $idx => $f)
                                        <tr>
                                            <td class="font-bold">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td class="font-semibold">{{ $f['name'] }}</td>
                                            <td class="whitespace-nowrap">{{ $f['datetime'] }}</td>
                                            <td>{{ $f['size_human'] }}</td>
                                            <td>
                                                <span style="padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:{{ $f['type'] === 'Manual' ? '#DBEAFE' : '#DCFCE7' }};color:{{ $f['type'] === 'Manual' ? '#1D4ED8' : '#15803D' }};">
                                                    {{ $f['type'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <div style="display:inline-flex;align-items:center;gap:5px;">
                                                    <a href="{{ route('cheques.backup.download', $f['name']) }}" title="Download" class="tr-act-btn tr-act-view">
                                                        <i class="fa-solid fa-download text-[11px]"></i>
                                                    </a>
                                                    <form method="POST" action="{{ route('cheques.backup.restore') }}" data-confirm="Restore batches from {{ $f['name'] }}?" data-confirm-variant="warning" style="display:inline;">
                                                        @csrf
                                                        <input type="hidden" name="backup_file" value="{{ $f['name'] }}">
                                                        <button type="submit" title="Restore" class="tr-act-btn tr-act-print"><i class="fa-solid fa-rotate-left text-[11px]"></i></button>
                                                    </form>
                                                    <form method="POST" action="{{ route('cheques.backup.destroy', $f['name']) }}" onsubmit="return window.confirmDelete(this, 'Delete backup {{ $f['name'] }}?')" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Delete" class="tr-act-btn tr-act-delete"><i class="fa-solid fa-trash-can text-[11px]"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" style="padding:22px;color:#64748b;">No backups created yet. Click <strong>Create New Backup</strong> above to save your first snapshot.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Restore from Backup Card -->
                <div id="restore-section" class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-blue">
                                <span class="chq-tab-ico"><i class="fa-solid fa-rotate-left"></i></span>
                                <span>Restore from Backup</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <div class="chq-card-body space-y-3">
                        <div style="padding:10px 14px;border-radius:10px;background:#FEFCE8;border:1.5px solid #FDE047;color:#854D0E;font-size:12px;font-weight:700;display:flex;align-items:center;gap:10px;">
                            <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base"></i>
                            <span>Note: Restoring a backup will update/replace matching cheque batches from the selected snapshot. Create a fresh backup first.</span>
                        </div>
                        <form action="{{ route('cheques.backup.restore') }}" method="POST" data-confirm="Proceed restoring from selected backup?" data-confirm-variant="warning"
                              style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                            @csrf
                            <label class="chq-label" style="margin:0;">Select Backup File:</label>
                            <select name="backup_file" class="chq-input" style="flex:1;min-width:240px;">
                                @forelse($files as $f)
                                    <option value="{{ $f['name'] }}">{{ $f['name'] }} ({{ $f['datetime'] }})</option>
                                @empty
                                    <option value="">No backup files available</option>
                                @endforelse
                            </select>
                            <button type="submit" class="chq-btn chq-btn-blue" {{ $files->isEmpty() ? 'disabled' : '' }}>
                                <i class="fa-solid fa-rotate"></i> Restore Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right 4 Cols: Backup Summary + Auto Settings -->
            <div class="lg:col-span-4 space-y-4">
                <div class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-blue">
                                <span class="chq-tab-ico"><i class="fa-solid fa-chart-simple"></i></span>
                                <span>Backup Summary</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <div class="chq-card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#fff 0%,#EAF0FA 100%);border-color:#173870;text-align:center;">
                            <div style="font-size:12px;font-weight:700;color:#173870;">Total Backups</div>
                            <div style="font-size:20px;font-weight:900;color:#0b2863;margin-top:4px;">{{ str_pad((string) $summary['total_backups'], 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#fff 0%,#EDF5E9 100%);border-color:#315D32;text-align:center;">
                            <div style="font-size:12px;font-weight:700;color:#315D32;">Last Backup</div>
                            <div style="font-size:12px;font-weight:800;color:#0b2863;margin-top:6px;">{{ $summary['last_backup'] }}</div>
                        </div>
                        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#fff 0%,#FFF0DF 100%);border-color:#B94E00;text-align:center;">
                            <div style="font-size:12px;font-weight:700;color:#B94E00;">Latest Size</div>
                            <div style="font-size:16px;font-weight:900;color:#0b2863;margin-top:4px;">{{ $summary['latest_size'] }}</div>
                        </div>
                        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#fff 0%,#E8F6FE 100%);border-color:#0284C7;text-align:center;">
                            <div style="font-size:12px;font-weight:700;color:#0369A1;">Total Size</div>
                            <div style="font-size:16px;font-weight:900;color:#0b2863;margin-top:4px;">{{ $summary['total_size'] }}</div>
                        </div>
                    </div>
                </div>

                <div id="auto-settings-section" class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-blue">
                                <span class="chq-tab-ico"><i class="fa-solid fa-sliders"></i></span>
                                <span>Automatic Backup Settings</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                        </div>
                    </div>
                    <form action="{{ route('cheques.backup.settings') }}" method="POST" class="chq-card-body space-y-3">
                        @csrf
                        <label style="display:flex;align-items:center;justify-content:space-between;font-size:12.5px;font-weight:700;cursor:pointer;">
                            <span>Automatic Backup</span>
                            <input type="checkbox" name="auto_enabled" value="1" {{ !empty($settings['auto_enabled']) ? 'checked' : '' }} class="accent-emerald-600 w-4 h-4">
                        </label>
                        <div>
                            <label class="chq-label">Backup Frequency</label>
                            <select name="frequency" class="chq-input">
                                @foreach(['Daily', 'Weekly', 'Monthly'] as $freq)
                                    <option value="{{ $freq }}" {{ ($settings['frequency'] ?? 'Daily') === $freq ? 'selected' : '' }}>{{ $freq }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="chq-label">Backup Time</label>
                            <input type="time" name="backup_time" value="{{ $settings['backup_time'] ?? '23:00' }}" class="chq-input">
                        </div>
                        <div>
                            <label class="chq-label">Retention (Keep Backups)</label>
                            <select name="retention_days" class="chq-input">
                                @foreach(['15 Days', '30 Days', '60 Days', '90 Days'] as $ret)
                                    <option value="{{ $ret }}" {{ ($settings['retention_days'] ?? '30 Days') === $ret ? 'selected' : '' }}>{{ $ret }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="chq-btn chq-btn-green" style="width:100%;">
                            <i class="fa-solid fa-floppy-disk"></i> Save Settings
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div style="padding:10px 16px;border-radius:10px;background:#EFF6FF;border:1.5px solid #BFDBFE;font-size:12px;font-weight:700;color:#0b2863;display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-circle-info text-blue-600"></i>
        <span>Best Practice: Create regular backups and keep at least 30 days of backup history for financial data safety.</span>
    </div>
@endcomponent
