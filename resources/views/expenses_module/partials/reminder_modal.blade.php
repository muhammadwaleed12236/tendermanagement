@php
    $paymentSources = $paymentSources ?? \App\Http\Controllers\ExpenseModuleController::PAYMENT_SOURCES;
@endphp

<div x-data="reminderPopupController()"
     @open-reminder-modal.window="openSingle($event.detail?.id)"
     @open-reminder-queue.window="openQueue($event.detail?.queue || [], $event.detail?.index || 0)"
     @keydown.escape.window="open = false">

    <div x-show="open"
         x-cloak
         x-transition.opacity
         class="exp-modal-overlay"
         @click.self="open = false">
        <div class="exp-modal exp-rem-modal"
             :class="[item && item.module_category ? 'exp-theme-' + item.module_category : '', item && item.brand_key ? 'exp-rem-brand-' + item.brand_key : '']"
             x-transition>

            {{-- Brand-Themed Reminder Header --}}
            <div class="exp-modal-head">
                {{-- Bottom-Right Accent Corner Swoosh --}}
                <svg class="exp-rem-head-swoosh" viewBox="0 0 180 42" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,42 C72,38 122,18 180,0 L180,42 Z" fill="var(--rem-swoosh)" fill-opacity="0.92"/>
                </svg>

                <h3 class="exp-modal-title" style="position:relative;z-index:1;display:flex;align-items:center;gap:10px;">
                    {{-- Header Brand Badge --}}
                    <template x-if="!item || item.module_category === 'credit_card_payments'">
                        <span style="display:inline-flex;align-items:center;flex-shrink:0;" aria-hidden="true">
                            <svg width="28" height="22" viewBox="0 0 32 24" fill="none">
                                <rect x="4" y="4" width="25" height="17" rx="3.5" fill="#ffffff" fill-opacity="0.95"/>
                                <rect x="2" y="2" width="23" height="15" rx="3" stroke="rgba(255,255,255,0.65)" stroke-width="1.4" fill="none"/>
                                <rect x="8" y="9" width="6" height="1.8" rx="0.9" fill="#334155"/>
                                <rect x="8" y="12.5" width="6" height="1.8" rx="0.9" fill="#334155"/>
                                <path d="M19 8.5c-1.8 0-3 1.3-3 3s1.2 3 3 3" stroke="#334155" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </template>

                    <template x-if="item && item.module_category === 'utilities'">
                        <span style="display:inline-flex;align-items:center;gap:9px;flex-shrink:0;" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 26 26" fill="none">
                                <path d="M4.5 9c-1.3 2-1.3 5.5 0 7.5M21.5 9c1.3 2 1.3 5.5 0 7.5" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M13 4.5a5 5 0 00-5 5v4.3l-1.5 2a.6.6 0 00.48.95h12.04a.6.6 0 00.48-.95l-1.5-2V9.5a5 5 0 00-5-5z" fill="#ffffff"/>
                                <circle cx="13" cy="19" r="1.8" fill="#ffffff"/>
                            </svg>
                            <span style="width:1px;height:20px;background:rgba(255,255,255,0.42);"></span>
                            <template x-if="item.brand_key === 'k_electric'">
                                <span style="display:inline-flex;align-items:center;gap:4px;font-weight:900;font-size:15px;letter-spacing:-0.02em;">
                                    <svg width="22" height="18" viewBox="0 0 36 28" fill="none"><path d="M4 4c5 6 7 12 6 19-4-5-6-11-6-19z" fill="#FBBF24"/><path d="M10 2c5 7 6 13 4 21-3-6-5-13-4-21z" fill="#38BDF8"/><path d="M16 5c4 6 4 12 1 18-1-5-2-12-1-18z" fill="#4ADE80"/></svg>
                                    <span>KE</span>
                                </span>
                            </template>
                            <template x-if="item.brand_key === 'kwsc'">
                                <span style="display:inline-flex;align-items:center;gap:5px;font-weight:900;font-size:15px;">
                                    <svg width="22" height="22" viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="16" fill="#fff"/><circle cx="18" cy="18" r="13" stroke="#0052B4" stroke-width="1.5" fill="#E0F2FE"/><path d="M8 20c3-2 6 2 10 0s7-2 10 0v5c-3 3-6 4-10 4s-7-1-10-4z" fill="#0284C7"/><path d="M18 9v8M14 13h8" stroke="#003E9C" stroke-width="2.2" stroke-linecap="round"/></svg>
                                    <span>KW&amp;SC</span>
                                </span>
                            </template>
                            <template x-if="item.brand_key === 'ssgc'">
                                <span style="display:inline-flex;align-items:center;gap:4px;font-weight:900;font-size:15px;">
                                    <svg width="16" height="20" viewBox="0 0 26 34" fill="none"><path d="M13 2C7 10 3 16.5 3 22a10 10 0 0020 0C23 16.5 19 10 13 2z" fill="#FBBF24"/><path d="M13 12c-3 4.5-5 8-5 11.2a5 5 0 0010 0C18 20 16 16.5 13 12z" fill="#0284C7"/></svg>
                                    <span>SSGC&reg;</span>
                                </span>
                            </template>
                            <span style="width:1px;height:20px;background:rgba(255,255,255,0.42);"></span>
                        </span>
                    </template>

                    <template x-if="item && item.module_category !== 'credit_card_payments' && item.module_category !== 'utilities'">
                        <span class="exp-modal-title-icon"><i class="fa-solid fa-bell"></i></span>
                    </template>

                    <span style="font-size:1.08rem;font-weight:800;letter-spacing:-0.01em;" x-text="item ? item.modal_title : 'Payment Reminder'"></span>
                </h3>

                <div style="display:flex;align-items:center;gap:8px;position:relative;z-index:1;">
                    <template x-if="queue.length > 1">
                        <span style="font-size:11.5px;font-weight:700;background:rgba(255,255,255,0.20);padding:3px 10px;border-radius:999px;"
                              x-text="(queueIndex + 1) + ' of ' + queue.length"></span>
                    </template>
                    <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <div class="exp-modal-body">
                <template x-if="loading">
                    <div style="padding:40px;text-align:center;color:#64748b;font-weight:700;font-size:0.9rem;">
                        Loading reminder schedule...
                    </div>
                </template>

                <template x-if="errorMsg">
                    <div class="dcc-alert-error" x-text="errorMsg"></div>
                </template>

                <template x-if="!loading && item">
                    <div style="display:flex;flex-direction:column;gap:14px;">

                        {{-- Top Hero Banner: Custom Brand Illustration + Bold Prompt Heading --}}
                        <div class="exp-rem-hero">
                            <div class="exp-rem-hero-illus" aria-hidden="true">
                                {{-- Credit Card Calendar Illustration --}}
                                <template x-if="item.module_category === 'credit_card_payments' || (item.module_category !== 'utilities')">
                                    <svg width="70" height="66" viewBox="0 0 80 74" fill="none">
                                        <circle cx="40" cy="39" r="30" fill="var(--rem-tint)"/>
                                        <path d="M12 19L16 25M6 27H12" stroke="var(--rem-accent)" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M66 13l1.5 3.5L71 18l-3.5 1.5L66 23l-1.5-3.5L61 18l3.5-1.5zM13 48l1.2 2.8L17 52l-2.8 1.2L13 56l-1.2-2.8L9 52l2.8-1.2z" fill="var(--rem-accent)"/>
                                        <rect x="18" y="18" width="42" height="40" rx="8" fill="#ffffff" stroke="var(--rem-title-text)" stroke-width="2.4"/>
                                        <path d="M18 27h42" stroke="var(--rem-title-text)" stroke-width="2.2"/>
                                        <path d="M18 26c0-4.4 3.6-8 8-8h26c4.4 0 8 3.6 8 8v3H18v-3z" fill="var(--rem-accent)" fill-opacity="0.22"/>
                                        <rect x="27" y="13" width="4" height="8" rx="2" fill="var(--rem-title-text)"/>
                                        <rect x="47" y="13" width="4" height="8" rx="2" fill="var(--rem-title-text)"/>
                                        <rect x="25" y="34" width="7" height="6" rx="1.5" fill="var(--rem-accent)" fill-opacity="0.35"/>
                                        <rect x="35" y="34" width="7" height="6" rx="1.5" fill="var(--rem-accent)" fill-opacity="0.72"/>
                                        <rect x="45" y="34" width="7" height="6" rx="1.5" fill="var(--rem-accent)" fill-opacity="0.35"/>
                                        <rect x="25" y="43" width="7" height="6" rx="1.5" fill="var(--rem-accent)" fill-opacity="0.35"/>
                                        <rect x="35" y="43" width="7" height="6" rx="1.5" fill="var(--rem-accent)" fill-opacity="0.35"/>
                                        <circle cx="56" cy="54" r="11" fill="var(--rem-accent)" stroke="#ffffff" stroke-width="2.4"/>
                                        <path d="M51.5 54l3 3 6-6" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </template>

                                {{-- K-Electric Document + Lightning Illustration --}}
                                <template x-if="item.module_category === 'utilities' && item.brand_key === 'k_electric'">
                                    <svg width="72" height="68" viewBox="0 0 82 76" fill="none">
                                        <circle cx="40" cy="40" r="30" fill="#E0F2FE"/>
                                        <path d="M12 18L16 24M6 27H12" stroke="#F97316" stroke-width="2.2" stroke-linecap="round"/>
                                        <path d="M68 12l1.8 4 4 1.8-4 1.8-1.8 4-1.8-4-4-1.8 4-1.8z" fill="#F59E0B"/>
                                        <rect x="20" y="16" width="38" height="44" rx="6" fill="#ffffff" stroke="#0052B4" stroke-width="2.4"/>
                                        <path d="M26 24c2 2.5 3 5 2.5 8-1.5-2-2.5-4.5-2.5-8z" fill="#F59E0B"/>
                                        <path d="M29 23c2 3 2.5 5.5 1.5 8.5-1.2-2.5-2-5-1.5-8.5z" fill="#0EA5E9"/>
                                        <text x="35" y="31" font-family="Inter, sans-serif" font-size="9.5" font-weight="900" fill="#EA580C">KE</text>
                                        <rect x="26" y="36" width="26" height="3" rx="1.5" fill="#93C5FD"/>
                                        <rect x="26" y="42" width="26" height="3" rx="1.5" fill="#93C5FD"/>
                                        <rect x="26" y="48" width="18" height="3" rx="1.5" fill="#93C5FD"/>
                                        <circle cx="56" cy="54" r="12" fill="url(#keZapGrad)" stroke="#ffffff" stroke-width="2.4"/>
                                        <defs><linearGradient id="keZapGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FFB703"/><stop offset="100%" stop-color="#EA580C"/></linearGradient></defs>
                                        <path d="M57 47l-5 8h4.5l-1 6 5.5-8.5H56.5L57 47z" fill="#ffffff"/>
                                    </svg>
                                </template>

                                {{-- KW&SC Document + Water Drop Illustration --}}
                                <template x-if="item.module_category === 'utilities' && item.brand_key === 'kwsc'">
                                    <svg width="72" height="68" viewBox="0 0 82 76" fill="none">
                                        <circle cx="40" cy="40" r="30" fill="#E0F2FE"/>
                                        <path d="M12 18L16 24M6 27H12" stroke="#0284C7" stroke-width="2.2" stroke-linecap="round"/>
                                        <path d="M68 12l1.8 4 4 1.8-4 1.8-1.8 4-1.8-4-4-1.8 4-1.8z" fill="#0EA5E9"/>
                                        <rect x="20" y="16" width="38" height="44" rx="6" fill="#ffffff" stroke="#003E9C" stroke-width="2.4"/>
                                        <text x="39" y="29" text-anchor="middle" font-family="Inter, sans-serif" font-size="8.2" font-weight="900" fill="#003E9C">KW&amp;SC</text>
                                        <rect x="26" y="34" width="26" height="3" rx="1.5" fill="#60A5FA"/>
                                        <rect x="26" y="40" width="26" height="3" rx="1.5" fill="#60A5FA"/>
                                        <rect x="26" y="46" width="18" height="3" rx="1.5" fill="#60A5FA"/>
                                        <circle cx="56" cy="54" r="12" fill="#0052B4" stroke="#ffffff" stroke-width="2.4"/>
                                        <path d="M56 46c-3 4-4.8 6.5-4.8 8.8a4.8 4.8 0 009.6 0c0-2.3-1.8-4.8-4.8-8.8z" fill="#ffffff"/>
                                    </svg>
                                </template>

                                {{-- SSGC Document + Gas Flame Illustration --}}
                                <template x-if="item.module_category === 'utilities' && item.brand_key !== 'k_electric' && item.brand_key !== 'kwsc'">
                                    <svg width="72" height="68" viewBox="0 0 82 76" fill="none">
                                        <circle cx="40" cy="40" r="30" fill="#E0F2FE"/>
                                        <path d="M12 18L16 24M6 27H12" stroke="#F59E0B" stroke-width="2.2" stroke-linecap="round"/>
                                        <path d="M68 12l1.8 4 4 1.8-4 1.8-1.8 4-1.8-4-4-1.8 4-1.8z" fill="#FBBF24"/>
                                        <rect x="20" y="16" width="38" height="44" rx="6" fill="#ffffff" stroke="#003B96" stroke-width="2.4"/>
                                        <path d="M28 21c-2.2 3-3.2 5-3.2 6.8a3.2 3.2 0 006.4 0c0-1.8-1-3.8-3.2-6.8z" fill="#F59E0B"/>
                                        <text x="34" y="29" font-family="Inter, sans-serif" font-size="8.2" font-weight="900" fill="#003B96">SSGC&reg;</text>
                                        <rect x="26" y="34" width="26" height="3" rx="1.5" fill="#60A5FA"/>
                                        <rect x="26" y="40" width="26" height="3" rx="1.5" fill="#60A5FA"/>
                                        <rect x="26" y="46" width="18" height="3" rx="1.5" fill="#60A5FA"/>
                                        <circle cx="56" cy="54" r="12" fill="url(#ssgcFireGrad)" stroke="#ffffff" stroke-width="2.4"/>
                                        <defs><linearGradient id="ssgcFireGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FDE047"/><stop offset="100%" stop-color="#F59E0B"/></linearGradient></defs>
                                        <path d="M56 46c-3 4-4.8 6.4-4.8 8.7a4.8 4.8 0 009.6 0c0-2.3-1.8-4.7-4.8-8.7z" fill="#003B96"/>
                                    </svg>
                                </template>
                            </div>

                            <div class="exp-rem-hero-copy">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                                    <div class="exp-rem-title-text"
                                         x-text="item.module_category === 'credit_card_payments'
                                            ? 'Your Credit Card payment is due!'
                                            : (item.module_category === 'utilities' ? 'Your ' + item.brand_name + ' Bill is Due!' : item.modal_title)"></div>
                                    <span class="exp-badge"
                                          :class="item.is_overdue ? 'exp-badge-overdue' : 'exp-badge-pending'"
                                          x-text="item.days_label"></span>
                                </div>
                                <div class="exp-rem-sub-text" x-text="item.subtitle"></div>
                            </div>
                        </div>

                        {{-- ================================================= --}}
                        {{-- 1. CREDIT CARD DETAILS PANEL (5 Official Bank UI) --}}
                        {{-- ================================================= --}}
                        <template x-if="item.module_category === 'credit_card_payments'">
                            <div class="exp-rem-shaded-box">
                                <div class="exp-rem-cc-row1">
                                    {{-- Col 1: Brand Official Logo & Card Name --}}
                                    <div class="exp-rem-cc-cell">
                                        <div class="exp-rem-lbl">Card Name</div>
                                        <div style="display:flex;align-items:center;gap:8px;margin-top:2px;">
                                            <template x-if="item.brand_key === 'alfalah_premier'">
                                                <div style="display:flex;align-items:center;gap:7px;">
                                                    <svg width="26" height="28" viewBox="0 0 32 34" fill="none"><path d="M16 2L4 31c5-4 10-7 16-7-4-6-6-13-4-22z" fill="#D98E04"/><path d="M16 2l9 22c-3-1-6 0-9 1 1-7 1-14 0-23z" fill="#FBBF24"/></svg>
                                                    <div style="line-height:1.1;">
                                                        <div style="font-size:13.5px;font-weight:900;color:#1e293b;">Bank Alfalah</div>
                                                        <div style="display:inline-block;margin-top:2px;padding:1px 10px;border-radius:3px;background:linear-gradient(90deg,#B86E00,#DF9C0D);color:#fff;font-size:10.5px;font-weight:800;">Premier</div>
                                                        <div style="font-size:11px;font-weight:700;color:#334155;margin-top:1px;">Credit Card</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="item.brand_key === 'faysal_bank'">
                                                <div style="display:flex;align-items:center;gap:7px;">
                                                    <svg width="28" height="28" viewBox="0 0 34 34" fill="none"><path d="M17 2l3.8 4.2 5.6-.4-.4 5.6L30.2 15l-4.2 3.8.4 5.6-5.6-.4L17 28l-3.8-4.2-5.6.4.4-5.6L3.8 15l4.2-3.8-.4-5.6 5.6.4z" fill="#ffffff" stroke="#062854" stroke-width="1.6"/><circle cx="17" cy="15" r="5" fill="#C99A3B" fill-opacity="0.65"/></svg>
                                                    <div style="line-height:1.15;">
                                                        <div style="font-size:14px;font-weight:900;color:#062854;">Faysal Bank</div>
                                                        <div style="font-size:11.5px;font-weight:700;color:#0f172a;">Credit Card</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="item.brand_key === 'js_bank'">
                                                <div style="display:flex;align-items:center;gap:6px;">
                                                    <svg width="22" height="24" viewBox="0 0 26 28" fill="none"><path d="M4 12l12-9v5L4 17z" fill="#F59E0B"/><path d="M4 20l14-10v5L4 25z" fill="#D97706"/></svg>
                                                    <div style="line-height:1.1;">
                                                        <div style="font-size:15px;font-weight:900;color:#003185;letter-spacing:-0.02em;">JS BANK</div>
                                                        <div style="font-size:11.5px;font-weight:700;color:#0f172a;">Credit Card</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="item.brand_key === 'mcb_bank'">
                                                <div style="display:flex;align-items:center;gap:7px;">
                                                    <svg width="28" height="24" viewBox="0 0 36 28" fill="none"><path d="M3 10c5-4 10-4 15 0 5-4 10-4 15 0v12c-5-3-10-3-15 0-5-3-10-3-15 0V10z" fill="#10A326"/><path d="M18 10v12" stroke="#ffffff" stroke-width="2"/></svg>
                                                    <div style="line-height:1.1;">
                                                        <div style="font-size:14px;font-weight:900;color:#00357A;border-bottom:2px solid #10A326;padding-bottom:1px;">MCB Bank</div>
                                                        <div style="font-size:11.5px;font-weight:700;color:#0f172a;margin-top:2px;">Credit Card</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="item.brand_key === 'silkbank'">
                                                <div style="display:flex;align-items:center;gap:6px;">
                                                    <div style="line-height:1.1;">
                                                        <div style="display:flex;align-items:center;gap:5px;">
                                                            <span style="font-size:14.5px;font-weight:900;color:#9D0640;letter-spacing:0.01em;" x-text="item.brand_name"></span>
                                                            <svg width="20" height="14" viewBox="0 0 24 16" fill="none"><path d="M1 4h22L10 15l4-7z" fill="#9D0640"/></svg>
                                                        </div>
                                                        <div style="font-size:11.5px;font-weight:700;color:#0f172a;">Credit Card</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="!['alfalah_premier','faysal_bank','js_bank','mcb_bank','silkbank'].includes(item.brand_key)">
                                                <div style="line-height:1.15;">
                                                    <div style="font-size:14px;font-weight:900;color:var(--rem-title-text);" x-text="item.brand_name"></div>
                                                    <div style="font-size:11.5px;font-weight:700;color:#334155;">Credit Card</div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Col 2: Due Date --}}
                                    <div class="exp-rem-cc-cell">
                                        <div class="exp-rem-lbl">Due Date</div>
                                        <div class="exp-rem-val is-date" x-text="item.due_date_dmy"></div>
                                    </div>

                                    {{-- Col 3: Outstanding Amount --}}
                                    <div class="exp-rem-cc-cell">
                                        <div class="exp-rem-lbl">Outstanding Amount</div>
                                        <div class="exp-rem-val is-amount" x-text="item.outstanding_display"></div>
                                    </div>
                                </div>

                                <div class="exp-rem-cc-row2">
                                    {{-- Row 2 Col 1: Minimum Due Amount --}}
                                    <div class="exp-rem-cc-cell">
                                        <div class="exp-rem-lbl">Minimum Due Amount</div>
                                        <div class="exp-rem-val" x-text="item.minimum_due_display"></div>
                                    </div>

                                    {{-- Row 2 Col 2: Bank Account Link (Strictly Masked Last 4) --}}
                                    <div class="exp-rem-cc-cell">
                                        <div class="exp-rem-lbl">Bank Account Link</div>
                                        <div class="exp-rem-val" style="display:flex;align-items:center;gap:6px;">
                                            <i class="fa-solid fa-credit-card" style="color:var(--rem-accent);font-size:14px;" aria-hidden="true"></i>
                                            <span x-text="item.bank_link_display"></span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Remind Me 1 Day Before Inside Card --}}
                                <label class="exp-rem-check-lbl">
                                    <input type="checkbox"
                                           x-model="remindBefore"
                                           @change="toggleRemindBefore()"
                                           class="exp-rem-check-input">
                                    <span>Remind me 1 day before</span>
                                </label>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- 2. UTILITY BILL DETAILS PANEL (KE / KW&SC / SSGC) --}}
                        {{-- ================================================= --}}
                        <template x-if="item.module_category === 'utilities'">
                            <div>
                                <div class="exp-rem-shaded-box">
                                    <div class="exp-rem-util-top">
                                        {{-- Col 1: Official Utility Brand Logo --}}
                                        <div>
                                            <template x-if="item.brand_key === 'k_electric'">
                                                <div style="display:flex;align-items:center;gap:7px;">
                                                    <svg width="34" height="30" viewBox="0 0 36 32" fill="none"><path d="M4 4c6 7 8 14 7 22-4-6-7-13-7-22z" fill="#F59E0B"/><path d="M11 2c6 8 7 15 4 24-3-7-5-15-4-24z" fill="#0EA5E9"/><path d="M18 6c4 7 4 14 1 20-2-6-2-13-1-20z" fill="#16A34A"/></svg>
                                                    <div style="line-height:1;">
                                                        <div style="font-size:21px;font-weight:900;color:#EA580C;letter-spacing:-0.03em;">KE</div>
                                                        <div style="font-size:10.5px;font-weight:700;color:#1e293b;">K-Electric&reg;</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="item.brand_key === 'kwsc'">
                                                <div style="display:flex;align-items:center;gap:8px;">
                                                    <svg width="38" height="38" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="18" fill="#003E9C"/><circle cx="20" cy="20" r="14.5" fill="#ffffff" stroke="#003E9C" stroke-width="1"/><path d="M9 22c3-2 7 2 11 0s7-2 11 0v4c-3 4-7 6-11 6s-8-2-11-6z" fill="#0284C7"/><path d="M20 9v10M15 14h10" stroke="#003E9C" stroke-width="2.4" stroke-linecap="round"/></svg>
                                                    <div style="line-height:1.12;">
                                                        <div style="font-size:14.5px;font-weight:900;color:#003893;">KW&amp;SC</div>
                                                        <div style="font-size:9.5px;font-weight:700;color:#1e293b;">Karachi Water &amp;<br>Sewerage Corporation</div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="item.brand_key !== 'k_electric' && item.brand_key !== 'kwsc'">
                                                <div style="display:flex;align-items:center;gap:7px;">
                                                    <svg width="26" height="34" viewBox="0 0 26 34" fill="none"><path d="M13 2C7 10 3 16.5 3 22a10 10 0 0020 0C23 16.5 19 10 13 2z" fill="#F59E0B"/><path d="M13 12c-3 4.5-5 8-5 11.2a5 5 0 0010 0C18 20 16 16.5 13 12z" fill="#0044A8"/></svg>
                                                    <div style="line-height:1.12;">
                                                        <div style="font-size:15px;font-weight:900;color:#00358E;" x-text="item.brand_name"></div>
                                                        <div style="font-size:9.5px;font-weight:700;color:#1e293b;" x-text="item.brand_sub"></div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                        {{-- Col 2: Account No. / Consumer No. --}}
                                        <div style="border-left:1px solid var(--rem-div);padding-left:12px;">
                                            <div class="exp-rem-lbl" x-text="item.id_label || 'Account No.'"></div>
                                            <div class="exp-rem-util-pill">
                                                <i class="fa-solid fa-user" style="color:var(--rem-outline-color);font-size:12px;" aria-hidden="true"></i>
                                                <span x-text="item.id_value"></span>
                                            </div>
                                        </div>

                                        {{-- Col 3: Consumer Name --}}
                                        <div>
                                            <div class="exp-rem-lbl">Consumer Name</div>
                                            <div class="exp-rem-util-pill">
                                                <i class="fa-solid fa-user" style="color:var(--rem-outline-color);font-size:12px;" aria-hidden="true"></i>
                                                <span x-text="item.consumer_name || 'Al-Madina Enterprises'"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="exp-rem-util-bot">
                                        <div class="exp-rem-util-col">
                                            <div class="exp-rem-lbl"><i class="fa-solid fa-calendar" style="margin-right:4px;color:var(--rem-outline-color);"></i>Billing Month</div>
                                            <div class="exp-rem-val is-amount" x-text="item.billing_month"></div>
                                        </div>
                                        <div class="exp-rem-util-col">
                                            <div class="exp-rem-lbl"><i class="fa-solid fa-calendar" style="margin-right:4px;color:var(--rem-outline-color);"></i>Due Date</div>
                                            <div>
                                                <span class="exp-rem-due-pill" x-text="item.due_date_dmy"></span>
                                            </div>
                                        </div>
                                        <div class="exp-rem-util-col">
                                            <div class="exp-rem-lbl"><i class="fa-solid fa-coins" style="margin-right:4px;color:var(--rem-accent);"></i>Amount Due</div>
                                            <div class="exp-rem-val is-amount" x-text="item.amount_due_display"></div>
                                        </div>
                                        <div class="exp-rem-util-col">
                                            <div class="exp-rem-lbl"><i class="fa-solid fa-coins" style="margin-right:4px;color:#F59E0B;"></i>After Due Date</div>
                                            <div class="exp-rem-val" style="color:#DC2626;" x-text="item.after_due_display"></div>
                                        </div>
                                    </div>
                                </div>

                                <label class="exp-rem-check-lbl" style="margin-top:12px;padding-left:2px;">
                                    <input type="checkbox"
                                           x-model="remindBefore"
                                           @change="toggleRemindBefore()"
                                           class="exp-rem-check-input">
                                    <span>Remind me 1 day before the due date</span>
                                </label>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- 3. OTHER EXPENSE CATEGORIES FALLBACK GRID          --}}
                        {{-- ================================================= --}}
                        <template x-if="item.module_category !== 'credit_card_payments' && item.module_category !== 'utilities'">
                            <div class="exp-rem-shaded-box">
                                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px 14px;">
                                    <template x-for="(fld, idx) in item.fields" :key="idx">
                                        <div>
                                            <div class="exp-rem-lbl" x-text="fld.label"></div>
                                            <div class="exp-rem-val" style="font-size:0.88rem;" x-text="fld.value"></div>
                                        </div>
                                    </template>
                                </div>
                                <label class="exp-rem-check-lbl">
                                    <input type="checkbox"
                                           x-model="remindBefore"
                                           @change="toggleRemindBefore()"
                                           class="exp-rem-check-input">
                                    <span>Remind me 1 day before</span>
                                </label>
                            </div>
                        </template>

                        {{-- Pay Now Subform (with optional Voucher Upload) --}}
                        <div x-show="showPayForm" x-transition style="background:#f8fafd;border:1px solid #cbd5e1;border-radius:10px;padding:14px;">
                            <div style="font-size:0.84rem;font-weight:800;color:#0e2443;margin-bottom:10px;">Confirm Payment &amp; Upload Voucher</div>
                            <div class="exp-form-grid">
                                <div class="exp-field">
                                    <label class="exp-label">Payment Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" x-model="payForm.pay_amount" class="exp-input" placeholder="Enter exact payment amount">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Date</label>
                                    <input type="date" x-model="payForm.payment_date" class="exp-input">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select x-model="payForm.payment_source" class="exp-select">
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Reference / Txn #</label>
                                    <input type="text" x-model="payForm.payment_reference" class="exp-input" placeholder="Optional">
                                </div>
                                <div class="exp-field span-2">
                                    <label class="exp-label">Voucher / Receipt File (Optional)</label>
                                    <input type="file" x-ref="payVoucherInput" accept=".jpg,.jpeg,.png,.webp,.pdf" class="exp-input" style="padding:4px 8px;height:auto;">
                                </div>
                            </div>
                            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="showPayForm = false">Cancel</button>
                                <button type="button" class="exp-btn-primary exp-btn-sm exp-rem-pay-btn" :disabled="submitting" @click="submitPayNow()">Confirm Payment</button>
                            </div>
                        </div>

                        {{-- Snooze Options Box (PDF Section 2: 1 Hour, This Evening, Tomorrow, 3 Days) --}}
                        <div x-show="showSnoozeBox" x-transition class="exp-rem-snooze-box">
                            <span class="exp-rem-title-text" style="font-size:0.84rem;">Postpone reminder:</span>
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;">
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: '1_hour' })">1 Hour</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: 'this_evening' })">This Evening</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: 'tomorrow' })">Tomorrow</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: 'days', snooze_days: 3 })">3 Days</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="exp-modal-foot" x-show="item">
                <a :href="item ? ((item.module_category === 'utilities' && item.receipt_url) ? item.receipt_url : item.detail_url) : '#'"
                   :target="(item && item.module_category === 'utilities' && item.receipt_url) ? '_blank' : null"
                   class="exp-rem-btn-outline">
                    <template x-if="item && item.module_category === 'utilities'">
                        <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                    </template>
                    <span x-text="item && item.module_category === 'utilities' ? 'View Bill' : 'View Details'"></span>
                </a>

                <button type="button"
                        class="exp-rem-pay-btn"
                        @click="showPayForm = !showPayForm; showSnoozeBox = false;">
                    <template x-if="item && item.module_category === 'utilities'">
                        <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                    </template>
                    <span>Pay Now</span>
                </button>

                <div class="exp-rem-text-actions">
                    <button type="button"
                            class="exp-rem-text-btn"
                            :disabled="submitting"
                            @click="submitAction('dismiss')">
                        Dismiss
                    </button>
                    <span style="width:1px;height:16px;background:#cbd5e1;" aria-hidden="true"></span>
                    <button type="button"
                            class="exp-rem-text-btn"
                            @click="showSnoozeBox = !showSnoozeBox; showPayForm = false;">
                        <i class="fa-solid fa-clock" style="color:var(--rem-accent);" aria-hidden="true"></i>
                        <span>Snooze</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function reminderPopupController() {
        return {
            open: false,
            loading: false,
            submitting: false,
            errorMsg: '',
            item: null,
            queue: [],
            queueIndex: 0,
            remindBefore: false,
            showPayForm: false,
            showSnoozeBox: false,
            payForm: {
                pay_amount: '',
                payment_date: new Date().toISOString().substring(0, 10),
                payment_source: 'Bank Transfer',
                payment_reference: ''
            },
            openQueue(queueList, idx = 0) {
                this.queue = Array.isArray(queueList) ? queueList : [];
                this.queueIndex = idx;
                if (this.queue.length === 0) return;
                this.openSingle(this.queue[idx].expense_id);
            },
            openSingle(id) {
                if (!id) return;
                this.open = true;
                this.loading = true;
                this.errorMsg = '';
                this.showPayForm = false;
                this.showSnoozeBox = false;
                fetch(`{{ url('expenses-module/reminders') }}/${id}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Unable to load reminder details.');
                    return res.json();
                })
                .then(data => {
                    this.item = data;
                    this.remindBefore = !!data.remind_before_days;
                    this.payForm.pay_amount = data.remaining_amount !== null ? data.remaining_amount : '';
                    this.payForm.payment_source = data.payment_source || 'Bank Transfer';
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Failed to load reminder.';
                })
                .finally(() => {
                    this.loading = false;
                });
            },
            advanceQueueOrReload() {
                if (this.queue.length > 0 && (this.queueIndex + 1) < this.queue.length) {
                    this.queueIndex++;
                    this.openSingle(this.queue[this.queueIndex].expense_id);
                } else {
                    window.location.reload();
                }
            },
            toggleRemindBefore() {
                if (!this.item) return;
                this.submitAction('toggle_remind_before', { remind_before_days: this.remindBefore ? 1 : 0 }, false);
            },
            submitPayNow() {
                if (!this.item) return;
                const fd = new FormData();
                fd.append('action', 'pay_now');
                if (this.payForm.pay_amount) fd.append('pay_amount', this.payForm.pay_amount);
                fd.append('payment_date', this.payForm.payment_date || '');
                fd.append('payment_source', this.payForm.payment_source || 'Bank Transfer');
                fd.append('payment_reference', this.payForm.payment_reference || '');
                const fileInput = this.$refs.payVoucherInput;
                if (fileInput && fileInput.files && fileInput.files[0]) {
                    fd.append('receipt_file', fileInput.files[0]);
                }

                this.submitting = true;
                this.errorMsg = '';
                fetch(this.item.action_url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: fd
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Payment confirmation failed.');
                    await window.erpPopup.success(data.message || 'Payment recorded successfully.');
                    this.advanceQueueOrReload();
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Request failed.';
                })
                .finally(() => {
                    this.submitting = false;
                });
            },
            submitAction(action, extra = {}, reloadAfter = true) {
                if (!this.item) return;
                this.submitting = true;
                this.errorMsg = '';
                fetch(this.item.action_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(Object.assign({ action }, extra))
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Action failed.');
                    if (reloadAfter) {
                        this.advanceQueueOrReload();
                    }
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Request failed.';
                })
                .finally(() => {
                    this.submitting = false;
                });
            }
        };
    }
</script>
