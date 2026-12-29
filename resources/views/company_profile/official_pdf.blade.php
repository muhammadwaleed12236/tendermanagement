<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Company Profile — {{ $profile['name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; font-style: normal !important; }
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            background: #CBD5E1;
            color: #1E293B;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #0F2347;
            color: #fff;
            padding: 11px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.25);
        }
        .tbtn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }
        .tbtn-print { background: #16A34A; color: #fff; }
        .tbtn-dl { background: #F59E0B; color: #0F172A; }
        .tbtn-edit { background: #0866D9; color: #fff; }
        .tbtn-back { background: rgba(255,255,255,0.14); color: #fff; border-color: rgba(255,255,255,0.28); }
        .sheets-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            padding: 24px 16px 48px;
        }
        .page-sheet {
            width: 210mm;
            height: 297mm;
            background: #FFFFFF;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.20);
            display: flex;
            flex-direction: column;
            page-break-after: always;
        }
        .page-sheet:last-child { page-break-after: auto; }
        .ame-brand-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 28px 8px;
            position: relative;
            z-index: 5;
        }
        .ame-logo-clean { height: 52px; width: auto; object-fit: contain; }
        .sec-pill-navy {
            display: inline-block;
            background: #252A4A;
            color: #F39200;
            font-weight: 800;
            font-size: 15px;
            letter-spacing: 0.03em;
            padding: 6px 22px;
            border-radius: 999px;
            text-transform: uppercase;
        }
        .page-footer-bar {
            margin-top: auto;
            background: #252A4A;
            color: #FFFFFF;
            padding: 10px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            font-weight: 700;
            position: relative;
            z-index: 5;
        }
        .page-num-box {
            background: #0F172A;
            color: #F39200;
            padding: 5px 11px;
            border-radius: 6px;
            font-weight: 900;
            text-align: center;
            line-height: 1.1;
        }
        .corner-ribbon {
            position: absolute;
            top: 24px;
            right: -46px;
            background: #F39200;
            color: #252A4A;
            font-weight: 900;
            font-size: 14px;
            padding: 8px 54px;
            transform: rotate(38deg);
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
            z-index: 4;
        }
        .edit-link-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 999px;
            background: #EFF6FF;
            color: #0866D9;
            border: 1px solid #93C5FD;
            text-decoration: none;
        }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .sheets-wrap { padding: 0; gap: 0; }
            .page-sheet { box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <div style="display:flex;align-items:center;gap:12px;">
            <strong style="font-size:15px;">{{ $profile['name'] }} — Official Profile Studio (6 Pages)</strong>
            <span style="font-size:11.5px;background:rgba(255,255,255,0.15);padding:3px 9px;border-radius:999px;">Live Synced with Section Edits</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            @if(!empty($canEditProfile))
                <a href="{{ route('company.profile') }}" class="tbtn tbtn-edit"><i class="fa-solid fa-pen-to-square"></i> Edit Profile Sections</a>
            @endif
            @if($hasOriginalPdf)
                <a href="{{ route('company.profile.download', ['inline' => 1]) }}" target="_blank" class="tbtn tbtn-dl"><i class="fa-solid fa-file-pdf"></i> Open Original Uploaded PDF</a>
            @endif
            <button type="button" onclick="window.print()" class="tbtn tbtn-print"><i class="fa-solid fa-print"></i> Print / Save Updated PDF</button>
            <a href="{{ route('company.profile') }}" class="tbtn tbtn-back"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="sheets-wrap">
        <!-- PAGE 1: COVER BROCHURE -->
        <section class="page-sheet" style="background:linear-gradient(155deg,#FFFFFF 0%,#FFFFFF 66%,#252A4A 66.2%,#252A4A 100%);">
            <div style="position:absolute;top:0;right:0;width:190px;height:140px;background:linear-gradient(215deg,#F39200 0%,#F39200 42%,#252A4A 42.5%,#252A4A 68%,transparent 68.5%);"></div>
            <div class="ame-brand-top" style="padding-top:26px;">
                <div>
                    <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" style="height:64px;width:auto;">
                    <div style="margin-top:6px;background:#252A4A;color:#fff;font-size:12px;font-weight:800;padding:4px 16px;border-radius:0 999px 999px 0;margin-left:-28px;display:inline-block;">
                        Established {{ $profile['established'] }}
                    </div>
                </div>
                <div style="text-align:right;font-size:11.5px;font-weight:800;color:#252A4A;margin-top:-12px;">
                    {{ strtoupper(implode(' | ', $profile['cities'])) }}
                </div>
            </div>

            <div style="padding:18px 46px 0;text-align:center;">
                <div style="display:inline-block;background:#252A4A;color:#F39200;font-size:28px;font-weight:900;padding:10px 38px;border-radius:14px;letter-spacing:0.03em;">
                    {{ strtoupper($profile['name']) }}
                </div>
                <div style="font-size:14px;font-weight:800;color:#F39200;margin-top:8px;">
                    {{ $profile['sub_tagline'] ?? 'Your Trusted Source for Quality Supplies and Service Provider' }}
                </div>
                <div style="display:flex;align-items:center;gap:14px;margin:14px auto 12px;max-width:600px;">
                    <span style="flex:1;height:2.5px;background:#F39200;"></span>
                    <strong style="font-size:15px;color:#0F172A;">Deal In</strong>
                    <span style="flex:1;height:2.5px;background:#F39200;"></span>
                </div>
                <p style="font-size:13px;line-height:1.65;color:#1E293B;text-align:justify;margin:0 auto;max-width:620px;font-weight:500;">
                    {{ $profile['introduction'] }}
                </p>
                <div style="margin-top:20px;display:inline-block;background:#F39200;color:#FFFFFF;font-size:16px;font-weight:800;padding:9px 28px;border-radius:12px;">
                    {{ $profile['tagline'] }}
                </div>
            </div>

            <div style="margin-top:auto;padding:0 36px 26px;display:flex;align-items:flex-end;justify-content:space-between;position:relative;z-index:5;">
                <div style="width:230px;height:230px;border-radius:50%;background:linear-gradient(145deg,#EFF6FF,#DBEAFE);border:10px solid #F39200;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:18px;box-shadow:0 12px 28px rgba(0,0,0,0.25);">
                    <i class="fa-solid fa-boxes-packing" style="font-size:56px;color:#252A4A;margin-bottom:10px;"></i>
                    <div style="font-size:13px;font-weight:900;color:#252A4A;">'A' CLASS SUPPLIER</div>
                    <div style="font-size:11px;font-weight:700;color:#F39200;margin-top:2px;">GOVT. &amp; CORPORATE</div>
                </div>

                <div style="text-align:right;color:#fff;flex:1;padding-left:28px;">
                    <div style="display:inline-block;background:#252A4A;border:2px solid #F39200;border-radius:12px;padding:10px 22px;margin-bottom:26px;text-align:center;">
                        <div style="background:#1E293B;color:#fff;font-size:12px;font-weight:800;padding:2px 12px;border-radius:6px;display:inline-block;margin-bottom:4px;">Proprietor</div>
                        <div style="font-size:15px;font-weight:800;color:#FFFFFF;">{{ $profile['proprietor'] }}</div>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;gap:14px;border-top:1px solid rgba(255,255,255,0.2);padding-top:14px;">
                        <div style="display:flex;align-items:center;gap:9px;text-align:left;">
                            <span style="width:36px;height:36px;border-radius:50%;background:#F39200;color:#252A4A;display:flex;align-items:center;justify-content:center;font-size:16px;"><i class="fa-solid fa-phone"></i></span>
                            <div>
                                <div style="font-size:10px;color:#CBD5E1;">Contact Us</div>
                                <div style="font-size:14px;font-weight:800;">{{ $profile['phone_primary'] }}</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:9px;text-align:right;">
                            <div>
                                <div style="font-size:10px;color:#CBD5E1;">Visit Our Website</div>
                                <div style="font-size:14px;font-weight:800;">{{ $profile['website'] }}</div>
                            </div>
                            <span style="width:36px;height:36px;border-radius:50%;background:#F39200;color:#252A4A;display:flex;align-items:center;justify-content:center;font-size:16px;"><i class="fa-solid fa-globe"></i></span>
                        </div>
                    </div>

                    <div style="margin-top:14px;background:#F39200;color:#FFFFFF;font-size:12.5px;font-weight:800;padding:8px 18px;border-radius:10px;text-align:center;">
                        NTN #. {{ $profile['ntn'] }} &nbsp;&nbsp; GST #. {{ $profile['gst'] }} &nbsp;&nbsp; SRB #. {{ $profile['srb'] }}
                    </div>
                </div>
            </div>
        </section>

        <!-- PAGE 2: INTRODUCTION, KEY POINTS, VISION, MISSION, LICENSE, ACHIEVEMENT -->
        <section class="page-sheet">
            <div class="ame-brand-top">
                <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" class="ame-logo-clean">
                @if(!empty($canEditProfile))
                    <a href="{{ route('company.profile') }}" class="edit-link-chip no-print"><i class="fa-solid fa-pen"></i> Edit in Profile</a>
                @endif
            </div>
            <div style="padding:12px 34px;flex:1;display:flex;flex-direction:column;gap:16px;">
                <div>
                    <div class="sec-pill-navy">Introduction</div>
                    <p style="font-size:13px;line-height:1.62;color:#1E293B;margin:10px 0 0;max-width:520px;font-weight:500;">
                        {{ $profile['introduction'] }}
                    </p>
                </div>

                <div>
                    <div class="sec-pill-navy">Our Key Point</div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:20px;margin-top:10px;">
                        <ul style="margin:0;padding-left:18px;font-size:12.5px;line-height:1.72;color:#0F172A;font-weight:600;flex:1;">
                            @foreach($profile['key_points'] as $kp)
                                <li>{{ $kp }}</li>
                            @endforeach
                        </ul>
                        <div style="width:120px;height:120px;border-radius:50%;background:#FFF7ED;border:3px solid #F39200;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-lightbulb" style="font-size:52px;color:#F39200;"></i>
                        </div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-top:8px;">
                    <div style="display:flex;gap:12px;align-items:flex-start;padding:12px;border:1.5px solid #FED7AA;border-radius:12px;background:#FFFBF5;">
                        <i class="fa-solid fa-mountain-sun" style="font-size:34px;color:#F39200;margin-top:4px;"></i>
                        <div>
                            <div style="font-size:17px;font-weight:900;color:#F39200;margin-bottom:4px;">VISION</div>
                            <div style="font-size:12px;line-height:1.5;color:#1E293B;">{{ $profile['vision'] }}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;padding:12px;border:1.5px solid #FED7AA;border-radius:12px;background:#FFFBF5;">
                        <i class="fa-solid fa-bullseye" style="font-size:34px;color:#F39200;margin-top:4px;"></i>
                        <div>
                            <div style="font-size:17px;font-weight:900;color:#F39200;margin-bottom:4px;">MISSION</div>
                            <div style="font-size:12px;line-height:1.5;color:#1E293B;">{{ $profile['mission'] }}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;padding:12px;border:1.5px solid #FED7AA;border-radius:12px;background:#FFFBF5;">
                        <i class="fa-solid fa-shield-halved" style="font-size:34px;color:#F39200;margin-top:4px;"></i>
                        <div>
                            <div style="font-size:17px;font-weight:900;color:#F39200;margin-bottom:4px;">LICENSE</div>
                            <div style="font-size:12px;line-height:1.5;color:#1E293B;">{{ $profile['license'] }}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;padding:12px;border:1.5px solid #FED7AA;border-radius:12px;background:#FFFBF5;">
                        <i class="fa-solid fa-award" style="font-size:34px;color:#F39200;margin-top:4px;"></i>
                        <div>
                            <div style="font-size:17px;font-weight:900;color:#F39200;margin-bottom:4px;">ACHIEVEMENT</div>
                            <div style="font-size:12px;line-height:1.5;color:#1E293B;">{{ $profile['achievement'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-footer-bar">
                <span>{{ strtoupper($profile['tagline']) }}</span>
                <span>{{ strtoupper(implode(' | ', $profile['cities'])) }}</span>
                <div class="page-num-box"><div style="font-size:8px;color:#fff;">Page</div><div style="font-size:16px;">01</div></div>
            </div>
        </section>

        <!-- PAGE 3: SERVICES RANGE (GENERAL SUPPLIES & SERVICE PROVIDER) -->
        <section class="page-sheet">
            <div class="corner-ribbon">Services RANGE</div>
            <div class="ame-brand-top">
                <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" class="ame-logo-clean">
            </div>
            <div style="padding:10px 34px;flex:1;display:flex;flex-direction:column;gap:16px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;border-bottom:2px solid #F39200;padding-bottom:16px;">
                    <div style="border-right:2px solid #F39200;padding-right:18px;">
                        <div class="sec-pill-navy" style="font-size:14px;">GENERAL ORDER SUPPLIES</div>
                        <ul style="margin:12px 0 0;padding-left:18px;font-size:12.5px;line-height:1.68;font-weight:700;color:#1E293B;">
                            @foreach($profile['services_general'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <div class="sec-pill-navy" style="font-size:14px;">SERVICE PROVIDER</div>
                        <ul style="margin:12px 0 0;padding-left:18px;font-size:12.5px;line-height:1.68;font-weight:700;color:#1E293B;">
                            @foreach($profile['services_provider'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px;">
                    @foreach(['Safety & Security Solutions', 'Telecom', 'ICT Solutions', 'Construction Work', 'General Order Supplies'] as $bubble)
                        <div style="height:98px;border-radius:50%;background:#F39200;color:#FFFFFF;display:flex;align-items:center;justify-content:center;text-align:center;padding:10px;font-size:12px;font-weight:800;line-height:1.25;">
                            {{ $bubble }}
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:6px;">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
                        <span style="flex:1;height:2px;background:#F39200;"></span>
                        <strong style="font-size:13.5px;color:#0F172A;">Other Services Included</strong>
                        <span style="flex:1;height:2px;background:#F39200;"></span>
                    </div>
                    <div style="background:#252A4A;color:#fff;padding:16px 24px;border-radius:12px;border-bottom:3px solid #F39200;">
                        <ul style="margin:0;padding-left:18px;columns:3;column-gap:22px;font-size:12px;line-height:1.75;font-weight:600;">
                            @foreach(($profile['services_other'] ?? ['CCTV & Armored Door', 'Safe Havens & Blast Proofing', 'Fire Fighting Equipment', 'Perimeter Protections', 'Road Blockers & Access Control', 'Emergency Kits & Automatic Alarms']) as $oth)
                                <li>{{ $oth }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="page-footer-bar">
                <span>{{ strtoupper($profile['tagline']) }}</span>
                <span>{{ strtoupper(implode(' | ', $profile['cities'])) }}</span>
                <div class="page-num-box"><div style="font-size:8px;color:#fff;">Page</div><div style="font-size:16px;">02</div></div>
            </div>
        </section>

        <!-- PAGE 4: SERVICES CATEGORIES -->
        <section class="page-sheet">
            <div class="corner-ribbon">Services RANGE</div>
            <div class="ame-brand-top">
                <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" class="ame-logo-clean">
            </div>
            <div style="padding:18px 34px;flex:1;display:flex;flex-direction:column;gap:18px;">
                @foreach([
                    ['Panaflex & Printing', 'fa-print', 'Large-format flex banners, official stationery, corporate gift branding & vehicle livery'],
                    ['Telecommunication', 'fa-tower-cell', 'PABX systems, networking racks, fiber & Ethernet cabling, VoIP & office intercoms'],
                    ['Heavy Machineries', 'fa-gears', 'Industrial generators, woodworking & sheet metal machinery, motors & fabrication equipment'],
                    ['Civil Works', 'fa-helmet-safety', 'Building renovation, masonry, tiles, electrical works, plumbing, HVAC & doors'],
                    ['ICT Solutions', 'fa-laptop-code', 'Desktops, laptops, printers, licensed OS & security software, NAS & enterprise networking'],
                    ['Event Management', 'fa-calendar-check', 'Conferences, setups, canopies, audio systems, hospitality & institutional ceremonies'],
                ] as [$catTitle, $catIcon, $catDesc])
                    <div style="display:flex;align-items:stretch;border:1.5px dashed #F39200;border-radius:14px;overflow:hidden;min-height:92px;">
                        <div style="width:170px;background:#252A4A;color:#F39200;display:flex;align-items:center;justify-content:center;padding:12px;font-weight:800;font-size:14px;text-align:center;">
                            {{ $catTitle }}
                        </div>
                        <div style="flex:1;padding:14px 20px;display:flex;align-items:center;gap:16px;background:#FFFDF9;">
                            <div style="width:52px;height:52px;border-radius:12px;background:#FFF7ED;border:1.5px solid #FDBA74;color:#F39200;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;">
                                <i class="fa-solid {{ $catIcon }}"></i>
                            </div>
                            <div style="font-size:13px;font-weight:600;color:#1E293B;line-height:1.5;">{{ $catDesc }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="page-footer-bar">
                <span>{{ strtoupper($profile['tagline']) }}</span>
                <span>{{ strtoupper(implode(' | ', $profile['cities'])) }}</span>
                <div class="page-num-box"><div style="font-size:8px;color:#fff;">Page</div><div style="font-size:16px;">03</div></div>
            </div>
        </section>

        <!-- PAGE 5: COLLABORATOR & CLIENTELE DIRECTORY -->
        <section class="page-sheet">
            <div class="ame-brand-top">
                <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" class="ame-logo-clean">
                <div style="display:flex;align-items:center;gap:12px;">
                    <span style="background:#FFF7ED;color:#F39200;font-weight:900;font-size:16px;padding:6px 16px;border-radius:10px;border:1px solid #FED7AA;">CLIENTELE</span>
                    <i class="fa-solid fa-users-line" style="font-size:34px;color:#F39200;"></i>
                </div>
            </div>
            <div style="padding:8px 34px 16px;flex:1;display:flex;flex-direction:column;gap:12px;">
                <div class="sec-pill-navy">Our Clients &amp; Collaborators</div>
                <div style="background:#FFFBF5;border:1.5px solid #FDBA74;border-radius:14px;padding:18px 22px;flex:1;">
                    <ul style="margin:0;padding-left:18px;columns:2;column-gap:28px;font-size:12px;line-height:1.85;font-weight:600;color:#1E293B;">
                        @foreach($profile['clients'] as $cl)
                            <li>{{ $cl }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="page-footer-bar">
                <span>{{ strtoupper($profile['tagline']) }}</span>
                <span>{{ strtoupper(implode(' | ', $profile['cities'])) }}</span>
                <div class="page-num-box"><div style="font-size:8px;color:#fff;">Page</div><div style="font-size:16px;">04</div></div>
            </div>
        </section>

        <!-- PAGE 6: GROW YOUR BUSINESS WITH US (BACK COVER) -->
        <section class="page-sheet" style="display:flex;flex-direction:column;">
            <div style="height:285px;background:linear-gradient(135deg,#E2E8F0,#CBD5E1);position:relative;padding:24px 32px;">
                <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo" style="height:56px;width:auto;">
                <div style="position:absolute;right:56px;top:36px;display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    @foreach(['fa-at', 'fa-phone', 'fa-mobile-screen-button', 'fa-envelope'] as $cIco)
                        <div style="width:74px;height:66px;border-radius:12px;background:rgba(255,255,255,0.75);display:flex;align-items:center;justify-content:center;font-size:28px;color:#252A4A;box-shadow:0 4px 12px rgba(0,0,0,0.08);">
                            <i class="fa-solid {{ $cIco }}"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <div style="flex:1;display:grid;grid-template-columns:44% 56%;">
                <div style="background:#252A4A;color:#fff;padding:0 26px 26px;display:flex;flex-direction:column;">
                    <div style="background:#F39200;margin:-46px -26px 24px -26px;padding:28px 26px;clip-path:polygon(0 0, 88% 0, 100% 50%, 88% 100%, 0 100%);">
                        <div style="font-size:16px;font-weight:800;letter-spacing:0.06em;">GROW YOUR</div>
                        <div style="font-size:30px;font-weight:900;color:#1E293B;line-height:1.1;">BUSINESS<br>WITH US</div>
                    </div>

                    <div style="font-size:18px;font-weight:800;color:#F39200;margin-bottom:8px;">Why Choose Us?</div>
                    <p style="font-size:12.5px;line-height:1.6;color:#E2E8F0;margin:0 0 24px;">
                        {{ $profile['why_choose_us'] ?? 'We are trusted for our commitment to quality, efficiency, and personalized solutions. We ensure excellence with every order, contributing to the thriving success of your business.' }}
                    </p>

                    <div style="font-size:18px;font-weight:800;color:#F39200;margin-bottom:10px;">Contact Us</div>
                    <div style="display:flex;flex-direction:column;gap:10px;font-size:12.5px;font-weight:600;">
                        <div><i class="fa-solid fa-phone" style="color:#F39200;margin-right:8px;"></i> {{ $profile['phone_primary'] }}</div>
                        @if(!empty($profile['phone_secondary']))
                            <div><i class="fa-solid fa-mobile-screen" style="color:#F39200;margin-right:8px;"></i> {{ $profile['phone_secondary'] }}</div>
                        @endif
                        <div><i class="fa-solid fa-envelope" style="color:#F39200;margin-right:8px;"></i> {{ $profile['email'] }}</div>
                        <div><i class="fa-solid fa-globe" style="color:#F39200;margin-right:8px;"></i> {{ $profile['website'] }}</div>
                        <div><i class="fa-solid fa-location-dot" style="color:#F39200;margin-right:8px;"></i> {{ $profile['address'] }}</div>
                    </div>
                </div>

                <div style="padding:28px 28px 20px;display:flex;flex-direction:column;justify-content:space-between;background:#fff;">
                    <div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                            <strong style="font-size:18px;color:#F39200;">About Us</strong>
                            <span style="flex:1;height:1.5px;background:#F39200;"></span>
                        </div>
                        <p style="font-size:12.5px;line-height:1.65;color:#1E293B;text-align:justify;margin:0 0 24px;">
                            {{ $profile['about_us'] ?? $profile['introduction'] }}
                        </p>

                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
                            <strong style="font-size:18px;color:#F39200;">Additional Services</strong>
                            <span style="flex:1;height:1.5px;background:#F39200;"></span>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:14px;">
                            @foreach([
                                ['Business Plan', 'fa-clipboard-list', 'Determine a structured business plan'],
                                ['Strategy', 'fa-arrows-spin', 'Strategy is how to keep your business stable'],
                                ['Marketing', 'fa-bullhorn', 'Marketing is a way for a business to be known'],
                            ] as [$t, $i, $d])
                                <div style="display:flex;align-items:center;gap:14px;">
                                    <div style="width:48px;height:48px;background:#F39200;color:#fff;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
                                        <i class="fa-solid {{ $i }}"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:14px;font-weight:800;color:#F39200;">{{ $t }}</div>
                                        <div style="font-size:12px;color:#334155;">{{ $d }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="background:#F39200;color:#FFFFFF;font-size:11.5px;font-weight:800;padding:8px 14px;text-align:center;margin:20px -28px -20px;">
                        {{ strtoupper(implode(' | ', $profile['cities'])) }}
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
