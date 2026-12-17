<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .tdl-page,
        .tdl-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            box-sizing: border-box;
        }
        .tdl-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .tdl-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --tdl-tab-w: 300px;
        }
        .tdl-shell {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .tdl-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0px 4px 12px rgba(0, 65, 130, 0.15);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .tdl-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .tdl-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) {
            .tdl-banner-secretariat { display: block; }
        }
        .tdl-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .tdl-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .tdl-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .tdl-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .tdl-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .tdl-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .tdl-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0052B4;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
            transition: background 0.12s ease, transform 0.12s ease;
        }
        .tdl-back-btn:hover { background: #EFF6FF; transform: translateY(-1px); }

        /* 2. LOCKED CURVED-TAB SECTIONS (Equal Blue Tabs) */
        .tdl-section {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .tdl-section-bar {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 16px;
            gap: 10px;
            flex-wrap: wrap;
        }
        .tdl-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
            max-width: 100%;
        }
        .tdl-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 20px;
            padding: 7px 14px;
            width: var(--tdl-tab-w, 300px);
            white-space: nowrap;
        }
        .tdl-tab-ico {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 17px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .tdl-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        @media (max-width: 640px) {
            .tdl-tab-group { width: 100%; }
            .tdl-section-tab { width: auto; flex: 1; }
        }
        .tdl-section-note {
            display: inline-flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            padding: 6px 0;
        }

        .tdl-form-body {
            padding: 18px 22px 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .tdl-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 24px;
        }
        @media (max-width: 720px) {
            .tdl-form-grid { grid-template-columns: 1fr; }
        }
        .tdl-field-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .tdl-field-icon {
            width: 40px;
            height: 40px;
            margin-top: 22px;
            border-radius: 10px;
            background: #EFF5FF;
            border: 1px solid #BFDBFE;
            color: #0866D9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 17px;
        }
        .tdl-field-box { flex: 1; min-width: 0; }
        .tdl-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 5px;
        }
        .tdl-req { color: #DC2626; }
        .tdl-input,
        .tdl-select,
        .tdl-textarea {
            width: 100%;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 500;
            color: #0F172A;
            outline: none;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            transition: border-color 0.14s ease, box-shadow 0.14s ease;
        }
        .tdl-input, .tdl-select { height: 40px; }
        .tdl-textarea { padding: 10px 12px; resize: vertical; line-height: 1.45; }
        .tdl-input:focus, .tdl-select:focus, .tdl-textarea:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.13);
        }
        .tdl-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
            cursor: pointer;
            font-weight: 600 !important;
        }
        .tdl-select option { font-weight: 600; }
        .tdl-error { font-size: 11.5px; font-weight: 600; color: #DC2626; margin-top: 4px; }

        /* Footer & Award Documents Style Save Button */
        .tdl-form-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 4px;
        }
        .tdl-footer-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .tdl-btn-save {
            height: 41px;
            padding: 0 20px;
            border-radius: 10px;
            background: linear-gradient(180deg, #008A20 0%, #006614 100%);
            border: 1.5px solid #22C55E;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 102, 20, 0.25);
            transition: filter 0.12s ease;
        }
        .tdl-btn-save:hover { filter: brightness(1.06); }
        .tdl-btn-save i { font-size: 17px; }
        .tdl-btn-sep {
            width: 1.5px;
            height: 18px;
            background: rgba(255, 255, 255, 0.65);
            display: inline-block;
            flex-shrink: 0;
        }
        .tdl-btn-add-another {
            height: 41px;
            padding: 0 20px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1.5px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.22);
        }
        .tdl-btn-add-another:hover { filter: brightness(1.06); }
        .tdl-btn-cancel {
            height: 41px;
            padding: 0 18px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            color: #0F172A;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            cursor: pointer;
        }
        .tdl-btn-cancel:hover { background: #F1F5F9; }

        .tdl-alert {
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }
        .tdl-alert-ok { background: #ECFDF5; border: 1px solid #86EFAC; color: #14532D; }
        .tdl-alert-warn { background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; }
    </style>

    @php
        $isEdit = !empty($todo);
        $currentCat = old('category', $todo?->category ?? '');
        if ($currentCat === 'bill_invoice') $currentCat = 'billing';
        elseif ($currentCat === 'quotation') $currentCat = 'follow_up';
        elseif ($currentCat === 'cheque_agpr') $currentCat = 'admin';

        $currentStatus = old('status', $todo?->effective_status ?? 'pending');
        if ($currentStatus === 'overdue') $currentStatus = 'pending';
    @endphp

    <div class="tdl-page">
        <div class="tdl-shell">

            {{-- 1. MASTER HEADER BANNER (Lock PDF Standard) --}}
            <div class="tdl-banner">
                <svg class="tdl-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="tdl-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
                        <path d="M120 12L120 6M120 12C100 12 86 24 84 42H156C154 24 140 12 120 12Z" stroke="#FFFFFF" stroke-width="2" fill="#FFFFFF" fill-opacity="0.2"/>
                        <rect x="82" y="42" width="76" height="6" fill="#FFFFFF" />
                        <rect x="88" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="102" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="118" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z" fill="#0066CC" />
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="tdl-banner-left">
                    <div class="tdl-banner-icon" aria-hidden="true">
                        <i class="fa-solid {{ $isEdit ? 'fa-pen-to-square' : 'fa-calendar-plus' }}"></i>
                    </div>
                    <div class="tdl-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="tdl-banner-title">{{ $isEdit ? 'Edit To-Do Task' : 'Create New To-Do Task' }}</h1>
                        <p class="tdl-banner-sub">{{ $isEdit ? 'Update task schedule, priority level, assignee & remarks' : 'Add a new activity, deadline, priority & responsible team member' }}</p>
                    </div>
                </div>

                <div class="tdl-banner-actions">
                    <a href="{{ route('todos.index') }}" class="tdl-back-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to To-Do List</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="tdl-alert tdl-alert-ok">
                    <i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="tdl-alert tdl-alert-warn">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i>{{ session('warning') }}
                </div>
            @endif

            <form method="POST" action="{{ $isEdit ? route('todos.update', $todo) : route('todos.store') }}" id="tdlTaskForm" style="display:flex; flex-direction:column; gap:16px;">
                @csrf
                @if($isEdit) @method('PUT') @endif

                {{-- SECTION 1: TASK INFORMATION & SCHEDULE --}}
                <div class="tdl-section">
                    <div class="tdl-section-bar">
                        <div class="tdl-tab-group">
                            <div class="tdl-section-tab">
                                <span class="tdl-tab-ico" aria-hidden="true">
                                    <i class="fa-solid {{ $isEdit ? 'fa-pen-to-square' : 'fa-plus' }}"></i>
                                </span>
                                <span>{{ $isEdit ? 'Edit Task Details' : 'Add New Task Details' }}</span>
                            </div>
                            <svg class="tdl-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <span class="tdl-section-note">Fields marked with <span style="color:#DC2626; margin:0 3px;">*</span> are required</span>
                    </div>

                    <div class="tdl-form-body">
                        <div class="tdl-form-grid">
                            {{-- 1. Task / Activity --}}
                            <div class="tdl-field-row">
                                <div class="tdl-field-icon" aria-hidden="true">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                </div>
                                <div class="tdl-field-box">
                                    <label class="tdl-label">Task / Activity <span class="tdl-req">*</span></label>
                                    <input type="text" name="title" maxlength="150" value="{{ old('title', $todo?->title) }}" placeholder="Enter task or activity title..." class="tdl-input" required oninput="tdlDirty=true;">
                                    @error('title')<div class="tdl-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- 2. Task Type --}}
                            <div class="tdl-field-row">
                                <div class="tdl-field-icon" aria-hidden="true">
                                    <i class="fa-solid fa-layer-group"></i>
                                </div>
                                <div class="tdl-field-box">
                                    <label class="tdl-label">Task Type <span class="tdl-req">*</span></label>
                                    <select name="category" class="tdl-select" required onchange="tdlDirty=true;">
                                        <option value="">Select Task Type...</option>
                                        @foreach($taskTypes as $k => $lbl)
                                            <option value="{{ $k }}" {{ $currentCat === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')<div class="tdl-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- 3. Priority --}}
                            <div class="tdl-field-row">
                                <div class="tdl-field-icon" aria-hidden="true">
                                    <i class="fa-solid fa-flag"></i>
                                </div>
                                <div class="tdl-field-box">
                                    <label class="tdl-label">Priority <span class="tdl-req">*</span></label>
                                    <select name="priority" class="tdl-select" required onchange="tdlDirty=true;">
                                        <option value="">Select Priority...</option>
                                        <option value="high" {{ old('priority', $todo?->priority) === 'high' ? 'selected' : '' }}>High</option>
                                        <option value="medium" {{ old('priority', $todo?->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="low" {{ old('priority', $todo?->priority) === 'low' ? 'selected' : '' }}>Low</option>
                                    </select>
                                    @error('priority')<div class="tdl-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- 4. Status --}}
                            <div class="tdl-field-row">
                                <div class="tdl-field-icon" aria-hidden="true">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </div>
                                <div class="tdl-field-box">
                                    <label class="tdl-label">Status <span class="tdl-req">*</span></label>
                                    <select name="status" class="tdl-select" required onchange="tdlDirty=true;">
                                        <option value="">Select Status...</option>
                                        <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ $currentStatus === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                    @error('status')<div class="tdl-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- 5. Due Date --}}
                            <div class="tdl-field-row">
                                <div class="tdl-field-icon" aria-hidden="true">
                                    <i class="fa-solid fa-calendar-days"></i>
                                </div>
                                <div class="tdl-field-box">
                                    <label class="tdl-label">Due Date <span class="tdl-req">*</span></label>
                                    <input type="date" name="due_date" id="tdlDueDate" value="{{ old('due_date', optional($todo?->due_date)->format('Y-m-d')) }}" class="tdl-input" required onchange="tdlDirty=true; tdlCheckPastDate(this.value);">
                                    <div id="tdlPastDateWarn" style="display:none; font-size:11.5px; font-weight:600; color:#B45309; margin-top:4px;">Warning: Selected due date is in the past; non-completed tasks will show as Overdue.</div>
                                    @error('due_date')<div class="tdl-error">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- 6. Assigned To --}}
                            <div class="tdl-field-row">
                                <div class="tdl-field-icon" aria-hidden="true">
                                    <i class="fa-solid fa-user-check"></i>
                                </div>
                                <div class="tdl-field-box">
                                    <label class="tdl-label">Assigned To</label>
                                    <select name="assigned_to" class="tdl-select" onchange="tdlDirty=true;">
                                        <option value="">Select User / Person...</option>
                                        @foreach($users as $u)
                                            <option value="{{ $u->id }}" {{ (string) old('assigned_to', $todo?->assigned_to) === (string) $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('assigned_to')<div class="tdl-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: DESCRIPTION & REMARKS --}}
                <div class="tdl-section">
                    <div class="tdl-section-bar">
                        <div class="tdl-tab-group">
                            <div class="tdl-section-tab">
                                <span class="tdl-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-file-lines"></i>
                                </span>
                                <span>Description &amp; Remarks</span>
                            </div>
                            <svg class="tdl-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <span class="tdl-section-note">Additional notes, instructions &amp; optional remarks</span>
                    </div>

                    <div class="tdl-form-body">
                        {{-- 7. Description / Details --}}
                        <div class="tdl-field-row">
                            <div class="tdl-field-icon" aria-hidden="true">
                                <i class="fa-solid fa-align-left"></i>
                            </div>
                            <div class="tdl-field-box">
                                <label class="tdl-label">Description / Details</label>
                                <textarea name="description" rows="3" placeholder="Enter task details, instructions or notes..." class="tdl-textarea" oninput="tdlDirty=true;">{{ old('description', $todo?->description) }}</textarea>
                                @error('description')<div class="tdl-error">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- 8. Remarks (Optional) --}}
                        <div class="tdl-field-row">
                            <div class="tdl-field-icon" aria-hidden="true">
                                <i class="fa-solid fa-comment-dots"></i>
                            </div>
                            <div class="tdl-field-box">
                                <label class="tdl-label">Remarks <span style="font-weight:500; color:#64748B;">(Optional)</span></label>
                                <textarea name="remarks" rows="2" placeholder="Enter remarks (if any)..." class="tdl-textarea" oninput="tdlDirty=true;">{{ old('remarks', $todo?->remarks) }}</textarea>
                                @error('remarks')<div class="tdl-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER ACTIONS --}}
                <div class="tdl-form-footer">
                    <button type="button" onclick="tdlCancel()" class="tdl-btn-cancel">
                        <i class="fa-solid fa-circle-xmark" style="color:#DC2626; font-size:16px;"></i>
                        <span>Cancel</span>
                    </button>

                    <div class="tdl-footer-right">
                        @if(!$isEdit)
                            <button type="submit" name="action" value="save_and_add" class="tdl-btn-add-another">
                                <i class="fa-solid fa-plus"></i>
                                <span>Save &amp; Add Another</span>
                            </button>
                        @endif

                        <button type="submit" name="action" value="save" class="tdl-btn-save">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span class="tdl-btn-sep" aria-hidden="true"></span>
                            <span>{{ $isEdit ? 'Update Task' : 'Save Task' }}</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script>
        var tdlDirty = false;
        function tdlCancel() {
            if (tdlDirty && !confirm('You have unsaved changes. Are you sure you want to leave?')) {
                return;
            }
            window.location.href = '{{ route('todos.index') }}';
        }
        function tdlCheckPastDate(val) {
            if (!val) return;
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            var picked = new Date(val + 'T00:00:00');
            document.getElementById('tdlPastDateWarn').style.display = (picked < today) ? 'block' : 'none';
        }
    </script>
</x-app-layout>
