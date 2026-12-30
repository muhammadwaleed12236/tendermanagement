@php
    $data = $widget['data'] ?? ['kind' => 'table', 'headers' => [], 'rows' => [], 'empty' => 'No Data Found'];
    $kind = $data['kind'] ?? 'table';
    $viewUrl = \Illuminate\Support\Facades\Route::has($widget['route'] ?? 'dashboard')
        ? route($widget['route'])
        : url('/dashboard');
    $delaySec = number_format(0.12 + ($slotIndex * 0.06), 2, '.', '');
@endphp

<div class="dash-lock-card dash-animate-enter" style="animation-delay:{{ $delaySec }}s;">
    <div class="dash-section-bar">
        <div class="dash-tab-left">
            <div class="dash-curved-tab">
                <span class="dash-tab-ico"><i class="{{ $widget['icon'] ?? 'fa-solid fa-cube' }}"></i></span>
                <span>{{ $widget['title'] }}</span>
            </div>
            <svg width="26" height="46" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
            </svg>
        </div>

        <div class="dash-section-right">
            <a href="{{ $viewUrl }}" class="dash-view-btn">
                <span>View All</span>
                <i class="fa-solid fa-caret-right"></i>
            </a>
        </div>
    </div>

    @if($kind === 'todo_list')
        @php
            $tStats = $data['stats'] ?? ['total' => 0, 'completed' => 0, 'in_progress' => 0, 'overdue' => 0];
            $tRows = $data['rows'] ?? collect();
        @endphp
        <div class="dash-todo-kpis">
            <div class="dash-mini-kpi is-blue">
                <span class="dash-mini-ico" style="background:linear-gradient(180deg,#1E88E5 0%,#0866D9 100%);"><i class="fa-solid fa-clipboard-list"></i></span>
                <div class="dash-mini-meta">
                    <div class="dash-mini-lbl" title="Total Tasks">Total Tasks</div>
                    <div class="dash-mini-val text-[#0B2863]" data-dash-count="{{ $tStats['total'] }}">
                        {{ str_pad((string) $tStats['total'], 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>

            <div class="dash-mini-kpi is-green">
                <span class="dash-mini-ico" style="background:linear-gradient(180deg,#22C55E 0%,#15803D 100%);"><i class="fa-solid fa-check"></i></span>
                <div class="dash-mini-meta">
                    <div class="dash-mini-lbl" title="Completed">Completed</div>
                    <div class="dash-mini-val text-[#15803D]" data-dash-count="{{ $tStats['completed'] }}">
                        {{ str_pad((string) $tStats['completed'], 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>

            <div class="dash-mini-kpi is-amber">
                <span class="dash-mini-ico" style="background:linear-gradient(180deg,#FBBF24 0%,#D97706 100%);"><i class="fa-solid fa-hourglass-half"></i></span>
                <div class="dash-mini-meta">
                    <div class="dash-mini-lbl" title="In Progress">In Progress</div>
                    <div class="dash-mini-val text-[#B45309]" data-dash-count="{{ $tStats['in_progress'] }}">
                        {{ str_pad((string) $tStats['in_progress'], 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>

            <div class="dash-mini-kpi is-red">
                <span class="dash-mini-ico" style="background:linear-gradient(180deg,#EF4444 0%,#DC2626 100%);"><i class="fa-solid fa-calendar-xmark"></i></span>
                <div class="dash-mini-meta">
                    <div class="dash-mini-lbl" title="Overdue">Overdue</div>
                    <div class="dash-mini-val text-[#DC2626]" data-dash-count="{{ $tStats['overdue'] }}">
                        {{ str_pad((string) $tStats['overdue'], 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-table-pad">
            <div class="dash-table-box">
                <table class="dash-table dash-table-advance">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th style="text-align:left;padding-left:10px;">Task / Activity</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tRows as $idx => $todo)
                            @php
                                $prio = strtolower((string) ($todo->priority ?? 'medium'));
                                $prioColor = match ($prio) {
                                    'urgent', 'high' => '#DC2626',
                                    'medium' => '#0866D9',
                                    default => '#0D9488',
                                };
                                $isOverdue = $todo->status !== 'completed' && $todo->due_date && $todo->due_date->isPast();
                                $statusText = $todo->status === 'completed'
                                    ? 'Completed'
                                    : ($isOverdue ? 'Overdue' : ($todo->status === 'in_progress' ? 'In Progress' : 'Pending'));
                                $statusStyle = match ($statusText) {
                                    'Completed' => 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;',
                                    'Overdue' => 'background:#FEE2E2;color:#DC2626;border:1px solid #FCA5A5;',
                                    'In Progress' => 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;',
                                    default => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;',
                                };
                                $todoRemPayload = [
                                    'heading' => $isOverdue ? 'Overdue Task' : 'Upcoming Task',
                                    'message' => $todo->title,
                                    'dueDate' => $todo->due_date ? $todo->due_date->format('d M Y') : 'No due date',
                                    'primaryUrl' => route('todos.edit', $todo),
                                    'primaryText' => 'View Task',
                                    'secondaryText' => 'Snooze',
                                ];
                            @endphp
                            <tr>
                                <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="dash-td-trunc" style="text-align:left;padding-left:10px;font-weight:700;color:#0B2863;max-width:190px;cursor:pointer;" title="{{ $todo->title }}"
                                    onclick='window.erpPopup.reminder(@json($todoRemPayload))'>
                                    {{ $todo->title }}
                                </td>
                                <td style="font-weight:700;color:{{ $prioColor }};">
                                    <i class="fa-solid fa-angles-right text-[10px] mr-0.5"></i>{{ ucfirst($prio) }}
                                </td>
                                <td style="font-size:12px;">{{ $todo->due_date ? $todo->due_date->format('d-M-Y') : '-' }}</td>
                                <td>
                                    <span class="dash-badge" style="{{ $statusStyle }}">{{ $statusText }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:24px;color:#64748B;">No Tasks Found In To-Do List</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($kind === 'budget_utilization')
        @php
            $bSum = $data['summary'] ?? ['utilized' => 0, 'remaining' => 0, 'utilization_pct' => 0];
            $wCirc = 2 * pi() * 58;
            $wDashLen = ($bSum['utilization_pct'] / 100) * $wCirc;
        @endphp
        <div class="dash-budget-body">
            <div class="dash-budget-top">
                <div class="dash-donut-box">
                    <svg width="196" height="196" viewBox="0 0 156 156" style="transform: rotate(-90deg);filter:drop-shadow(0 6px 16px rgba(14,165,233,0.32));">
                        <defs>
                            <linearGradient id="budgetRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#16A34A"/>
                                <stop offset="55%" stop-color="#22C55E"/>
                                <stop offset="100%" stop-color="#FACC15"/>
                            </linearGradient>
                            <linearGradient id="budgetTrackGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#CFE2F7"/>
                                <stop offset="50%" stop-color="#E7F1FD"/>
                                <stop offset="100%" stop-color="#BDD7F5"/>
                            </linearGradient>
                        </defs>
                        <circle cx="78" cy="78" r="56" fill="none" stroke="url(#budgetTrackGrad)" stroke-width="25"/>
                        <circle cx="78" cy="78" r="56" fill="none"
                                stroke="url(#budgetRingGrad)"
                                stroke-width="25"
                                stroke-linecap="round"
                                stroke-dasharray="{{ number_format($wCirc, 2, '.', '') }}"
                                stroke-dashoffset="{{ number_format($wCirc - $wDashLen, 2, '.', '') }}"/>
                    </svg>
                    <div class="dash-donut-center">
                        <div class="dash-donut-pct" style="font-size:25px;font-weight:900;color:#0B2863;line-height:1.1;">{{ number_format($bSum['utilization_pct'], 2) }}%</div>
                        <div class="dash-donut-sub" style="font-size:12.5px;font-weight:800;color:#475569;margin-top:3px;">Utilization</div>
                    </div>
                </div>

                <div class="dash-budget-cards">
                    <div class="dash-budget-stat">
                        <span class="dash-mini-ico" style="background:linear-gradient(180deg,#22C55E 0%,#15803D 100%);width:48px;height:48px;font-size:20px;border-radius:12px;"><i class="fa-solid fa-money-bill-trend-up"></i></span>
                        <div class="min-w-0 flex-1">
                            <div class="dash-budget-lbl" style="font-size:13.5px;font-weight:800;color:#334155;">Utilized Amount</div>
                            <div class="dash-budget-val" style="font-size:23px;font-weight:900;color:#0B2863;margin-top:3px;">PKR {{ number_format($bSum['utilized'], 0) }}</div>
                        </div>
                    </div>

                    <div class="dash-budget-stat">
                        <span class="dash-mini-ico" style="background:linear-gradient(180deg,#FBBF24 0%,#EA580C 100%);width:48px;height:48px;font-size:20px;border-radius:12px;"><i class="fa-solid fa-piggy-bank"></i></span>
                        <div class="min-w-0 flex-1">
                            <div class="dash-budget-lbl" style="font-size:13.5px;font-weight:800;color:#334155;">Remaining Budget</div>
                            <div class="dash-budget-val" style="font-size:23px;font-weight:900;color:#DC2626;margin-top:3px;">PKR {{ number_format($bSum['remaining'], 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dash-progress-row">
                <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                    <span style="width:32px;height:32px;border-radius:9px;background:linear-gradient(180deg,#38BDF8 0%,#0866D9 100%);color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-size:15px;box-shadow:0 3px 8px rgba(8,102,217,0.3);">
                        <i class="fa-solid fa-bullseye"></i>
                    </span>
                    <span class="dash-progress-lbl" style="font-size:13.5px;font-weight:800;color:#0B2863;line-height:1.2;">
                        Budget Vs Utilization (Overall)
                    </span>
                </div>

                <div class="dash-progress-track">
                    <div class="dash-progress-fill" style="width: {{ min(100, $bSum['utilization_pct']) }}%;"></div>
                </div>

                <strong class="dash-progress-lbl" style="font-size:18px;font-weight:900;color:#0B2863;flex-shrink:0;">{{ number_format($bSum['utilization_pct'], 2) }}%</strong>
            </div>
        </div>
    @else
        @if($kind === 'kpis_table' && !empty($data['kpis']))
            <div class="dash-todo-kpis" style="grid-template-columns:repeat({{ min(4, count($data['kpis'])) }}, minmax(0, 1fr));">
                @foreach($data['kpis'] as $kpi)
                    <div class="dash-mini-kpi {{ $kpi['cls'] ?? 'is-blue' }}">
                        <span class="dash-mini-ico" style="background:{{ $kpi['bg'] }};"><i class="{{ $kpi['icon'] }}"></i></span>
                        <div class="dash-mini-meta">
                            <div class="dash-mini-lbl" title="{{ $kpi['label'] }}">{{ $kpi['label'] }}</div>
                            <div class="dash-mini-val" style="font-size:15px;color:{{ $kpi['valColor'] ?? '#0B2863' }};">{{ $kpi['value'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="dash-table-pad" @if($kind !== 'kpis_table') style="padding-top:14px;" @endif>
            <div class="dash-table-box">
                <table class="dash-table dash-table-advance">
                    <thead>
                        <tr>
                            @foreach($data['headers'] ?? [] as $h)
                                <th @if(str_contains($h, 'Department') || str_contains($h, 'Company') || str_contains($h, 'Description') || str_contains($h, 'Bank') || str_contains($h, 'Title') || str_contains($h, 'Backup') || str_contains($h, 'User')) style="text-align:left;padding-left:10px;" @endif>{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['rows'] ?? [] as $row)
                            <tr>
                                @foreach($row as $cell)
                                    <td class="{{ !empty($cell['trunc']) ? 'dash-td-trunc' : '' }}"
                                        style="{{ !empty($cell['align']) && $cell['align'] === 'left' ? 'text-align:left;padding-left:10px;' : '' }}{{ $cell['style'] ?? '' }}"
                                        @if(!empty($cell['trunc'])) title="{{ $cell['text'] ?? '' }}" @endif>
                                        @if(!empty($cell['badge']))
                                            <span class="dash-badge" style="{{ $cell['badge_style'] ?? '' }}">{{ $cell['badge'] }}</span>
                                        @elseif(!empty($cell['url']))
                                            <a href="{{ $cell['url'] }}" style="{{ $cell['style'] ?? 'color:#0866D9;font-weight:800;text-decoration:none;' }}text-decoration:none;">{{ $cell['text'] }}</a>
                                        @else
                                            {{ $cell['text'] ?? '-' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ max(1, count($data['headers'] ?? [])) }}" style="padding:24px;color:#64748B;">
                                    {{ $data['empty'] ?? 'No Records Found' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
