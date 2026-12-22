<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $company->company_name }} — Official Profile PDF Preview</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        body {
            margin: 0;
            padding: 0;
            background: #DCE8F6;
            color: #0F172A;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .preview-toolbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border-bottom: 2px solid #FFFFFF;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 4px 14px rgba(11, 40, 99, 0.2);
        }
        .tb-left { display: flex; align-items: center; gap: 12px; color: #FFFFFF; }
        .tb-ico {
            width: 38px; height: 38px; border-radius: 10px;
            background: #FFFFFF; border: 1.5px solid #DBEAFE; color: #0052B4;
            display: inline-flex; align-items: center; justify-content: center; font-size: 16px;
        }
        .tb-actions { display: flex; align-items: center; gap: 10px; }
        .tb-btn {
            display: inline-flex; align-items: center; gap: 7px;
            height: 36px; padding: 0 15px; border-radius: 9px;
            font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer;
            border: 1.5px solid #BFDBFE; background: #FFFFFF; color: #0B2863;
        }
        .tb-btn-print { background: #16A34A; border-color: #15803D; color: #FFFFFF; }
        .tb-btn:hover { filter: brightness(0.96); }

        .a4-wrap {
            max-width: 794px;
            margin: 24px auto 40px;
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 14px 36px rgba(11, 40, 99, 0.16);
            overflow: hidden;
        }
        .lh-strip {
            padding: 14px 24px 10px;
            border-bottom: 2px solid #1565C0;
            background: #F5F8FE;
            text-align: center;
        }
        .lh-strip img { max-width: 100%; max-height: 120px; object-fit: contain; display: block; margin: 0 auto; }
        .profile-body { padding: 26px 28px 30px; }

        .hero-box {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 16px 20px; border-radius: 12px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF; margin-bottom: 20px;
        }
        .hero-title { margin: 0; font-size: 22px; font-weight: 800; line-height: 1.25; }
        .hero-sub { margin: 4px 0 0; font-size: 12.5px; color: #E0ECFF; font-weight: 600; }
        .hero-pill {
            padding: 5px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 800;
            background: #FFFFFF; color: #0052B4; white-space: nowrap;
        }

        .sec-card {
            border: 2px solid #1565C0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 18px;
        }
        .sec-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 9px 16px;
            font-size: 13.5px;
            font-weight: 800;
            display: flex; align-items: center; gap: 8px;
        }
        .kv-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
            background: #FFFFFF;
        }
        .kv-cell {
            padding: 10px 16px;
            border-bottom: 1px solid #E2E8F0;
            border-right: 1px solid #E2E8F0;
        }
        .kv-cell:nth-child(2n) { border-right: none; }
        .kv-lbl { font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.03em; }
        .kv-val { font-size: 13.5px; font-weight: 700; color: #0B2863; margin-top: 2px; word-break: break-word; }
        .kv-full { grid-column: span 2; border-right: none !important; }

        .stamp-footer {
            margin-top: 22px;
            padding-top: 14px;
            border-top: 1.5px dashed #CBD5E1;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        @media print {
            body { background: #FFFFFF; }
            .no-print { display: none !important; }
            .a4-wrap { margin: 0; border: 1.5px solid #1565C0; box-shadow: none; max-width: 100%; border-radius: 8px; }
        }
    </style>
</head>
<body>
    <div class="preview-toolbar no-print">
        <div class="tb-left">
            <span class="tb-ico"><i class="fa-solid fa-building"></i></span>
            <div>
                <div style="font-size: 16px; font-weight: 800;">{{ $company->company_name }} — PDF Print Preview</div>
                <div style="font-size: 12px; color: #E0ECFF;">Official Registration, FBR Tax Profile &amp; Bank Disbursement Record</div>
            </div>
        </div>
        <div class="tb-actions">
            <a href="{{ route('companies.index') }}" class="tb-btn">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Companies</span>
            </a>
            <button type="button" onclick="window.print()" class="tb-btn tb-btn-print">
                <i class="fa-solid fa-print"></i>
                <span>Print / Save as PDF</span>
            </button>
        </div>
    </div>

    <div class="a4-wrap">
        @if(!empty($lhMeta['header_image']) && is_file(public_path($lhMeta['header_image'])))
            <div class="lh-strip">
                <img src="{{ asset($lhMeta['header_image']) }}" alt="{{ $company->company_name }} Letterhead">
            </div>
        @elseif($company->header_image_url)
            <div class="lh-strip">
                <img src="{{ $company->header_image_url }}" alt="{{ $company->company_name }} Letterhead">
            </div>
        @endif

        <div class="profile-body">
            <div class="hero-box">
                <div>
                    <h1 class="hero-title">{{ $company->company_name }}</h1>
                    <p class="hero-sub">
                        {{ $company->address ?: 'Pakistan' }}
                        @if($company->contact_number) &nbsp;|&nbsp; Tel: {{ $company->contact_number }} @endif
                        @if($company->email) &nbsp;|&nbsp; {{ $company->email }} @endif
                    </p>
                </div>
                <div class="hero-pill">
                    {{ $company->is_default ? 'Primary Default Company' : ucfirst((string) ($company->status ?: 'active')) }}
                </div>
            </div>

            <div class="sec-card">
                <div class="sec-head">
                    <i class="fa-solid fa-id-card"></i>
                    <span>Company Identification &amp; FBR Tax Registrations</span>
                </div>
                <div class="kv-grid">
                    <div class="kv-cell"><div class="kv-lbl">NTN Number</div><div class="kv-val">{{ $company->ntn ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">GST / STRN Number</div><div class="kv-val">{{ $company->gst ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">SST Number (Sindh Tax)</div><div class="kv-val">{{ $company->sst ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">Vendor No (AGPR)</div><div class="kv-val">{{ $company->vendor_no ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">Vendor No (AG Sindh)</div><div class="kv-val">{{ $company->vendor_ag_sindh ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">DDO Code</div><div class="kv-val">{{ $company->ddo_code ?: '—' }}</div></div>
                    <div class="kv-cell kv-full"><div class="kv-lbl">Office / Business Address</div><div class="kv-val">{{ $company->address ?: '—' }}</div></div>
                </div>
            </div>

            <div class="sec-card">
                <div class="sec-head">
                    <i class="fa-solid fa-building-columns"></i>
                    <span>Bank Account &amp; Disbursement Details</span>
                </div>
                <div class="kv-grid">
                    <div class="kv-cell"><div class="kv-lbl">Account Title</div><div class="kv-val">{{ $company->account_title ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">Bank Name</div><div class="kv-val">{{ $company->bank_name ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">Bank Branch Code</div><div class="kv-val">{{ $company->bank_branch_code ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">Account Number</div><div class="kv-val">{{ $company->account_no ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">IBAN</div><div class="kv-val">{{ $company->iban ?: '—' }}</div></div>
                    <div class="kv-cell"><div class="kv-lbl">CNIC Number</div><div class="kv-val">{{ $company->cnic ?: '—' }}</div></div>
                </div>
            </div>

            <div class="stamp-footer">
                <div style="font-size: 11.5px; color: #64748B;">
                    <div><strong>Generated:</strong> {{ now()->format('d M, Y h:i A') }}</div>
                    <div><strong>Status:</strong> {{ $company->isOfficialFixedCompany() ? 'Official Protected Vendor Profile' : 'Configured Vendor Profile' }}</div>
                </div>
                <div style="text-align: center;">
                    @if(!empty($stampMeta['image']) && is_file(public_path($stampMeta['image'])))
                        <img src="{{ asset($stampMeta['image']) }}" alt="{{ $company->company_name }} Official Stamp" style="max-height: 78px; max-width: 170px; object-fit: contain; display: block; margin: 0 auto 4px;">
                    @endif
                    <div style="border-top: 1.5px solid #0F172A; padding-top: 4px; font-size: 11.5px; font-weight: 700; color: #0B2863; min-width: 180px;">
                        For {{ $company->company_name }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
