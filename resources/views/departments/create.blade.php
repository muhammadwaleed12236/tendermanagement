@php
    $isEdit = isset($department);
    $formAction = $isEdit ? route('departments.update', $department) : route('departments.store');
    $backUrl = $backUrl ?? route('departments.index');
@endphp

<x-app-layout>
    <style>
        .dcf-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .dcf-container {
            max-width: 1120px;
            margin: 0 auto;
        }
        .dcf-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 6px;
        }
        .dcf-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #0e2443;
            text-decoration: none;
            font-weight: 700;
        }
        .dcf-back-link:hover { color: #1f62d6; }
        .dcf-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .dcf-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 18px 0;
        }
        .dcf-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(14, 36, 67, 0.06);
            overflow: hidden;
        }
        .dcf-card-body {
            padding: 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .dcf-section-title {
            font-size: 0.92rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0e2443;
            margin: 0;
        }
        .dcf-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }
        .dcf-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }
        @media (max-width: 768px) {
            .dcf-grid-2, .dcf-grid-3 { grid-template-columns: 1fr; }
        }
        .dcf-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0e2443;
            margin-bottom: 6px;
        }
        .dcf-req { color: #e11d48; margin-left: 2px; }
        .dcf-input, .dcf-select {
            width: 100%;
            height: 40px;
            line-height: 40px;
            padding: 0 14px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.88rem;
            color: #0f172a;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            outline: none;
        }
        .dcf-select {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-position: right 0.65rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
            padding-right: 2.2rem !important;
        }
        .dcf-input:focus, .dcf-select:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .dcf-status-wrap {
            position: relative;
        }
        .dcf-status-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            pointer-events: none;
        }
        .dcf-select-status {
            padding-left: 36px !important;
            font-weight: 600;
        }
        .dcf-help {
            font-size: 0.76rem;
            color: #5b6b82;
            margin: 5px 0 0 0;
        }
        .dcf-note-box {
            background-color: #e6f2ff;
            border: 1px solid #b6d6fb;
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: #0e2443;
        }
        .dcf-note-icon {
            width: 20px;
            height: 20px;
            border-radius: 9999px;
            background-color: #1f62d6;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .dcf-card-footer {
            background-color: #f1f6fb;
            border-top: 1px solid #dce5f0;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }
        .dcf-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 20px;
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #1e293b !important;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            cursor: pointer;
        }
        .dcf-btn-cancel:hover { background-color: #f8fafc !important; }
        .dcf-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 22px;
            background-color: #132c52 !important;
            border: 1px solid #0e2443 !important;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #ffffff !important;
            box-shadow: 0 3px 8px rgba(14, 36, 67, 0.22);
            cursor: pointer;
        }
        .dcf-btn-save:hover { background-color: #0e2443 !important; }
    </style>

    <div class="dcf-shell" x-data="{ selectedStatus: '{{ old('status', $isEdit ? $department->status : 'active') }}' }">
        <div class="dcf-container">

            <!-- Breadcrumb & Title -->
            <div class="dcf-breadcrumb">
                <a href="{{ $backUrl }}" class="dcf-back-link">
                    <span>&larr;</span>
                    <span>Back to Departments &amp; Cost Centres Details</span>
                </a>
                <span>&bull;</span>
                <span style="text-transform: uppercase; letter-spacing: 0.05em;">{{ $isEdit ? 'EDIT RECORD' : 'NEW RECORD' }}</span>
            </div>

            <h1 class="dcf-title">
                {{ $isEdit ? 'Edit Department & Cost Center' : 'Create New Department & Cost Center' }}
            </h1>
            <p class="dcf-subtitle">
                Register a department master identity; budget releases are managed separately by head.
            </p>

            <!-- Form Container Card -->
            <div class="dcf-card">
                <form method="POST" action="{{ $formAction }}">
                    @csrf
                    <input type="hidden" name="return_to" value="{{ $backUrl }}">
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="dcf-card-body">
                        <h2 class="dcf-section-title">1. DEPARTMENT &amp; COST CENTER IDENTITY</h2>

                        @if($errors->any())
                            <div style="padding: 12px 16px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                                @foreach($errors->all() as $err)
                                    <div>&bull; {{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Row 1 -->
                        <div class="dcf-grid-2">
                            <div>
                                <label class="dcf-label">DEPARTMENT NAME <span class="dcf-req">*</span></label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $isEdit ? $department->name : '') }}"
                                       placeholder="Water & Sanitation Wing"
                                       required
                                       class="dcf-input">
                                <p class="dcf-help">Enter the full official name of the department</p>
                            </div>

                            <div>
                                <label class="dcf-label">COST CENTER <span class="dcf-req">*</span></label>
                                <input type="text"
                                       name="code"
                                       value="{{ old('code', $isEdit ? $department->code : '') }}"
                                       placeholder="WSW"
                                       required
                                       style="text-transform: uppercase;"
                                       class="dcf-input">
                                <p class="dcf-help">Enter the unique 3-4 letter cost center identifier</p>
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="dcf-grid-2">
                            <div>
                                <label class="dcf-label">DEPARTMENT NAME (BILL 'TO' SECTION) <span class="dcf-req">*</span></label>
                                <input type="text"
                                       name="cost_center_description"
                                       value="{{ old('cost_center_description', $isEdit ? $department->cost_center_description : '') }}"
                                       placeholder="Office of the Executive Engineer (Water Supply)"
                                       required
                                       class="dcf-input">
                                <p class="dcf-help">The designation that will be printed on the 'TO' section of generated bills.</p>
                            </div>

                            <div>
                                <label class="dcf-label">OFFICE LOCATION</label>
                                <input type="text"
                                       name="city"
                                       value="{{ old('city', $isEdit ? $department->city : '') }}"
                                       placeholder="Karachi"
                                       class="dcf-input">
                                <p class="dcf-help">The primary base or city of the department</p>
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div class="dcf-grid-3">
                            <div>
                                <label class="dcf-label">CONTACT PERSON</label>
                                <input type="text"
                                       name="head_of_department"
                                       value="{{ old('head_of_department', $isEdit ? $department->head_of_department : '') }}"
                                       placeholder="Engr. Tariq Mahmood"
                                       class="dcf-input">
                                <p class="dcf-help">The primary departmental head or point of contact</p>
                            </div>

                            <div>
                                <label class="dcf-label">CONTACT NO</label>
                                <input type="text"
                                       name="contact_no"
                                       value="{{ old('contact_no', $isEdit ? $department->contact_no : '') }}"
                                       placeholder="021-34567890"
                                       class="dcf-input">
                                <p class="dcf-help">Primary contact number for the department</p>
                            </div>

                            <div>
                                <label class="dcf-label">STATUS <span class="dcf-req">*</span></label>
                                <div class="dcf-status-wrap">
                                    <svg x-show="selectedStatus === 'active'" class="dcf-status-icon" style="color: #16a34a;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg x-show="selectedStatus !== 'active'" class="dcf-status-icon" style="color: #dc2626;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <select name="status" x-model="selectedStatus" required class="dcf-select dcf-select-status">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                                <p class="dcf-help">Operational status</p>
                            </div>
                        </div>

                        <!-- Blue Informational Note -->
                        <div class="dcf-note-box">
                            <span class="dcf-note-icon">i</span>
                            <span><strong>Note:</strong> Funds and head-wise budgets can be released after creating the department.</span>
                        </div>
                    </div>

                    <!-- Footer Strip -->
                    <div class="dcf-card-footer">
                        <a href="{{ $backUrl }}" class="dcf-btn-cancel">Cancel</a>
                        <button type="submit" class="dcf-btn-save">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>{{ $isEdit ? 'Update Department' : 'Save Department' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
