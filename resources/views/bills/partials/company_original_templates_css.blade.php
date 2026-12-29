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
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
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

body.body-only-mode .lh-print-frame > tbody.lh-body-frame > tr > td > div:not(.tpl-comparative-white),
.body-only-mode .lh-print-frame > tbody.lh-body-frame > tr > td > div:not(.tpl-comparative-white) {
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
body.show-stamp-mode .lh-stamp-overlay,
.show-stamp-mode .lh-stamp-overlay {
    display: block;
}
body.show-stamp-mode .lh-sig-spaced,
.show-stamp-mode .lh-sig-spaced {
    margin-top: 98px !important;
}
body.show-stamp-mode .lh-sig-spaced-tall,
.show-stamp-mode .lh-sig-spaced-tall {
    margin-top: 118px !important;
}
body.show-stamp-mode .lh-sig-spaced-rz,
.show-stamp-mode .lh-sig-spaced-rz {
    margin-top: 52px !important;
}
body.show-stamp-mode .am-sign-footer,
.show-stamp-mode .am-sign-footer {
    margin-top: 112px !important;
}

body.body-only-mode .lh-print-frame,
.body-only-mode .lh-print-frame {
    min-height: auto !important;
}

body.body-only-mode thead.lh-official-header,
.body-only-mode thead.lh-official-header,
body.body-only-mode tfoot.lh-official-footer,
.body-only-mode tfoot.lh-official-footer {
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

/* Preserve column widths while wrapping long multi-paragraph & bulleted item descriptions cleanly */
.orig-doc-wrap table.orig-items-table td {
    overflow-wrap: break-word;
    word-break: normal;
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
    body.body-only-mode .lh-print-frame,
    .body-only-mode .lh-print-frame {
        min-height: auto !important;
    }
    thead.lh-official-header {
        display: table-header-group;
    }
    tfoot.lh-official-footer {
        display: table-footer-group;
    }
}

/* 1. AL MADINA ENTERPRISES — scoped rules live in bills/templates/al_madina.blade.php */

/* 2. SHAHEEN ENTERPRISES — scoped rules live in bills/templates/shaheen.blade.php */

/* 3. COMZON — scoped rules live in bills/templates/comzon.blade.php */

/* 4. ASRA TRADERS — scoped rules live in bills/templates/asra_traders.blade.php */

/* 5. AL-NOOR ENTERPRISES — scoped rules live in bills/templates/al_noor.blade.php */

/* 6. HAYAH ENTERPRISES — scoped rules live in bills/templates/hayah.blade.php */

/* 7. RIZWAN AUTOES — scoped rules live in bills/templates/rizwan_autoes.blade.php */

/* 8. AL-MEHRAN GASOLINE & PETROLEUM SERVICE — scoped rules live in bills/templates/al_mehran_gasoline.blade.php */

/* 9. AL-MEHRAN ENTERPRISES — scoped rules live in bills/templates/al_mehran_enterprises.blade.php */

/* 10. NOBLE TRADERS — scoped rules live in bills/templates/noble_traders.blade.php */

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
