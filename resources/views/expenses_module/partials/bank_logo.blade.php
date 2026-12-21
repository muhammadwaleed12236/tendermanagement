@php
    $rawBank = trim((string) ($bankName ?? ''));
    $bLower = strtolower($rawBank);

    $logoSlug = match (true) {
        str_contains($bLower, 'meezan') || str_contains($bLower, 'mzn') => 'meezan',
        str_contains($bLower, 'hbl') || str_contains($bLower, 'habib') => 'hbl',
        str_contains($bLower, 'ubl') || str_contains($bLower, 'united') => 'ubl',
        str_contains($bLower, 'mcb') => 'mcb',
        str_contains($bLower, 'nbp') || str_contains($bLower, 'national bank') => 'nbp',
        str_contains($bLower, 'abl') || str_contains($bLower, 'allied') => 'abl',
        str_contains($bLower, 'alfalah') || str_contains($bLower, 'alf') => 'alfalah',
        str_contains($bLower, 'askari') || str_contains($bLower, 'ask') => 'askari',
        str_contains($bLower, 'islami') => 'bankislami',
        str_contains($bLower, 'faysal') || str_contains($bLower, 'fbl') => 'faysal',
        str_contains($bLower, 'standard') || str_contains($bLower, 'scb') || str_contains($bLower, 'chartered') => 'scb',
        str_contains($bLower, 'js') => 'jsbank',
        default => null,
    };
@endphp

@if($logoSlug)
    <span title="{{ $rawBank }}"
          style="display:inline-flex;align-items:center;justify-content:center;width:44px;height:28px;padding:2px 4px;border-radius:6px;border:1px solid #CBD5E1;background:#FFFFFF;box-shadow:0 1px 2px rgba(15,23,42,0.06);flex-shrink:0;vertical-align:middle;">
        <img src="{{ asset('images/banks/' . $logoSlug . '.png') }}"
             alt="{{ $rawBank }}"
             style="max-width:36px;max-height:22px;width:auto;height:auto;object-fit:contain;display:block;">
    </span>
@else
    <span title="{{ $rawBank ?: 'Bank' }}"
          style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:26px;border-radius:6px;background:#EFF6FF;border:1px solid #93C5FD;color:#0052B4;font-size:12px;flex-shrink:0;vertical-align:middle;">
        <i class="fa-solid fa-building-columns"></i>
    </span>
@endif
