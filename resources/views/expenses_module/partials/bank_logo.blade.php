@php
    $rawBank = trim((string) ($bankName ?? ''));
    $bLower = strtolower($rawBank);

    $brand = match (true) {
        str_contains($bLower, 'hbl') || str_contains($bLower, 'habib') => [
            'code' => 'HBL',
            'bg' => '#008264',
            'fg' => '#FFFFFF',
            'ring' => '#047857',
            'shape' => 'rect',
        ],
        str_contains($bLower, 'mcb') => [
            'code' => 'MCB',
            'bg' => '#008E46',
            'fg' => '#FFFFFF',
            'ring' => '#15803D',
            'shape' => 'crest',
        ],
        str_contains($bLower, 'ubl') || str_contains($bLower, 'united') => [
            'code' => 'UBL',
            'bg' => '#FFFFFF',
            'fg' => '#0072CE',
            'ring' => '#0072CE',
            'shape' => 'ubl',
        ],
        str_contains($bLower, 'meezan') => [
            'code' => 'MZN',
            'bg' => '#046A38',
            'fg' => '#FFFFFF',
            'ring' => '#065F46',
            'shape' => 'rect',
        ],
        str_contains($bLower, 'alfalah') => [
            'code' => 'ALF',
            'bg' => '#D71920',
            'fg' => '#FFFFFF',
            'ring' => '#B91C1C',
            'shape' => 'rect',
        ],
        str_contains($bLower, 'askari') => [
            'code' => 'ASK',
            'bg' => '#1E3A8A',
            'fg' => '#FFFFFF',
            'ring' => '#1D4ED8',
            'shape' => 'rect',
        ],
        str_contains($bLower, 'faysal') => [
            'code' => 'FBL',
            'bg' => '#1D4ED8',
            'fg' => '#FFFFFF',
            'ring' => '#1E40AF',
            'shape' => 'rect',
        ],
        str_contains($bLower, 'standard') || str_contains($bLower, 'scb') => [
            'code' => 'SCB',
            'bg' => '#0F766E',
            'fg' => '#FFFFFF',
            'ring' => '#0D9488',
            'shape' => 'rect',
        ],
        default => null,
    };
@endphp

@if($brand && $brand['shape'] === 'ubl')
    <span title="{{ $rawBank }}"
          style="display:inline-flex;align-items:center;gap:2px;padding:2px 6px;border-radius:999px;border:1.5px solid #0072CE;background:#FFFFFF;color:#0072CE;font-size:10px;font-weight:900;letter-spacing:0.03em;line-height:1.1;flex-shrink:0;">
        <i class="fa-solid fa-building-columns" style="font-size:9px;"></i>
        <span>UBL</span>
    </span>
@elseif($brand && $brand['shape'] === 'crest')
    <span title="{{ $rawBank }}"
          style="display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:22px;padding:0 6px;border-radius:6px 6px 11px 11px;background:{{ $brand['bg'] }};color:{{ $brand['fg'] }};font-size:10px;font-weight:900;letter-spacing:0.03em;box-shadow:0 1px 3px rgba(0,0,0,0.16);flex-shrink:0;">
        {{ $brand['code'] }}
    </span>
@elseif($brand)
    <span title="{{ $rawBank }}"
          style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:21px;padding:0 7px;border-radius:4px;background:{{ $brand['bg'] }};color:{{ $brand['fg'] }};font-size:10px;font-weight:900;letter-spacing:0.04em;box-shadow:0 1px 3px rgba(0,0,0,0.16);flex-shrink:0;">
        {{ $brand['code'] }}
    </span>
@else
    <span title="{{ $rawBank ?: 'Bank' }}"
          style="display:inline-flex;align-items:center;justify-content:center;width:24px;height:22px;border-radius:5px;background:#EFF6FF;border:1px solid #93C5FD;color:#0052B4;font-size:11px;flex-shrink:0;">
        <i class="fa-solid fa-building-columns"></i>
    </span>
@endif
