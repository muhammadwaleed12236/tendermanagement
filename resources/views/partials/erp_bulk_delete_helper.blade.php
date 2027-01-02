<style id="erp-shared-bulk-delete-styles">
    .erp-bulk-chk {
        -webkit-appearance: none;
        appearance: none;
        width: 17px;
        height: 17px;
        border-radius: 5px;
        border: 1.75px solid #93B8E8;
        background-color: #FFFFFF;
        cursor: pointer;
        display: inline-block;
        vertical-align: middle;
        transition: all 0.14s ease;
        margin: 0;
        flex-shrink: 0;
    }
    .erp-bulk-chk:hover {
        border-color: #0866D9;
        box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.12);
    }
    .erp-bulk-chk:checked {
        background-color: #0866D9;
        border-color: #0866D9;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M3.4 8.2L6.6 11.4L12.6 4.7' stroke='%23FFFFFF' stroke-width='2.3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-position: center;
        background-repeat: no-repeat;
        background-size: 12px 12px;
    }
    .erp-bulk-del-btn {
        height: 36px;
        padding: 0 15px;
        border-radius: 9px;
        background: linear-gradient(180deg, #EF4444 0%, #DC2626 100%) !important;
        border: 1px solid #B91C1C !important;
        color: #FFFFFF !important;
        font-size: 12.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.24);
        transition: transform 0.12s ease, filter 0.12s ease;
        white-space: nowrap;
        flex-shrink: 0;
        line-height: 1;
    }
    .erp-bulk-del-btn:hover {
        filter: brightness(0.95);
        transform: translateY(-1px);
    }
</style>

<script id="erp-shared-bulk-delete-script">
    (function () {
        if (window.__erpBulkDeleteInitialized) return;
        window.__erpBulkDeleteInitialized = true;

        function bindBulkButton(btn) {
            if (!btn || btn.dataset.erpBulkBound === '1') return;
            const tableSel = btn.getAttribute('data-target');
            const actionUrl = btn.getAttribute('data-action');
            const label = btn.getAttribute('data-label') || 'record(s)';
            const paramName = btn.getAttribute('data-param') || 'ids[]';
            const httpMethod = (btn.getAttribute('data-method') || 'POST').toUpperCase();
            const redirectTo = btn.getAttribute('data-redirect') || window.location.href;
            const table = tableSel ? document.querySelector(tableSel) : null;
            if (!table || !actionUrl) return;

            btn.dataset.erpBulkBound = '1';
            let selectionMode = false;

            const labelEl = btn.querySelector('.erp-bulk-btn-label') || btn;
            const getCells = () => Array.from(table.querySelectorAll('.erp-bulk-cell'));
            const getMaster = () => table.querySelector('thead input.erp-bulk-master');
            const getRows = () => Array.from(table.querySelectorAll('tbody input.erp-bulk-row'));
            const getColspanCells = () => Array.from(table.querySelectorAll('[data-base-colspan]'));

            function setButtonText(txt) {
                if (labelEl === btn) btn.textContent = txt;
                else labelEl.textContent = txt;
            }

            function syncState() {
                const rows = getRows();
                const checked = rows.filter(cb => cb.checked);
                const master = getMaster();
                if (master) {
                    master.checked = rows.length > 0 && checked.length === rows.length;
                    master.indeterminate = checked.length > 0 && checked.length < rows.length;
                }
                if (selectionMode && checked.length > 0) {
                    setButtonText('Delete (' + checked.length + ')');
                } else {
                    setButtonText('Bulk Delete');
                }
            }

            function setSelectionMode(open) {
                selectionMode = Boolean(open);
                getCells().forEach(el => {
                    el.style.display = selectionMode ? 'table-cell' : 'none';
                });
                getColspanCells().forEach(td => {
                    const base = parseInt(td.getAttribute('data-base-colspan') || '1', 10);
                    td.setAttribute('colspan', String(selectionMode ? (base + 1) : base));
                });
                if (!selectionMode) {
                    const master = getMaster();
                    if (master) {
                        master.checked = false;
                        master.indeterminate = false;
                    }
                    getRows().forEach(cb => { cb.checked = false; });
                }
                syncState();
            }

            function submitSelected(ids) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = actionUrl;
                form.style.display = 'none';

                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfVal = (csrfMeta && csrfMeta.getAttribute('content')) || @json(csrf_token());
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfVal;
                form.appendChild(csrfInput);

                if (httpMethod && httpMethod !== 'POST') {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = httpMethod;
                    form.appendChild(methodInput);
                }

                if (redirectTo) {
                    const redInput = document.createElement('input');
                    redInput.type = 'hidden';
                    redInput.name = 'redirect_to';
                    redInput.value = redirectTo;
                    form.appendChild(redInput);
                }

                ids.forEach(val => {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = paramName;
                    inp.value = val;
                    form.appendChild(inp);
                });

                document.body.appendChild(form);
                form.submit();
            }

            const masterCb = getMaster();
            if (masterCb) {
                masterCb.addEventListener('change', function () {
                    const checkAll = Boolean(masterCb.checked);
                    getRows().forEach(cb => { cb.checked = checkAll; });
                    syncState();
                });
            }

            table.addEventListener('change', function (e) {
                if (e.target && e.target.classList.contains('erp-bulk-row')) {
                    syncState();
                }
            });

            btn.addEventListener('click', function () {
                const checkedIds = getRows().filter(cb => cb.checked).map(cb => cb.value);
                if (!selectionMode) {
                    setSelectionMode(true);
                    return;
                }
                if (checkedIds.length === 0) {
                    setSelectionMode(false);
                    return;
                }
                const promptMsg = 'Are you sure you want to delete ' + checkedIds.length + ' selected ' + label + '?';
                if (window.openConfirmDeleteModal) {
                    window.openConfirmDeleteModal(promptMsg, () => submitSelected(checkedIds));
                }
            });

            setSelectionMode(false);
        }

        function initAllBulkTables() {
            document.querySelectorAll('[data-erp-bulk-btn]').forEach(bindBulkButton);
        }

        window.erpInitBulkTables = initAllBulkTables;

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAllBulkTables);
        } else {
            initAllBulkTables();
        }
    })();
</script>
