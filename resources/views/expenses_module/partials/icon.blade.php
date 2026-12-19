@php
    $name = $name ?? 'office';
    $variant = $variant ?? 'outline';
    $faClass = match ($name) {
        'home' => 'fa-solid fa-house',
        'office' => 'fa-solid fa-briefcase',
        'department' => 'fa-solid fa-building-columns',
        'card' => 'fa-solid fa-credit-card',
        'utility' => 'fa-solid fa-faucet-drip',
        default => 'fa-solid fa-coins',
    };
@endphp

@if($variant === 'solid')
    <i class="{{ $faClass }}" style="font-size: 36px; line-height: 1;" aria-hidden="true"></i>
@else
    <i class="{{ $faClass }}" style="font-size: 18px; line-height: 1;" aria-hidden="true"></i>
@endif
