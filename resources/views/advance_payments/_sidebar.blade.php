@php
    $routeName = (string) (request()->route()?->getName() ?? '');
    $isDashboard = $routeName === 'advance-payments.dashboard';
    $isRegister = str_starts_with($routeName, 'advance-payments.register')
        || str_starts_with($routeName, 'advance-payments.transactions')
        || str_starts_with($routeName, 'advance-payments.bulk-import');
    $isLedger = str_starts_with($routeName, 'advance-payments.ledger');
    $isReceive = str_starts_with($routeName, 'advance-payments.receive-payment');
    $isHistory = str_starts_with($routeName, 'advance-payments.history');
@endphp

<aside class="adv-sidebar no-print" id="advTopTabBar" aria-label="Advance Payment Navigation">
    <span class="adv-tab-slider" id="advTabSlider" aria-hidden="true"></span>

    <a href="{{ route('advance-payments.dashboard') }}" data-tone="slider-blue" class="adv-side-pill tone-blue {{ $isDashboard ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-house"></i></span>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('advance-payments.register') }}" data-tone="slider-cyan" class="adv-side-pill tone-cyan {{ $isRegister ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-coins"></i></span>
        <span>Advance Register</span>
    </a>

    <a href="{{ route('advance-payments.ledger') }}" data-tone="slider-indigo" class="adv-side-pill tone-indigo {{ $isLedger ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-book-open"></i></span>
        <span>Ledger</span>
    </a>

    <a href="{{ route('advance-payments.receive-payment') }}" data-tone="slider-green" class="adv-side-pill tone-green {{ $isReceive ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-hand-holding-dollar"></i></span>
        <span>Receive Payment</span>
    </a>

    <a href="{{ route('advance-payments.history') }}" data-tone="slider-red" class="adv-side-pill tone-red {{ $isHistory ? 'is-active' : '' }}">
        <span class="adv-side-pill-ico"><i class="fa-solid fa-clock-rotate-left"></i></span>
        <span>Transaction History</span>
    </a>
</aside>

<script>
    (function () {
        const bar = document.getElementById('advTabBar') || document.getElementById('advTopTabBar');
        const slider = document.getElementById('advTabSlider');
        if (!bar || !slider) return;

        const TONES = ['slider-blue', 'slider-cyan', 'slider-indigo', 'slider-green', 'slider-red'];
        const STORAGE_KEY = 'erpAdvTabPrevRect';

        function applySlider(pill, animate) {
            if (!pill) return;
            const tone = pill.getAttribute('data-tone') || 'slider-blue';
            TONES.forEach(t => slider.classList.remove(t));
            slider.classList.add(tone);
            if (!animate) {
                slider.style.transition = 'none';
            } else {
                slider.style.transition = '';
            }
            slider.style.width = pill.offsetWidth + 'px';
            slider.style.transform = `translate3d(${pill.offsetLeft}px, 0, 0)`;
            slider.style.opacity = '1';
        }

        function initSlider() {
            const activePill = bar.querySelector('.adv-side-pill.is-active');
            if (!activePill) return;
            bar.classList.add('has-slider');

            let prev = null;
            try {
                const raw = sessionStorage.getItem(STORAGE_KEY);
                if (raw) {
                    prev = JSON.parse(raw);
                    sessionStorage.removeItem(STORAGE_KEY);
                }
            } catch (e) {}

            if (prev && typeof prev.left === 'number' && typeof prev.width === 'number') {
                slider.style.transition = 'none';
                TONES.forEach(t => slider.classList.remove(t));
                slider.classList.add(prev.tone || 'slider-blue');
                slider.style.width = prev.width + 'px';
                slider.style.transform = `translate3d(${prev.left}px, 0, 0)`;
                slider.style.opacity = '1';
                void slider.offsetWidth;
                requestAnimationFrame(() => applySlider(activePill, true));
            } else {
                applySlider(activePill, false);
                requestAnimationFrame(() => { slider.style.transition = ''; });
            }
        }

        bar.querySelectorAll('.adv-side-pill').forEach(pill => {
            pill.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                const href = this.getAttribute('href');
                const curActive = bar.querySelector('.adv-side-pill.is-active');
                if (!href || this === curActive) return;

                e.preventDefault();
                if (curActive) {
                    try {
                        sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                            left: curActive.offsetLeft,
                            width: curActive.offsetWidth,
                            tone: curActive.getAttribute('data-tone') || 'slider-blue',
                        }));
                    } catch (err) {}
                    curActive.classList.remove('is-active');
                }
                this.classList.add('is-active');
                applySlider(this, true);
                setTimeout(() => { window.location.href = href; }, 165);
            });
        });

        window.addEventListener('resize', () => {
            const activePill = bar.querySelector('.adv-side-pill.is-active');
            if (activePill) applySlider(activePill, false);
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSlider);
        } else {
            initSlider();
        }
    })();
</script>
