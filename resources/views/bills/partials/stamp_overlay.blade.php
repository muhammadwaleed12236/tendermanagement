@php
    $stampData = $resolution['stamp'] ?? null;
    $stampImgUrl = !empty($stampData['available']) ? ($stampData['image_url'] ?? null) : null;
    $stampWidth = (int) ($width ?? ($stampData['width'] ?? 145));
    $stampBottom = (int) ($bottom ?? ($stampData['bottom'] ?? 14));
    $stampOffsetX = (int) ($offsetX ?? ($stampData['offset_x'] ?? 0));
    $stampAlign = $align ?? 'center';
@endphp
@if($stampImgUrl)
    <span class="lh-stamp-overlay lh-stamp-{{ $stampAlign }}"
          aria-hidden="true"
          style="--stamp-bottom: {{ $stampBottom }}px; --stamp-offset-x: {{ $stampOffsetX }}px;">
        <img src="{{ $stampImgUrl }}"
             alt="{{ $vendorName }} Stamp & Signature"
             class="lh-stamp-img"
             style="width: {{ $stampWidth }}px;">
    </span>
@endif
