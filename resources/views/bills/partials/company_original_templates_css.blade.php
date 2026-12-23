/* ==========================================================================
   DIGITAL ORIGINAL COMPANY INVOICE & QUOTATION TEMPLATES (A4 PRINT-READY)
   Note: @page size & orientation are injected per-page (e.g. Print Studio / Invoice Design)
   ========================================================================== */

.orig-doc-wrap {
    width: 100%;
    background: #ffffff;
    color: #111827;
    position: relative;
    font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
    line-height: 1.45;
}

.lh-print-frame {
    width: 100%;
    border-collapse: collapse;
    min-height: 297mm;
    background: #ffffff;
}

.lh-print-frame > thead.lh-official-header > tr > td,
.lh-print-frame > tbody.lh-body-frame > tr > td,
.lh-print-frame > tfoot.lh-official-footer > tr > td {
    padding: 0;
    border: none;
}

.lh-print-frame > thead.lh-official-header > tr > td {
    vertical-align: top;
}

.lh-print-frame > tbody.lh-body-frame > tr > td {
    vertical-align: top;
}

.lh-print-frame > tbody.lh-body-frame > tr > td > div:not(.tpl-comparative-white) {
    padding: 18px 36px 22px;
}

body.body-only-mode .lh-print-frame > tbody.lh-body-frame > tr > td > div:not(.tpl-comparative-white) {
    padding: 0;
}

.lh-print-frame > tfoot.lh-official-footer > tr > td {
    vertical-align: bottom;
}

.lh-plate-img {
    width: 100%;
    height: auto;
    display: block;
}

/* Company-Wise Stamp & Signature Overlays (Hidden unless Add Stamp & Signature is enabled) */
.lh-stamp-wrap {
    position: relative;
    display: inline-block;
}
.lh-stamp-overlay {
    display: none;
    position: absolute;
    bottom: var(--stamp-bottom, 14px);
    pointer-events: none;
    user-select: none;
    z-index: 6;
    line-height: 0;
}
.lh-stamp-overlay.lh-stamp-center {
    left: calc(50% + var(--stamp-offset-x, 0px));
    transform: translateX(-50%);
}
.lh-stamp-overlay.lh-stamp-left {
    left: var(--stamp-offset-x, 0px);
}
.lh-stamp-overlay.lh-stamp-right {
    right: calc(0px - var(--stamp-offset-x, 0px));
}
.lh-stamp-img {
    display: block;
    height: auto;
    max-width: none;
    mix-blend-mode: multiply;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
body.show-stamp-mode .lh-stamp-overlay {
    display: block;
}
body.show-stamp-mode .lh-sig-spaced {
    margin-top: 98px !important;
}
body.show-stamp-mode .lh-sig-spaced-tall {
    margin-top: 118px !important;
}
body.show-stamp-mode .lh-sig-spaced-rz {
    margin-top: 52px !important;
}

body.body-only-mode .lh-print-frame {
    min-height: auto !important;
}

body.body-only-mode thead.lh-official-header,
body.body-only-mode tfoot.lh-official-footer {
    display: none !important;
}

.orig-doc-wrap table:not(.lh-print-frame) {
    border-collapse: collapse;
    width: 100%;
}

.orig-doc-wrap table:not(.lh-print-frame) thead {
    display: table-header-group;
}

.orig-doc-wrap table:not(.lh-print-frame) tr,
.orig-avoid-break {
    page-break-inside: avoid;
    break-inside: avoid;
}

.orig-mono {
    font-family: 'Courier New', ui-monospace, monospace;
}

@media print {
    .orig-doc-wrap {
        padding: 0 !important;
        box-shadow: none !important;
    }
    .lh-print-frame {
        min-height: 274mm;
        width: 100%;
    }
    body.body-only-mode .lh-print-frame {
        min-height: auto !important;
    }
    thead.lh-official-header {
        display: table-header-group;
    }
    tfoot.lh-official-footer {
        display: table-footer-group;
    }
}

/* 1. AL MADINA ENTERPRISES */
.tpl-al-madina {
    padding: 18px 38px 24px;
    font-family: 'Inter', Arial, sans-serif;
}
.tpl-al-madina .am-top-grid {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding-bottom: 14px;
    border-bottom: 1px solid #cbd5e1;
    margin-bottom: 18px;
}
.tpl-al-madina .am-table th {
    background: #2b3648;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    padding: 9px 12px;
    border: 1px solid #1e293b;
}
.tpl-al-madina .am-table td {
    padding: 9px 12px;
    border: 1px solid #334155;
    font-size: 12.5px;
    font-weight: 600;
    color: #0f172a;
}
.tpl-al-madina .am-summary-pill {
    margin-top: 22px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    display: flex;
    overflow: hidden;
    background: #f8fafc;
}
.tpl-al-madina .am-summary-seg {
    flex: 1;
    padding: 12px 16px;
    text-align: center;
    border-right: 1px solid #cbd5e1;
}
.tpl-al-madina .am-summary-grand {
    flex: 1;
    padding: 12px 16px;
    text-align: center;
    background: #0b1324;
    color: #ffffff;
}
.tpl-al-madina .am-dashed {
    margin-top: 24px;
    border-top: 1px dashed #cbd5e1;
}

/* 2. SHAHEEN ENTERPRISES */
.tpl-shaheen {
    padding: 18px 40px 24px;
    font-family: 'Inter', Arial, sans-serif;
    color: #000000;
}
.tpl-shaheen .sh-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 26px;
}
.tpl-shaheen .sh-title {
    font-size: 32px;
    font-weight: 900;
    letter-spacing: 0.5px;
    line-height: 1;
}
.tpl-shaheen .sh-billno {
    font-size: 15px;
    font-weight: 800;
    border-bottom: 1.5px solid #000000;
    padding-bottom: 3px;
    min-width: 170px;
}
.tpl-shaheen .sh-parties {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 36px;
    margin-bottom: 24px;
}
.tpl-shaheen .sh-party-label {
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding-bottom: 5px;
    margin-bottom: 8px;
    border-bottom: 1px solid #000000;
}
.tpl-shaheen .sh-table th {
    border-top: 2px solid #000000;
    border-bottom: 2px solid #000000;
    padding: 8px 6px;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    text-align: left;
}
.tpl-shaheen .sh-table td {
    padding: 9px 6px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 12px;
}
.tpl-shaheen .sh-totals {
    width: 310px;
    margin-left: auto;
    margin-top: 14px;
    font-size: 12.5px;
}
.tpl-shaheen .sh-totals td {
    padding: 5px 6px;
}
.tpl-shaheen .sh-due-row td {
    border-top: 1.5px solid #000000;
    border-bottom: 2px solid #000000;
    font-size: 14px;
    font-weight: 900;
    padding: 7px 6px;
}

/* 3. COMZON */
.tpl-comzon {
    padding: 16px 36px 24px;
    font-family: Arial, sans-serif;
    color: #111827;
}
.tpl-comzon .cz-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 10px;
    border-bottom: 3px double #15803d;
    margin-bottom: 16px;
}
.tpl-comzon .cz-inv-badge {
    border: 2px solid #000000;
    padding: 5px 20px;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: 1px;
    display: inline-block;
    margin-bottom: 8px;
}
.tpl-comzon .cz-workbar {
    border: 1.5px solid #000000;
    text-align: center;
    font-weight: 700;
    padding: 5px 10px;
    font-size: 13px;
    margin: 14px 0 10px;
}
.tpl-comzon .cz-table th {
    border-top: 1.5px solid #000000;
    border-bottom: 1.5px solid #000000;
    padding: 8px 8px;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
}
.tpl-comzon .cz-table td {
    border-bottom: 1px solid #9ca3af;
    padding: 9px 8px;
    font-size: 12.5px;
}
.tpl-comzon .cz-total-box {
    border: 1.5px solid #000000;
    width: 240px;
    margin-left: auto;
    margin-top: 12px;
    padding: 6px 12px;
    font-size: 12.5px;
}

/* 4. ASRA TRADERS */
.tpl-asra {
    padding: 16px 32px 24px;
    font-family: Arial, sans-serif;
    color: #000000;
}
.tpl-asra .as-header-bar {
    background: #3d3f35;
    color: #ffffff;
    padding: 12px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.tpl-asra .as-badge {
    background: #facc15;
    color: #1f2937;
    font-weight: 900;
    font-size: 24px;
    padding: 2px 14px;
    border-radius: 6px;
    letter-spacing: 1px;
    line-height: 1.1;
}
.tpl-asra .as-grid-table th,
.tpl-asra .as-grid-table td {
    border: 1.5px double #000000;
    padding: 7px 10px;
    font-size: 12px;
}
.tpl-asra .as-grid-table th {
    font-weight: 800;
    text-align: center;
}

/* 5. AL-NOOR ENTERPRISES */
.tpl-al-noor {
    padding: 0;
    font-family: Arial, sans-serif;
    color: #111827;
}
.tpl-al-noor .an-body {
    padding: 14px 36px 22px;
}
.tpl-al-noor .an-table th {
    background: #e5e7eb;
    border-top: 1.5px solid #111827;
    border-bottom: 1.5px solid #111827;
    padding: 8px 10px;
    font-size: 12px;
    font-weight: 800;
}
.tpl-al-noor .an-table td {
    padding: 9px 10px;
    border-bottom: 1px solid #d1d5db;
    font-size: 12px;
}

/* 6. HAYAH ENTERPRISES */
.tpl-hayah {
    padding: 16px 34px 24px;
    font-family: Arial, sans-serif;
    color: #111827;
}
.tpl-hayah .hy-grid-table th,
.tpl-hayah .hy-grid-table td {
    border: 1px solid #111827;
    padding: 8px 10px;
    font-size: 12px;
}
.tpl-hayah .hy-grid-table th {
    font-weight: 800;
    text-align: center;
    background: #f8fafc;
}

/* 7. RIZWAN AUTOES */
.tpl-rizwan {
    padding: 20px 38px 24px;
    font-family: 'Inter', Arial, sans-serif;
    color: #111827;
}
.tpl-rizwan .rz-meta-pill {
    border: 1.5px solid #000000;
    background: #ffffff;
    color: #000000;
    border-radius: 40px 0 0 40px;
    padding: 10px 20px 10px 30px;
    font-size: 12.5px;
    font-weight: 700;
    min-width: 240px;
    line-height: 1.6;
}
.tpl-rizwan .rz-bar-head {
    display: grid;
    grid-template-columns: 3fr 0.8fr 1fr 1.1fr;
    background: #0f2b48;
    color: #ffffff;
    border-radius: 9999px;
    overflow: hidden;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    align-items: center;
    margin-bottom: 8px;
}
.tpl-rizwan .rz-bar-row {
    display: grid;
    grid-template-columns: 3fr 0.8fr 1fr 1.1fr;
    align-items: center;
    padding: 10px 16px;
    border-radius: 9999px;
    font-size: 12.5px;
    margin-bottom: 5px;
}
.tpl-rizwan .rz-bar-row.is-alt {
    background: #f1f3f5;
}
.tpl-rizwan .rz-stamp-pill {
    border: 1.5px solid #000000;
    background: #ffffff;
    color: #000000;
    font-weight: 800;
    border-radius: 9999px;
    padding: 12px 28px;
    font-size: 16px;
    display: inline-block;
}
.tpl-rizwan .rz-total-card {
    background: #0f2b48;
    color: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    width: 280px;
    margin-left: auto;
}

/* 8. AL-MEHRAN GASOLINE & PETROLEUM SERVICE */
.tpl-gasoline {
    padding: 0;
    font-family: Arial, sans-serif;
    color: #111827;
}
.tpl-gasoline .gs-table th,
.tpl-gasoline .gs-table td {
    border: 1px solid #000000;
    padding: 7px 6px;
    font-size: 11px;
    text-align: center;
}
.tpl-gasoline .gs-table th {
    font-weight: 800;
    background: #f9fafb;
}

/* 9. AL-MEHRAN ENTERPRISES */
.tpl-al-mehran-ent {
    padding: 0;
    font-family: Arial, sans-serif;
    color: #111827;
}
.tpl-al-mehran-ent .me-table th,
.tpl-al-mehran-ent .me-table td {
    border: 1px solid #9ca3af;
    padding: 8px 10px;
    font-size: 12px;
}
.tpl-al-mehran-ent .me-table th {
    font-weight: 800;
    color: #111827;
    border-top: 1.5px solid #111827;
    border-bottom: 1.5px solid #111827;
}

/* 10. NOBLE TRADERS */
.tpl-noble {
    padding: 0;
    font-family: Arial, sans-serif;
    color: #111827;
}
.tpl-noble .nb-table th,
.tpl-noble .nb-table td {
    border: 1px solid #cbd5e1;
    padding: 7px 10px;
    font-size: 12px;
}
.tpl-noble .nb-table th {
    background: #e2e8f0;
    font-weight: 800;
    text-align: center;
}

/* SHARED SALES TAX & DELIVERY CHALLAN TABLES */
.orig-sti-table th,
.orig-sti-table td {
    border: 1px solid #111827;
    padding: 7px 8px;
    font-size: 11.5px;
}
.orig-sti-table th {
    font-weight: 800;
    text-align: center;
    background: #f8fafc;
}
.orig-sti-dashed th,
.orig-sti-dashed td {
    border: 1.5px dashed #111827;
    padding: 7px 8px;
    font-size: 11.5px;
}
.orig-sti-dashed th {
    font-weight: 800;
    text-align: center;
}
