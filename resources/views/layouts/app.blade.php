<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ProWave ERP') }} - Departmental Tender & Financial Management</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#e6e0d4]">
        <div class="min-h-screen flex flex-col bg-[#e6e0d4] w-full">
            <!-- Professional Navigation Header -->
            @include('layouts.navigation')

            <!-- Page Heading (if set) -->
            @isset($header)
                <header class="bg-[#fcfaf7] border-b border-[#e5ded4] shadow-xs">
                    <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-10 py-5">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1 w-full">
                {{ $slot }}
            </main>
        </div>

        <!-- Global Unified Confirm Delete Modal (Exact Reference Design) -->
        <div id="globalConfirmDeleteBackdrop"
             style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(15, 23, 42, 0.56); backdrop-filter:blur(2px); align-items:center; justify-content:center; padding:16px;"
             role="dialog" aria-modal="true" aria-labelledby="globalConfirmDeleteTitle">
            <div style="width:100%; max-width:340px; background:linear-gradient(180deg, #FF3B30 0%, #D90416 62%, #B8000F 100%); border-radius:18px; padding:0 2px 2px; overflow:hidden; box-shadow:0 22px 46px rgba(15, 23, 42, 0.36), inset 0 1px 0 rgba(255,255,255,0.45); font-family:'Inter', system-ui, -apple-system, sans-serif;">
                <div style="padding:11px 15px 10px; display:flex; align-items:center; justify-content:space-between; color:#FFFFFF;">
                    <div style="display:flex; align-items:center; gap:9px;">
                        <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V4.8c0-.44.36-.8.8-.8h4.4c.44 0 .8.36.8.8V7m1.5 0v12.2c0 .99-.81 1.8-1.8 1.8H8.3c-.99 0-1.8-.81-1.8-1.8V7m3.3 4v6.5m2.2-6.5v6.5m2.2-6.5v6.5"/>
                        </svg>
                        <span id="globalConfirmDeleteTitle" style="font-size:16.5px; font-weight:700; letter-spacing:-0.01em;">Confirm Delete</span>
                    </div>
                    <button type="button" id="globalConfirmDeleteClose" aria-label="Close"
                            style="background:transparent; border:none; color:#FFFFFF; font-size:21px; line-height:1; cursor:pointer; padding:2px 5px; border-radius:6px; font-weight:600; opacity:0.95;">&times;</button>
                </div>

                <div style="background:#FFFFFF; border-radius:15px; padding:20px 22px 18px; text-align:center;">
                    <div style="width:58px; height:58px; border-radius:50%; background:linear-gradient(180deg, #FF5A65 0%, #EE2430 100%); color:#FFFFFF; display:inline-flex; align-items:center; justify-content:center; margin-bottom:14px; box-shadow:0 6px 14px rgba(238, 36, 48, 0.30);">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V4.8c0-.44.36-.8.8-.8h4.4c.44 0 .8.36.8.8V7m1.5 0v12.2c0 .99-.81 1.8-1.8 1.8H8.3c-.99 0-1.8-.81-1.8-1.8V7m3.3 4v6.5m2.2-6.5v6.5m2.2-6.5v6.5"/>
                        </svg>
                    </div>
                    <p id="globalConfirmDeleteMsg" style="margin:0 auto 18px; max-width:255px; font-size:14.5px; font-weight:700; color:#0F172A; line-height:1.4;">
                        Are you sure you want to delete this record?
                    </p>

                    <div style="display:flex; align-items:center; justify-content:center; gap:12px;">
                        <button type="button" id="globalConfirmDeleteCancel"
                                style="min-width:122px; height:39px; padding:0 18px; border-radius:10px; border:1.5px solid #93B4E8; background:linear-gradient(180deg, #FFFFFF 0%, #EAF2FF 100%); color:#0B2863; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 2px 5px rgba(15, 23, 42, 0.12);">
                            Cancel
                        </button>
                        <button type="button" id="globalConfirmDeleteOk"
                                style="min-width:122px; height:39px; padding:0 18px; border-radius:10px; border:1.5px solid #B90C16; background:linear-gradient(180deg, #FF4444 0%, #D40E1A 100%); color:#FFFFFF; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 4px 10px rgba(212, 14, 26, 0.35);">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const backdrop = document.getElementById('globalConfirmDeleteBackdrop');
                const msgEl = document.getElementById('globalConfirmDeleteMsg');
                const okBtn = document.getElementById('globalConfirmDeleteOk');
                const cancelBtn = document.getElementById('globalConfirmDeleteCancel');
                const closeBtn = document.getElementById('globalConfirmDeleteClose');
                let pendingCallback = null;

                function closeModal() {
                    if (backdrop) backdrop.style.display = 'none';
                    pendingCallback = null;
                }

                window.openConfirmDeleteModal = function (message, onConfirm) {
                    pendingCallback = typeof onConfirm === 'function' ? onConfirm : null;
                    if (msgEl) {
                        msgEl.textContent = (message && String(message).trim()) || 'Are you sure you want to delete this record?';
                    }
                    if (backdrop) {
                        backdrop.style.display = 'flex';
                    }
                };

                window.closeConfirmDeleteModal = closeModal;

                if (okBtn) {
                    okBtn.addEventListener('click', function () {
                        const cb = pendingCallback;
                        closeModal();
                        if (cb) cb();
                    });
                }
                if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
                if (closeBtn) closeBtn.addEventListener('click', closeModal);
                if (backdrop) {
                    backdrop.addEventListener('click', function (e) {
                        if (e.target === backdrop) closeModal();
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && backdrop && backdrop.style.display === 'flex') {
                        closeModal();
                    }
                });

                function upgradeDeleteConfirmForms() {
                    document.querySelectorAll('form[onsubmit]').forEach(function (form) {
                        if (form.dataset.confirmDeleteBound === '1') return;
                        const attr = form.getAttribute('onsubmit') || '';
                        const match = attr.match(/return\s+confirm\(\s*(['"`])([\s\S]*?)\1\s*\)\s*;?/i);
                        if (!match) return;
                        const rawMsg = match[2] || '';
                        const hasDeleteMethod = !!form.querySelector('input[name="_method"][value="DELETE"], input[name="_method"][value="delete"]');
                        const isDeleteConfirm = hasDeleteMethod || /delete|remove|clear|revoke|permanent/i.test(rawMsg + ' ' + (form.action || ''));
                        if (!isDeleteConfirm) return;

                        form.dataset.confirmDeleteBound = '1';
                        form.dataset.confirmDeleteMsg = 'Are you sure you want to delete this record?';
                        form.removeAttribute('onsubmit');
                        form.addEventListener('submit', function (e) {
                            if (form.dataset.confirmedDelete === '1') {
                                form.dataset.confirmedDelete = '';
                                return;
                            }
                            e.preventDefault();
                            window.openConfirmDeleteModal(form.dataset.confirmDeleteMsg, function () {
                                form.dataset.confirmedDelete = '1';
                                form.submit();
                            });
                        });
                    });

                    document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
                        if (form.dataset.confirmDeleteBound === '1') return;
                        form.dataset.confirmDeleteBound = '1';
                        form.addEventListener('submit', function (e) {
                            if (form.dataset.confirmedDelete === '1') {
                                form.dataset.confirmedDelete = '';
                                return;
                            }
                            e.preventDefault();
                            window.openConfirmDeleteModal(form.getAttribute('data-confirm-delete'), function () {
                                form.dataset.confirmedDelete = '1';
                                form.submit();
                            });
                        });
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', upgradeDeleteConfirmForms);
                } else {
                    upgradeDeleteConfirmForms();
                }
            })();
        </script>
    </body>
</html>