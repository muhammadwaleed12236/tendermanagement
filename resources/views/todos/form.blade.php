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
            max-width: 1080px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }
        .tdl-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(105deg, #003A9B 0%, #0052B4 58%, #0284C7 100%);
            padding: 15px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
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
            position: relative;
            z-index: 2;
        }
        .tdl-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #FFFFFF;
            position: relative;
            z-index: 2;
        }

        .tdl-subbar {
            background: #EFF5FF;
            border-bottom: 1.5px solid #DBEAFE;
            padding: 12px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .tdl-subbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 800;
            color: #0B2863;
        }
        .tdl-subbar-badge {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #1565C0;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
        }
        .tdl-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #C5DAF4;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }
        .tdl-back-btn:hover { background: #F1F6FF; }

        .tdl-form-body {
            padding: 22px 24px 18px;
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
            width: 38px;
            height: 38px;
            margin-top: 22px;
            border-radius: 9px;
            background: #EFF5FF;
            border: 1px solid #BFDBFE;
            color: #0B2863;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
        }
        .tdl-input, .tdl-select { height: 40px; }
        .tdl-textarea { padding: 10px 12px; resize: vertical; }
        .tdl-input:focus, .tdl-select:focus, .tdl-textarea:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.14);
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
        }
        .tdl-error { font-size: 11.5px; font-weight: 600; color: #DC2626; margin-top: 4px; }

        .tdl-form-footer {
            background: #EFF5FF;
            border-top: 1.5px solid #DBEAFE;
            padding: 15px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .tdl-btn-save {
            height: 41px;
            padding: 0 22px;
            border-radius: 9px;
            background: linear-gradient(180deg, #16A34A 0%, #15803D 100%);
            border: 1px solid #166534;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }
        .tdl-btn-add-another {
            height: 41px;
            padding: 0 22px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }
        .tdl-btn-cancel {
            height: 41px;
            padding: 0 20px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: #0F172A;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            cursor: pointer;
        }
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

            <div class="tdl-banner">
                <div class="tdl-banner-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <rect x="3" y="4" width="18" height="17" rx="3"/>
                        <path d="M8 2v4M16 2v4M3 9h18M9 15l2 2 4-4"/>
                    </svg>
                </div>
                <h1 class="tdl-banner-title">To-Do List</h1>
                <svg class="tdl-banner-wave" viewBox="0 0 400 90" preserveAspectRatio="none">
                    <path d="M40 90 C130 20, 250 75, 400 10 L400 90 Z" fill="#38BDF8"/>
                </svg>
            </div>

            <div class="tdl-subbar">
                <div class="tdl-subbar-left">
                    <span class="tdl-subbar-badge">{{ $isEdit ? '✎' : '+' }}</span>
                    <span>{{ $isEdit ? 'Edit Task' : 'Add New Task' }}</span>
                </div>
                <a href="{{ route('todos.index') }}" class="tdl-back-btn">&larr; Back to To-Do List</a>
            </div>

            @if(session('success'))
                <div style="margin:14px 24px 0; background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:10px 15px; border-radius:9px; font-size:13px; font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div style="margin:14px 24px 0; background:#FFFBEB; border:1px solid #FDE68A; color:#92400E; padding:10px 15px; border-radius:9px; font-size:13px; font-weight:600;">
                    {{ session('warning') }}
                </div>
            @endif

            <form method="POST" action="{{ $isEdit ? route('todos.update', $todo) : route('todos.store') }}" id="tdlTaskForm">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div class="tdl-form-body">
                    <div class="tdl-form-grid">
                        {{-- 1. Task / Activity --}}
                        <div class="tdl-field-row">
                            <div class="tdl-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 3h6v2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3V3z"/></svg>
                            </div>
                            <div class="tdl-field-box">
                                <label class="tdl-label">Task / Activity <span class="tdl-req">*</span></label>
                                <input type="text" name="title" maxlength="150" value="{{ old('title', $todo?->title) }}" placeholder="Enter task or activity title..." class="tdl-input" required oninput="tdlDirty=true;">
                                @error('title')<div class="tdl-error">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- 2. Task Type --}}
                        <div class="tdl-field-row">
                            <div class="tdl-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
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
                            <div class="tdl-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M4 3v18h2v-7h12l-2.5-4.5L18 5H6V3H4z"/></svg>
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
                            <div class="tdl-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M21 12a9 9 0 1 1-3.2-6.9M21 4v5h-5"/></svg>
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
                            <div class="tdl-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v2H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zm12 7H5v10h14V9z"/></svg>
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
                            <div class="tdl-field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zm-7 8a7 7 0 0 1 14 0H5z"/></svg>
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

                    {{-- 7. Description / Details --}}
                    <div class="tdl-field-row">
                        <div class="tdl-field-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm2 10h8v2H8v-2zm0 4h8v2H8v-2z"/></svg>
                        </div>
                        <div class="tdl-field-box">
                            <label class="tdl-label">Description / Details</label>
                            <textarea name="description" rows="3" placeholder="Enter task details, instructions or notes..." class="tdl-textarea" oninput="tdlDirty=true;">{{ old('description', $todo?->description) }}</textarea>
                            @error('description')<div class="tdl-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- 8. Remarks (Optional) --}}
                    <div class="tdl-field-row">
                        <div class="tdl-field-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H8l-4 4V6a2 2 0 0 1 2-2zm3 5v2h10V9H7zm0 4v2h7v-2H7z"/></svg>
                        </div>
                        <div class="tdl-field-box">
                            <label class="tdl-label">Remarks <span style="font-weight:500; color:#64748B;">(Optional)</span></label>
                            <textarea name="remarks" rows="2" placeholder="Enter remarks (if any)..." class="tdl-textarea" oninput="tdlDirty=true;">{{ old('remarks', $todo?->remarks) }}</textarea>
                            @error('remarks')<div class="tdl-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="tdl-form-footer">
                    <button type="submit" name="action" value="save" class="tdl-btn-save">
                        <span>{{ $isEdit ? 'Update Task' : 'Save Task' }}</span>
                    </button>
                    @if(!$isEdit)
                        <button type="submit" name="action" value="save_and_add" class="tdl-btn-add-another">
                            <span>+ Save &amp; Add Another</span>
                        </button>
                    @endif
                    <button type="button" onclick="tdlCancel()" class="tdl-btn-cancel">
                        <span style="color:#DC2626; font-weight:800;">&times;</span>
                        <span>Cancel</span>
                    </button>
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
