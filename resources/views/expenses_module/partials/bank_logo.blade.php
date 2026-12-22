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
    <img src="{{ asset('images/banks/' . $logoSlug . '.png') }}"
         title="{{ $rawBank }}"
         alt="{{ $rawBank }}"
         style="height:34px;max-width:58px;width:auto;object-fit:contain;display:inline-block;vertical-align:middle;flex-shrink:0;">
@else
    <span title="{{ $rawBank ?: 'Bank' }}"
          style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:28px;color:#0052B4;font-size:16px;flex-shrink:0;vertical-align:middle;">
        <i class="fa-solid fa-building-columns"></i>
    </span>
@endif
