@props([
    'type' => 'default',
    'size' => 54,
])

<svg width="{{ (int) $size }}" height="{{ (int) $size }}" viewBox="0 0 32 32" fill="none" aria-hidden="true" style="display:block;flex-shrink:0;filter:drop-shadow(0 5px 10px rgba(2,18,52,0.34));">
@switch($type)
    @case('tender_register')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M6.5 4h11l6 6v17a2 2 0 0 1-2 2H6.5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <polygon points="17.5,4 23.5,10 17.5,10" fill="url(#qa3dSky)"/>
        <path d="M8.5 13h10.5M8.5 17h8M8.5 21h6" stroke="#0284C7" stroke-width="2" stroke-linecap="round"/>
        <circle cx="23.2" cy="22.8" r="5.2" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="1.2"/>
        <path d="M20.8 22.8l1.6 1.7 3.3-3.4" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('create_tender')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M6.5 4h11l6 6v17a2 2 0 0 1-2 2H6.5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <polygon points="17.5,4 23.5,10 17.5,10" fill="url(#qa3dSky)"/>
        <path d="M8.5 13.5h10M8.5 17.5h7.5M8.5 21.5h5.5" stroke="#0284C7" stroke-width="2" stroke-linecap="round"/>
        <circle cx="23.2" cy="22.8" r="5.2" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.2"/>
        <path d="M23.2 20.3v5M20.7 22.8h5" stroke="#78350F" stroke-width="2.1" stroke-linecap="round"/>
        @break

    @case('contract_reports')
    @case('epads_reports')
        <ellipse cx="16" cy="28.4" rx="10.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="3.5" y="25.2" width="25" height="2.6" rx="1.3" fill="url(#qa3dWhite)"/>
        <rect x="5" y="16" width="5.5" height="9.2" rx="1.4" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.6"/>
        <rect x="13.2" y="10.5" width="5.5" height="14.7" rx="1.4" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="0.6"/>
        <rect x="21.5" y="5.5" width="5.5" height="19.7" rx="1.4" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.6"/>
        <path d="M6.5 12l6.8-4.2 5.2 2 6.8-5.2" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="25.3" cy="4.6" r="2.3" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="0.9"/>
        @break

    @case('bidding_prep')
        <ellipse cx="16.5" cy="28.2" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="9.5" y="23" width="17" height="4.2" rx="1.9" fill="url(#qa3dPurple)" stroke="#EDE9FE" stroke-width="0.7"/>
        <rect x="11.5" y="20.8" width="13" height="2.4" rx="1" fill="url(#qa3dGold)"/>
        <g transform="rotate(-36 14 14)">
            <rect x="7.5" y="5.6" width="13" height="7.6" rx="2.2" fill="url(#qa3dWhite)" stroke="#BAE6FD" stroke-width="0.7"/>
            <rect x="6.5" y="6.4" width="2.5" height="6" rx="1" fill="url(#qa3dGold)"/>
            <rect x="19" y="6.4" width="2.5" height="6" rx="1" fill="url(#qa3dGold)"/>
            <rect x="12.4" y="13.2" width="3.2" height="11.5" rx="1.5" fill="url(#qa3dGold)"/>
        </g>
        @break

    @case('award_docs')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M9 5h14v7.5c0 4.2-3 7.5-7 7.5s-7-3.3-7-7.5V5z" fill="url(#qa3dGold)" stroke="#FEF9C3" stroke-width="0.9"/>
        <path d="M9 7.5H5.5c0 3.6 1.5 5.4 3.5 5.8M23 7.5h3.5c0 3.6-1.5 5.4-3.5 5.8" stroke="#FDE047" stroke-width="2" stroke-linecap="round"/>
        <rect x="14.2" y="19.5" width="3.6" height="4.5" fill="url(#qa3dGold)"/>
        <rect x="10" y="23.8" width="12" height="3.6" rx="1.4" fill="url(#qa3dWhite)"/>
        <path d="M16 8.2l1.2 2.4 2.6.4-1.9 1.8.5 2.6-2.4-1.2-2.4 1.2.5-2.6-1.9-1.8 2.6-.4z" fill="#78350F"/>
        @break

    @case('tender_sales')
        <ellipse cx="16.5" cy="28.2" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M3.5 6h4.2l2.6 12.2h14.2l2.8-9H8.8" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <polygon points="9.2,9.2 26.8,9.2 24.3,18 10.6,18" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.7"/>
        <path d="M12.2 12h11.2M11.6 15h11.2" stroke="#FFFFFF" stroke-width="1.2" opacity="0.9"/>
        <circle cx="12.2" cy="23.6" r="2.7" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.8"/>
        <circle cx="22.4" cy="23.6" r="2.7" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.8"/>
        <circle cx="22.6" cy="7.5" r="4.6" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="1.1"/>
        <path d="M20.7 7.5l1.3 1.4 2.7-2.8" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('epads_create')
    @case('epads_records')
        <ellipse cx="16" cy="28.4" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4" y="4.5" width="24" height="16.5" rx="3" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="6.5" y="7" width="19" height="11.2" rx="1.6" fill="url(#qa3dBlueDark)"/>
        <path d="M13 21h6l1.5 4.2h-9z" fill="url(#qa3dPaper)"/>
        <rect x="9.5" y="25" width="13" height="2.4" rx="1.2" fill="url(#qa3dGold)"/>
        @if($type === 'epads_create')
            <circle cx="24" cy="8.2" r="4.6" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="1.1"/>
            <path d="M24 6v4.4M21.8 8.2h4.4" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round"/>
        @else
            <path d="M11.5 12.6l2.6 2.6 6-6" stroke="#86EFAC" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        @endif
        @break

    @case('create_bill')
    @case('invoice_studio')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M6.5 3.8h11l6.2 6.2v17a2 2 0 0 1-2 2H6.5a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2z" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <polygon points="17.5,3.8 23.7,10 17.5,10" fill="url(#qa3dSky)"/>
        <path d="M8.5 13.5h11M8.5 17.5h11M8.5 21.5h7" stroke="#0284C7" stroke-width="2" stroke-linecap="round"/>
        <circle cx="22.8" cy="22.6" r="5.2" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.2"/>
        <text x="22.8" y="24.4" text-anchor="middle" font-size="5.3" font-weight="900" fill="#78350F">Rs</text>
        @break

    @case('pol_bill')
    @case('fuel_rates')
        <ellipse cx="14.5" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="5" y="4.5" width="15" height="21.2" rx="2.8" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.8"/>
        <rect x="7.8" y="7.4" width="9.4" height="6.2" rx="1.4" fill="url(#qa3dBlueDark)"/>
        <rect x="9.4" y="9" width="6.2" height="3" rx="0.8" fill="#FDE047"/>
        <path d="M20 9.4l4.8 3.2v9.4a2.2 2.2 0 0 1-4.4 0v-6.8h-2.2" stroke="url(#qa3dGold)" stroke-width="2.5" stroke-linecap="round"/>
        <rect x="3.5" y="24.8" width="18" height="2.9" rx="1.3" fill="url(#qa3dGold)"/>
        @break

    @case('daily_report')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="5.5" y="4.5" width="21" height="23" rx="3" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="10.5" y="2.6" width="11" height="4" rx="1.6" fill="url(#qa3dGold)"/>
        <rect x="8.8" y="16" width="3.5" height="7" rx="1" fill="url(#qa3dSky)"/>
        <rect x="14.2" y="12.5" width="3.5" height="10.5" rx="1" fill="url(#qa3dMint)"/>
        <rect x="19.6" y="9.5" width="3.5" height="13.5" rx="1" fill="url(#qa3dGold)"/>
        @break

    @case('ready_print')
    @case('bulk_print')
        <ellipse cx="16" cy="28.4" rx="10.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="8.5" y="3.5" width="15" height="7.5" rx="1.5" fill="url(#qa3dWhite)" stroke="#BAE6FD" stroke-width="0.7"/>
        <rect x="4" y="10" width="24" height="11.5" rx="3" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="8.5" y="16.2" width="15" height="11.5" rx="1.5" fill="url(#qa3dPaper)" stroke="#0284C7" stroke-width="0.8"/>
        <path d="M11 20h10M11 23.4h7" stroke="#0284C7" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="24" cy="13.6" r="1.6" fill="#86EFAC"/>
        @break

    @case('fuel_holidays')
        <ellipse cx="16" cy="28.4" rx="9.8" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4.5" y="5.5" width="23" height="21.5" rx="3.2" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <path d="M4.5 8.7c0-1.8 1.4-3.2 3.2-3.2h16.6c1.8 0 3.2 1.4 3.2 3.2v3.8h-23V8.7z" fill="url(#qa3dCoral)"/>
        <rect x="9.2" y="3.2" width="2.6" height="4.4" rx="1.3" fill="url(#qa3dGold)"/>
        <rect x="20.2" y="3.2" width="2.6" height="4.4" rx="1.3" fill="url(#qa3dGold)"/>
        <path d="M12.5 16.5l7 7M19.5 16.5l-7 7" stroke="#E11D48" stroke-width="2.4" stroke-linecap="round"/>
        @break

    @case('fuel_settings')
        <ellipse cx="16" cy="28.4" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <g fill="url(#qa3dWhite)" stroke="#BAE6FD" stroke-width="0.5">
            <path d="M12.6 5.2h2.8l.7 2.2c.6.2 1.2.4 1.7.8l2-1.1 2 2-1.1 2c.4.5.6 1.1.8 1.7l2.2.7v2.8l-2.2.7c-.2.6-.4 1.2-.8 1.7l1.1 2-2 2-2-1.1c-.5.4-1.1.6-1.7.8l-.7 2.2h-2.8l-.7-2.2c-.6-.2-1.2-.4-1.7-.8l-2 1.1-2-2 1.1-2c-.4-.5-.6-1.1-.8-1.7l-2.2-.7v-2.8l2.2-.7c.2-.6.4-1.2.8-1.7l-1.1-2 2-2 2 1.1c.5-.4 1.1-.6 1.7-.8z"/>
        </g>
        <circle cx="14" cy="14.9" r="3.6" fill="url(#qa3dBlueDark)"/>
        <circle cx="23.2" cy="22.4" r="5" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1"/>
        <circle cx="23.2" cy="22.4" r="1.9" fill="#FFFFFF"/>
        @break

    @case('cheques')
        <ellipse cx="16" cy="27.8" rx="11" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="3.5" y="7.5" width="25" height="16.5" rx="3" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="3.5" y="10.8" width="25" height="3.6" fill="url(#qa3dSky)"/>
        <path d="M6.8 18h10M6.8 21h6.5" stroke="#0284C7" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="22.8" cy="19.8" r="4.6" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1"/>
        <text x="22.8" y="21.4" text-anchor="middle" font-size="4.8" font-weight="900" fill="#78350F">Rs</text>
        @break

    @case('departments')
    @case('department_create')
    @case('department_detail')
    @case('banks')
    @case('releases')
        <ellipse cx="16" cy="28.2" rx="11" ry="1.8" fill="#021236" opacity="0.28"/>
        <polygon points="16,3.8 3,11 29,11" fill="url(#qa3dWhite)" stroke="#BAE6FD" stroke-width="0.6"/>
        <rect x="5.4" y="12.2" width="3.8" height="10.4" rx="1" fill="url(#qa3dPaper)"/>
        <rect x="11.2" y="12.2" width="3.8" height="10.4" rx="1" fill="url(#qa3dSky)"/>
        <rect x="17" y="12.2" width="3.8" height="10.4" rx="1" fill="url(#qa3dPaper)"/>
        <rect x="22.8" y="12.2" width="3.8" height="10.4" rx="1" fill="url(#qa3dSky)"/>
        <rect x="3.5" y="23.5" width="25" height="3.8" rx="1.3" fill="url(#qa3dGold)"/>
        @if($type === 'department_create')
            <circle cx="24.5" cy="9" r="4.4" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="1.1"/>
            <path d="M24.5 7v4M22.5 9h4" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"/>
        @elseif($type === 'releases')
            <circle cx="24.5" cy="9.2" r="4.5" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.1"/>
            <text x="24.5" y="10.8" text-anchor="middle" font-size="4.6" font-weight="900" fill="#78350F">Rs</text>
        @endif
        @break

    @case('products')
        <ellipse cx="16" cy="28.2" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <polygon points="16,3.8 22.8,7.4 16,11 9.2,7.4" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.6"/>
        <polygon points="9.2,7.4 16,11 16,17 9.2,13.4" fill="url(#qa3dSky)"/>
        <polygon points="22.8,7.4 16,11 16,17 22.8,13.4" fill="url(#qa3dBlue)"/>
        <polygon points="9.2,14.5 15.5,17.8 9.2,21.2 3,17.8" fill="#FEF08A"/>
        <polygon points="3,17.8 9.2,21.2 9.2,27.2 3,23.8" fill="url(#qa3dGold)"/>
        <polygon points="15.5,17.8 9.2,21.2 9.2,27.2 15.5,23.8" fill="url(#qa3dMint)"/>
        <polygon points="22.8,14.5 29,17.8 22.8,21.2 16.5,17.8" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.6"/>
        <polygon points="16.5,17.8 22.8,21.2 22.8,27.2 16.5,23.8" fill="url(#qa3dSky)"/>
        <polygon points="29,17.8 22.8,21.2 22.8,27.2 29,23.8" fill="url(#qa3dBlue)"/>
        @break

    @case('billing_ledger')
        <ellipse cx="16" cy="27.8" rx="11" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M3.2 8.2C6.8 6.8 11.8 7 16 9.6 20.2 7 25.2 6.8 28.8 8.2v16.4c-3.6-1.5-8.6-1.2-12.8 1.3-4.2-2.5-9.2-2.8-12.8-1.3V8.2z" fill="url(#qa3dSky)"/>
        <path d="M5 6.6C8.6 5.2 12.6 5.4 16 7.8 19.4 5.4 23.4 5.2 27 6.6v15c-3.6-1.4-7.6-1.2-11 1.2-3.4-2.4-7.4-2.6-11-1.2v-15z" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.8"/>
        <line x1="16" y1="7.8" x2="16" y2="23" stroke="#0284C7" stroke-width="1.5"/>
        <path d="M7.8 10.6h5M7.8 14h5M7.8 17.4h5M19.2 10.6h5M19.2 14h5M19.2 17.4h5" stroke="#0284C7" stroke-width="1.6" stroke-linecap="round"/>
        <polygon points="20.6,5.8 24,5.8 24,12.2 22.3,10.4 20.6,12.2" fill="url(#qa3dCoral)"/>
        @break

    @case('budget_alloc')
    @case('advance_payment')
        <ellipse cx="16" cy="28" rx="10.2" ry="1.9" fill="#021236" opacity="0.28"/>
        <path d="M4.2 17.5v4.6c0 1.8 4 3.2 9 3.2s9-1.4 9-3.2v-4.6" fill="url(#qa3dGold)" stroke="#92400E" stroke-width="0.6"/>
        <ellipse cx="13.2" cy="17.5" rx="9" ry="3.2" fill="#FDE047" stroke="#B45309" stroke-width="0.9"/>
        <path d="M8.5 11.4v4c0 1.6 3.5 2.8 7.8 2.8s7.8-1.2 7.8-2.8v-4" fill="url(#qa3dGold)" stroke="#92400E" stroke-width="0.6"/>
        <ellipse cx="16.3" cy="11.4" rx="7.8" ry="2.8" fill="#FEF08A" stroke="#B45309" stroke-width="0.9"/>
        <path d="M11.8 6.4v3.4c0 1.4 2.9 2.4 6.5 2.4s6.5-1 6.5-2.4V6.4" fill="url(#qa3dGold)" stroke="#92400E" stroke-width="0.6"/>
        <ellipse cx="18.3" cy="6.4" rx="6.5" ry="2.4" fill="#FEF9C3" stroke="#D97706" stroke-width="0.9"/>
        <text x="18.3" y="7.7" text-anchor="middle" font-size="3.9" font-weight="900" fill="#92400E">Rs</text>
        @break

    @case('budget_import')
    @case('individual_import')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M6.5 4h11l6 6v17a2 2 0 0 1-2 2H6.5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="0.9"/>
        <polygon points="17.5,4 23.5,10 17.5,10" fill="#DCFCE7"/>
        <rect x="8.2" y="13" width="11.6" height="9" rx="1.2" fill="#FFFFFF" opacity="0.94"/>
        <path d="M14 13v9M8.2 17.5h11.6" stroke="#16A34A" stroke-width="1.4"/>
        <circle cx="23.2" cy="22.8" r="5" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.1"/>
        <path d="M23.2 25v-4.2M21.4 22.4l1.8-1.8 1.8 1.8" stroke="#78350F" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('expenses')
        <ellipse cx="16" cy="28" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4.5" y="7" width="23" height="18" rx="3.4" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="4.5" y="10.5" width="23" height="3.8" fill="url(#qa3dCoral)"/>
        <rect x="16.5" y="16" width="11.8" height="6.2" rx="2.2" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.9"/>
        <circle cx="19.8" cy="19.1" r="1.4" fill="#78350F"/>
        @break

    @case('companies')
    @case('company_profile')
        <ellipse cx="16" cy="28.2" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="5" y="5" width="14" height="22" rx="2.2" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.8"/>
        <rect x="15" y="11" width="12" height="16" rx="2" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.8"/>
        <path d="M8.5 9.5h3.5M8.5 13.5h3.5M8.5 17.5h3.5M18.5 15.5h5M18.5 19.5h5" stroke="#0284C7" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="24" cy="7.8" r="4.4" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="1.1"/>
        <path d="M22.2 7.8l1.2 1.3 2.5-2.6" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('letterheads')
        <ellipse cx="16" cy="28.4" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="5.5" y="3.8" width="21" height="24" rx="2.6" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="7.8" y="6" width="16.4" height="4.8" rx="1.2" fill="url(#qa3dSky)"/>
        <path d="M8.5 14h15M8.5 17.5h15M8.5 21h9" stroke="#64748B" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="22.5" cy="22.8" r="4.6" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.1"/>
        <circle cx="22.5" cy="22.8" r="1.8" fill="#78350F"/>
        @break

    @case('bill_serials')
        <ellipse cx="16" cy="28" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4.5" y="5.5" width="23" height="21" rx="3.4" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="4.5" y="5.5" width="23" height="5.5" rx="3.4" fill="url(#qa3dGold)"/>
        <path d="M12.5 14l-1.4 9.5M19.5 14l-1.4 9.5M9.5 17.2h12.2M8.8 20.6h12.2" stroke="#0284C7" stroke-width="2.1" stroke-linecap="round"/>
        @break

    @case('users')
    @case('user_create')
    @case('user_edit')
    @case('my_profile')
        <ellipse cx="16" cy="27.8" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <circle cx="16" cy="10.4" r="4.6" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.8"/>
        <path d="M7.5 25c0-4.1 3.8-7 8.5-7s8.5 2.9 8.5 7v1.5h-17V25z" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.8"/>
        <circle cx="7" cy="13.8" r="3" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.7"/>
        <circle cx="25" cy="13.8" r="3" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="0.7"/>
        @if($type === 'user_create')
            <circle cx="24" cy="23" r="4.6" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="1.1"/>
            <path d="M24 21v4M22 23h4" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"/>
        @endif
        @break

    @case('roles')
        <ellipse cx="16" cy="28.2" rx="9" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M16 3.5l10 3.8v7.6c0 6.2-4.3 11.2-10 13.5C10.3 26.1 6 21.1 6 14.9V7.3L16 3.5z" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <path d="M16 5.8l7.6 2.9v5.9c0 4.8-3.3 8.8-7.6 10.6-4.3-1.8-7.6-5.8-7.6-10.6V8.7L16 5.8z" fill="url(#qa3dMint)"/>
        <path d="M12.4 15.6l2.5 2.5 4.9-5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('activity_logs')
    @case('todos')
    @case('todo_form')
        <ellipse cx="16" cy="28.2" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="5.5" y="5" width="21" height="23" rx="3.2" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="10.5" y="2.8" width="11" height="4" rx="1.6" fill="url(#qa3dGold)"/>
        <path d="M9.6 13l1.8 1.8 3.2-3.2M16.8 13.4h5.4M9.6 19.5l1.8 1.8 3.2-3.2M16.8 19.9h5.4" stroke="#16A34A" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('color_theme')
        <ellipse cx="16" cy="28" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M16 4C9.4 4 4 9.1 4 15.4c0 6.1 5.1 10.6 11.4 10.6 1.8 0 3.2-1.2 3.2-2.8 0-.8-.3-1.4-.7-2-.4-.5-.7-1-.7-1.6 0-1.1.9-2 2-2h2.3c3.5 0 6.5-2.6 6.5-6C28 6.8 22.6 4 16 4z" fill="url(#qa3dPaper)" stroke="#FFFFFF" stroke-width="0.9"/>
        <circle cx="10.2" cy="12" r="2.1" fill="#F43F5E"/>
        <circle cx="15.8" cy="9.4" r="2.1" fill="#F59E0B"/>
        <circle cx="21.4" cy="11.6" r="2.1" fill="#22C55E"/>
        <circle cx="10.8" cy="17.8" r="2.1" fill="#0EA5E9"/>
        @break

    @case('font_system')
        <ellipse cx="16" cy="28" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4.5" y="5" width="23" height="22" rx="4.2" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="4.5" y="5" width="23" height="5" rx="3" fill="url(#qa3dGold)"/>
        <text x="16" y="21.5" text-anchor="middle" font-size="11.5" font-weight="900" fill="#0B2863" font-family="Inter, Arial, sans-serif">Aa</text>
        @break

    @case('popup_language')
        <ellipse cx="16" cy="28.2" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="3.8" y="4.5" width="16.5" height="14.5" rx="3.8" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <path d="M7.5 18.8l-.6 3.5 3.6-2.4z" fill="url(#qa3dWhite)"/>
        <text x="12" y="14.4" text-anchor="middle" font-size="8.2" font-weight="900" fill="#0B2863" font-family="Inter, Arial, sans-serif">EN</text>
        <rect x="11.8" y="12.2" width="16.5" height="14.2" rx="3.8" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.9"/>
        <text x="20" y="21.8" text-anchor="middle" font-size="7.8" font-weight="900" fill="#0B2863" font-family="Inter, Arial, sans-serif">UR</text>
        @break

    @case('data_backup')
        <ellipse cx="16" cy="28" rx="9.8" ry="1.9" fill="#021236" opacity="0.28"/>
        <path d="M6 18.5v5c0 2 4.5 3.6 10 3.6s10-1.6 10-3.6v-5" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.6"/>
        <ellipse cx="16" cy="18.5" rx="10" ry="3.4" fill="url(#qa3dPaper)" stroke="#0284C7" stroke-width="0.6"/>
        <path d="M6 12.2v5c0 2 4.5 3.5 10 3.5s10-1.5 10-3.5v-5" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.6"/>
        <ellipse cx="16" cy="12.2" rx="10" ry="3.4" fill="url(#qa3dPaper)" stroke="#0284C7" stroke-width="0.6"/>
        <path d="M6 7.4v3.8c0 1.9 4.5 3.4 10 3.4s10-1.5 10-3.4V7.4" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.6"/>
        <ellipse cx="16" cy="7.4" rx="10" ry="3.3" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="0.8"/>
        <circle cx="10.2" cy="14.7" r="1.2" fill="#4ADE80"/><circle cx="10.2" cy="21" r="1.2" fill="#FDE047"/>
        @break

    @default
        <ellipse cx="16" cy="28.2" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="5" y="4.5" width="22" height="22" rx="5.5" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <path d="M10 11h12M10 16h12M10 21h8" stroke="#0284C7" stroke-width="2.3" stroke-linecap="round"/>
        <circle cx="23.5" cy="22.5" r="4.6" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1"/>
        @break

    @case('dashboard')
        <ellipse cx="16" cy="28.4" rx="10" ry="1.8" fill="#021236" opacity="0.28"/>
        <path d="M16 4.2L4.2 14.2h3.1v12.2a1.8 1.8 0 0 0 1.8 1.8h13.8a1.8 1.8 0 0 0 1.8-1.8V14.2h3.1L16 4.2z" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <path d="M16 3.5L3 14.5l2.1 2.2L16 7.4l10.9 9.3L29 14.5 16 3.5z" fill="url(#qa3dGold)" stroke="#FEF9C3" stroke-width="0.7"/>
        <rect x="13" y="18.2" width="6" height="9.8" rx="1.4" fill="url(#qa3dBlueDark)" stroke="#BAE6FD" stroke-width="0.7"/>
        <rect x="9.6" y="14" width="3.8" height="3.2" rx="0.8" fill="url(#qa3dSky)"/>
        <rect x="18.6" y="14" width="3.8" height="3.2" rx="0.8" fill="url(#qa3dSky)"/>
        @break

    @case('billing_wallet')
        <ellipse cx="16" cy="28.2" rx="10.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="3.5" y="7.5" width="23" height="18" rx="3.4" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="3.5" y="7.5" width="23" height="5.2" rx="2.8" fill="url(#qa3dSky)"/>
        <rect x="16.5" y="14.2" width="11.5" height="6.8" rx="2.6" fill="url(#qa3dBlueDark)" stroke="#FFFFFF" stroke-width="0.9"/>
        <circle cx="20.2" cy="17.6" r="1.7" fill="url(#qa3dGold)"/>
        <circle cx="23.4" cy="7.2" r="4.8" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.1"/>
        <text x="23.4" y="8.8" text-anchor="middle" font-size="4.9" font-weight="900" fill="#78350F">Rs</text>
        @break

    @case('budget_finance')
        <ellipse cx="16" cy="28.2" rx="10.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4" y="5" width="24" height="22" rx="4" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="7.5" y="15.5" width="4" height="8" rx="1.1" fill="url(#qa3dSky)"/>
        <rect x="13.5" y="11" width="4" height="12.5" rx="1.1" fill="url(#qa3dMint)"/>
        <rect x="19.5" y="13.5" width="4" height="10" rx="1.1" fill="url(#qa3dGold)"/>
        <circle cx="23.2" cy="7.8" r="4.8" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.1"/>
        <text x="23.2" y="9.4" text-anchor="middle" font-size="4.9" font-weight="900" fill="#78350F">Rs</text>
        @break

    @case('system_settings')
        <ellipse cx="16" cy="28.2" rx="10.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="4" y="4.5" width="24" height="22.5" rx="4.5" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="7.5" y="9.4" width="17" height="2.4" rx="1.2" fill="url(#qa3dBlueDark)"/>
        <circle cx="12" cy="10.6" r="2.7" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="7.5" y="14.9" width="17" height="2.4" rx="1.2" fill="url(#qa3dBlueDark)"/>
        <circle cx="20" cy="16.1" r="2.7" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.9"/>
        <rect x="7.5" y="20.4" width="17" height="2.4" rx="1.2" fill="url(#qa3dBlueDark)"/>
        <circle cx="13.8" cy="21.6" r="2.7" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="0.9"/>
        @break

    @case('notifications')
        <ellipse cx="16" cy="28.3" rx="9.5" ry="1.8" fill="#021236" opacity="0.28"/>
        <circle cx="16" cy="5.5" r="2.2" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.8"/>
        <path d="M9.5 13.5a6.5 6.5 0 0 1 13 0c0 5.6 2.6 7.8 3.2 8.6.4.5 0 1.3-.7 1.3H7c-.7 0-1.1-.8-.7-1.3.6-.8 3.2-3 3.2-8.6z" fill="url(#qa3dGold)" stroke="#FEF9C3" stroke-width="1"/>
        <path d="M13 23.6a3 3 0 0 0 6 0z" fill="url(#qa3dWhite)"/>
        <circle cx="23.5" cy="8.5" r="4.4" fill="#EF4444" stroke="#FFFFFF" stroke-width="1.2"/>
        <path d="M23.5 6.6v2.2M23.5 10.3h.01" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round"/>
        @break

    @case('receive_payment')
        <ellipse cx="16" cy="28.2" rx="10" ry="1.9" fill="#021236" opacity="0.28"/>
        <rect x="7" y="3.8" width="18" height="10.8" rx="2.6" fill="url(#qa3dMint)" stroke="#FFFFFF" stroke-width="0.95"/>
        <path d="M9.5 9.2h2.2M20.3 9.2h2.2" stroke="#DCFCE7" stroke-width="1.3" stroke-linecap="round"/>
        <circle cx="16" cy="9.2" r="3.6" fill="url(#qa3dGold)" stroke="#FEF9C3" stroke-width="0.8"/>
        <text x="16" y="11" text-anchor="middle" font-size="5.3" font-weight="900" fill="#78350F">Rs</text>
        <path d="M3.2 18.6h6.4l5.2 2.4h9a2.1 2.1 0 0 1 0 4.2H11.8l-5.6-2H3.2v-4.6z" fill="url(#qa3dWhite)" stroke="#93C5FD" stroke-width="0.85"/>
        <path d="M3.2 22.8h8.8l10.2 1.9H11.8l-5.6-1.4H3.2z" fill="url(#qa3dSky)"/>
        <rect x="2.2" y="17.5" width="4.4" height="8" rx="1.4" fill="url(#qa3dBlueDark)" stroke="#FFFFFF" stroke-width="0.8"/>
        @break

    @case('transaction_history')
        <ellipse cx="16" cy="28.4" rx="9.8" ry="1.8" fill="#021236" opacity="0.28"/>
        <circle cx="16.5" cy="15.8" r="11.2" fill="url(#qa3dSky)" stroke="#FFFFFF" stroke-width="0.95"/>
        <circle cx="16.5" cy="15.8" r="8.1" fill="url(#qa3dPaper)" stroke="#BAE6FD" stroke-width="0.7"/>
        <path d="M8.6 9.8A10.4 10.4 0 1 1 7.2 20" stroke="url(#qa3dGold)" stroke-width="2.4" stroke-linecap="round"/>
        <polygon points="4.8,7.4 10.4,7.4 7.6,12.2" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="0.7"/>
        <path d="M16.5 11.2v4.9l3.5 2.1" stroke="#0B2863" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="16.5" cy="15.8" r="1.8" fill="url(#qa3dCoral)"/>
        @break

    @case('email_smtp')
        <ellipse cx="16" cy="28.2" rx="10.4" ry="1.8" fill="#021236" opacity="0.28"/>
        <rect x="3.5" y="6.8" width="24.5" height="17.5" rx="3.2" fill="url(#qa3dWhite)" stroke="#FFFFFF" stroke-width="0.95"/>
        <path d="M4.2 8.2L15.7 16.5L27.3 8.2" stroke="url(#qa3dSky)" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        <circle cx="24" cy="22.5" r="5.2" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1.15"/>
        <path d="M22.2 22.6l1.3 1.4 2.8-2.9" stroke="#78350F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break
@endswitch
</svg>
