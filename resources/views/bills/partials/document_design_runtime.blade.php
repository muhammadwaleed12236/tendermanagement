@once
<style id="erp-doc-design-editor-styles">
    .erp-doc-interactive [data-doc-block] {
        position: relative;
        transition: outline-color 0.12s ease, box-shadow 0.12s ease;
    }
    .erp-doc-interactive [data-doc-block]:hover {
        outline: 1.5px dashed rgba(37, 99, 235, 0.72) !important;
        outline-offset: 2px;
        cursor: pointer;
    }
    .erp-doc-interactive [data-doc-block].erp-block-selected {
        outline: 2px solid #2563EB !important;
        outline-offset: 2px;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }
    .erp-doc-interactive .erp-block-badge {
        display: none;
        position: absolute;
        top: -18px;
        left: 0;
        z-index: 40;
        background: #2563EB;
        color: #FFFFFF;
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 9.5px;
        font-weight: 800;
        line-height: 1;
        padding: 3px 7px;
        border-radius: 4px 4px 0 0;
        letter-spacing: 0.03em;
        white-space: nowrap;
        pointer-events: none;
        text-transform: uppercase;
    }
    .erp-doc-interactive [data-doc-block]:hover > .erp-block-badge,
    .erp-doc-interactive [data-doc-block].erp-block-selected > .erp-block-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .erp-doc-interactive table.orig-items-table,
    .erp-doc-interactive table.cs-table {
        position: relative;
    }
    .erp-col-resizer {
        position: absolute;
        top: 0;
        right: -4px;
        width: 9px;
        height: 100%;
        cursor: col-resize;
        z-index: 45;
        user-select: none;
    }
    .erp-col-resizer::after {
        content: '';
        position: absolute;
        top: 10%;
        bottom: 10%;
        left: 4px;
        width: 2px;
        background: transparent;
        transition: background-color 0.12s ease;
    }
    .erp-col-resizer:hover::after,
    .erp-col-resizer.is-dragging::after {
        background: #2563EB;
        box-shadow: 0 0 6px rgba(37, 99, 235, 0.6);
    }
    .erp-row-resizer {
        position: absolute;
        left: 0;
        bottom: -4px;
        width: 100%;
        height: 8px;
        cursor: row-resize;
        z-index: 44;
        user-select: none;
    }
    .erp-row-resizer:hover::after,
    .erp-row-resizer.is-dragging::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 3px;
        height: 2px;
        background: #0EA5E9;
    }
    .erp-meta-resizer {
        position: absolute;
        left: 10%;
        right: 10%;
        bottom: -5px;
        height: 9px;
        cursor: ns-resize;
        z-index: 46;
        border-radius: 4px;
    }
    .erp-meta-resizer:hover::after,
    .erp-meta-resizer.is-dragging::after {
        content: '↕ Drag Height';
        position: absolute;
        left: 50%;
        top: 0;
        transform: translateX(-50%);
        background: #0284C7;
        color: #FFFFFF;
        font-family: 'Inter', sans-serif;
        font-size: 9px;
        font-weight: 800;
        padding: 1px 6px;
        border-radius: 4px;
        white-space: nowrap;
    }
    .erp-stamp-drag-handle {
        display: none;
        position: absolute;
        top: -20px;
        right: 0;
        z-index: 48;
        background: #0F172A;
        color: #FFFFFF;
        font-family: 'Inter', sans-serif;
        font-size: 9px;
        font-weight: 800;
        padding: 3px 7px;
        border-radius: 4px;
        cursor: move;
        user-select: none;
        white-space: nowrap;
    }
    .erp-doc-interactive [data-doc-block="stamp"]:hover .erp-stamp-drag-handle,
    .erp-doc-interactive [data-doc-block="stamp"].erp-block-selected .erp-stamp-drag-handle,
    .erp-doc-interactive [data-doc-block="summary"]:hover .erp-stamp-drag-handle,
    .erp-doc-interactive [data-doc-block="summary"].erp-block-selected .erp-stamp-drag-handle {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
</style>

<script id="erp-doc-design-runtime-script">
(function () {
    if (window.__erpDocRuntimeLoaded) return;
    window.__erpDocRuntimeLoaded = true;

    function isDarkHex(hex) {
        if (!hex || typeof hex !== 'string') return false;
        let h = hex.replace('#', '').trim();
        if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
        if (h.length < 6) return false;
        const r = parseInt(h.slice(0, 2), 16);
        const g = parseInt(h.slice(2, 4), 16);
        const b = parseInt(h.slice(4, 6), 16);
        return (0.299 * r + 0.587 * g + 0.114 * b) / 255 < 0.52;
    }

    function getLeafHeaders(table) {
        const thead = table.querySelector('thead');
        if (!thead) return [];
        const allTh = Array.from(thead.querySelectorAll('th'));
        const leaves = allTh.filter((th) => {
            const cs = parseInt(th.getAttribute('colspan') || '1', 10);
            return cs <= 1;
        });
        return leaves
            .map((th) => ({ th, left: th.getBoundingClientRect().left }))
            .sort((a, b) => a.left - b.left)
            .map((x) => x.th);
    }

    function captureOrigTableCols(table, leafHeaders) {
        if (!table) return;
        if (table.dataset.erpOrigTblSaved !== '1') {
            table.dataset.erpOrigTblSaved = '1';
            table.dataset.erpOrigTblLayout = table.style.getPropertyValue('table-layout') || '';
            table.dataset.erpOrigTblLayoutPri = table.style.getPropertyPriority('table-layout') || '';
            table.dataset.erpOrigTblWidth = table.style.getPropertyValue('width') || '';
            table.dataset.erpOrigTblWidthPri = table.style.getPropertyPriority('width') || '';
            const directColgroups = Array.from(table.children).filter((el) => el.tagName === 'COLGROUP');
            const nativeCg = directColgroups.find((c) => c.getAttribute('data-erp-colgroup') !== '1');
            if (nativeCg) {
                const origStyles = Array.from(nativeCg.querySelectorAll('col')).map((c) => c.getAttribute('style') || '');
                table.dataset.erpOrigColStyles = JSON.stringify(origStyles);
            }
        }
        (leafHeaders || []).forEach((th) => {
            if (th.dataset.erpOrigStyleSaved === '1') return;
            th.dataset.erpOrigStyleSaved = '1';
            th.dataset.erpOrigWidth = th.style.getPropertyValue('width') || '';
            th.dataset.erpOrigWidthPri = th.style.getPropertyPriority('width') || '';
            th.dataset.erpOrigMinWidth = th.style.getPropertyValue('min-width') || '';
            th.dataset.erpOrigMinWidthPri = th.style.getPropertyPriority('min-width') || '';
        });
    }

    function applyColWidthsToTable(table, widths) {
        if (!table || !Array.isArray(widths) || widths.length === 0) return;
        const leafHeaders = getLeafHeaders(table);
        const colCount = leafHeaders.length || widths.length;
        if (colCount <= 0) return;

        captureOrigTableCols(table, leafHeaders);
        table.dataset.erpColsModified = '1';

        table.style.setProperty('table-layout', 'fixed', 'important');
        table.style.setProperty('width', '100%', 'important');

        // Keep strictly one <colgroup> so templates with an existing native <colgroup>
        // (such as Rizwan Autoes) never accumulate duplicate colgroups and halve column widths.
        const directColgroups = Array.from(table.children).filter((el) => el.tagName === 'COLGROUP');
        let cg = directColgroups[0] || null;
        if (cg) {
            cg.setAttribute('data-erp-colgroup', '1');
            directColgroups.slice(1).forEach((extra) => extra.remove());
        } else {
            cg = document.createElement('colgroup');
            cg.setAttribute('data-erp-colgroup', '1');
            table.insertBefore(cg, table.firstChild);
        }
        cg.innerHTML = '';

        for (let i = 0; i < colCount; i++) {
            const w = parseFloat(widths[i] ?? 0);
            const col = document.createElement('col');
            if (w > 0) {
                col.style.width = w + '%';
            }
            cg.appendChild(col);
            if (leafHeaders[i] && w > 0) {
                leafHeaders[i].style.setProperty('width', w + '%', 'important');
                leafHeaders[i].style.setProperty('min-width', w + '%', 'important');
            }
        }
    }

    function resetTableColWidths(table) {
        if (!table) return;
        delete table.dataset.erpColsModified;

        if (table.dataset.erpOrigTblSaved === '1') {
            if (table.dataset.erpOrigTblLayout) {
                table.style.setProperty('table-layout', table.dataset.erpOrigTblLayout, table.dataset.erpOrigTblLayoutPri || '');
            } else {
                table.style.removeProperty('table-layout');
            }
            if (table.dataset.erpOrigTblWidth) {
                table.style.setProperty('width', table.dataset.erpOrigTblWidth, table.dataset.erpOrigTblWidthPri || '');
            } else {
                table.style.removeProperty('width');
            }
        } else {
            table.style.removeProperty('table-layout');
        }

        const directColgroups = Array.from(table.children).filter((el) => el.tagName === 'COLGROUP');
        if (table.dataset.erpOrigColStyles) {
            let origStyles = [];
            try {
                origStyles = JSON.parse(table.dataset.erpOrigColStyles) || [];
            } catch (e) {
                origStyles = [];
            }
            let cg = directColgroups[0] || document.createElement('colgroup');
            if (!cg.parentElement) {
                table.insertBefore(cg, table.firstChild);
            }
            directColgroups.slice(1).forEach((extra) => extra.remove());
            cg.removeAttribute('data-erp-colgroup');
            cg.innerHTML = '';
            origStyles.forEach((st) => {
                const col = document.createElement('col');
                if (st) col.setAttribute('style', st);
                cg.appendChild(col);
            });
        } else {
            table.querySelectorAll('colgroup[data-erp-colgroup="1"]').forEach((c) => c.remove());
        }

        getLeafHeaders(table).forEach((th) => {
            if (th.dataset.erpOrigStyleSaved === '1') {
                if (th.dataset.erpOrigWidth) {
                    th.style.setProperty('width', th.dataset.erpOrigWidth, th.dataset.erpOrigWidthPri || '');
                } else {
                    th.style.removeProperty('width');
                }
                if (th.dataset.erpOrigMinWidth) {
                    th.style.setProperty('min-width', th.dataset.erpOrigMinWidth, th.dataset.erpOrigMinWidthPri || '');
                } else {
                    th.style.removeProperty('min-width');
                }
            } else {
                th.style.removeProperty('min-width');
            }
        });
    }

    function findPrimaryTable(scope) {
        return scope.querySelector('table.orig-items-table, table.cs-table');
    }

    function tagSemanticBlocks(scope) {
        const blocks = {};

        // 1. Title / Main Heading Banner
        const titleSel = [
            '.am-pill-box', '.am-sti-pill-inner', '.ame-title-bill', '.ame-title-doc', '.ame-sti-heading',
            '.gs-heading', '.an-top-heading', '.as-heading', '.cz-badge', '.hy-main-title',
            '.nb-title-bold', '.nb-title-light', '.ra-sale-bar', '.cs-main-title'
        ].join(', ');
        let titleEl = scope.querySelector(titleSel);
        if (!titleEl) {
            // Structural fallback (Shaheen, Comzon headings)
            const candidates = Array.from(scope.querySelectorAll('.lh-print-body-cell div, .cs-white-header'));
            titleEl = candidates.find((el) => {
                if (el.children.length > 2) return false;
                const txt = (el.textContent || '').trim();
                const fs = parseFloat(window.getComputedStyle(el).fontSize || '0');
                return fs >= 17 && /(INVOICE|QUOTATION|BILL|CASH MEMO|DELIVERY CHALLAN|WORK COMPLETION|COMPARATIVE)/i.test(txt);
            });
        }
        if (titleEl) {
            titleEl.setAttribute('data-doc-block', 'title');
            titleEl.setAttribute('data-block-label', 'Title / Heading');
            blocks.title = titleEl;
        }

        // 6. Terms & Conditions Block (tag before party so shared card classes don't collide)
        let termsEl = scope.querySelector('.erp-terms-block, [data-doc-block="terms"]');
        if (!termsEl) {
            const termHead = Array.from(scope.querySelectorAll('div, td, th')).find((el) => {
                if (el.children.length > 2) return false;
                return /^\s*Terms\s*(&|and)\s*Conditions\s*:?\s*$/i.test((el.textContent || '').trim());
            });
            if (termHead && termHead.parentElement && scope.contains(termHead.parentElement)) {
                termsEl = termHead.parentElement;
                termsEl.classList.add('erp-terms-block');
            }
        }
        if (termsEl) {
            termsEl.setAttribute('data-doc-block', 'terms');
            termsEl.setAttribute('data-block-label', 'Terms & Conditions');
            blocks.terms = termsEl;
        }

        // 2. Party / Recipient / Vendor Box
        const partySel = [
            '.am-top-left', '.am-sti-cards', '.ame-sti-parties-grid', '.an-meta-left', '.an-sti-party-grid',
            '.as-card', '.cz-desc-box', '.cz-sti-party', '.hy-sti-party-box', '.sh-party-band',
            '.nb-top-left', '.nb-sti-party:not(.erp-terms-block)', '.ra-party-grid', '.cs-dept'
        ].join(', ');
        let partyEl = scope.querySelector(partySel);
        if (!partyEl) {
            const nbPill = scope.querySelector('.nb-pill');
            if (nbPill) {
                const candidate = nbPill.closest('.nb-top-left') || nbPill.parentElement;
                if (candidate && scope.contains(candidate) && candidate !== scope) partyEl = candidate;
            }
        }
        if (!partyEl) {
            const toDiv = Array.from(scope.querySelectorAll('div')).find((d) => /^(QUOTATION TO|INVOICE TO|BILLED TO|ISSUED TO|To,)$/i.test((d.textContent || '').trim()));
            if (toDiv && toDiv.parentElement && scope.contains(toDiv.parentElement) && toDiv.parentElement !== scope) partyEl = toDiv.parentElement;
        }
        if (partyEl) {
            partyEl.setAttribute('data-doc-block', 'party');
            partyEl.setAttribute('data-block-label', 'Party / Recipient');
            blocks.party = partyEl;
        }

        // 3. Date / Meta Box
        const metaSel = [
            '.am-top-right', '.am-dated-line', '.ame-meta-box', '.ame-sti-meta-bar', '.gs-meta-bar', '.gs-period-pill',
            '.an-meta-right', '.an-sti-meta-tbl', '.as-date-pill', 'table.cz-kv-clean', '.hy-dbl-outer',
            '.nb-meta-card', '.ra-float-card', '.cs-meta-grid'
        ].join(', ');
        let metaEl = scope.querySelector(metaSel);
        if (!metaEl) {
            const dateDiv = Array.from(scope.querySelectorAll('div, span, td')).find((el) => el.children.length <= 3 && /\bDate(?:d)?[:.\-]/i.test(el.textContent || ''));
            if (dateDiv) metaEl = dateDiv;
        }
        if (metaEl) {
            metaEl.setAttribute('data-doc-block', 'meta_date');
            metaEl.setAttribute('data-block-label', 'Date / Meta Box');
            blocks.meta_date = metaEl;
        }

        // 4. Primary Items Table
        const tbl = findPrimaryTable(scope);
        if (tbl) {
            tbl.setAttribute('data-doc-block', 'table');
            tbl.setAttribute('data-block-label', 'Items Table');
            blocks.table = tbl;
        }

        // 5. Totals / Summary Box
        const sumSel = [
            '.am-summary-bar', '.ame-totals-right', '.an-totals-wrap', '.cz-sum-box', '.hy-sum-right',
            '.nb-sum-wrap', '.sh-sum-right', '.recommendation-box'
        ].join(', ');
        let sumEl = scope.querySelector(sumSel);
        if (!sumEl) {
            const asSumRow = scope.querySelector('.as-sum-row.is-total') || scope.querySelector('.as-sum-row');
            if (asSumRow) sumEl = asSumRow;
        }
        if (sumEl) {
            sumEl.setAttribute('data-doc-block', 'summary');
            sumEl.setAttribute('data-block-label', 'Totals / Summary');
            blocks.summary = sumEl;
        }

        // 7. Stamp / Authorized Signature Block
        const sigSel = [
            '.orig-sig-block', '.lh-sig-spaced', '.lh-sig-spaced-tall', '.sh-sign-right-wrap',
            '.ra-sign-right', '.as-auth-sign', '.cz-left-sign', '.signatures'
        ].join(', ');
        const sigEls = Array.from(scope.querySelectorAll(sigSel));
        if (sigEls.length > 0) {
            sigEls.forEach((el) => {
                el.setAttribute('data-doc-block', 'stamp');
                el.setAttribute('data-block-label', 'Stamp & Signature');
            });
            blocks.stamp = sigEls[0];
        }

        return blocks;
    }

    function applyTermsOverride(scope, termsCfg) {
        const termsEl = scope.querySelector('[data-doc-block="terms"]');
        if (!termsEl) return;

        let bodyBox = termsEl.querySelector(':scope > div:last-child');
        if (!bodyBox || bodyBox.textContent.trim().toLowerCase().startsWith('terms')) {
            // Try matching direct container div holding lines
            const children = Array.from(termsEl.children);
            bodyBox = children.find((c) => c.querySelectorAll('div').length >= 1) || children[children.length - 1];
        }
        if (!bodyBox) return;

        if (bodyBox.dataset.origTermsHtml === undefined) {
            bodyBox.dataset.origTermsHtml = bodyBox.innerHTML;
        }

        const customText = (termsCfg && typeof termsCfg.custom_text === 'string') ? termsCfg.custom_text.trim() : '';
        if (customText === '') {
            if (bodyBox.innerHTML !== bodyBox.dataset.origTermsHtml) {
                bodyBox.innerHTML = bodyBox.dataset.origTermsHtml;
            }
            return;
        }

        const lines = customText.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
        bodyBox.innerHTML = '';
        lines.forEach((line) => {
            const row = document.createElement('div');
            row.textContent = line;
            bodyBox.appendChild(row);
        });
    }

    function buildJsCss(scopeId, settings) {
        if (!settings || typeof settings !== 'object') return '';
        const sc = '[data-design-scope="' + scopeId + '"]';
        const css = [];

        if (settings.font_family) {
            const ff = settings.font_family;
            css.push(`${sc}, ${sc} [class*="tpl-"], ${sc} .cs-paper, ${sc} table, ${sc} td, ${sc} th, ${sc} div, ${sc} span { font-family: ${ff} !important; }`);
        }
        if (settings.base_font_size) {
            css.push(`${sc} [class*="tpl-"], ${sc} .cs-paper { font-size: ${settings.base_font_size}px !important; }`);
        }
        if (settings.line_height) {
            css.push(`${sc} [class*="tpl-"], ${sc} .cs-paper, ${sc} .orig-items-table td { line-height: ${settings.line_height} !important; }`);
        }

        const m = settings.margins || {};
        const mr = [];
        if (m.top !== null && m.top !== undefined && m.top !== '') mr.push(`padding-top: ${m.top}px !important;`);
        if (m.bottom !== null && m.bottom !== undefined && m.bottom !== '') mr.push(`padding-bottom: ${m.bottom}px !important;`);
        if (m.side !== null && m.side !== undefined && m.side !== '') mr.push(`padding-left: ${m.side}px !important; padding-right: ${m.side}px !important;`);
        if (mr.length) {
            css.push(`${sc} .lh-body-frame > tr > td > div:first-child, ${sc} .lh-print-body-cell > div:first-child, ${sc} > .cs-paper { ${mr.join(' ')} }`);
        }

        const t = settings.table || {};
        const tblBases = [`${sc} table.orig-items-table`, `${sc} table.cs-table`];
        const tblMap = (suffix = '') => tblBases.map((b) => b + suffix).join(', ');
        if (t.th_bg) {
            const tc = isDarkHex(t.th_bg) ? '#FFFFFF' : '#111827';
            css.push(`${tblMap(' thead th')}, ${sc} table.orig-items-table tr[class*="-h1"] th, ${sc} table.orig-items-table tr[class*="-h2"] th { background: ${t.th_bg} !important; background-color: ${t.th_bg} !important; color: ${tc} !important; }`);
        }
        const br = [];
        if (t.border_color) br.push(`border-color: ${t.border_color} !important;`);
        if (t.border_width !== null && t.border_width !== undefined && t.border_width !== '') {
            br.push(`border-width: ${t.border_width}px !important;`);
            if (parseFloat(t.border_width) === 0) br.push('border-style: none !important;');
        }
        if (br.length) {
            css.push(`${tblMap('')}, ${tblMap(' th')}, ${tblMap(' td:not(.as-sum-spacer)')} { ${br.join(' ')} }`);
        }
        if (t.stripe_bg) {
            css.push(`${tblMap(' tbody tr:nth-child(even)')}, ${tblMap(' tbody tr:nth-child(even) td:not(.as-sum-spacer)')} { background-color: ${t.stripe_bg} !important; }`);
        }
        if (t.total_bg) {
            const ttc = isDarkHex(t.total_bg) ? '#FFFFFF' : '#111827';
            const totSel = `${sc} .am-summary-cell--grand, ${sc} .am-summary-cell--black, ${sc} .nb-total-bar, ${sc} .as-sum-row.is-total td:not(.as-sum-spacer), ${sc} .sh-due-bar, ${sc} tr.gs-total-row td, ${sc} tr.an-grand-row--shaded td, ${sc} tr.an-grand-row td, ${sc} tr.ra-total-row td, ${sc} tr.an-sti-total-row td:last-child, ${sc} table.hy-sum-box tr:last-child td`;
            css.push(`${totSel} { background: ${t.total_bg} !important; background-color: ${t.total_bg} !important; color: ${ttc} !important; }`);
        }
        const thr = [];
        if (t.header_font_size) thr.push(`font-size: ${t.header_font_size}px !important;`);
        if (t.header_bold) thr.push(`font-weight: ${t.header_bold} !important;`);
        if (t.header_align) thr.push(`text-align: ${t.header_align} !important;`);
        if (t.header_pad_y !== null && t.header_pad_y !== undefined && t.header_pad_y !== '') {
            thr.push(`padding-top: ${t.header_pad_y}px !important; padding-bottom: ${t.header_pad_y}px !important;`);
        }
        if (thr.length) css.push(`${tblMap(' thead th')} { ${thr.join(' ')} }`);

        const tdr = [];
        if (t.body_font_size) tdr.push(`font-size: ${t.body_font_size}px !important;`);
        if (t.body_align) tdr.push(`text-align: ${t.body_align} !important;`);
        if (t.row_pad_y !== null && t.row_pad_y !== undefined && t.row_pad_y !== '') {
            tdr.push(`padding-top: ${t.row_pad_y}px !important; padding-bottom: ${t.row_pad_y}px !important;`);
        }
        if (tdr.length) css.push(`${tblMap(' tbody tr.orig-item-row td')}, ${tblMap(' tbody tr:not(.as-sum-row) td')} { ${tdr.join(' ')} }`);

        const b = settings.blocks || {};
        ['title', 'party'].forEach((bk) => {
            const cfg = b[bk] || {};
            const r = [];
            if (cfg.font_size) r.push(`font-size: ${cfg.font_size}px !important;`);
            if (cfg.bold) r.push(`font-weight: ${cfg.bold} !important;`);
            if (cfg.align) r.push(`text-align: ${cfg.align} !important;`);
            if (cfg.bg) {
                const btc = isDarkHex(cfg.bg) ? '#FFFFFF' : '#111827';
                r.push(`background: ${cfg.bg} !important; background-color: ${cfg.bg} !important; color: ${btc} !important;`);
            }
            if (r.length) {
                css.push(`${sc} [data-doc-block="${bk}"], ${sc} [data-doc-block="${bk}"] * { ${r.join(' ')} }`);
            }
        });

        const meta = b.meta_date || {};
        const mr2 = [];
        if (meta.height) mr2.push(`min-height: ${meta.height}px !important;`);
        if (meta.pad_y !== null && meta.pad_y !== undefined && meta.pad_y !== '') {
            mr2.push(`padding-top: ${meta.pad_y}px !important; padding-bottom: ${meta.pad_y}px !important;`);
        }
        if (meta.font_size) mr2.push(`font-size: ${meta.font_size}px !important;`);
        if (meta.bold) mr2.push(`font-weight: ${meta.bold} !important;`);
        if (meta.align) mr2.push(`text-align: ${meta.align} !important;`);
        if (mr2.length) {
            css.push(`${sc} [data-doc-block="meta_date"], ${sc} .am-dated-line, ${sc} .as-date-blank { ${mr2.join(' ')} }`);
            if (meta.height) {
                css.push(`${sc} .am-dated-line, ${sc} .as-date-blank, ${sc} .ame-sti-blank-line { min-height: ${meta.height}px !important; height: ${meta.height}px !important; display: inline-flex !important; align-items: flex-end !important; }`);
                css.push(`${sc} .nb-meta-card td, ${sc} table.ra-meta-kv td, ${sc} table.an-meta-tbl td, ${sc} table.ame-meta-box td { height: ${meta.height}px !important; vertical-align: middle !important; }`);
            }
            if (meta.font_size) {
                css.push(`${sc} [data-doc-block="meta_date"] * { font-size: ${meta.font_size}px !important; }`);
            }
        }

        const sum = b.summary || {};
        if (sum.width) {
            css.push(`${sc} .ame-totals-right, ${sc} .an-totals-wrap, ${sc} .cz-sum-box, ${sc} .hy-sum-right, ${sc} .nb-sum-wrap, ${sc} .sh-sum-right, ${sc} .am-summary-bar { width: ${sum.width}% !important; max-width: 100% !important; margin-left: auto !important; }`);
            css.push(`${sc} table.ame-tot-tbl, ${sc} table.an-totals-table, ${sc} .cz-sum-inner, ${sc} table.hy-sum-box, ${sc} .nb-sum-box, ${sc} .sh-sum-box { width: 100% !important; }`);
        }
        const sumOffsetY = parseInt(sum.offset_y || 0, 10);
        if (sumOffsetY !== 0) {
            css.push(`${sc} .am-summary-bar, ${sc} .ame-totals-right, ${sc} .an-totals-wrap, ${sc} .cz-sum-box, ${sc} .hy-sum-right, ${sc} .nb-sum-wrap, ${sc} .sh-sum-right, ${sc} .as-sum-row, ${sc} [data-doc-block="summary"] { transform: translateY(${sumOffsetY}px) !important; }`);
        }
        const sr = [];
        if (sum.font_size) sr.push(`font-size: ${sum.font_size}px !important;`);
        if (sum.bold) sr.push(`font-weight: ${sum.bold} !important;`);
        if (sum.align) sr.push(`text-align: ${sum.align} !important;`);
        if (sr.length) css.push(`${sc} [data-doc-block="summary"], ${sc} [data-doc-block="summary"] *:not(.erp-block-badge):not(.erp-stamp-drag-handle) { ${sr.join(' ')} }`);

        const stp = b.stamp || {};
        const stpr = [];
        if (stp.visible === false) {
            stpr.push('display: none !important;');
        } else {
            if (parseInt(stp.offset_x || 0, 10) !== 0 || parseInt(stp.offset_y || 0, 10) !== 0) {
                stpr.push(`transform: translate(${parseInt(stp.offset_x || 0, 10)}px, ${parseInt(stp.offset_y || 0, 10)}px) !important;`);
            }
            if (stp.border_style === 'dashed') stpr.push('border: 1.5px dashed #111827 !important; border-radius: 6px !important; padding: 10px 14px !important;');
            else if (stp.border_style === 'solid') stpr.push('border: 1.5px solid #111827 !important; border-radius: 6px !important; padding: 10px 14px !important;');
            else if (stp.border_style === 'bold_solid') stpr.push('border: 2px solid #000000 !important; border-radius: 6px !important; padding: 10px 14px !important;');
            else if (stp.border_style === 'none') stpr.push('border: none !important;');
        }
        if (stpr.length) css.push(`${sc} [data-doc-block="stamp"] { ${stpr.join(' ')} }`);
        const stTxtR = [];
        if (stp.font_size) stTxtR.push(`font-size: ${stp.font_size}px !important;`);
        if (stp.bold) stTxtR.push(`font-weight: ${stp.bold} !important;`);
        if (stTxtR.length) css.push(`${sc} [data-doc-block="stamp"], ${sc} [data-doc-block="stamp"] *:not(.erp-block-badge):not(.erp-stamp-drag-handle) { ${stTxtR.join(' ')} }`);

        const terms = b.terms || {};
        const trr = [];
        if (terms.visible === false) trr.push('display: none !important;');
        if (terms.font_size) trr.push(`font-size: ${terms.font_size}px !important;`);
        if (terms.bold) trr.push(`font-weight: ${terms.bold} !important;`);
        if (terms.align) trr.push(`text-align: ${terms.align} !important;`);
        if (trr.length) css.push(`${sc} [data-doc-block="terms"], ${sc} [data-doc-block="terms"] *:not(.erp-block-badge) { ${trr.join(' ')} }`);

        return css.join('\n');
    }

    function wireInteractiveHandles(scope, options) {
        scope.classList.add('erp-doc-interactive');
        const onSelectBlock = options.onSelectBlock || function () {};
        const onColsChange = options.onColsChange || function () {};
        const onRowPadChange = options.onRowPadChange || function () {};
        const onMetaHeightChange = options.onMetaHeightChange || function () {};
        const onSummaryMove = options.onSummaryMove || function () {};
        const onStampMove = options.onStampMove || function () {};

        // Tag & bind block selection badges
        scope.querySelectorAll('[data-doc-block]').forEach((el) => {
            const bk = el.getAttribute('data-doc-block');
            if (!el.querySelector(':scope > .erp-block-badge')) {
                const badge = document.createElement('span');
                badge.className = 'erp-block-badge';
                badge.textContent = el.getAttribute('data-block-label') || bk;
                el.appendChild(badge);
            }
            if (!el.dataset.erpSelectBound) {
                el.dataset.erpSelectBound = '1';
                el.addEventListener('click', (ev) => {
                    if (ev.target.closest('.erp-col-resizer, .erp-row-resizer, .erp-meta-resizer, .erp-stamp-drag-handle')) return;
                    ev.stopPropagation();
                    scope.querySelectorAll('[data-doc-block].erp-block-selected').forEach((x) => x.classList.remove('erp-block-selected'));
                    el.classList.add('erp-block-selected');
                    onSelectBlock(bk);
                });
            }
        });

        // Table interactive column & row border dragging
        const tbl = findPrimaryTable(scope);
        if (tbl && !tbl.dataset.erpTableDragBound) {
            tbl.dataset.erpTableDragBound = '1';
            const leafHeaders = getLeafHeaders(tbl);

            // Column vertical divider handles
            leafHeaders.forEach((th, idx) => {
                if (idx >= leafHeaders.length - 1) return;
                if (window.getComputedStyle(th).position === 'static') {
                    th.style.position = 'relative';
                }
                const handle = document.createElement('div');
                handle.className = 'erp-col-resizer';
                handle.title = 'Drag left or right to resize column width';
                handle.addEventListener('mousedown', (ev) => {
                    ev.preventDefault();
                    ev.stopPropagation();
                    handle.classList.add('is-dragging');
                    const tblRect = tbl.getBoundingClientRect();
                    const totalW = Math.max(100, tblRect.width);
                    const startX = ev.clientX;
                    const currentLeaves = getLeafHeaders(tbl);
                    const startPcts = currentLeaves.map((c) => Math.max(4, (c.getBoundingClientRect().width / totalW) * 100));

                    const onMove = (mEv) => {
                        const dxPct = ((mEv.clientX - startX) / totalW) * 100;
                        const minPct = 4;
                        let leftPct = startPcts[idx] + dxPct;
                        let rightPct = startPcts[idx + 1] - dxPct;
                        if (leftPct < minPct) {
                            rightPct -= (minPct - leftPct);
                            leftPct = minPct;
                        }
                        if (rightPct < minPct) {
                            leftPct -= (minPct - rightPct);
                            rightPct = minPct;
                        }
                        const updated = startPcts.slice();
                        updated[idx] = Math.round(leftPct * 100) / 100;
                        updated[idx + 1] = Math.round(rightPct * 100) / 100;
                        applyColWidthsToTable(tbl, updated);
                        onColsChange(updated);
                    };
                    const onUp = () => {
                        handle.classList.remove('is-dragging');
                        window.removeEventListener('mousemove', onMove);
                        window.removeEventListener('mouseup', onUp);
                    };
                    window.addEventListener('mousemove', onMove);
                    window.addEventListener('mouseup', onUp);
                });
                th.appendChild(handle);
            });

            // Row horizontal divider handle across all cells in the first item row
            const firstRow = tbl.querySelector('tbody tr.orig-item-row') || tbl.querySelector('tbody tr');
            if (firstRow) {
                firstRow.querySelectorAll('td').forEach((td) => {
                    if (window.getComputedStyle(td).position === 'static') td.style.position = 'relative';
                    const rHandle = document.createElement('div');
                    rHandle.className = 'erp-row-resizer';
                    rHandle.title = 'Drag up or down to change table row inner spacing';
                    rHandle.addEventListener('mousedown', (ev) => {
                        ev.preventDefault();
                        ev.stopPropagation();
                        rHandle.classList.add('is-dragging');
                        const startY = ev.clientY;
                        const startPad = parseFloat(window.getComputedStyle(td).paddingTop || '6');
                        const onMove = (mEv) => {
                            const nextPad = Math.max(1, Math.min(40, Math.round(startPad + (mEv.clientY - startY) / 2)));
                            onRowPadChange(nextPad);
                        };
                        const onUp = () => {
                            rHandle.classList.remove('is-dragging');
                            window.removeEventListener('mousemove', onMove);
                            window.removeEventListener('mouseup', onUp);
                        };
                        window.addEventListener('mousemove', onMove);
                        window.addEventListener('mouseup', onUp);
                    });
                    td.appendChild(rHandle);
                });
            }
        }

        // Date / Meta Box vertical resize handle
        const metaEl = scope.querySelector('[data-doc-block="meta_date"]');
        if (metaEl && !metaEl.dataset.erpMetaDragBound) {
            metaEl.dataset.erpMetaDragBound = '1';
            if (window.getComputedStyle(metaEl).position === 'static') metaEl.style.position = 'relative';
            const mHandle = document.createElement('div');
            mHandle.className = 'erp-meta-resizer';
            mHandle.title = 'Drag up or down to change Date box height';
            mHandle.addEventListener('mousedown', (ev) => {
                ev.preventDefault();
                ev.stopPropagation();
                mHandle.classList.add('is-dragging');
                const startY = ev.clientY;
                const startH = Math.max(18, Math.round(metaEl.getBoundingClientRect().height));
                const onMove = (mEv) => {
                    const nextH = Math.max(18, Math.min(200, Math.round(startH + (mEv.clientY - startY))));
                    onMetaHeightChange(nextH);
                };
                const onUp = () => {
                    mHandle.classList.remove('is-dragging');
                    window.removeEventListener('mousemove', onMove);
                    window.removeEventListener('mouseup', onUp);
                };
                window.addEventListener('mousemove', onMove);
                window.addEventListener('mouseup', onUp);
            });
            metaEl.appendChild(mHandle);
        }

        // Summary / Totals vertical drag-move handle
        scope.querySelectorAll('[data-doc-block="summary"]').forEach((sumEl) => {
            if (sumEl.tagName === 'TR' || sumEl.dataset.erpSummaryDragBound) return;
            sumEl.dataset.erpSummaryDragBound = '1';
            if (window.getComputedStyle(sumEl).position === 'static') sumEl.style.position = 'relative';
            const sumHandle = document.createElement('div');
            sumHandle.className = 'erp-stamp-drag-handle';
            sumHandle.innerHTML = '<i class="fa-solid fa-arrows-up-down"></i> Move Totals Up/Down';
            sumHandle.addEventListener('mousedown', (ev) => {
                ev.preventDefault();
                ev.stopPropagation();
                const startY = ev.clientY;
                const baseY = parseInt(sumEl.dataset.curSummaryY || '0', 10);
                const onMove = (mEv) => {
                    const nextY = Math.max(-160, Math.min(220, Math.round(baseY + (mEv.clientY - startY))));
                    sumEl.dataset.curSummaryY = String(nextY);
                    onSummaryMove(nextY);
                };
                const onUp = () => {
                    window.removeEventListener('mousemove', onMove);
                    window.removeEventListener('mouseup', onUp);
                };
                window.addEventListener('mousemove', onMove);
                window.addEventListener('mouseup', onUp);
            });
            sumEl.appendChild(sumHandle);
        });

        // Stamp & Signature drag-move handle
        scope.querySelectorAll('[data-doc-block="stamp"]').forEach((stpEl) => {
            if (stpEl.dataset.erpStampDragBound) return;
            stpEl.dataset.erpStampDragBound = '1';
            if (window.getComputedStyle(stpEl).position === 'static') stpEl.style.position = 'relative';
            const sHandle = document.createElement('div');
            sHandle.className = 'erp-stamp-drag-handle';
            sHandle.innerHTML = '<i class="fa-solid fa-up-down-left-right"></i> Move Stamp / Sign';
            sHandle.addEventListener('mousedown', (ev) => {
                ev.preventDefault();
                ev.stopPropagation();
                const startX = ev.clientX;
                const startY = ev.clientY;
                const baseX = parseInt(stpEl.dataset.curOffsetX || '0', 10);
                const baseY = parseInt(stpEl.dataset.curOffsetY || '0', 10);
                const onMove = (mEv) => {
                    const nextX = Math.max(-220, Math.min(220, Math.round(baseX + (mEv.clientX - startX))));
                    const nextY = Math.max(-160, Math.min(220, Math.round(baseY + (mEv.clientY - startY))));
                    stpEl.dataset.curOffsetX = String(nextX);
                    stpEl.dataset.curOffsetY = String(nextY);
                    onStampMove(nextX, nextY);
                };
                const onUp = () => {
                    window.removeEventListener('mousemove', onMove);
                    window.removeEventListener('mouseup', onUp);
                };
                window.addEventListener('mousemove', onMove);
                window.addEventListener('mouseup', onUp);
            });
            stpEl.appendChild(sHandle);
        });
    }

    window.erpApplyDocumentDesign = function (scopeEl, config, options) {
        if (!scopeEl) return;
        options = options || {};
        const scopeId = scopeEl.getAttribute('data-design-scope') || ('erp-scope-' + Math.random().toString(36).slice(2, 8));
        if (!scopeEl.getAttribute('data-design-scope')) {
            scopeEl.setAttribute('data-design-scope', scopeId);
        }

        tagSemanticBlocks(scopeEl);

        if (config && typeof config === 'object') {
            const stampEls = scopeEl.querySelectorAll('[data-doc-block="stamp"]');
            const ox = parseInt(config?.blocks?.stamp?.offset_x || 0, 10);
            const oy = parseInt(config?.blocks?.stamp?.offset_y || 0, 10);
            stampEls.forEach((s) => {
                s.dataset.curOffsetX = String(ox);
                s.dataset.curOffsetY = String(oy);
            });
            const sy = parseInt(config?.blocks?.summary?.offset_y || 0, 10);
            scopeEl.querySelectorAll('[data-doc-block="summary"]').forEach((s) => {
                s.dataset.curSummaryY = String(sy);
            });

            applyTermsOverride(scopeEl, config?.blocks?.terms);

            const tbl = findPrimaryTable(scopeEl);
            if (tbl) {
                if (Array.isArray(config?.table?.col_widths) && config.table.col_widths.length > 0) {
                    applyColWidthsToTable(tbl, config.table.col_widths);
                } else if (tbl.dataset.erpColsModified === '1') {
                    resetTableColWidths(tbl);
                }
            }

            if (options.injectDynamicCss) {
                let stEl = scopeEl.querySelector('style[data-erp-live-design-style]');
                if (!stEl) {
                    stEl = document.createElement('style');
                    stEl.setAttribute('data-erp-live-design-style', '1');
                    scopeEl.prepend(stEl);
                }
                stEl.textContent = buildJsCss(scopeId, config);
            }
        }

        if (options.interactive) {
            wireInteractiveHandles(scopeEl, options);
            if (options.selectedBlock) {
                scopeEl.querySelectorAll('[data-doc-block].erp-block-selected').forEach((x) => x.classList.remove('erp-block-selected'));
                const target = scopeEl.querySelector(`[data-doc-block="${options.selectedBlock}"]`);
                if (target) target.classList.add('erp-block-selected');
            }
        }
    };

    window.erpResetTableColumnWidths = function (scopeEl) {
        if (!scopeEl) return;
        const tbl = scopeEl.tagName === 'TABLE' ? scopeEl : findPrimaryTable(scopeEl);
        if (tbl) resetTableColWidths(tbl);
    };

    window.erpReadTableColumnWidths = function (scopeEl) {
        if (!scopeEl) return [];
        const tbl = findPrimaryTable(scopeEl);
        if (!tbl) return [];
        const totalW = Math.max(100, tbl.getBoundingClientRect().width);
        return getLeafHeaders(tbl).map((th) => Math.round((th.getBoundingClientRect().width / totalW) * 10000) / 100);
    };

    window.erpSelectDocumentBlock = function (scopeEl, blockKey) {
        if (!scopeEl) return;
        scopeEl.querySelectorAll('[data-doc-block].erp-block-selected').forEach((x) => x.classList.remove('erp-block-selected'));
        if (!blockKey) return;
        const target = scopeEl.querySelector(`[data-doc-block="${blockKey}"]`);
        if (target) target.classList.add('erp-block-selected');
    };

    window.erpInitDocumentDesigns = function (root) {
        const container = root || document;
        const nodes = container.querySelectorAll('[data-design-scope][data-design-config]');
        nodes.forEach((node) => {
            if (node.dataset.erpInitialized === '1') return;
            node.dataset.erpInitialized = '1';
            try {
                const cfg = JSON.parse(node.getAttribute('data-design-config') || '{}');
                window.erpApplyDocumentDesign(node, cfg, { interactive: false, injectDynamicCss: false });
            } catch (e) {
                // Ignore malformed JSON
            }
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => window.erpInitDocumentDesigns(document));
    } else {
        window.erpInitDocumentDesigns(document);
    }

    if (typeof MutationObserver !== 'undefined') {
        const obs = new MutationObserver((mutations) => {
            for (const m of mutations) {
                if (m.addedNodes && m.addedNodes.length > 0) {
                    window.erpInitDocumentDesigns(document);
                    break;
                }
            }
        });
        const attachObs = () => {
            if (document.body) obs.observe(document.body, { childList: true, subtree: true });
        };
        if (document.body) attachObs();
        else document.addEventListener('DOMContentLoaded', attachObs);
    }
})();
</script>
@endonce
