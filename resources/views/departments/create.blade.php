@php
    $isEdit = isset($department);
    $formAction = $isEdit ? route('departments.update', $department) : route('departments.store');
    $backUrl = $backUrl ?? route('departments.index');
@endphp

<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + CREATE/EDIT DEPARTMENT & COST CENTER
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .dcf-shell {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 42px;
            color: #0b2863;
        }
        .dcf-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .dcf-container {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Lock PDF Master Header Banner */
        .dcf-master-banner {
            width: 100%;
            min-height: 84px;
            padding: 14px 22px;
            border-radius: 14px;
            border: 2px solid #ffffff;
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
        .dcf-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .dcf-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: hidden;
        }
        .dcf-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            min-height: 44px;
        }
        .dcf-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
            white-space: nowrap;
        }
        .dcf-input-wrap {
            position: relative;
        }
        .dcf-input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #1565C0;
            font-size: 13px;
            pointer-events: none;
        }
        .dcf-input, .dcf-select {
            width: 100%;
            height: 40px;
            padding: 0 12px 0 36px;
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
        }
        .dcf-input:focus, .dcf-select:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .dcf-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0b2863;
            margin-bottom: 5px;
        }
        .dcf-help {
            margin: 4px 0 0;
            font-size: 11px;
            font-weight: 500;
            color: #64748B;
        }
    </style>

    <div class="dcf-shell" x-data="{ selectedStatus: '{{ old('status', $isEdit ? $department->status : 'active') }}', dirty: false }">
        <div class="dcf-container">
            <!-- Lock PDF Master Header Banner -->
            <div class="dcf-master-banner">
                <svg class="dcf-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="flex items-center gap-3.5 relative z-10">
                    <div class="w-11 h-11 rounded-xl bg-[#FF9800] border border-white/80 flex items-center justify-center text-white text-xl shadow">
                        <i class="fa-solid fa-building-user"></i>
                    </div>
                    <div class="w-0.5 h-9 bg-white/55"></div>
                    <div>
                        <h1 class="text-xl font-extrabold text-white m-0">Department Management</h1>
                        <p class="text-xs text-[#DCEEFF] m-0">
                            {{ $isEdit ? 'Update existing Department & Cost Center master details' : 'Register a department master identity; budget releases are managed separately by head.' }}
                        </p>
                    </div>
                </div>

                <a href="{{ $backUrl }}" class="relative z-10 px-4 py-2 rounded-lg bg-white text-[#0B2863] text-xs font-bold no-underline inline-flex items-center gap-2 shadow">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Departments &amp; Cost Centers</span>
                </a>
            </div>

            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-xs font-bold text-blue-900">
                <a href="{{ $backUrl }}" class="hover:underline text-blue-700 no-underline inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i> Departments &amp; Cost Centers Details
                </a>
                <span class="text-slate-400">/</span>
                <span class="uppercase">{{ $isEdit ? 'EDIT RECORD' : 'NEW RECORD' }}</span>
            </div>

            <!-- Lock PDF Curved-Tab Form Card -->
            <div class="dcf-card">
                <div class="dcf-section-bar">
                    <div class="flex items-stretch">
                        <div class="dcf-curved-tab">
                            <span class="w-6 h-6 rounded-md bg-white/20 border border-white/50 flex items-center justify-center text-xs font-black">1</span>
                            <span>{{ $isEdit ? 'Edit Department / Cost Center Identity' : 'Create New Department / Cost Center' }}</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
                    </div>
                    <div class="px-4 flex items-center text-[11px] font-extrabold uppercase text-blue-800">
                        1. DEPARTMENT &amp; COST CENTER IDENTITY
                    </div>
                </div>

                <form method="POST" action="{{ $formAction }}" @input="dirty = true">
                    @csrf
                    <input type="hidden" name="return_to" value="{{ $backUrl }}">
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="p-6 space-y-5">
                        @if($errors->any())
                            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 space-y-1">
                                @foreach($errors->all() as $err)
                                    <div>&bull; {{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Row 1 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="dcf-label" for="dept_name_in">DEPARTMENT NAME <span class="text-red-600">*</span></label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-building dcf-input-icon"></i>
                                    <input type="text" name="name" id="dept_name_in"
                                           value="{{ old('name', $isEdit ? $department->name : '') }}"
                                           placeholder="Water &amp; Sanitation Wing" required class="dcf-input">
                                </div>
                                <p class="dcf-help">Enter the full official name of the department</p>
                            </div>

                            <div>
                                <label class="dcf-label" for="dept_code_in">COST CENTER <span class="text-red-600">*</span></label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-tag dcf-input-icon"></i>
                                    <input type="text" name="code" id="dept_code_in"
                                           value="{{ old('code', $isEdit ? $department->code : '') }}"
                                           placeholder="WSW" required style="text-transform:uppercase;" class="dcf-input">
                                </div>
                                <p class="dcf-help">Enter the unique 3-4 letter cost center identifier</p>
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="dcf-label" for="dept_bill_to_in">DEPARTMENT NAME (BILL 'TO' SECTION) <span class="text-red-600">*</span></label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-file-invoice dcf-input-icon"></i>
                                    <input type="text" name="cost_center_description" id="dept_bill_to_in"
                                           value="{{ old('cost_center_description', $isEdit ? $department->cost_center_description : '') }}"
                                           placeholder="Office of the Executive Engineer (Water Supply)" required class="dcf-input">
                                </div>
                                <p class="dcf-help">The designation that will be printed on the 'TO' section of generated bills.</p>
                            </div>

                            <div>
                                <label class="dcf-label" for="dept_loc_in">OFFICE LOCATION</label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-location-dot dcf-input-icon"></i>
                                    <input type="text" name="city" id="dept_loc_in"
                                           value="{{ old('city', $isEdit ? $department->city : '') }}"
                                           placeholder="Karachi" class="dcf-input">
                                </div>
                                <p class="dcf-help">The primary base or city of the department</p>
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="dcf-label" for="dept_head_in">CONTACT PERSON</label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-user-tie dcf-input-icon"></i>
                                    <input type="text" name="head_of_department" id="dept_head_in"
                                           value="{{ old('head_of_department', $isEdit ? $department->head_of_department : '') }}"
                                           placeholder="Engr. Tariq Mahmood" class="dcf-input">
                                </div>
                                <p class="dcf-help">The primary departmental head or point of contact</p>
                            </div>

                            <div>
                                <label class="dcf-label" for="dept_phone_in">CONTACT NO</label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-phone dcf-input-icon"></i>
                                    <input type="text" name="contact_no" id="dept_phone_in"
                                           value="{{ old('contact_no', $isEdit ? $department->contact_no : '') }}"
                                           placeholder="021-34567890" class="dcf-input">
                                </div>
                                <p class="dcf-help">Primary contact number for the department</p>
                            </div>

                            <div>
                                <label class="dcf-label" for="dept_status_in">STATUS <span class="text-red-600">*</span></label>
                                <div class="dcf-input-wrap">
                                    <i class="fa-solid fa-circle-check dcf-input-icon" :style="selectedStatus === 'active' ? 'color:#16a34a' : 'color:#dc2626'"></i>
                                    <select name="status" id="dept_status_in" x-model="selectedStatus" required class="dcf-select">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                                <p class="dcf-help">Operational status</p>
                            </div>
                        </div>

                        <!-- Informational Note -->
                        <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs font-semibold text-blue-950 flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white font-black inline-flex items-center justify-center shrink-0">i</span>
                            <span><strong>Note:</strong> Funds and head-wise budgets can be released after creating the department.</span>
                        </div>
                    </div>

                    <!-- Footer Strip -->
                    <div class="px-6 py-4 bg-[#F5F8FE] border-t border-blue-200 flex items-center justify-end gap-3">
                        <a href="{{ $backUrl }}"
                           @click="if (dirty && !confirm('Discard unsaved department changes?')) $event.preventDefault()"
                           style="height:40px;padding:0 20px;border-radius:9px;background:#FFFFFF;border:1.5px solid #9DC0EC;color:#0B2863;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:7px;text-decoration:none;">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Cancel</span>
                        </a>
                        <button type="submit"
                                style="height:40px;padding:0 22px;border-radius:9px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);border:1px solid #0052B4;color:#FFFFFF;font-size:13px;font-weight:800;display:inline-flex;align-items:center;gap:8px;cursor:pointer;box-shadow:0 3px 10px rgba(8,102,217,0.25);">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>{{ $isEdit ? 'Update Department' : 'Save Department' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
