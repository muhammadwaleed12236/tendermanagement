@props([
    'paginator',
    'label' => 'entries',
    'extraClass' => '',
])

@php
    $isPaginator = is_object($paginator) && method_exists($paginator, 'total') && method_exists($paginator, 'lastPage');
    $total = $isPaginator ? (int) $paginator->total() : (is_countable($paginator) ? count($paginator) : 0);
    $first = $isPaginator && $total > 0 ? (int) $paginator->firstItem() : ($total > 0 ? 1 : 0);
    $last = $isPaginator && $total > 0 ? (int) $paginator->lastItem() : $total;
    $cur = $isPaginator ? (int) $paginator->currentPage() : 1;
    $lastPg = $isPaginator ? max(1, (int) $paginator->lastPage()) : 1;
    $startPg = max(1, $cur - 2);
    $endPg = min($lastPg, $cur + 2);
    if (($endPg - $startPg) < 4) {
        if ($startPg === 1) {
            $endPg = min($lastPg, 5);
        } elseif ($endPg === $lastPg) {
            $startPg = max(1, $lastPg - 4);
        }
    }
@endphp

<div class="erp-pagi-shell {{ $extraClass }}" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; background:#FFFFFF; border:1.5px solid #B6D4F6; border-radius:14px; padding:10px 16px; box-shadow:0 6px 18px rgba(14, 116, 224, 0.14), 0 2px 6px rgba(15, 23, 42, 0.05);">
    <div style="font-size:13.5px; font-weight:700; color:#0F172A;">
        @if($total > 0)
            Showing {{ $first }} to {{ $last }} of {{ $total }} {{ $label }}
        @else
            Showing 0 {{ $label }}
        @endif
    </div>

    @if($isPaginator && $total > 0)
        @php
            $onFirst = $paginator->onFirstPage();
            $hasMore = $paginator->hasMorePages();
            $btnBase = 'min-width:34px; height:34px; padding:0 10px; border-radius:9px; font-size:13.5px; font-weight:700; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; transition:all 0.14s ease;';
            $btnNormal = $btnBase . ' border:1.5px solid #BDD7F5; background:#FFFFFF; color:#0B2863; box-shadow:0 2px 6px rgba(15, 55, 115, 0.12);';
            $btnActive = $btnBase . ' border:1.5px solid #0052B4; background:linear-gradient(180deg, #1E88E5 0%, #0066CC 100%); color:#FFFFFF; box-shadow:0 3px 8px rgba(0, 102, 204, 0.34);';
            $btnDisabled = $btnBase . ' border:1.5px solid #DCE7F5; background:#F8FAFC; color:#94A3B8; box-shadow:0 1px 3px rgba(15, 23, 42, 0.04); pointer-events:none; cursor:default;';
        @endphp
        <div style="display:inline-flex; align-items:center; gap:6px; flex-wrap:wrap;">
            <a href="{{ $onFirst ? '#' : $paginator->url(1) }}" style="{{ $onFirst ? $btnDisabled : $btnNormal }}" aria-label="First page" title="First">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17-5-5 5-5"/><path d="m18 17-5-5 5-5"/></svg>
            </a>
            <a href="{{ $paginator->previousPageUrl() ?: '#' }}" style="{{ $onFirst ? $btnDisabled : $btnNormal }}" aria-label="Previous page" title="Previous">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            @for($p = $startPg; $p <= $endPg; $p++)
                <a href="{{ $paginator->url($p) }}" style="{{ $p === $cur ? $btnActive : $btnNormal }}">{{ $p }}</a>
            @endfor
            <a href="{{ $paginator->nextPageUrl() ?: '#' }}" style="{{ !$hasMore ? $btnDisabled : $btnNormal }}" aria-label="Next page" title="Next">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </a>
            <a href="{{ !$hasMore ? '#' : $paginator->url($lastPg) }}" style="{{ !$hasMore ? $btnDisabled : $btnNormal }}" aria-label="Last page" title="Last">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 17 5-5-5-5"/><path d="m13 17 5-5-5-5"/></svg>
            </a>
        </div>
    @endif
</div>
