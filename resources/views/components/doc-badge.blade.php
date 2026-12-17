@props(['ext' => 'PDF'])
@php
    $extUpper = strtoupper(trim((string) $ext ?: 'PDF'));
    $label = strlen($extUpper) > 4 ? substr($extUpper, 0, 4) : $extUpper;
    $color = match (true) {
        $extUpper === 'PDF' => '#DC2626',
        in_array($extUpper, ['ZIP', 'RAR', '7Z'], true) => '#D97706',
        in_array($extUpper, ['DOC', 'DOCX'], true) => '#2563EB',
        in_array($extUpper, ['JPG', 'JPEG', 'PNG'], true) => '#0D9488',
        default => '#475569',
    };
    $textSize = strlen($label) >= 4 ? '6.4' : '7.4';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center align-middle shrink-0']) }} style="width:26px;height:30px;line-height:0;" aria-label="{{ $extUpper }} file">
    <svg width="26" height="30" viewBox="0 0 26 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M5 1.75H16.2L22.25 7.8V26.25C22.25 27.3546 21.3546 28.25 20.25 28.25H5C3.89543 28.25 3 27.3546 3 26.25V3.75C3 2.64543 3.89543 1.75 5 1.75Z" fill="#FFFFFF" stroke="{{ $color }}" stroke-width="1.7" stroke-linejoin="round"/>
        <path d="M16 1.75V7.5C16 7.77614 16.2239 8 16.5 8H22.25" stroke="{{ $color }}" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="0.75" y="12" width="23.5" height="10.5" rx="2.4" fill="{{ $color }}"/>
        <text x="12.5" y="19.8" text-anchor="middle" fill="#FFFFFF" font-family="Inter, Arial, sans-serif" font-weight="800" font-size="{{ $textSize }}" letter-spacing="0.2">{{ $label }}</text>
    </svg>
</span>
