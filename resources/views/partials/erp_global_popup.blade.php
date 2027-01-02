@php
    $erpAutoFlashPopup = $erpAutoFlashPopup ?? true;
    $erpPopupLanguage = \App\Services\PopupLanguageService::currentLanguage();
    $erpPopupDict = \App\Services\PopupLanguageService::dictionaryPayload();
    $erpFlashQueue = [];

    if ($erpAutoFlashPopup) {
        $popupViewUrl = session('popup_view_url');
        $popupViewLabel = session('popup_view_label');

        if (session('success')) {
            $erpFlashQueue[] = [
                'variant' => 'success',
                'title' => 'Success',
                'message' => (string) session('success'),
                'confirmText' => 'OK',
                'secondaryText' => $popupViewUrl ? ($popupViewLabel ?: 'View') : null,
                'secondaryIcon' => $popupViewUrl ? 'fa-solid fa-eye' : null,
                'secondaryUrl' => $popupViewUrl ?: null,
            ];
        } elseif (session('status')) {
            $rawStatus = (string) session('status');
            $statusMap = [
                'password-updated' => 'Your password has been updated successfully.',
                'profile-updated' => 'Your profile details have been saved successfully.',
                'verification-link-sent' => 'A fresh verification link has been sent to your email address.',
            ];
            $erpFlashQueue[] = [
                'variant' => isset($statusMap[$rawStatus]) ? 'success' : 'info',
                'title' => isset($statusMap[$rawStatus]) ? 'Success' : 'Information',
                'message' => $statusMap[$rawStatus] ?? $rawStatus,
                'confirmText' => 'OK',
            ];
        }

        if (session('warning')) {
            $erpFlashQueue[] = [
                'variant' => 'warning',
                'title' => 'Warning',
                'message' => (string) session('warning'),
                'confirmText' => 'OK',
            ];
        }

        if (session('limit_warning')) {
            $erpFlashQueue[] = [
                'variant' => 'warning',
                'title' => 'Warning',
                'message' => (string) session('limit_warning'),
                'confirmText' => 'OK',
            ];
        }

        if (session('error')) {
            $erpFlashQueue[] = [
                'variant' => 'error',
                'title' => 'Error',
                'message' => (string) session('error'),
                'confirmText' => 'OK',
            ];
        } elseif (isset($errors) && $errors->any()) {
            $errList = array_values(array_unique($errors->all()));
            $erpFlashQueue[] = [
                'variant' => $errors->has('duplicate_token') ? 'error' : 'warning',
                'title' => $errors->has('duplicate_token') ? 'Duplicate Token Error' : 'Warning',
                'message' => count($errList) === 1
                    ? (string) $errList[0]
                    : 'Please review the following validation issues before continuing:',
                'details' => count($errList) > 1 ? $errList : [],
                'confirmText' => 'OK',
            ];
        }

        if (session('info')) {
            $erpFlashQueue[] = [
                'variant' => 'info',
                'title' => 'Information',
                'message' => (string) session('info'),
                'confirmText' => 'OK',
            ];
        }
    }

    $erpFlashPayload = !empty($erpFlashQueue)
        ? [
            'id' => hash('sha256', json_encode($erpFlashQueue) . '|' . request()->fullUrl() . '|' . session()->getId()),
            'items' => $erpFlashQueue,
        ]
        : null;
@endphp

<style id="erp-global-popup-styles">
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 100050;
        background: rgba(15, 23, 42, 0.52);
        backdrop-filter: blur(2.5px);
        align-items: center;
        justify-content: center;
        padding: 16px;
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    @keyframes erpPopupCardIn {
        from {
            opacity: 0;
            transform: translateY(8px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card {
        width: 100%;
        max-width: 364px;
        background: #FFFFFF !important;
        border-radius: 20px !important;
        overflow: hidden !important;
        animation: erpPopupCardIn 0.17s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="info"],
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="reminder"] {
        border: 1.5px solid #93C5FD !important;
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.28), 0 8px 24px rgba(18, 115, 235, 0.24) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="success"] {
        border: 1.5px solid #86EFAC !important;
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.28), 0 8px 24px rgba(22, 163, 74, 0.24) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="warning"] {
        border: 1.5px solid #FDBA74 !important;
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.28), 0 8px 24px rgba(234, 88, 12, 0.24) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="delete"],
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="error"] {
        border: 1.5px solid #FCA5A5 !important;
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.28), 0 8px 24px rgba(220, 38, 38, 0.26) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="confirm"] {
        border: 1.5px solid #C4B5FD !important;
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.28), 0 8px 24px rgba(124, 58, 237, 0.24) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-head {
        position: relative;
        z-index: 1;
        padding: 12px 17px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #FFFFFF !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.40);
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="info"] .erp-popup-head,
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="reminder"] .erp-popup-head {
        background: linear-gradient(180deg, #1E90FF 0%, #004BB5 100%) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="success"] .erp-popup-head {
        background: linear-gradient(180deg, #19CD3B 0%, #05801B 100%) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="warning"] .erp-popup-head {
        background: linear-gradient(180deg, #FFB800 0%, #E56B00 100%) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="delete"] .erp-popup-head,
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="error"] .erp-popup-head {
        background: linear-gradient(180deg, #F02028 0%, #BD0606 100%) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="confirm"] .erp-popup-head {
        background: linear-gradient(180deg, #8F2DF7 0%, #590AB5 100%) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-head-left {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] #globalConfirmDeleteTitle {
        font-size: 16.5px;
        font-weight: 700;
        color: #FFFFFF !important;
        letter-spacing: -0.01em;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] #globalConfirmDeleteClose {
        background: transparent !important;
        border: none !important;
        color: #FFFFFF !important;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        padding: 2px 5px;
        border-radius: 6px;
        font-weight: 600;
        opacity: 0.94;
        transition: opacity 0.14s ease, transform 0.14s ease;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] #globalConfirmDeleteClose:hover {
        opacity: 1;
        transform: scale(1.08);
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-body {
        position: relative;
        z-index: 2;
        margin-top: -11px;
        background: #FFFFFF !important;
        border-radius: 15px 15px 20px 20px;
        padding: 20px 24px 22px;
        text-align: center;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-badge-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 13px;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-rem-heading {
        display: none;
        margin: 0 auto 4px;
        font-size: 17px;
        font-weight: 800;
        color: #0B45A3 !important;
        line-height: 1.3;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="reminder"] .erp-popup-rem-heading.is-visible {
        display: block;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] #globalConfirmDeleteMsg {
        margin: 0 auto;
        max-width: 292px;
        font-size: 14px;
        font-weight: 600;
        color: #0F172A !important;
        line-height: 1.48;
        overflow-wrap: anywhere;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-hl {
        color: #0B45A3;
        font-weight: 800;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="warning"] .erp-popup-hl {
        color: #C2410C;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="delete"] .erp-popup-hl,
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="error"] .erp-popup-hl {
        color: #B91C1C;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="error"] .erp-popup-details {
        background: #FFF1F2;
        border-color: #FDA4AF;
        color: #9F1239;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-details {
        display: none;
        margin: 11px auto 0;
        padding: 9px 12px;
        max-height: 135px;
        overflow-y: auto;
        text-align: left;
        background: #FFF7ED;
        border: 1px solid #FED7AA;
        border-radius: 10px;
        font-size: 12.2px;
        font-weight: 600;
        color: #9A3412;
        line-height: 1.42;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-details.is-visible {
        display: block;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-details ul {
        margin: 0;
        padding-left: 16px;
        list-style: disc;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-details li + li {
        margin-top: 3px;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-rem-pill {
        display: none;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin: 11px auto 0;
        padding: 6px 14px;
        border-radius: 10px;
        background: #EAF2FF !important;
        border: 1px solid #C2DBFF !important;
        color: #0B2863 !important;
        font-size: 12.5px;
        font-weight: 700;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-rem-pill.is-visible {
        display: inline-flex;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-actions {
        margin-top: 19px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-btn {
        min-width: 122px;
        height: 39px;
        padding: 0 18px;
        border-radius: 10px !important;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: transform 0.12s ease, filter 0.14s ease, box-shadow 0.14s ease;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-btn:hover {
        filter: brightness(1.04);
        transform: translateY(-1px);
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-btn:active {
        transform: translateY(0);
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] #globalConfirmDeleteCancel {
        border: 1.5px solid #9CC0EC !important;
        background: linear-gradient(180deg, #FFFFFF 0%, #E6F0FF 100%) !important;
        color: #0B2863 !important;
        box-shadow: 0 3px 8px rgba(21, 101, 192, 0.14) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="info"] #globalConfirmDeleteOk,
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="reminder"] #globalConfirmDeleteOk {
        border: 1.5px solid #003594 !important;
        background: linear-gradient(180deg, #1273EB 0%, #003A9D 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(0, 68, 179, 0.34) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="success"] #globalConfirmDeleteOk {
        border: 1.5px solid #04680D !important;
        background: linear-gradient(180deg, #18B624 0%, #067A10 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(6, 122, 16, 0.34) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="warning"] #globalConfirmDeleteOk {
        border: 1.5px solid #C2410C !important;
        background: linear-gradient(180deg, #FF9100 0%, #DE5200 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(222, 82, 0, 0.34) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="delete"] #globalConfirmDeleteOk,
    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="error"] #globalConfirmDeleteOk {
        border: 1.5px solid #A30505 !important;
        background: linear-gradient(180deg, #ED2222 0%, #BD0606 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(189, 6, 6, 0.34) !important;
    }

    #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] .erp-popup-card[data-variant="confirm"] #globalConfirmDeleteOk {
        border: 1.5px solid #420596 !important;
        background: linear-gradient(180deg, #7C1FF2 0%, #4E07AF 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(90, 12, 184, 0.34) !important;
    }

    @media print {
        #globalConfirmDeleteBackdrop[data-erp-global-popup="1"] {
            display: none !important;
        }
    }
</style>

<!-- Global Unified 6-Variant ERP Popup System -->
<div id="globalConfirmDeleteBackdrop"
     data-erp-global-popup="1"
     role="dialog"
     aria-modal="true"
     aria-labelledby="globalConfirmDeleteTitle">
    <div id="erpGlobalPopupCard" class="erp-popup-card" data-variant="delete">
        <div class="erp-popup-head">
            <div class="erp-popup-head-left">
                <span id="erpGlobalPopupHeadIcon" style="display:inline-flex;align-items:center;justify-content:center;" aria-hidden="true"></span>
                <span id="globalConfirmDeleteTitle">Confirm Delete</span>
            </div>
            <button type="button" id="globalConfirmDeleteClose" aria-label="Close">&times;</button>
        </div>

        <div class="erp-popup-body">
            <div id="erpGlobalPopupBadge" class="erp-popup-badge-wrap" aria-hidden="true"></div>
            <h4 id="erpGlobalPopupRemHeading" class="erp-popup-rem-heading"></h4>
            <p id="globalConfirmDeleteMsg">Are you sure you want to delete this record?</p>
            <div id="erpGlobalPopupDetails" class="erp-popup-details"></div>
            <div id="erpGlobalPopupRemPill" class="erp-popup-rem-pill">
                <i class="fa-solid fa-calendar-days" style="color:#0866D9;" aria-hidden="true"></i>
                <span id="erpGlobalPopupRemDue"></span>
            </div>

            <div class="erp-popup-actions">
                <button type="button" id="globalConfirmDeleteCancel" class="erp-popup-btn erp-popup-btn-sec">
                    <span id="erpPopupSecIconWrap" style="display:none;"></span>
                    <span id="erpPopupSecText">Cancel</span>
                </button>
                <button type="button" id="globalConfirmDeleteOk" class="erp-popup-btn erp-popup-btn-pri">
                    <span id="erpPopupPriText">Delete</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__erpGlobalPopupReady) return;
        window.__erpGlobalPopupReady = true;

        const backdrop = document.getElementById('globalConfirmDeleteBackdrop');
        const cardEl = document.getElementById('erpGlobalPopupCard');
        const headIconEl = document.getElementById('erpGlobalPopupHeadIcon');
        const titleEl = document.getElementById('globalConfirmDeleteTitle');
        const badgeEl = document.getElementById('erpGlobalPopupBadge');
        const remHeadingEl = document.getElementById('erpGlobalPopupRemHeading');
        const msgEl = document.getElementById('globalConfirmDeleteMsg');
        const detailsEl = document.getElementById('erpGlobalPopupDetails');
        const remPillEl = document.getElementById('erpGlobalPopupRemPill');
        const remDueEl = document.getElementById('erpGlobalPopupRemDue');
        const secBtn = document.getElementById('globalConfirmDeleteCancel');
        const secIconWrap = document.getElementById('erpPopupSecIconWrap');
        const secTextEl = document.getElementById('erpPopupSecText');
        const okBtn = document.getElementById('globalConfirmDeleteOk');
        const priTextEl = document.getElementById('erpPopupPriText');
        const closeBtn = document.getElementById('globalConfirmDeleteClose');

        const HEAD_ICONS = {
            info: '<svg width="21" height="21" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" stroke="#fff" stroke-width="2"/><circle cx="12" cy="8" r="1.35" fill="#fff"/><path d="M12 11.2v5.6" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></svg>',
            success: '<svg width="21" height="21" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" stroke="#fff" stroke-width="2"/><path d="M8.3 12.2l2.6 2.6 5-5.3" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            warning: '<svg width="21" height="21" viewBox="0 0 24 24" fill="none"><path d="M12 3.4L2.6 19.8a1.1 1.1 0 00.96 1.65h16.88a1.1 1.1 0 00.96-1.65L12 3.4z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/><path d="M12 9.4v5.1" stroke="#fff" stroke-width="2.1" stroke-linecap="round"/><circle cx="12" cy="17.5" r="1.2" fill="#fff"/></svg>',
            delete: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6.5h16M9.5 6.5V4.5a1 1 0 011-1h3a1 1 0 011 1v2M6.5 6.5l.8 12.8a1.5 1.5 0 001.5 1.4h6.4a1.5 1.5 0 001.5-1.4l.8-12.8M10 10.6v6M14 10.6v6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            error: '<svg width="21" height="21" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" stroke="#fff" stroke-width="2"/><path d="M12 7.6v5.8" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="16.5" r="1.25" fill="#fff"/></svg>',
            confirm: '<svg width="21" height="21" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" stroke="#fff" stroke-width="2"/><path d="M9.7 9.4a2.4 2.4 0 014.6.8c0 1.6-2.3 2-2.3 3.4" stroke="#fff" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="16.9" r="1.2" fill="#fff"/></svg>',
            reminder: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M18 14.5v-3.7a6 6 0 10-12 0v3.7l-1.7 2.2a.7.7 0 00.55 1.13h14.3a.7.7 0 00.55-1.13L18 14.5zM9.8 18a2.2 2.2 0 004.4 0" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
        };

        const BADGE_SVGS = {
            info: '<svg width="64" height="64" viewBox="0 0 68 68" style="filter:drop-shadow(0 6px 12px rgba(0,82,204,0.34));"><defs><linearGradient id="erpBgInfo" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#48A6FF"/><stop offset="100%" stop-color="#0055D4"/></linearGradient></defs><circle cx="34" cy="34" r="31" fill="url(#erpBgInfo)"/><ellipse cx="34" cy="16" rx="18" ry="8" fill="#ffffff" opacity="0.22"/><circle cx="34" cy="21" r="3.8" fill="#ffffff"/><rect x="30.6" y="29" width="6.8" height="21" rx="3.4" fill="#ffffff"/></svg>',
            success: '<svg width="64" height="64" viewBox="0 0 68 68" style="filter:drop-shadow(0 6px 12px rgba(10,138,24,0.34));"><defs><linearGradient id="erpBgSuccess" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#4BE84B"/><stop offset="100%" stop-color="#0BA00B"/></linearGradient></defs><circle cx="34" cy="34" r="31" fill="url(#erpBgSuccess)"/><ellipse cx="34" cy="16" rx="18" ry="8" fill="#ffffff" opacity="0.24"/><path d="M21.5 34.8l8.6 8.6 17-17.8" fill="none" stroke="#ffffff" stroke-width="6.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            warning: '<svg width="68" height="64" viewBox="0 0 72 68" style="filter:drop-shadow(0 6px 12px rgba(230,90,0,0.34));"><defs><linearGradient id="erpBgWarn" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FFB21A"/><stop offset="100%" stop-color="#E65800"/></linearGradient></defs><path d="M36 5.5c2.2 0 4.2 1.15 5.35 3.1l25.1 44.2c2.25 3.96-.6 8.9-5.15 8.9H10.7c-4.55 0-7.4-4.94-5.15-8.9l25.1-44.2C31.8 6.65 33.8 5.5 36 5.5z" fill="url(#erpBgWarn)"/><rect x="32.6" y="23.5" width="6.8" height="19.5" rx="3.4" fill="#ffffff"/><circle cx="36" cy="50.5" r="3.9" fill="#ffffff"/></svg>',
            delete: '<svg width="64" height="64" viewBox="0 0 68 68" style="filter:drop-shadow(0 6px 12px rgba(220,38,38,0.34));"><defs><linearGradient id="erpBgDel" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FF5963"/><stop offset="100%" stop-color="#DE1421"/></linearGradient></defs><circle cx="34" cy="34" r="31" fill="url(#erpBgDel)"/><ellipse cx="34" cy="16" rx="18" ry="8" fill="#ffffff" opacity="0.22"/><path d="M21 23h26M29 23v-3.5a2 2 0 012-2h6a2 2 0 012 2V23M24.2 26.5l1.3 21.8a2.5 2.5 0 002.5 2.35h12a2.5 2.5 0 002.5-2.35l1.3-21.8H24.2z" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/><line x1="30" y1="31.5" x2="30" y2="44.5" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"/><line x1="34" y1="31.5" x2="34" y2="44.5" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"/><line x1="38" y1="31.5" x2="38" y2="44.5" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"/></svg>',
            error: '<svg width="64" height="64" viewBox="0 0 68 68" style="filter:drop-shadow(0 6px 12px rgba(220,38,38,0.34));"><defs><linearGradient id="erpBgErr" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FF5963"/><stop offset="100%" stop-color="#DE1421"/></linearGradient></defs><circle cx="34" cy="34" r="31" fill="url(#erpBgErr)"/><ellipse cx="34" cy="16" rx="18" ry="8" fill="#ffffff" opacity="0.22"/><rect x="30.6" y="18" width="6.8" height="22" rx="3.4" fill="#ffffff"/><circle cx="34" cy="48.2" r="4" fill="#ffffff"/></svg>',
            confirm: '<svg width="64" height="64" viewBox="0 0 68 68" style="filter:drop-shadow(0 6px 12px rgba(104,15,224,0.34));"><defs><linearGradient id="erpBgConf" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#A84DFF"/><stop offset="100%" stop-color="#650BD8"/></linearGradient></defs><circle cx="34" cy="34" r="31" fill="url(#erpBgConf)"/><ellipse cx="34" cy="16" rx="18" ry="8" fill="#ffffff" opacity="0.22"/><path d="M26.5 26.2c0-4.4 3.4-7.7 7.8-7.7 4.4 0 7.6 3 7.6 7 0 4.6-5 5.8-5.5 9.6v1.2" fill="none" stroke="#ffffff" stroke-width="5.6" stroke-linecap="round"/><circle cx="35.9" cy="46.8" r="3.6" fill="#ffffff"/></svg>',
            reminder: '<svg width="86" height="64" viewBox="0 0 92 68" style="filter:drop-shadow(0 6px 10px rgba(217,119,6,0.28));"><defs><linearGradient id="erpBellBody" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#FFE666"/><stop offset="45%" stop-color="#FFB319"/><stop offset="100%" stop-color="#D97706"/></linearGradient></defs><path d="M18 22c-3.5 5-3.5 14 0 19M11.5 18c-5 7-5 20 0 27" fill="none" stroke="#FBBF24" stroke-width="2.6" stroke-linecap="round"/><path d="M74 22c3.5 5 3.5 14 0 19M80.5 18c5 7 5 20 0 27" fill="none" stroke="#FBBF24" stroke-width="2.6" stroke-linecap="round"/><circle cx="46" cy="54.5" r="5.5" fill="#D97706"/><circle cx="46" cy="10.5" r="3.8" fill="#F59E0B"/><path d="M46 12.5c-9.8 0-16.5 7-16.5 17.5v9.8l-5.2 6.8c-1.1 1.45-.05 3.6 1.78 3.6h39.84c1.83 0 2.88-2.15 1.78-3.6l-5.2-6.8V30c0-10.5-6.7-17.5-16.5-17.5z" fill="url(#erpBellBody)"/><path d="M36 22c1.6-4.2 5.2-6.5 9.5-6.5" fill="none" stroke="#FFFBEB" stroke-width="2.5" stroke-linecap="round" opacity="0.72"/></svg>'
        };

        const DEFAULTS = {
            info: { title: 'Information', confirmText: 'OK', cancelText: 'Cancel', showCancel: false },
            success: { title: 'Success', confirmText: 'OK', cancelText: 'Cancel', showCancel: false },
            warning: { title: 'Warning', confirmText: 'OK', cancelText: 'Cancel', showCancel: false },
            error: { title: 'Error', confirmText: 'OK', cancelText: 'Cancel', showCancel: false },
            delete: { title: 'Confirm Delete', confirmText: 'Delete', cancelText: 'Cancel', showCancel: true },
            confirm: { title: 'Confirmation', confirmText: 'Yes, Submit', cancelText: 'No', showCancel: true },
            reminder: { title: 'Reminder', confirmText: 'View Task', cancelText: 'Snooze', showCancel: true, heading: 'Upcoming Task', secondaryIcon: 'fa-solid fa-clock' }
        };

        let activePopupLang = @json($erpPopupLanguage);
        const POPUP_DICT = @json($erpPopupDict);
        const COMPILED_REGEX_RULES = (Array.isArray(POPUP_DICT.regexRules) ? POPUP_DICT.regexRules : []).map(pair => {
            try {
                return { re: new RegExp(pair[0], 'i'), rep: pair[1] };
            } catch (e) {
                return null;
            }
        }).filter(Boolean);

        function lookupDict(map, text) {
            if (!text) return text;
            const raw = String(text).trim();
            if (!raw || !map) return raw;
            if (Object.prototype.hasOwnProperty.call(map, raw)) return map[raw];
            const lower = raw.toLowerCase();
            for (const k of Object.keys(map)) {
                if (k.toLowerCase() === lower) return map[k];
            }
            return raw;
        }

        function translateMessageText(rawText) {
            if (rawText === null || rawText === undefined) return '';
            const txt = String(rawText).trim();
            if (!txt) return '';

            if (POPUP_DICT.exactMessages) {
                if (Object.prototype.hasOwnProperty.call(POPUP_DICT.exactMessages, txt)) {
                    return POPUP_DICT.exactMessages[txt];
                }
                const lower = txt.toLowerCase();
                for (const k of Object.keys(POPUP_DICT.exactMessages)) {
                    if (k.toLowerCase() === lower) return POPUP_DICT.exactMessages[k];
                }
            }

            for (let i = 0; i < COMPILED_REGEX_RULES.length; i++) {
                const rule = COMPILED_REGEX_RULES[i];
                if (rule.re.test(txt)) {
                    return txt.replace(rule.re, rule.rep);
                }
            }

            if (txt.includes('\n')) {
                return txt.split('\n').map(line => translateMessageText(line)).join('\n');
            }

            let out = txt;
            const subs = Array.isArray(POPUP_DICT.phraseSubstitutions) ? POPUP_DICT.phraseSubstitutions : [];
            for (let i = 0; i < subs.length; i++) {
                const src = subs[i][0];
                const dst = subs[i][1];
                if (!src) continue;
                const esc = src.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                out = out.replace(new RegExp(esc, 'gi'), dst);
            }
            return out;
        }

        function translateDueText(rawDue) {
            if (!rawDue) return '';
            const str = String(rawDue).trim();
            if (!str) return '';
            const prefix = POPUP_DICT.duePrefix || 'Akhri Tareekh:';
            if (/^Due Date\s*:/i.test(str)) {
                return str.replace(/^Due Date\s*:/i, prefix);
            }
            if (/^Due\s*:/i.test(str)) {
                return str.replace(/^Due\s*:/i, prefix);
            }
            if (/^Akhri Tareekh\s*:/i.test(str)) {
                return str;
            }
            return prefix + ' ' + str;
        }

        function translatePayload(payload, overrideLang) {
            const p = Object.assign({}, payload || {});
            const lang = overrideLang || activePopupLang;
            if (lang !== 'roman_ur') {
                return p;
            }
            p.title = lookupDict(POPUP_DICT.titles, p.title || '');
            p.heading = p.heading ? lookupDict(POPUP_DICT.headings, p.heading) : '';
            p.message = translateMessageText(p.message || '');
            p.details = Array.isArray(p.details) ? p.details.map(item => translateMessageText(item)) : [];
            p.dueDate = p.dueDate ? translateDueText(p.dueDate) : '';
            p.confirmText = lookupDict(POPUP_DICT.buttons, p.confirmText || '');
            p.cancelText = lookupDict(POPUP_DICT.buttons, p.cancelText || '');
            return p;
        }

        const popupQueue = [];
        let activeState = null;
        let lastFocusEl = null;

        function escHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatMessageHtml(raw) {
            const safe = escHtml(raw);
            return safe.replace(
                /(\b(?:INV|REC|CHQ|BIL|TDL|EXP)-[A-Za-z0-9-]+|\b(?:PKR|Rs\.?)\s*[\d,]+(?:\.\d{1,2})?|#[A-Za-z0-9-]{2,})/g,
                '<span class="erp-popup-hl">$1</span>'
            );
        }

        function finishActive(outcome) {
            if (!activeState) return;
            const current = activeState;
            activeState = null;

            if (backdrop) backdrop.style.display = 'none';

            if (outcome.confirmed && typeof current.onConfirm === 'function') {
                try { current.onConfirm(outcome); } catch (err) { console.error(err); }
            } else if (outcome.action === 'secondary' && typeof current.onSecondary === 'function') {
                try { current.onSecondary(outcome); } catch (err) { console.error(err); }
            } else if (!outcome.confirmed && typeof current.onCancel === 'function') {
                try { current.onCancel(outcome); } catch (err) { console.error(err); }
            }

            if (outcome.confirmed && current.primaryUrl) {
                if (typeof current.resolve === 'function') current.resolve(outcome);
                window.location.href = current.primaryUrl;
                return;
            }
            if (outcome.action === 'secondary' && current.secondaryUrl) {
                if (typeof current.resolve === 'function') current.resolve(outcome);
                window.location.href = current.secondaryUrl;
                return;
            }

            if (typeof current.resolve === 'function') current.resolve(outcome);

            if (typeof current.onClose === 'function') {
                try { current.onClose(outcome); } catch (err) { console.error(err); }
            }

            if (popupQueue.length > 0) {
                const next = popupQueue.shift();
                setTimeout(() => renderPopup(next.opts, next.resolve), 90);
            } else if (lastFocusEl && typeof lastFocusEl.focus === 'function') {
                const f = lastFocusEl;
                lastFocusEl = null;
                try { f.focus(); } catch (e) {}
            }
        }

        function renderPopup(opts, resolve) {
            const variant = DEFAULTS[opts?.variant] ? opts.variant : 'info';
            const def = DEFAULTS[variant];

            if (!activeState && !lastFocusEl) {
                lastFocusEl = document.activeElement;
            }

            const rawTitle = (opts.title && String(opts.title).trim()) || def.title;
            const rawMessage = (opts.message && String(opts.message).trim()) || (variant === 'delete' ? 'Are you sure you want to delete this record?' : '');
            const rawDetails = Array.isArray(opts.details) ? opts.details.filter(Boolean) : [];
            const rawHeading = opts.heading !== undefined ? opts.heading : (def.heading || '');
            const rawDueDate = opts.dueDate || '';
            const rawConfirmText = opts.confirmText || def.confirmText;
            const rawCancelText = opts.cancelText || opts.secondaryText || def.cancelText;

            const localized = translatePayload({
                variant,
                title: rawTitle,
                message: rawMessage,
                details: rawDetails,
                heading: rawHeading,
                dueDate: rawDueDate,
                confirmText: rawConfirmText,
                cancelText: rawCancelText
            });

            const title = localized.title;
            const message = localized.message;
            const details = localized.details;
            const heading = localized.heading;
            const dueDate = localized.dueDate;
            const confirmText = localized.confirmText;
            const cancelText = localized.cancelText;

            const hasSecondaryUrl = Boolean(opts.secondaryUrl);
            const hasSecondaryCb = typeof opts.onSecondary === 'function';
            const showSecondary = opts.showCancel !== undefined
                ? Boolean(opts.showCancel)
                : (def.showCancel || hasSecondaryUrl || hasSecondaryCb || Boolean(opts.secondaryText));
            const secIcon = opts.secondaryIcon !== undefined ? opts.secondaryIcon : (def.secondaryIcon || '');

            if (cardEl) cardEl.setAttribute('data-variant', variant);
            if (headIconEl) headIconEl.innerHTML = HEAD_ICONS[variant] || HEAD_ICONS.info;
            if (titleEl) titleEl.textContent = title;
            if (badgeEl) badgeEl.innerHTML = BADGE_SVGS[variant] || BADGE_SVGS.info;

            if (remHeadingEl) {
                if (variant === 'reminder' && heading) {
                    remHeadingEl.textContent = heading;
                    remHeadingEl.classList.add('is-visible');
                } else {
                    remHeadingEl.textContent = '';
                    remHeadingEl.classList.remove('is-visible');
                }
            }

            if (msgEl) {
                msgEl.innerHTML = formatMessageHtml(message);
            }

            if (detailsEl) {
                if (details.length > 0) {
                    detailsEl.innerHTML = '<ul>' + details.map(item => '<li>' + escHtml(item) + '</li>').join('') + '</ul>';
                    detailsEl.classList.add('is-visible');
                } else {
                    detailsEl.innerHTML = '';
                    detailsEl.classList.remove('is-visible');
                }
            }

            if (remPillEl && remDueEl) {
                if (variant === 'reminder' && dueDate) {
                    remDueEl.textContent = (activePopupLang === 'roman_ur')
                        ? dueDate
                        : (String(dueDate).startsWith('Due') ? dueDate : ('Due Date: ' + dueDate));
                    remPillEl.classList.add('is-visible');
                } else {
                    remDueEl.textContent = '';
                    remPillEl.classList.remove('is-visible');
                }
            }

            if (secBtn && secTextEl) {
                secTextEl.textContent = cancelText;
                if (secIconWrap) {
                    if (secIcon) {
                        secIconWrap.innerHTML = '<i class="' + escHtml(secIcon) + '" aria-hidden="true"></i>';
                        secIconWrap.style.display = 'inline-flex';
                    } else {
                        secIconWrap.innerHTML = '';
                        secIconWrap.style.display = 'none';
                    }
                }
                secBtn.style.display = showSecondary ? 'inline-flex' : 'none';
            }

            if (priTextEl) priTextEl.textContent = confirmText;

            activeState = {
                onConfirm: opts.onConfirm,
                onSecondary: opts.onSecondary,
                onCancel: opts.onCancel,
                onClose: opts.onClose,
                primaryUrl: opts.primaryUrl || null,
                secondaryUrl: opts.secondaryUrl || null,
                resolve,
            };

            if (backdrop) {
                backdrop.style.display = 'flex';
                setTimeout(() => {
                    if (variant === 'delete' && showSecondary && secBtn) secBtn.focus();
                    else if (okBtn) okBtn.focus();
                }, 15);
            }
        }

        function showPopup(opts) {
            return new Promise((resolve) => {
                const payload = Object.assign({}, opts || {});
                if (!backdrop) {
                    resolve({ confirmed: false, action: 'close' });
                    return;
                }
                if (activeState) {
                    popupQueue.push({ opts: payload, resolve });
                } else {
                    renderPopup(payload, resolve);
                }
            });
        }

        function classifyAlertVariant(message) {
            const txt = String(message || '').trim();
            if (/\b(created successfully|saved successfully|updated successfully|assigned successfully|completed successfully|successfully)\b/i.test(txt) && !/\b(unable|failed|error|cannot)\b/i.test(txt)) {
                return 'success';
            }
            if (/\b(exceeded|duplicate|cannot|unable|invalid|error|failed|required|please select|please enter|please specify|maujood nahi|not available|no available|keep at least|still loading|at least one|must |later than)\b/i.test(txt)) {
                return 'warning';
            }
            return 'info';
        }

        function classifyConfirmVariant(message, formEl) {
            const txt = String(message || '') + ' ' + ((formEl && formEl.action) ? formEl.action : '');
            const hasDeleteMethod = Boolean(formEl && formEl.querySelector && formEl.querySelector('input[name="_method"][value="DELETE"], input[name="_method"][value="delete"]'));
            if (hasDeleteMethod || /\b(delete|remove|clear|revoke|permanent|destroy|purge)\b/i.test(txt)) {
                return 'delete';
            }
            if (/\b(rollback|undo|restore|replace|discard|unsaved)\b/i.test(txt)) {
                return 'warning';
            }
            return 'confirm';
        }

        window.erpPopup = {
            show: showPopup,
            info: (message, opts = {}) => showPopup(Object.assign({ variant: 'info', message }, opts)),
            success: (message, opts = {}) => showPopup(Object.assign({ variant: 'success', message }, opts)),
            warning: (message, opts = {}) => showPopup(Object.assign({ variant: 'warning', message }, opts)),
            error: (message, opts = {}) => showPopup(Object.assign({ variant: 'error', message }, opts)),
            delete: (message, onConfirm, opts = {}) => showPopup(Object.assign({ variant: 'delete', message, onConfirm, showCancel: true }, opts)),
            confirm: (message, onConfirm, opts = {}) => showPopup(Object.assign({ variant: 'confirm', message, onConfirm, showCancel: true }, opts)),
            reminder: (opts = {}) => showPopup(Object.assign({ variant: 'reminder', showCancel: true }, opts)),
            fromAlert: (message, opts = {}) => {
                const variant = classifyAlertVariant(message);
                return showPopup(Object.assign({ variant, message: String(message ?? '') }, opts));
            },
            close: () => finishActive({ confirmed: false, action: 'close' }),
            getLanguage: () => activePopupLang,
            setLanguage: (lang) => {
                activePopupLang = (lang === 'roman_ur' ? 'roman_ur' : 'en');
                return activePopupLang;
            },
            translatePayload: (payload, lang) => translatePayload(payload, lang),
        };

        window.openConfirmDeleteModal = function (message, onConfirm) {
            return window.erpPopup.delete(
                (message && String(message).trim()) || 'Are you sure you want to delete this record?',
                typeof onConfirm === 'function' ? onConfirm : null
            );
        };

        window.closeConfirmDeleteModal = function () {
            finishActive({ confirmed: false, action: 'close' });
        };

        window.confirmDelete = function (form, message) {
            if (!form) return false;
            if (form.dataset && form.dataset.confirmedDelete === '1') {
                form.dataset.confirmedDelete = '';
                return true;
            }
            window.openConfirmDeleteModal(
                message || (form.dataset && form.dataset.confirmDeleteMsg) || 'Are you sure you want to delete this record?',
                function () {
                    if (form.dataset) form.dataset.confirmedDelete = '1';
                    form.submit();
                }
            );
            return false;
        };

        // Replace native browser alert() globally across software
        window.__nativeAlert = window.alert;
        window.alert = function (msg) {
            return window.erpPopup.fromAlert(msg);
        };

        if (okBtn) {
            okBtn.addEventListener('click', () => finishActive({ confirmed: true, action: 'primary' }));
        }
        if (secBtn) {
            secBtn.addEventListener('click', () => finishActive({ confirmed: false, action: 'secondary' }));
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', () => finishActive({ confirmed: false, action: 'close' }));
        }
        if (backdrop) {
            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) finishActive({ confirmed: false, action: 'close' });
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && activeState) {
                finishActive({ confirmed: false, action: 'close' });
            }
        });

        function extractInlineConfirmMsg(attrText) {
            if (!attrText) return null;
            const m = String(attrText).match(/return\s+confirm\(\s*(['"`])([\s\S]*?)\1\s*\)\s*;?/i);
            return m ? m[2] : null;
        }

        function upgradeConfirmHandlers(root) {
            const scope = root && root.querySelectorAll ? root : document;

            // 1. Forms with onsubmit="return confirm(...)"
            scope.querySelectorAll('form[onsubmit]').forEach(function (form) {
                if (form.dataset.erpConfirmBound === '1') return;
                const msg = extractInlineConfirmMsg(form.getAttribute('onsubmit'));
                if (!msg) return;

                const variant = classifyConfirmVariant(msg, form);
                form.dataset.erpConfirmBound = '1';
                form.dataset.erpConfirmMsg = variant === 'delete'
                    ? 'Are you sure you want to delete this record?'
                    : msg;
                form.dataset.erpConfirmVariant = variant;
                form.removeAttribute('onsubmit');

                form.addEventListener('submit', function (e) {
                    if (form.dataset.erpConfirmed === '1' || form.dataset.confirmedDelete === '1') {
                        form.dataset.erpConfirmed = '';
                        form.dataset.confirmedDelete = '';
                        return;
                    }
                    e.preventDefault();
                    const v = form.dataset.erpConfirmVariant || 'confirm';
                    const promptMsg = form.dataset.erpConfirmMsg || msg;
                    const runSubmit = function () {
                        form.dataset.erpConfirmed = '1';
                        form.submit();
                    };
                    if (v === 'delete') {
                        window.erpPopup.delete(promptMsg, runSubmit);
                    } else if (v === 'warning') {
                        window.erpPopup.warning(promptMsg, { showCancel: true, confirmText: 'Proceed', cancelText: 'Cancel', onConfirm: runSubmit });
                    } else {
                        window.erpPopup.confirm(promptMsg, runSubmit, { confirmText: 'Yes, Confirm', cancelText: 'No' });
                    }
                });
            });

            // 2. Forms with data-confirm-delete or data-confirm
            scope.querySelectorAll('form[data-confirm-delete], form[data-confirm]').forEach(function (form) {
                if (form.dataset.erpConfirmBound === '1') return;
                form.dataset.erpConfirmBound = '1';
                const isDel = form.hasAttribute('data-confirm-delete');
                const promptMsg = form.getAttribute(isDel ? 'data-confirm-delete' : 'data-confirm');
                const variant = isDel ? 'delete' : (form.getAttribute('data-confirm-variant') || classifyConfirmVariant(promptMsg, form));

                form.addEventListener('submit', function (e) {
                    if (form.dataset.erpConfirmed === '1' || form.dataset.confirmedDelete === '1') {
                        form.dataset.erpConfirmed = '';
                        form.dataset.confirmedDelete = '';
                        return;
                    }
                    e.preventDefault();
                    const runSubmit = function () {
                        form.dataset.erpConfirmed = '1';
                        form.submit();
                    };
                    if (variant === 'delete') {
                        window.erpPopup.delete(promptMsg || 'Are you sure you want to delete this record?', runSubmit);
                    } else if (variant === 'warning') {
                        window.erpPopup.warning(promptMsg, { showCancel: true, confirmText: 'Proceed', cancelText: 'Cancel', onConfirm: runSubmit });
                    } else {
                        window.erpPopup.confirm(promptMsg, runSubmit);
                    }
                });
            });

            // 3. Clickable buttons/links with inline onclick="return confirm(...)"
            scope.querySelectorAll('button[onclick*="confirm("], a[onclick*="confirm("], input[onclick*="confirm("]').forEach(function (el) {
                if (el.dataset.erpConfirmClickBound === '1') return;
                const msg = extractInlineConfirmMsg(el.getAttribute('onclick'));
                if (!msg) return;

                el.dataset.erpConfirmClickBound = '1';
                el.removeAttribute('onclick');
                const form = el.closest('form');
                const variant = classifyConfirmVariant(msg, form);

                el.addEventListener('click', function (e) {
                    if (el.dataset.erpBypassClick === '1') {
                        el.dataset.erpBypassClick = '';
                        return;
                    }
                    e.preventDefault();
                    e.stopPropagation();

                    const proceed = function () {
                        if (el.tagName === 'A' && el.href) {
                            window.location.href = el.href;
                            return;
                        }
                        if (form) {
                            form.dataset.erpConfirmed = '1';
                            if (typeof form.requestSubmit === 'function') {
                                el.dataset.erpBypassClick = '1';
                                form.requestSubmit(el);
                            } else {
                                form.submit();
                            }
                        }
                    };

                    if (variant === 'delete') {
                        window.erpPopup.delete(msg, proceed);
                    } else if (variant === 'warning') {
                        window.erpPopup.warning(msg, { showCancel: true, confirmText: 'Proceed', cancelText: 'Cancel', onConfirm: proceed });
                    } else {
                        window.erpPopup.confirm(msg, proceed, { confirmText: 'Yes, Confirm', cancelText: 'No' });
                    }
                });
            });
        }

        function triggerInitialFlashPopups() {
            const payload = @json($erpFlashPayload);
            if (!payload || !Array.isArray(payload.items) || payload.items.length === 0) return;

            try {
                const key = 'erp_shown_flash_ids';
                const raw = sessionStorage.getItem(key);
                const seen = raw ? JSON.parse(raw) : [];
                if (Array.isArray(seen) && seen.includes(payload.id)) {
                    return;
                }
                const next = Array.isArray(seen) ? seen.slice(-20) : [];
                next.push(payload.id);
                sessionStorage.setItem(key, JSON.stringify(next));
            } catch (e) {}

            payload.items.forEach(item => window.erpPopup.show(item));
        }

        function onReady() {
            upgradeConfirmHandlers(document);
            triggerInitialFlashPopups();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', onReady);
        } else {
            onReady();
        }

        if (typeof MutationObserver !== 'undefined') {
            new MutationObserver(function (mutations) {
                for (let i = 0; i < mutations.length; i++) {
                    if (mutations[i].addedNodes && mutations[i].addedNodes.length > 0) {
                        upgradeConfirmHandlers(document);
                        break;
                    }
                }
            }).observe(document.documentElement, { childList: true, subtree: true });
        }
    })();
</script>
