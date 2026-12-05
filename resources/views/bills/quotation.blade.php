<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation # {{ $vendorNum }} - {{ $vendorName }} - Bill # {{ $bill->bill_number }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', Arial, sans-serif;
            color: #0e2443;
            background: #ecf2f8;
            margin: 0;
            padding: 24px 28px 44px;
            font-size: 13px;
        }
        /* Unified Quotation Control Panel (Matches New Departments & Budget Module Design System) */
        .no-print {
            max-width: 960px;
            margin: 0 auto 22px;
        }
        .qtn-panel {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(14, 36, 67, 0.06);
            overflow: hidden;
        }
        .qtn-panel-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .qtn-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
        }
        .qtn-back-link {
            color: #0e2443;
            text-decoration: none;
            font-weight: 700;
        }
        .qtn-back-link:hover { color: #1f62d6; }
        .qtn-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
            letter-spacing: -0.015em;
        }
        .qtn-pill-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.74rem;
            font-weight: 700;
            background: #e8f1ff;
            color: #1f62d6;
        }
        .qtn-panel-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
            letter-spacing: -0.015em;
        }
        /* Document Navigation & Actions */
        .qtn-doc-nav {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }
        .qtn-doc-card {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-height: 72px;
            padding: 11px 13px;
            border-radius: 10px;
            border: 1px solid #d5e0ec;
            background: #f8fafd;
            color: #0e2443;
            text-decoration: none;
            transition: all 0.15s ease;
            min-width: 0;
        }
        .qtn-doc-card:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #132c52;
        }
        .qtn-doc-card.is-current {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(14, 36, 67, 0.24);
        }
        .qtn-doc-num {
            font-size: 0.62rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0.65;
        }
        .qtn-doc-name {
            font-size: 0.84rem;
            font-weight: 800;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }
        .qtn-doc-meta {
            font-size: 0.69rem;
            font-weight: 600;
            line-height: 1.3;
            opacity: 0.78;
        }
        .qtn-doc-card.is-quotation {
            grid-column: span 2;
        }
        .qtn-quotation-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 7px;
        }
        .qtn-quotation-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            max-width: 100%;
            padding: 5px 8px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .qtn-quotation-link:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.5);
        }
        .qtn-quotation-link.is-selected {
            background: #ffffff;
            border-color: #ffffff;
            color: #132c52;
        }
        .qtn-quotation-link .qtn-company-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: currentColor;
            opacity: 0.75;
            flex-shrink: 0;
        }
        @media (max-width: 980px) {
            .qtn-doc-nav {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 620px) {
            .qtn-doc-nav {
                grid-template-columns: minmax(0, 1fr);
            }
            .qtn-doc-card.is-quotation {
                grid-column: span 1;
            }
        }
        .qtn-panel-body {
            padding: 16px 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .qtn-section-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #5b6b82;
            margin-bottom: 6px;
        }
        .qtn-slots-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }
        @media (max-width: 720px) {
            .qtn-slots-grid { grid-template-columns: 1fr; }
        }
        .qtn-slot-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 3px;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #d5e0ec;
            background: #f8fafd;
            color: #0e2443;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .qtn-slot-card:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }
        .qtn-slot-card.is-selected {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(31, 98, 214, 0.25);
        }
        .qtn-slot-name {
            font-size: 0.84rem;
            font-weight: 800;
            line-height: 1.25;
        }
        .qtn-slot-meta {
            font-size: 0.72rem;
            font-weight: 600;
            opacity: 0.85;
        }
        .qtn-controls-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid #edf2f7;
        }
        .qtn-select {
            height: 36px;
            padding: 0 32px 0 12px;
            background-color: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #0e2443;
            cursor: pointer;
            outline: none;
        }
        .qtn-select:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .qtn-toggle-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f1f6fb;
            border: 1px solid #d5e0ec;
            border-radius: 9px;
            padding: 3px;
        }
        .qtn-mode-stamp-group {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .qtn-stamp-checkbox-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 14px;
            background: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 9px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #0e2443;
            cursor: pointer;
            user-select: none;
            transition: all 0.15s ease;
        }
        .qtn-stamp-checkbox-pill:hover {
            border-color: #93c5fd;
            background: #f8fafd;
        }
        .qtn-stamp-checkbox-pill.is-checked {
            background: #eef4ff;
            border-color: #1f62d6;
            color: #132c52;
        }
        .qtn-stamp-checkbox-pill input[type="checkbox"] {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: #1f62d6;
            cursor: pointer;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            font-size: 0.8rem;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.25);
        }
        .btn-primary:hover { background: #1851b5; }
        .btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
        }
        .btn-navy:hover { background: #0e2443; }
        .btn-outline {
            background: #ffffff;
            color: #0e2443;
            border: 1px solid #cfd9e6;
        }
        .btn-outline:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .btn-active {
            background: #132c52;
            color: #ffffff;
            border-color: #0e2443;
        }
        .btn-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .qtn-warning-bar {
            max-width: 960px;
            margin: 0 auto 16px;
            background: #fffbeb;
            border: 1px solid #fcd34d;
            color: #92400e;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Quotation Paper Container (A4 Proportioned) */
        .quotation-paper {
            max-width: 860px;
            min-height: 297mm;
            margin: 0 auto;
            border: 1px solid #d5e0ec;
            padding: 40px 48px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(14, 36, 67, 0.08);
            border-radius: 6px;
            position: relative;
            box-sizing: border-box;
        }

        /* Custom Header & Footer Banners */
        .custom-header-banner {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }
        .custom-header-banner img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .custom-footer-banner {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }
        .custom-footer-banner img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Standard Typographic Letterhead */
        .letterhead {
            border-bottom: 3px double #0f172a;
            padding-bottom: 16px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .company-name {
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .company-meta {
            font-size: 11px;
            color: #475569;
            line-height: 1.5;
            margin-top: 4px;
        }
        .qtn-badge {
            text-align: right;
        }
        .qtn-title {
            font-size: 20px;
            font-weight: 900;
            color: #1e293b;
            letter-spacing: 1px;
        }
        .qtn-meta {
            font-size: 12px;
            font-family: monospace;
            margin-top: 4px;
            color: #334155;
        }

        .meta-grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }
        .to-box {
            font-size: 13px;
            line-height: 1.5;
        }
        .to-title {
            font-weight: bold;
            font-size: 14px;
            color: #0f172a;
        }

        .items-table {
            width: 100%;
            margin-bottom: 24px;
            font-size: 12.5px;
        }
        .total-box {
            margin-left: auto;
            width: 320px;
            font-size: 12.5px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 12px;
        }
        .grand-total {
            font-weight: bold;
            font-size: 14px;
        }

        /* ==============================================================
           7 DISTINCT INNER BODY DESIGN PATTERNS
           ("sb ki body ki designing change hogi taky alag alag pattren lagy")
           ============================================================== */

        /* 1. CORPORATE NAVY ELEGANCE */
        .body-corporate_navy .items-table {
            border-collapse: separate;
            border-spacing: 0;
            border: 1.5px solid #1e3a8a;
            border-radius: 8px;
            overflow: hidden;
        }
        .body-corporate_navy .items-table th {
            background: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            padding: 9px 12px;
            border-right: 1px solid #2563eb;
            border-bottom: 2px solid #172554;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .body-corporate_navy .items-table th:last-child {
            border-right: none;
        }
        .body-corporate_navy .items-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            color: #1e293b;
        }
        .body-corporate_navy .items-table td:last-child {
            border-right: none;
        }
        .body-corporate_navy .items-table tr:nth-child(even) td {
            background: #f8fafc;
        }
        .body-corporate_navy .items-table tr:last-child td {
            border-bottom: none;
        }
        .body-corporate_navy .total-box {
            border: 1.5px solid #1e3a8a;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(30, 58, 138, 0.08);
        }
        .body-corporate_navy .total-row {
            border-bottom: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .body-corporate_navy .grand-total {
            background: #1e3a8a;
            color: #ffffff;
            border-bottom: none;
            padding: 8px 12px;
        }
        .body-corporate_navy .grand-total span:last-child {
            color: #38bdf8 !important;
            font-weight: 900;
        }

        /* 2. CLASSIC MONOCHROME (GOVT / LEGAL MINIMAL) */
        .body-classic_mono .items-table {
            border-collapse: collapse;
            border-top: 2.5px solid #000000;
            border-bottom: 2.5px solid #000000;
            border-left: none;
            border-right: none;
        }
        .body-classic_mono .items-table th {
            background: #ffffff;
            color: #000000;
            font-weight: 900;
            padding: 9px 10px;
            border-bottom: 1.5px solid #000000;
            border-top: none;
            border-left: none;
            border-right: none;
            text-transform: uppercase;
            font-size: 11.5px;
            letter-spacing: 0.5px;
        }
        .body-classic_mono .items-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #cbd5e1;
            border-left: none;
            border-right: none;
            color: #000000;
            background: #ffffff;
        }
        .body-classic_mono .items-table tr:last-child td {
            border-bottom: none;
        }
        .body-classic_mono .total-box {
            border-top: 1.5px solid #000000;
            border-bottom: none;
            border-left: none;
            border-right: none;
            border-radius: 0;
            width: 300px;
        }
        .body-classic_mono .total-row {
            padding: 5px 0;
            border-bottom: none;
        }
        .body-classic_mono .grand-total {
            border-top: 1px solid #000000;
            border-bottom: 3.5px double #000000;
            padding: 7px 0;
            margin-top: 4px;
            color: #000000;
            font-weight: 900;
            font-size: 14px;
        }
        .body-classic_mono .grand-total span:last-child {
            color: #000000 !important;
            font-weight: 900;
        }

        /* 3. MODERN ROUNDED SLATE TECH */
        .body-modern_slate .items-table {
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
        }
        .body-modern_slate .items-table th {
            background: #f1f5f9;
            color: #334155;
            font-weight: 800;
            padding: 10px 12px;
            border-bottom: 1px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
            font-size: 11.5px;
        }
        .body-modern_slate .items-table th:last-child {
            border-right: none;
        }
        .body-modern_slate .items-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #f8fafc;
            color: #334155;
        }
        .body-modern_slate .items-table td:last-child {
            border-right: none;
        }
        .body-modern_slate .items-table tr:hover td {
            background: #f8fafc;
        }
        .body-modern_slate .items-table tr:last-child td {
            border-bottom: none;
        }
        .body-modern_slate .total-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 8px 12px;
            width: 310px;
        }
        .body-modern_slate .total-row {
            padding: 5px 0;
            border-bottom: 1px dashed #cbd5e1;
        }
        .body-modern_slate .grand-total {
            border-bottom: none;
            border-top: 1.5px solid #334155;
            font-weight: 900;
            font-size: 14px;
            padding-top: 8px;
            margin-top: 4px;
            color: #0f172a;
        }
        .body-modern_slate .grand-total span:last-child {
            color: #0284c7 !important;
            font-weight: 900;
        }

        /* 4. WARM CRIMSON & TERRACOTTA */
        .body-warm_crimson .items-table {
            border-collapse: collapse;
            border: 1.5px solid #991b1b;
        }
        .body-warm_crimson .items-table th {
            background: #991b1b;
            color: #ffffff;
            font-weight: bold;
            padding: 9px 10px;
            border: 1px solid #7f1d1d;
            font-size: 11.5px;
            letter-spacing: 0.5px;
        }
        .body-warm_crimson .items-table td {
            padding: 8px 10px;
            border: 1px solid #fecdd3;
            color: #4c0519;
        }
        .body-warm_crimson .items-table tr:nth-child(even) td {
            background: #fff1f2;
        }
        .body-warm_crimson .total-box {
            border: 1.5px solid #991b1b;
            border-radius: 6px;
            overflow: hidden;
        }
        .body-warm_crimson .total-row {
            border-bottom: 1px solid #fecdd3;
            background: #ffffff;
        }
        .body-warm_crimson .grand-total {
            background: #991b1b;
            color: #ffffff;
            border-bottom: none;
            padding: 8px 12px;
        }
        .body-warm_crimson .grand-total span:last-child {
            color: #fef08a !important;
            font-weight: 900;
        }

        /* 5. FOREST GREEN CONTRACTOR */
        .body-forest_green .items-table {
            border-collapse: separate;
            border-spacing: 0;
            border: 1.5px solid #065f46;
            border-radius: 8px;
            overflow: hidden;
        }
        .body-forest_green .items-table th {
            background: #065f46;
            color: #ffffff;
            font-weight: 700;
            padding: 9px 10px;
            border-right: 1px solid #047857;
            border-bottom: 1.5px solid #064e3b;
            font-size: 11.5px;
        }
        .body-forest_green .items-table th:last-child {
            border-right: none;
        }
        .body-forest_green .items-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #d1fae5;
            border-right: 1px solid #e6f4ea;
            color: #064e3b;
        }
        .body-forest_green .items-table td:last-child {
            border-right: none;
        }
        .body-forest_green .items-table tr:nth-child(even) td {
            background: #f0fdf4;
        }
        .body-forest_green .items-table tr:last-child td {
            border-bottom: none;
        }
        .body-forest_green .total-box {
            border: 1.5px solid #065f46;
            border-radius: 8px;
            overflow: hidden;
        }
        .body-forest_green .total-row {
            border-bottom: 1px solid #d1fae5;
            background: #ffffff;
        }
        .body-forest_green .grand-total {
            background: #ecfdf5;
            color: #065f46;
            border-top: 1.5px solid #065f46;
            border-bottom: none;
            padding: 8px 12px;
        }
        .body-forest_green .grand-total span:last-child {
            color: #047857 !important;
            font-weight: 900;
        }

        /* 6. TRADITIONAL ACCOUNTING LEDGER */
        .body-ledger_grid .items-table {
            border-collapse: collapse;
            border: 2px solid #334155;
        }
        .body-ledger_grid .items-table th {
            background: #334155;
            color: #f8fafc;
            font-weight: 800;
            padding: 8px 10px;
            border: 1px solid #475569;
            font-size: 11.5px;
            letter-spacing: 0.5px;
        }
        .body-ledger_grid .items-table td {
            padding: 7px 10px;
            border: 1px solid #64748b;
            color: #0f172a;
            background: #ffffff;
        }
        .body-ledger_grid .total-box {
            border: 2px solid #334155;
            border-radius: 0;
            width: 310px;
        }
        .body-ledger_grid .total-row {
            padding: 6px 10px;
            border-bottom: 1px solid #64748b;
            background: #ffffff;
        }
        .body-ledger_grid .grand-total {
            background: #f1f5f9;
            color: #0f172a;
            border-top: 2px solid #334155;
            border-bottom: none;
            font-weight: 900;
            padding: 7px 10px;
        }
        .body-ledger_grid .grand-total span:last-child {
            color: #0f172a !important;
            font-weight: 900;
        }

        /* 7. MINIMALIST DOTTED LINES */
        .body-minimal_dotted .items-table {
            border-collapse: collapse;
            border-top: none;
            border-bottom: none;
            border-left: none;
            border-right: none;
        }
        .body-minimal_dotted .items-table th {
            background: transparent;
            color: #475569;
            font-weight: 700;
            padding: 8px 6px;
            border-bottom: 2px dotted #64748b;
            border-top: none;
            border-left: none;
            border-right: none;
            font-size: 11.5px;
            letter-spacing: 0.5px;
        }
        .body-minimal_dotted .items-table td {
            padding: 9px 6px;
            border-bottom: 1px dotted #94a3b8;
            border-top: none;
            border-left: none;
            border-right: none;
            color: #1e293b;
            background: transparent;
        }
        .body-minimal_dotted .items-table tr:last-child td {
            border-bottom: none;
        }
        .body-minimal_dotted .total-box {
            border-top: 1.5px dotted #64748b;
            border-bottom: none;
            border-left: none;
            border-right: none;
            border-radius: 0;
            width: 290px;
        }
        .body-minimal_dotted .total-row {
            padding: 5px 0;
            border-bottom: 1px dotted #e2e8f0;
        }
        .body-minimal_dotted .grand-total {
            border-top: 2px solid #0f172a;
            border-bottom: 1px solid #0f172a;
            font-weight: 800;
            font-size: 13.5px;
            padding: 8px 0;
            margin-top: 6px;
            color: #0f172a;
        }
        .body-minimal_dotted .grand-total span:last-child {
            color: #0f172a !important;
            font-weight: 900;
        }

        /* Integrated Table Footer (tfoot) Styling for all themes */
        .items-table tfoot td { padding: 7px 10px; }
        .body-corporate_navy .items-table tfoot { border-top: 2px solid #1e3a8a; background: #f8fafc; }
        .body-corporate_navy .items-table tfoot .grand-total-row td { background: #1e3a8a; color: #fff; font-weight: 900; }
        .body-corporate_navy .items-table tfoot .grand-total-row td:last-child { color: #38bdf8 !important; }

        .body-classic_mono .items-table tfoot { border-top: 2px solid #000; }
        .body-classic_mono .items-table tfoot td { border: none; color: #000; }
        .body-classic_mono .items-table tfoot .grand-total-row td { border-top: 1px solid #000; border-bottom: 3.5px double #000; font-weight: 900; }

        .body-modern_slate .items-table tfoot { border-top: 1.5px solid #cbd5e1; background: #f8fafc; }
        .body-modern_slate .items-table tfoot .grand-total-row td { border-top: 1.5px solid #334155; color: #0284c7; font-weight: 900; }

        .body-warm_crimson .items-table tfoot { border-top: 2px solid #991b1b; background: #fff1f2; }
        .body-warm_crimson .items-table tfoot .grand-total-row td { background: #991b1b; color: #fff; font-weight: 900; }
        .body-warm_crimson .items-table tfoot .grand-total-row td:last-child { color: #fef08a !important; }

        .body-forest_green .items-table tfoot { border-top: 2px solid #065f46; background: #f0fdf4; }
        .body-forest_green .items-table tfoot .grand-total-row td { background: #ecfdf5; color: #065f46; border-top: 1.5px solid #065f46; font-weight: 900; }

        .body-ledger_grid .items-table tfoot { border-top: 2px solid #334155; }
        .body-ledger_grid .items-table tfoot td { border: 1px solid #64748b; }
        .body-ledger_grid .items-table tfoot .grand-total-row td { background: #f1f5f9; font-weight: 900; border-top: 2px solid #334155; }

        .body-minimal_dotted .items-table tfoot { border-top: 2px dotted #64748b; }
        .body-minimal_dotted .items-table tfoot td { border: none; border-bottom: 1px dotted #e2e8f0; }
        .body-minimal_dotted .items-table tfoot .grand-total-row td { border-top: 2px solid #0f172a; border-bottom: 1px solid #0f172a; font-weight: 900; }

        .terms {
            margin-top: 30px;
            font-size: 11.5px;
            color: #475569;
            line-height: 1.6;
            border-top: 1px dashed #cbd5e1;
            padding-top: 12px;
        }

        .sig-row {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }
        .sig-block {
            text-align: center;
            width: 220px;
            border-top: 1px solid #0f172a;
            padding-top: 6px;
            font-weight: bold;
            font-size: 12px;
        }

        /* Body Only Mode (Without Letterhead - Clean Body Without Header & Footer) */
        body.stationary-mode .custom-header-banner,
        body.stationary-mode .custom-footer-banner,
        body.stationary-mode .letterhead,
        body.body-only-mode .custom-header-banner,
        body.body-only-mode .custom-footer-banner,
        body.body-only-mode .letterhead {
            display: none !important;
        }
        body.stationary-mode .quotation-paper,
        body.body-only-mode .quotation-paper {
            background-image: none !important;
            min-height: auto;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
                background: #fff;
            }
            .quotation-paper {
                box-shadow: none;
                border: none;
                padding: 0;
                width: 100%;
                max-width: 100%;
                min-height: auto;
            }
        }
        @include('bills.partials.company_original_templates_css')
    </style>
</head>
@php
    $bodyStyleOptions = \App\Models\Company::bodyStyleOptions();
    $requestedBodyStyle = request()->query('body_style');
    if ($requestedBodyStyle && array_key_exists($requestedBodyStyle, $bodyStyleOptions)) {
        $bodyStyle = $requestedBodyStyle;
    } else {
        $bodyStyle = $chosenCompany?->body_style;
        if (!$bodyStyle || !array_key_exists($bodyStyle, $bodyStyleOptions)) {
            if ($vendorNum == 1) {
                $bodyStyle = 'corporate_navy';
            } elseif ($vendorNum == 2) {
                $bodyStyle = 'classic_mono';
            } elseif ($vendorNum == 3) {
                $bodyStyle = 'forest_green';
            } else {
                $bodyStyle = 'modern_slate';
            }
        }
    }

    $effectiveTotalLayout = $totalLayout ?? 'auto';
    if ($effectiveTotalLayout === 'auto') {
        if ($bodyStyle === 'classic_mono' || $bodyStyle === 'ledger_grid') {
            $effectiveTotalLayout = 'in_table_footer';
        } elseif ($bodyStyle === 'modern_slate') {
            $effectiveTotalLayout = 'split_banner';
        } elseif ($bodyStyle === 'warm_crimson') {
            $effectiveTotalLayout = 'wide_bar';
        } else {
            $effectiveTotalLayout = 'card_box';
        }
    }

    $colSpan = 2; // Description + Qty
    if ($showSrColumn) $colSpan++;
    if ($showUnitColumn) $colSpan++;
    $colSpan++; // Rate
@endphp
@php
    $activePrintMode = $printMode ?? 'letterhead';
    $isBodyOnly = ($activePrintMode === 'body_only');
    $quotationEntries = [];
    foreach ([1 => 'Bill Company · L1 (0%)', 2 => 'Comparative · +5% Rate', 3 => 'Comparative · +8% Rate'] as $slotIdx => $slotRateLabel) {
        $slotComp = $slotCompanies[$slotIdx] ?? null;
        if (!$slotComp || isset($quotationEntries[$slotComp->id])) {
            continue;
        }
        $quotationEntries[$slotComp->id] = [
            'slot' => $slotIdx,
            'company' => $slotComp,
            'rate_label' => $slotRateLabel,
        ];
    }

    // Always offer the company currently being previewed, even when it was chosen
    // from the letterhead picker rather than one of the three rate slots.
    if ($chosenCompany && !isset($quotationEntries[$chosenCompany->id])) {
        $quotationEntries[$chosenCompany->id] = [
            'slot' => $vendorNum,
            'company' => $chosenCompany,
            'rate_label' => 'Selected Company · ' . rtrim(rtrim(number_format((float) $markupPercent, 2), '0'), '.') . '% markup',
        ];
    }
@endphp
<body class="body-{{ $bodyStyle }} {{ $isBodyOnly ? 'body-only-mode stationary-mode' : '' }} {{ !empty($showStamp) ? 'show-stamp-mode' : '' }}">

    @php
        $hasCustomHeader = $chosenCompany && $chosenCompany->header_image && $chosenCompany->letterhead_type !== 'full_page';
        $hasCustomFooter = $chosenCompany && $chosenCompany->footer_image && $chosenCompany->letterhead_type !== 'full_page';
        $isFullPage = $chosenCompany && $chosenCompany->letterhead_type === 'full_page' && $chosenCompany->full_letterhead_image;
        $hasAnyCustomLetterhead = $hasCustomHeader || $hasCustomFooter || $isFullPage;
        $forceOfficialTemplate = request()->query('mode') === 'official';
        $useLegacyBody = empty($resolution['is_original_company_template'])
            || $useLetterheadMode
            || ($hasAnyCustomLetterhead && !$forceOfficialTemplate);

        $topPadding = $isBodyOnly ? 32 : ($hasCustomHeader ? ($chosenCompany->body_top_margin ?: 150) : ($isFullPage ? ($chosenCompany->body_top_margin ?: 150) : 40));
        $bottomPadding = $isBodyOnly ? 32 : ($hasCustomFooter ? ($chosenCompany->body_bottom_margin ?: 90) : ($isFullPage ? ($chosenCompany->body_bottom_margin ?: 90) : 40));
        $sidePadding = ($hasCustomHeader || $isFullPage) ? ($chosenCompany->body_side_margin ?: 48) : 48;

        $isAlMadina = ($resolution['company_key'] ?? null) === 'al_madina';
        $docBaseQuery = array_filter([
            'company_id' => $chosenCompany?->id,
            'print_mode' => $activePrintMode,
            'tax_mode' => request()->query('tax_mode'),
            'stamp' => request()->boolean('stamp') ? 1 : null,
        ], fn ($value) => $value !== null && $value !== '');
    @endphp

    <!-- Redesigned Quotation Selection & Print Control Panel -->
    <div class="no-print">
        <div class="qtn-panel">
            <!-- Header Bar -->
            <div class="qtn-panel-head">
                <div>
                    <div class="qtn-breadcrumb">
                        <a href="{{ route('bills.show', $bill) }}" class="qtn-back-link">&larr; Back to Bill #{{ $bill->bill_number }}</a>
                        <span>&bull;</span>
                        <span>Company Quotation &amp; Letterhead</span>
                        @if(!empty($resolution))
                            <span class="qtn-pill-badge">{{ $resolution['template_name'] }} &bull; {{ $resolution['tax']['label'] }}</span>
                        @endif
                    </div>
                    <h1 class="qtn-panel-title">{{ $vendorName }} &mdash; Quotation Preview</h1>
                </div>

                <div class="btn-group">
                    <button onclick="window.print()" class="btn btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Print Quotation</span>
                    </button>
                    <a href="{{ route('bills.invoice-design', $bill) }}" class="btn btn-outline">Invoice Designs</a>
                </div>
            </div>

            <!-- Interactive Company Selection & Print Mode Controls -->
            <div class="qtn-panel-body">
                <!-- Document Navigation & Actions -->
                <div class="qtn-doc-nav">
                    @if($isAlMadina)
                        <a href="{{ route('bills.bill-cash-memo', $bill) }}?{{ http_build_query($docBaseQuery) }}" class="qtn-doc-card">
                            <span class="qtn-doc-num">01</span>
                            <span class="qtn-doc-name">Bill / Cash Memo</span>
                            <span class="qtn-doc-meta">Bill #{{ $bill->bill_number }}</span>
                        </a>
                    @else
                        <a href="{{ route('bills.show', $bill) }}" class="qtn-doc-card">
                            <span class="qtn-doc-num">01</span>
                            <span class="qtn-doc-name">Bill</span>
                            <span class="qtn-doc-meta">Bill #{{ $bill->bill_number }}</span>
                        </a>
                    @endif

                    <div class="qtn-doc-card is-current is-quotation">
                        <span class="qtn-doc-num">02</span>
                        <span class="qtn-doc-name">Quotation &mdash; All Companies Quotations</span>
                        <div class="qtn-quotation-links">
                            @foreach($quotationEntries as $entry)
                                @php
                                    $entryCompany = $entry['company'];
                                    $entrySelected = $chosenCompany && $chosenCompany->id == $entryCompany->id;
                                    $entryUrl = route('bills.quotation', [$bill, $entry['slot']])
                                        . '?' . http_build_query(array_merge(request()->query(), [
                                            'company_id' => $entryCompany->id,
                                            'print_mode' => $activePrintMode,
                                            'stamp' => !empty($showStamp) ? 1 : null,
                                        ]));
                                @endphp
                                <a href="{{ $entryUrl }}"
                                   class="qtn-quotation-link {{ $entrySelected ? 'is-selected' : '' }}"
                                   title="{{ $entryCompany->company_name }} — {{ $entry['rate_label'] }}">
                                    <span class="qtn-company-dot"></span>
                                    <span>{{ $entryCompany->company_name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('bills.comparative-statement', $bill) }}?{{ http_build_query(array_merge($docBaseQuery, ['c1' => $chosenCompany?->id])) }}" class="qtn-doc-card">
                        <span class="qtn-doc-num">03</span>
                        <span class="qtn-doc-name">Comparative Statement</span>
                        <span class="qtn-doc-meta">Company rate comparison</span>
                    </a>

                    <a href="{{ route('bills.sales-tax-invoice', $bill) }}?{{ http_build_query($docBaseQuery) }}" class="qtn-doc-card">
                        <span class="qtn-doc-num">04</span>
                        <span class="qtn-doc-name">Sales Tax Invoice</span>
                        <span class="qtn-doc-meta">Company tax invoice</span>
                    </a>

                    <a href="{{ route('bills.sindh-sales-tax-invoice', $bill) }}?{{ http_build_query(array_merge($docBaseQuery, ['tax_mode' => 'sst_15'])) }}" class="qtn-doc-card">
                        <span class="qtn-doc-num">05</span>
                        <span class="qtn-doc-name">Sindh Sales Tax Invoice</span>
                        <span class="qtn-doc-meta">Sindh SST document</span>
                    </a>

                    <a href="{{ route('bills.delivery-challan', $bill) }}?{{ http_build_query($docBaseQuery) }}" class="qtn-doc-card">
                        <span class="qtn-doc-num">06</span>
                        <span class="qtn-doc-name">Delivery Challan</span>
                        <span class="qtn-doc-meta">Delivery / dispatch record</span>
                    </a>

                    <a href="{{ route('bills.work-completion-certificate', $bill) }}?{{ http_build_query($docBaseQuery) }}" class="qtn-doc-card">
                        <span class="qtn-doc-num">07</span>
                        <span class="qtn-doc-name">Work Completion Certificate</span>
                        <span class="qtn-doc-meta">Completion certification</span>
                    </a>
                </div>

                <!-- 2. Letterhead Selector + With Letterhead / Body Only Switch -->
                <div class="qtn-controls-bar">
                    <div class="btn-group">
                        <label for="company_picker" style="font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #5b6b82;">Company Letterhead:</label>
                        <select id="company_picker" onchange="updateQueryParam('company_id', this.value)" class="qtn-select">
                            @if(isset($allCompanies))
                                @foreach($allCompanies as $c)
                                    <option value="{{ $c->id }}" {{ ($chosenCompany && $chosenCompany->id == $c->id) ? 'selected' : '' }}>
                                        {{ $c->company_name }}{{ $bill->company_id === $c->id ? ' (Saved on Bill)' : '' }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if($chosenCompany)
                            <a href="{{ route('companies.letterhead', $chosenCompany) }}" target="_blank" class="btn btn-outline" style="height: 36px; font-size: 0.76rem;">
                                Setup Letterhead
                            </a>
                        @endif
                        @if(!empty($resolution['is_original_company_template']))
                            @if($useLegacyBody)
                                <a href="{{ request()->fullUrlWithQuery(['mode' => 'official']) }}" class="btn btn-navy" style="height: 36px; font-size: 0.76rem;">
                                    Use Official Company Template
                                </a>
                            @else
                                <a href="{{ request()->fullUrlWithQuery(['mode' => 'letterhead']) }}" class="btn btn-outline" style="height: 36px; font-size: 0.76rem;">
                                    Legacy Designer Mode
                                </a>
                            @endif
                        @endif
                    </div>

                    <div class="qtn-mode-stamp-group">
                        <div class="qtn-toggle-group" role="group" aria-label="Print Mode">
                            <button type="button"
                                    id="btn_full_letterhead"
                                    onclick="setPrintMode('letterhead')"
                                    class="btn {{ !$isBodyOnly ? 'btn-active' : 'btn-outline' }}"
                                    style="height: 32px; padding: 0 12px; font-size: 0.76rem;">
                                With Letterhead
                            </button>
                            <button type="button"
                                    id="btn_stationary"
                                    onclick="setPrintMode('body_only')"
                                    class="btn {{ $isBodyOnly ? 'btn-active' : 'btn-outline' }}"
                                    style="height: 32px; padding: 0 12px; font-size: 0.76rem;"
                                    title="Hide official Header and Footer while keeping the exact same company body design">
                                Without Letterhead
                            </button>
                        </div>

                        @if(!empty($resolution['stamp']['available']))
                            <label class="qtn-stamp-checkbox-pill {{ !empty($showStamp) ? 'is-checked' : '' }}"
                                   id="stamp_checkbox_label"
                                   for="toggle_stamp_checkbox"
                                   title="Show or hide the official company stamp and signature">
                                <input type="checkbox"
                                       id="toggle_stamp_checkbox"
                                       onchange="toggleStampMode(this.checked)"
                                       {{ !empty($showStamp) ? 'checked' : '' }}>
                                <span>Add Stamp &amp; Signature</span>
                            </label>
                        @endif
                    </div>
                </div>

                @if(!empty($useLetterheadMode) || $useLegacyBody)
                    <!-- Legacy Fallback Styling Controls (Only for unmapped new companies or manual designer override) -->
                    <div class="qtn-controls-bar" style="padding-top: 10px;">
                        <div class="btn-group">
                            <label for="body_picker" style="font-size: 0.72rem; font-weight: 800; color: #5b6b82;">BODY STYLE:</label>
                            <select id="body_picker" onchange="updateQueryParam('body_style', this.value)" class="qtn-select" style="height: 32px; font-size: 0.76rem;">
                                @foreach($bodyStyleOptions as $bKey => $bOpt)
                                    <option value="{{ $bKey }}" {{ $bodyStyle === $bKey ? 'selected' : '' }}>
                                        {{ $bOpt['name'] }} ({{ $bOpt['badge'] }})
                                    </option>
                                @endforeach
                            </select>

                            <label for="layout_picker" style="font-size: 0.72rem; font-weight: 800; color: #5b6b82;">TOTALS:</label>
                            <select id="layout_picker" onchange="updateQueryParam('total_layout', this.value)" class="qtn-select" style="height: 32px; font-size: 0.76rem;">
                                @if(isset($totalLayoutOptions))
                                    @foreach($totalLayoutOptions as $tKey => $tOpt)
                                        <option value="{{ $tKey }}" {{ ($totalLayout ?? 'auto') === $tKey ? 'selected' : '' }}>
                                            {{ $tOpt['name'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="btn-group">
                            <button type="button" onclick="updateQueryParam('unit', '{{ $showUnitColumn ? 0 : 1 }}')" class="btn {{ $showUnitColumn ? 'btn-active' : 'btn-outline' }}" style="height: 32px; font-size: 0.75rem;">Unit: {{ $showUnitColumn ? 'ON' : 'OFF' }}</button>
                            <button type="button" onclick="updateQueryParam('sr', '{{ $showSrColumn ? 0 : 1 }}')" class="btn {{ $showSrColumn ? 'btn-active' : 'btn-outline' }}" style="height: 32px; font-size: 0.75rem;">S#: {{ $showSrColumn ? 'ON' : 'OFF' }}</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($resolution['tax_warning']))
        <div class="no-print qtn-warning-bar">
            <div>&#9888; {{ $resolution['tax_warning'] }}</div>
        </div>
    @endif

    <!-- Official Quotation Document -->
    @if(empty($useLetterheadMode) && !$useLegacyBody)
        <div class="quotation-paper" style="padding: 0; overflow: hidden;">
            @include('bills.partials.company_original_templates')
        </div>
    @else
    <div class="quotation-paper" style="{{ $isFullPage ? 'background-image: url(' . $chosenCompany->full_letterhead_image_url . '); background-size: 100% 100%;' : '' }}">

        <!-- 1. UPLOADED CUSTOM HEADER BANNER -->
        @if($hasCustomHeader)
            <div class="custom-header-banner" style="height: {{ $chosenCompany->header_height ?: 140 }}px;">
                <img src="{{ $chosenCompany->header_image_url }}" alt="Header Letterhead">
            </div>
        @endif

        <!-- INNER DOCUMENT BODY CONTAINER (Adjusted with margins) -->
        <div style="padding-top: {{ $topPadding }}px; padding-bottom: {{ $bottomPadding }}px; padding-left: {{ $sidePadding }}px; padding-right: {{ $sidePadding }}px; position: relative; z-index: 10;">

            <!-- 2. BUILT-IN SYSTEM LETTERHEAD (When no custom header uploaded) -->
            @if(!$hasCustomHeader && !$isFullPage)
                <div class="letterhead" style="{{ $vendorNum == 2 ? 'border-bottom: 3px solid #334155;' : ($vendorNum == 3 ? 'border-bottom: 3px dashed #475569;' : 'border-bottom: 3px double #0f172a;') }}">
                    <div>
                        <div class="company-name">{{ $vendorName }}</div>
                        <div class="company-meta">
                            <div>{{ $vendorAddress }}</div>
                            <div>Phone: {{ $vendorPhone }} | NTN: {{ $vendorNtn }} | STRN: {{ $vendorStrn }}@if(!empty($vendorSst)) | SST: {{ $vendorSst }}@endif</div>
                            <div style="font-style: italic; color: #64748b; margin-top: 2px;">General Order Suppliers, Government Contractors & IT Solutions</div>
                        </div>
                    </div>

                    <div class="qtn-badge">
                        <div class="qtn-title">QUOTATION</div>
                        <div class="qtn-meta">Ref: QTN-{{ $bill->bill_number }}-0{{ $vendorNum }}</div>
                        <div class="qtn-meta">Date: {{ $bill->invoice_date->format('d/m/Y') }}</div>
                        <div style="margin-top: 4px;">
                            <span style="display: inline-block; background: #f1f5f9; color: #334155; font-size: 10px; font-weight: bold; padding: 2px 8px; border-radius: 4px; border: 1px solid #cbd5e1;">
                                Competitive Quotation # {{ $vendorNum }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Addressed To & Subject -->
            <div class="meta-grid">
                <div class="to-box">
                    <div style="color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: bold;">Addressed To:</div>
                    <div class="to-title">{{ $bill->department ? ($bill->department->cost_center_description ?: $bill->department->name) : 'The Directorate of Transit Trade Karachi' }}</div>
                    <div>{{ $bill->department ? ($bill->department->city ?: 'Karachi, Pakistan') : 'Karachi, Pakistan' }}</div>
                </div>

                <div style="text-align: right; font-size: 12px; color: #475569;">
                    <div><strong>Tender / Bill Ref:</strong> {{ $bill->bill_number }}</div>
                    <div><strong>Date:</strong> {{ $bill->invoice_date->format('d/m/Y') }}</div>
                    <div><strong>Valid Till:</strong> {{ $bill->invoice_date->copy()->addDays(30)->format('d/m/Y') }}</div>
                </div>
            </div>

            <!-- Custom Subject Line -->
            <div style="font-weight: bold; margin-bottom: 16px; font-size: 13px; text-decoration: underline;">
                Subject: {{ ($chosenCompany && $chosenCompany->default_subject) ? $chosenCompany->default_subject : 'Quotation for the Supply of Procurement / Store Items' }}
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        @if($showSrColumn)
                            <th style="width: 6%; text-align: center;">S#</th>
                        @endif
                        <th style="width: {{ $showUnitColumn ? ($showSrColumn ? '48%' : '55%') : ($showSrColumn ? '58%' : '65%') }}; text-align: left;">Particulars / Description of Items</th>
                        @if($showUnitColumn)
                            <th style="width: 10%; text-align: center;">Unit</th>
                        @endif
                        <th style="width: 10%; text-align: center;">Qty</th>
                        <th style="width: 12%; text-align: right;">Unit Rate (PKR)</th>
                        <th style="width: 14%; text-align: right;">Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $it)
                        <tr>
                            @if($showSrColumn)
                                <td style="text-align: center;">{{ $idx + 1 }}</td>
                            @endif
                            <td><strong>{{ $it['name'] }}</strong></td>
                            @if($showUnitColumn)
                                <td style="text-align: center;">{{ $it['unit'] }}</td>
                            @endif
                            <td style="text-align: center; font-family: monospace;">{{ number_format($it['qty']) }}</td>
                            <td style="text-align: right; font-family: monospace;">{{ number_format($it['unit_price'], 2) }}</td>
                            <td style="text-align: right; font-family: monospace; font-weight: bold;">{{ number_format($it['total_price'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                @if($effectiveTotalLayout === 'in_table_footer')
                    <tfoot>
                        <tr>
                            <td colspan="{{ $colSpan }}" style="text-align: right; font-weight: bold; padding: 7px 10px;">SUB TOTAL (PKR):</td>
                            <td style="text-align: right; font-family: monospace; font-weight: bold; padding: 7px 10px;">PKR {{ number_format($totalGross, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="{{ $colSpan }}" style="text-align: right; padding: 6px 10px;">Sales Tax GST ({{ $gstRate }}%):</td>
                            <td style="text-align: right; font-family: monospace; padding: 6px 10px;">PKR {{ number_format($gstAmount, 2) }}</td>
                        </tr>
                        <tr class="grand-total-row">
                            <td colspan="{{ $colSpan }}" style="text-align: right; font-weight: 900; font-size: 13.5px; padding: 8px 10px;">GRAND TOTAL:</td>
                            <td style="text-align: right; font-family: monospace; font-weight: 900; font-size: 13.5px; padding: 8px 10px;">PKR {{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

            @if($effectiveTotalLayout === 'card_box')
                <!-- Layout 1: Right Floating Box Card -->
                <div class="total-box">
                    <div class="total-row">
                        <span>Items Subtotal:</span>
                        <span style="font-family: monospace; font-weight: bold;">PKR {{ number_format($totalGross, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span>Sales Tax GST ({{ $gstRate }}%):</span>
                        <span style="font-family: monospace;">PKR {{ number_format($gstAmount, 2) }}</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Grand Total:</span>
                        <span style="font-family: monospace;">PKR {{ number_format($grandTotal, 2) }}</span>
                    </div>
                </div>
            @elseif($effectiveTotalLayout === 'split_banner')
                <!-- Layout 2: Split Two-Column Layout -->
                <div style="display: flex; justify-content: space-between; gap: 24px; margin-bottom: 24px; align-items: stretch;">
                    <div style="flex: 1; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 16px; font-size: 11.5px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="font-size: 10px; font-weight: bold; text-transform: uppercase; color: #64748b;">Amount Chargeable in Words:</div>
                            <div style="font-weight: bold; color: #0f172a; font-size: 12.5px; margin-top: 3px;">
                                PKR {{ number_format($grandTotal, 2) }} Only
                            </div>
                        </div>
                        <div style="margin-top: 10px; padding-top: 8px; border-top: 1px solid #e2e8f0; font-size: 10.5px; color: #64748b; display: flex; justify-content: space-between;">
                            <span>Validity: 30 Days</span>
                            <span>All Applicable Taxes Included</span>
                        </div>
                    </div>
                    <div style="width: 310px;">
                        <div class="total-box" style="width: 100%;">
                            <div class="total-row">
                                <span>Items Subtotal:</span>
                                <span style="font-family: monospace; font-weight: bold;">PKR {{ number_format($totalGross, 2) }}</span>
                            </div>
                            <div class="total-row">
                                <span>Sales Tax GST ({{ $gstRate }}%):</span>
                                <span style="font-family: monospace;">PKR {{ number_format($gstAmount, 2) }}</span>
                            </div>
                            <div class="total-row grand-total">
                                <span>Grand Total:</span>
                                <span style="font-family: monospace;">PKR {{ number_format($grandTotal, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($effectiveTotalLayout === 'wide_bar')
                <!-- Layout 3: Full-Width Highlight Strip Banner -->
                <div style="margin-bottom: 24px; border: 1.5px solid #cbd5e1; border-radius: 8px; overflow: hidden; display: flex; text-align: center; background: #f8fafc;">
                    <div style="flex: 1; padding: 10px; border-right: 1px solid #cbd5e1;">
                        <div style="font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: bold;">Items Subtotal</div>
                        <div style="font-family: monospace; font-size: 13px; font-weight: bold; color: #0f172a; margin-top: 2px;">PKR {{ number_format($totalGross, 2) }}</div>
                    </div>
                    <div style="flex: 1; padding: 10px; border-right: 1px solid #cbd5e1;">
                        <div style="font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: bold;">Sales Tax GST ({{ $gstRate }}%)</div>
                        <div style="font-family: monospace; font-size: 13px; font-weight: bold; color: #334155; margin-top: 2px;">PKR {{ number_format($gstAmount, 2) }}</div>
                    </div>
                    <div style="flex: 1.2; padding: 10px; background: #0f172a; color: #fff; display: flex; flex-direction: column; justify-content: center;">
                        <div style="font-size: 10px; color: #94a3b8; text-transform: uppercase; font-weight: bold;">Grand Total</div>
                        <div style="font-family: monospace; font-size: 15px; font-weight: 900; color: #38bdf8; margin-top: 2px;">PKR {{ number_format($grandTotal, 2) }}</div>
                    </div>
                </div>
            @endif

            <!-- Dynamic Terms & Conditions -->
            <div class="terms">
                <strong>Terms & Conditions:</strong>
                @if($chosenCompany && $chosenCompany->default_terms)
                    <div style="margin: 4px 0 0 0; white-space: pre-line; line-height: 1.6;">{!! nl2br(e($chosenCompany->default_terms)) !!}</div>
                @else
                    <ol style="margin: 4px 0 0 16px; padding: 0;">
                        <li>Prices are inclusive of all applicable Government Taxes & 18% GST.</li>
                        <li>Delivery period: Within 7–10 days of purchase order / work order issuance.</li>
                        <li>Quotation validity: 30 days from the date of submission.</li>
                    </ol>
                @endif
            </div>

            <!-- Signatures -->
            <div class="sig-row">
                <div class="sig-block">
                    Prepared By (Sales Dept)
                </div>
                <div class="sig-block" style="position: relative;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 42, 'align' => 'center'])
                    For {{ $vendorName }}<br>
                    <span style="font-size: 11px; font-weight: normal; color: #64748b;">
                        {{ ($chosenCompany && $chosenCompany->signatory_title) ? $chosenCompany->signatory_title : 'Authorized Signatory & Stamp' }}
                    </span>
                </div>
            </div>

        </div>

        <!-- 3. UPLOADED CUSTOM FOOTER BANNER -->
        @if($hasCustomFooter)
            <div class="custom-footer-banner" style="height: {{ $chosenCompany->footer_height ?: 80 }}px;">
                <img src="{{ $chosenCompany->footer_image_url }}" alt="Footer Letterhead">
            </div>
        @endif

    </div>
    @endif

    <!-- Print Mode Switcher Script -->
    <script>
        function setPrintMode(mode) {
            const body = document.body;
            const btnFull = document.getElementById('btn_full_letterhead');
            const btnStat = document.getElementById('btn_stationary');
            const isBodyOnly = (mode === 'body_only' || mode === 'stationary');

            if (isBodyOnly) {
                body.classList.add('body-only-mode', 'stationary-mode');
                if (btnStat) btnStat.className = 'btn btn-active';
                if (btnFull) btnFull.className = 'btn btn-outline';
            } else {
                body.classList.remove('body-only-mode', 'stationary-mode');
                if (btnFull) btnFull.className = 'btn btn-active';
                if (btnStat) btnStat.className = 'btn btn-outline';
            }

            const targetMode = isBodyOnly ? 'body_only' : 'letterhead';
            const u = new URL(window.location.href);
            u.searchParams.set('print_mode', targetMode);
            window.history.replaceState({}, '', u.toString());

            document.querySelectorAll('[data-slot-link]').forEach(function (el) {
                try {
                    const linkUrl = new window.URL(el.href, window.location.origin);
                    linkUrl.searchParams.set('print_mode', targetMode);
                    el.href = linkUrl.toString();
                } catch (e) {}
            });
        }

        function toggleStampMode(checked) {
            const isEnabled = Boolean(checked);
            document.body.classList.toggle('show-stamp-mode', isEnabled);
            const labelEl = document.getElementById('stamp_checkbox_label');
            if (labelEl) {
                labelEl.classList.toggle('is-checked', isEnabled);
            }

            const u = new URL(window.location.href);
            if (isEnabled) {
                u.searchParams.set('stamp', '1');
            } else {
                u.searchParams.delete('stamp');
            }
            window.history.replaceState({}, '', u.toString());

            document.querySelectorAll('[data-slot-link]').forEach(function (el) {
                try {
                    const linkUrl = new window.URL(el.href, window.location.origin);
                    if (isEnabled) {
                        linkUrl.searchParams.set('stamp', '1');
                    } else {
                        linkUrl.searchParams.delete('stamp');
                    }
                    el.href = linkUrl.toString();
                } catch (e) {}
            });
        }

        function updateQueryParam(key, value) {
            const u = new window.URL(window.location.href);
            u.searchParams.set(key, value);
            window.location.href = u.toString();
        }
    </script>
</body>
</html>
