@php
    $rawBank = trim((string) ($bankName ?? ''));
    $logoSlug = \App\Http\Controllers\ExpenseModuleController::resolveBankLogoSlug($rawBank);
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
