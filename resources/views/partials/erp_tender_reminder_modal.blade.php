<style id="erp-tender-reminder-styles">
    #erpTenderRemBackdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 100040;
        background: rgba(15, 23, 42, 0.56);
        backdrop-filter: blur(2.5px);
        align-items: center;
        justify-content: center;
        padding: 16px;
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    #erpTenderRemCard {
        width: 100%;
        max-width: 632px;
        background: #FFFFFF;
        border-radius: 18px;
        border: 1.5px solid #E11D48;
        box-shadow: 0 26px 56px rgba(15, 23, 42, 0.34), 0 8px 22px rgba(159, 18, 57, 0.24);
        overflow: hidden;
        animation: erpPopupCardIn 0.17s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .trm-head {
        background: linear-gradient(115deg, #9F1239 0%, #B91C42 52%, #6B0B26 100%);
        color: #FFFFFF;
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .trm-head-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.08rem;
        font-weight: 800;
        letter-spacing: -0.01em;
    }

    .trm-close {
        background: transparent;
        border: none;
        color: #FFFFFF;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        opacity: 0.94;
        padding: 2px 5px;
    }

    .trm-body {
        padding: 20px 22px 16px;
    }

    .trm-hero {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }

    .trm-hero-copy {
        flex: 1;
        min-width: 0;
    }

    .trm-heading {
        font-size: 1.24rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.24;
        margin: 0;
    }

    .trm-sub {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin-top: 4px;
    }

    .trm-panel {
        background: #EDF4FC;
        border: 1px solid #C8DCF5;
        border-radius: 13px;
        padding: 14px 16px;
    }

    .trm-grid-top {
        display: grid;
        grid-template-columns: 1.2fr 0.9fr 1fr;
        gap: 12px 14px;
    }

    .trm-grid-bot {
        display: grid;
        grid-template-columns: 0.9fr 1.2fr;
        gap: 12px 14px;
        margin-top: 12px;
    }

    .trm-lbl {
        font-size: 0.72rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 2px;
    }

    .trm-val {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0F172A;
        overflow-wrap: anywhere;
    }

    .trm-val-maroon {
        color: #9F1239;
    }

    .trm-check-lbl {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 13px;
        padding-top: 11px;
        width: 100%;
        border-top: 1px solid #C8DCF5;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0F172A;
    }

    .trm-check-input {
        -webkit-appearance: none;
        appearance: none;
        width: 16px;
        height: 16px;
        min-width: 16px;
        border-radius: 4px;
        border: 1.5px solid #94A3B8;
        background-color: #FFFFFF;
        display: inline-grid;
        place-content: center;
        cursor: pointer;
        margin: 0;
        position: relative;
        transition: background-color 0.14s ease, border-color 0.14s ease;
    }

    .trm-check-input::after {
        content: "";
        width: 9px;
        height: 5px;
        border-left: 2.2px solid #FFFFFF;
        border-bottom: 2.2px solid #FFFFFF;
        transform: rotate(-45deg) scale(0);
        margin-top: -1.5px;
        transition: transform 0.12s ease;
    }

    .trm-check-input:checked {
        background-color: #9F1239;
        border-color: #9F1239;
    }

    .trm-check-input:checked::after {
        transform: rotate(-45deg) scale(1);
    }

    .trm-check-input:focus-visible {
        outline: 2px solid #9F1239;
        outline-offset: 2px;
    }

    .trm-foot {
        padding: 6px 22px 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        background: #FFFFFF;
    }

    .trm-btn-outline {
        height: 40px;
        padding: 0 22px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1.5px solid #9F1239;
        color: #9F1239;
        font-size: 0.9rem;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .trm-btn-outline:hover {
        background: #FFF1F2;
    }

    .trm-btn-primary {
        height: 40px;
        padding: 0 24px;
        border-radius: 10px;
        background: linear-gradient(180deg, #B91C42 0%, #880E2D 100%);
        border: 1.5px solid #6B0B26;
        color: #FFFFFF;
        font-size: 0.9rem;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(159, 18, 57, 0.28);
    }

    .trm-btn-primary:hover {
        filter: brightness(1.06);
    }

    .trm-actions-right {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .trm-text-btn {
        background: transparent;
        border: none;
        color: #880E2D;
        font-size: 0.88rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        padding: 4px 6px;
        border-radius: 6px;
    }

    .trm-text-btn:hover {
        background: #FFF1F2;
    }

    @media (max-width: 600px) {
        .trm-grid-top,
        .trm-grid-bot {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        #erpTenderRemBackdrop { display: none !important; }
    }
</style>

<div id="erpTenderRemBackdrop" role="dialog" aria-modal="true" aria-labelledby="trmHeadTitle">
    <div id="erpTenderRemCard">
        <div class="trm-head">
            <div class="trm-head-title">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="4" y="4" width="16" height="17" rx="2.5" stroke="#fff" stroke-width="2"/>
                    <path d="M8.5 2.5v3M15.5 2.5v3M7.5 10l1.5 1.5 2.5-2.5M7.5 15l1.5 1.5 2.5-2.5M13 10.5h4M13 15.5h4" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span id="trmHeadTitle">Tender Deadline Reminder</span>
            </div>
            <button type="button" class="trm-close" onclick="window.closeTenderDeadlineReminder()" aria-label="Close">&times;</button>
        </div>

        <div class="trm-body">
            <div class="trm-hero">
                <svg width="74" height="68" viewBox="0 0 80 74" fill="none" aria-hidden="true" style="flex-shrink:0;">
                    <circle cx="40" cy="39" r="30" fill="#FDE8EE"/>
                    <path d="M12 19L16 25M6 27H12" stroke="#9F1239" stroke-width="2" stroke-linecap="round"/>
                    <path d="M66 13l1.5 3.5L71 18l-3.5 1.5L66 23l-1.5-3.5L61 18l3.5-1.5zM13 48l1.2 2.8L17 52l-2.8 1.2L13 56l-1.2-2.8L9 52l2.8-1.2z" fill="#9F1239"/>
                    <rect x="18" y="18" width="42" height="40" rx="8" fill="#ffffff" stroke="#880E2D" stroke-width="2.4"/>
                    <path d="M18 26c0-4.4 3.6-8 8-8h26c4.4 0 8 3.6 8 8v3H18v-3z" fill="#9F1239"/>
                    <rect x="27" y="13" width="4" height="8" rx="2" fill="#880E2D"/>
                    <rect x="47" y="13" width="4" height="8" rx="2" fill="#880E2D"/>
                    <rect x="25" y="34" width="7" height="6" rx="1.5" fill="#F4C7D2"/>
                    <rect x="35" y="34" width="7" height="6" rx="1.5" fill="#E11D48" fill-opacity="0.45"/>
                    <rect x="45" y="34" width="7" height="6" rx="1.5" fill="#F4C7D2"/>
                    <rect x="25" y="43" width="7" height="6" rx="1.5" fill="#F4C7D2"/>
                    <rect x="35" y="43" width="7" height="6" rx="1.5" fill="#F4C7D2"/>
                    <circle cx="56" cy="54" r="11" fill="#880E2D" stroke="#ffffff" stroke-width="2.4"/>
                    <path d="M51.5 54l3 3 6-6" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

                <div class="trm-hero-copy">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                        <h4 class="trm-heading" id="trmHeroHeading">Your Tender Submission Deadline is Approaching!</h4>
                        <span id="trmClosedBadge" style="display:none;padding:2px 9px;border-radius:999px;background:#FEE2E2;color:#B91C1C;border:1px solid #FCA5A5;font-size:11px;font-weight:800;">Closed</span>
                    </div>
                    <div class="trm-sub" id="trmHeroSub">Prepare and submit your tender before the closing date.</div>
                </div>
            </div>

            <div class="trm-panel">
                <div class="trm-grid-top">
                    <div>
                        <div class="trm-lbl">Tender Title</div>
                        <div class="trm-val" id="trmTenderTitle">—</div>
                    </div>
                    <div>
                        <div class="trm-lbl">Submission Date</div>
                        <div class="trm-val trm-val-maroon" id="trmSubDate">—</div>
                    </div>
                    <div>
                        <div class="trm-lbl">Department</div>
                        <div class="trm-val" id="trmDept">—</div>
                    </div>
                </div>

                <div class="trm-grid-bot">
                    <div>
                        <div class="trm-lbl">Tender No.</div>
                        <div class="trm-val" id="trmTenderNo">—</div>
                    </div>
                    <div>
                        <div class="trm-lbl">Submission Type</div>
                        <div class="trm-val" style="display:flex;align-items:center;gap:7px;">
                            <i class="fa-solid fa-laptop-file" style="color:#64748B;font-size:14px;" aria-hidden="true"></i>
                            <span id="trmSubType">Online – EPADS</span>
                        </div>
                    </div>
                </div>

                <label class="trm-check-lbl">
                    <input type="checkbox" id="trmRemindBefore" class="trm-check-input" checked>
                    <span>Remind me 1 day before</span>
                </label>
            </div>

            <div id="trmSnoozePanel" style="display:none;margin-top:12px;background:#FFF1F2;border:1px solid #FECDD3;border-radius:10px;padding:10px 14px;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                <span style="font-size:12.5px;font-weight:800;color:#880E2D;">Snooze tender reminder:</span>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button type="button" onclick="window.snoozeTenderDeadlineReminder('1h')" style="padding:5px 10px;border-radius:7px;background:#fff;border:1px solid #9F1239;color:#9F1239;font-size:11.5px;font-weight:700;cursor:pointer;">1 Hour</button>
                    <button type="button" onclick="window.snoozeTenderDeadlineReminder('evening')" style="padding:5px 10px;border-radius:7px;background:#fff;border:1px solid #9F1239;color:#9F1239;font-size:11.5px;font-weight:700;cursor:pointer;">This Evening</button>
                    <button type="button" onclick="window.snoozeTenderDeadlineReminder('tomorrow')" style="padding:5px 10px;border-radius:7px;background:#fff;border:1px solid #9F1239;color:#9F1239;font-size:11.5px;font-weight:700;cursor:pointer;">Tomorrow</button>
                </div>
            </div>
        </div>

        <div class="trm-foot">
            <a id="trmViewDetailsLink" href="#" class="trm-btn-outline">View Details</a>
            <a id="trmOpenTenderLink" href="#" class="trm-btn-primary">Open Tender</a>
            <div class="trm-actions-right">
                <button type="button" class="trm-text-btn" onclick="window.dismissTenderDeadlineReminder()">Dismiss</button>
                <span style="width:1px;height:16px;background:#CBD5E1;" aria-hidden="true"></span>
                <button type="button" class="trm-text-btn" onclick="const p=document.getElementById('trmSnoozePanel'); p.style.display = p.style.display==='flex' ? 'none' : 'flex';">
                    <i class="fa-solid fa-clock" style="color:#9F1239;" aria-hidden="true"></i>
                    <span>Snooze</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let activeTenderRem = null;
        const backdrop = document.getElementById('erpTenderRemBackdrop');

        window.openTenderDeadlineReminder = function (data) {
            if (!backdrop || !data) return;
            const existingRem = document.getElementById('deadlineReminderModal');
            if (existingRem) existingRem.classList.add('is-hidden');
            activeTenderRem = data;
            document.getElementById('trmTenderTitle').textContent = data.title || '—';
            document.getElementById('trmSubDate').textContent = data.submission_date || '—';
            document.getElementById('trmDept').textContent = data.department || '—';
            document.getElementById('trmTenderNo').textContent = data.tender_no || '—';
            document.getElementById('trmSubType').textContent = data.submission_type || 'Manual';
            document.getElementById('trmViewDetailsLink').href = data.detail_url || '#';
            document.getElementById('trmOpenTenderLink').href = data.open_url || data.detail_url || '#';

            const closedBadge = document.getElementById('trmClosedBadge');
            const headingEl = document.getElementById('trmHeroHeading');
            if (data.is_closed) {
                closedBadge.style.display = 'inline-block';
                headingEl.textContent = 'Tender Submission Window Closed';
            } else {
                closedBadge.style.display = 'none';
                headingEl.textContent = 'Your Tender Submission Deadline is Approaching!';
            }

            const chk = document.getElementById('trmRemindBefore');
            if (chk && data.id) {
                const stored = localStorage.getItem('erp_tender_rem_1d_' + data.id);
                chk.checked = stored === null ? true : stored === '1';
                chk.onchange = () => localStorage.setItem('erp_tender_rem_1d_' + data.id, chk.checked ? '1' : '0');
            }

            document.getElementById('trmSnoozePanel').style.display = 'none';
            backdrop.style.display = 'flex';
        };

        window.closeTenderDeadlineReminder = function () {
            if (backdrop) backdrop.style.display = 'none';
        };

        window.dismissTenderDeadlineReminder = function () {
            if (activeTenderRem && activeTenderRem.id) {
                try { sessionStorage.setItem('erp_tender_rem_dismiss_' + activeTenderRem.id, '1'); } catch (e) {}
            }
            window.closeTenderDeadlineReminder();
        };

        window.snoozeTenderDeadlineReminder = function (slot) {
            window.closeTenderDeadlineReminder();
            if (window.erpPopup) {
                window.erpPopup.info('Tender reminder snoozed (' + (slot === '1h' ? '1 Hour' : (slot === 'evening' ? 'This Evening' : 'Tomorrow')) + ').');
            }
        };

        if (backdrop) {
            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) window.closeTenderDeadlineReminder();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && backdrop && backdrop.style.display === 'flex') {
                window.closeTenderDeadlineReminder();
            }
        });
    })();
</script>
