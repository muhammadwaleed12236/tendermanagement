<x-app-layout>
    <style>
        /* To Do List — Department & Cost Centers / Users & Roles / Activity Log design system */
        .todo-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .todo-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .todo-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .todo-header-left {
            flex: 1 1 0;
            min-width: 0;
        }
        .todo-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }
        .todo-breadcrumb a {
            color: #1f62d6;
            text-decoration: none;
        }
        .todo-breadcrumb a:hover { text-decoration: underline; }
        .todo-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 10px;
            overflow-wrap: anywhere;
        }
        .todo-title-dot {
            width: 10px;
            height: 10px;
            border-radius: 9999px;
            background: #1f62d6;
            flex-shrink: 0;
        }
        .todo-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
            max-width: 780px;
            line-height: 1.5;
        }
        .todo-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .todo-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 15px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
            background: #ffffff;
            color: #0e2443;
        }
        .todo-btn svg { width: 16px; height: 16px; flex-shrink: 0; }
        .todo-btn-outline {
            background: #ffffff;
            border-color: #cfd9e6;
            color: #0e2443;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .todo-btn-outline:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }
        .todo-btn-navy {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .todo-btn-navy:hover { background: #0e2443; }
        .todo-btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.24);
        }
        .todo-btn-primary:hover { background: #1851b5; }
        .todo-btn-danger {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
        }
        .todo-btn-danger:hover { background: #ffe4e6; }
        .todo-btn-ghost {
            background: transparent;
            border-color: transparent;
            color: #5b6b82;
        }
        .todo-btn-ghost:hover {
            background: #eef4fb;
            color: #1f62d6;
        }
        .todo-btn-sm {
            height: 32px;
            padding: 0 11px;
            font-size: 0.76rem;
        }

        .todo-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08);
        }
        .todo-alert-icon {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .todo-alert-icon svg { width: 18px; height: 18px; flex-shrink: 0; }

        .todo-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1180px) { .todo-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 760px) { .todo-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 480px) { .todo-stats-grid { grid-template-columns: 1fr; } }

        .todo-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-bottom: 3.5px solid #1f62d6;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-decoration: none;
            min-width: 0;
            transition: all 0.15s ease;
        }
        .todo-stat-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(14, 36, 67, 0.09);
        }
        .todo-stat-card.is-active {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14), 0 4px 14px rgba(14, 36, 67, 0.06);
        }
        .todo-stat-card.is-pending { border-bottom-color: #d97706; }
        .todo-stat-card.is-pending.is-active { border-color: #d97706; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14), 0 4px 14px rgba(14, 36, 67, 0.06); }
        .todo-stat-card.is-blue { border-bottom-color: #1f62d6; }
        .todo-stat-card.is-blue.is-active { border-color: #1f62d6; }
        .todo-stat-card.is-overdue { border-bottom-color: #e11d48; }
        .todo-stat-card.is-overdue.is-active { border-color: #e11d48; box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.14), 0 4px 14px rgba(14, 36, 67, 0.06); }
        .todo-stat-card.is-completed { border-bottom-color: #059669; }
        .todo-stat-card.is-completed.is-active { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14), 0 4px 14px rgba(14, 36, 67, 0.06); }

        .todo-stat-main { min-width: 0; }
        .todo-stat-label {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5b6b82;
        }
        .todo-stat-val {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.15;
            margin: 5px 0 3px;
            font-variant-numeric: tabular-nums;
        }
        .todo-stat-sub {
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            overflow-wrap: anywhere;
        }
        .todo-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .todo-stat-icon svg { width: 21px; height: 21px; }
        .todo-stat-icon.is-pending { background: #fffbeb; border-color: #fde68a; color: #d97706; }
        .todo-stat-icon.is-overdue { background: #fff1f2; border-color: #fecdd3; color: #e11d48; }
        .todo-stat-icon.is-completed { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
        .todo-stat-icon.is-navy { background: #eef2f7; border-color: #cbd5e1; color: #0e2443; }

        .todo-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .todo-card-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .todo-card-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .todo-card-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .todo-card-icon svg { width: 17px; height: 17px; }
        .todo-card-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }
        .todo-card-sub {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 2px;
            font-weight: 600;
        }
        .todo-card-body { padding: 18px 20px; }

        .todo-label {
            display: block;
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0e2443;
            margin-bottom: 6px;
        }
        .todo-label .todo-req { color: #e11d48; margin-left: 2px; }
        .todo-input, .todo-select, .todo-textarea {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            background-color: #ffffff;
            border: 1px solid #cfd9e6;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #0f172a;
            outline: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .todo-input, .todo-select { height: 40px; padding: 0 13px; }
        .todo-textarea { padding: 10px 13px; resize: vertical; line-height: 1.5; }
        .todo-select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 0.65rem center;
            background-repeat: no-repeat;
            background-size: 1.15em 1.15em;
            padding-right: 2.2rem;
        }
        .todo-input:focus, .todo-select:focus, .todo-textarea:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .todo-input::placeholder, .todo-textarea::placeholder { color: #94a3b8; }

        .todo-quick-form {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 12px;
        }
        .todo-quick-title { flex: 1 1 280px; min-width: 0; }
        .todo-quick-title .todo-input { padding-left: 40px; }
        .todo-quick-field { flex: 0 1 190px; min-width: 160px; }
        .todo-quick-submit { flex: 0 0 auto; align-self: flex-end; }
        .todo-input-wrap { position: relative; min-width: 0; }
        .todo-input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
            pointer-events: none;
        }
        .todo-input-icon svg { width: 100%; height: 100%; }
        .todo-quick-label { display: none; }

        .todo-filters-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            padding: 14px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .todo-tabs {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            padding-bottom: 2px;
            min-width: 0;
            flex: 1 1 320px;
            scrollbar-width: thin;
        }
        .todo-tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 13px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .todo-tab:hover { background: #f1f6fb; color: #0e2443; }
        .todo-tab.is-active {
            background: #132c52;
            border-color: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.22);
        }
        .todo-filter-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 0 1 auto;
        }
        .todo-filter-form .todo-input { height: 36px; padding-left: 36px; }
        .todo-filter-form .todo-select { height: 36px; }
        .todo-filter-form .todo-input-icon { left: 11px; width: 14px; height: 14px; }
        .todo-filter-form .todo-search { flex: 0 1 200px; min-width: 160px; }
        .todo-clear-link {
            font-size: 0.78rem;
            font-weight: 700;
            color: #be123c;
            text-decoration: none;
            padding: 0 6px;
            white-space: nowrap;
        }
        .todo-clear-link:hover { color: #9f1239; text-decoration: underline; }

        .todo-task-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .todo-task {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            padding: 16px 18px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            transition: all 0.15s ease;
            min-width: 0;
        }
        .todo-task:hover {
            border-color: #c5d4e6;
            box-shadow: 0 8px 18px rgba(14, 36, 67, 0.07);
        }
        .todo-task.is-completed { background: #f8fafd; }
        .todo-task-main { flex: 1 1 0; min-width: 0; }
        .todo-task-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }
        .todo-task-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0e2443;
            line-height: 1.3;
            margin: 0;
            overflow-wrap: anywhere;
        }
        .todo-task.is-completed .todo-task-title {
            text-decoration: line-through;
            color: #94a3b8;
        }
        .todo-task-desc {
            font-size: 0.82rem;
            color: #475569;
            line-height: 1.55;
            margin: 4px 0 0;
            overflow-wrap: anywhere;
        }
        .todo-task.is-completed .todo-task-desc { color: #94a3b8; text-decoration: line-through; }
        .todo-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 12px;
            margin-top: 10px;
            font-size: 0.74rem;
            color: #64748b;
        }
        .todo-meta-item { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; }
        .todo-meta-item svg { width: 14px; height: 14px; flex-shrink: 0; }
        .todo-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid transparent;
            font-weight: 700;
            overflow-wrap: anywhere;
            max-width: 100%;
        }

        .todo-check-btn {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            border: 1.5px solid #cfd9e6;
            background: #ffffff;
            color: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .todo-check-btn svg { width: 16px; height: 16px; stroke-width: 3; }
        .todo-check-btn:hover { border-color: #1f62d6; color: rgba(31, 98, 214, 0.4); }
        .todo-check-btn.is-completed {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .todo-actions-col {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }
        .todo-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .todo-icon-btn svg { width: 16px; height: 16px; }
        .todo-icon-btn:hover { background: #f1f6fb; color: #1f62d6; border-color: #e2e8f0; }
        .todo-icon-btn.is-danger:hover { background: #fff1f2; color: #e11d48; border-color: #fecdd3; }
        .todo-icon-btn-form { display: inline-flex; margin: 0; }

        .todo-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 9999px;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .todo-badge-priority-urgent { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
        .todo-badge-priority-high { background: #fffbeb; color: #b45309; border-color: #fde68a; }
        .todo-badge-priority-medium { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .todo-badge-priority-low { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
        .todo-badge-category { background: #f8fafd; color: #0e2443; border-color: #d5e0ec; text-transform: none; letter-spacing: 0; font-size: 0.72rem; }
        .todo-link-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            max-width: 100%;
            overflow-wrap: anywhere;
        }
        .todo-link-badge svg { width: 13px; height: 13px; flex-shrink: 0; }
        .todo-link-badge-tender { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
        .todo-link-badge-tender:hover { background: #ffe4e6; }
        .todo-link-badge-bill { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .todo-link-badge-bill:hover { background: #dbeafe; }
        .todo-link-badge-company { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        .todo-truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 160px; }

        .todo-status-due-today { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .todo-status-overdue { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
        .todo-status-completed { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }

        .todo-empty {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(14, 36, 67, 0.05);
            padding: 44px 24px;
            text-align: center;
        }
        .todo-empty-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 12px;
            border-radius: 12px;
            background: #e8f1ff;
            border: 1px solid #bfdbfe;
            color: #1f62d6;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .todo-empty-icon svg { width: 26px; height: 26px; }
        .todo-empty-title { font-size: 1rem; font-weight: 800; color: #0e2443; margin: 0; }
        .todo-empty-text { font-size: 0.82rem; color: #64748b; margin: 6px auto 0; max-width: 420px; line-height: 1.55; }

        .todo-pagination { padding-top: 4px; }

        .todo-modal-form { padding: 22px 24px; }
        .todo-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .todo-modal-title-wrap { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .todo-modal-title { font-size: 1.1rem; font-weight: 800; color: #0e2443; margin: 0; overflow-wrap: anywhere; }
        .todo-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }
        .todo-modal-close:hover { background: #f1f6fb; color: #0e2443; }
        .todo-modal-close svg { width: 18px; height: 18px; }
        .todo-form-section {
            border-top: 1px solid #e2e8f0;
            padding-top: 14px;
            margin-top: 14px;
        }
        .todo-form-section-title {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 12px;
        }
        .todo-form-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .todo-form-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .todo-form-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
            margin-top: 18px;
        }
        .todo-field { margin-bottom: 14px; min-width: 0; }

        @media (max-width: 768px) {
            .todo-shell { padding: 18px 16px 32px; }
            .todo-form-grid-2, .todo-form-grid-3 { grid-template-columns: 1fr; }
            .todo-quick-form { flex-direction: column; }
            .todo-quick-field, .todo-quick-title, .todo-quick-submit { flex: 1 1 auto; width: 100%; }
            .todo-filter-form { width: 100%; }
            .todo-filter-form .todo-search { flex: 1 1 100%; }
            .todo-task { flex-wrap: wrap; }
            .todo-actions-col { width: 100%; justify-content: flex-end; }
        }
    </style>

    <div class="todo-shell" x-data="todoApp()">
        <div class="todo-container">

            <!-- Page Header -->
            <div class="todo-header-row">
                <div class="todo-header-left">
                    <div class="todo-breadcrumb">
                        <a href="{{ route('dashboard') }}">Main Dashboard</a>
                        <span>&bull;</span>
                        <span>To-Do List</span>
                    </div>
                    <h1 class="todo-title">
                        <span class="todo-title-dot"></span>
                        <span>{{ __('To-Do List & Procurement Tasks') }}</span>
                    </h1>
                    <p class="todo-subtitle">
                        Manage tender submissions, quotation follow-ups, invoice milestone deadlines, and AGPR cheque tracking.
                    </p>
                </div>
                <div class="todo-actions">
                    <button type="button" @click="$dispatch('open-modal', 'create-task-modal')" class="todo-btn todo-btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>+ New Detailed Task</span>
                    </button>
                </div>
            </div>

            <!-- Flash Alert -->
            @if(session('success'))
                <div class="todo-alert-success">
                    <div class="todo-alert-icon">
                        <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Summary / Statistics Cards -->
            <div class="todo-stats-grid">
                <a href="{{ route('todos.index', ['filter' => 'all']) }}" class="todo-stat-card {{ $filter === 'all' ? 'is-active' : '' }}">
                    <div class="todo-stat-main">
                        <div class="todo-stat-label">Total Tasks</div>
                        <div class="todo-stat-val">{{ $counts['all'] }}</div>
                        <div class="todo-stat-sub">All registered tasks</div>
                    </div>
                    <div class="todo-stat-icon is-navy">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </a>

                <a href="{{ route('todos.index', ['filter' => 'pending']) }}" class="todo-stat-card is-pending {{ $filter === 'pending' ? 'is-active' : '' }}">
                    <div class="todo-stat-main">
                        <div class="todo-stat-label">Pending</div>
                        <div class="todo-stat-val">{{ $counts['pending'] }}</div>
                        <div class="todo-stat-sub">Active to complete</div>
                    </div>
                    <div class="todo-stat-icon is-pending">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </a>

                <a href="{{ route('todos.index', ['filter' => 'due_today']) }}" class="todo-stat-card is-blue {{ $filter === 'due_today' ? 'is-active' : '' }}">
                    <div class="todo-stat-main">
                        <div class="todo-stat-label">Due Today</div>
                        <div class="todo-stat-val">{{ $counts['due_today'] }}</div>
                        <div class="todo-stat-sub">Action required today</div>
                    </div>
                    <div class="todo-stat-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </a>

                <a href="{{ route('todos.index', ['filter' => 'overdue']) }}" class="todo-stat-card is-overdue {{ $filter === 'overdue' ? 'is-active' : '' }}">
                    <div class="todo-stat-main">
                        <div class="todo-stat-label">Overdue</div>
                        <div class="todo-stat-val">{{ $counts['overdue'] }}</div>
                        <div class="todo-stat-sub">Missed deadlines</div>
                    </div>
                    <div class="todo-stat-icon is-overdue">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </a>

                <a href="{{ route('todos.index', ['filter' => 'completed']) }}" class="todo-stat-card is-completed {{ $filter === 'completed' ? 'is-active' : '' }}">
                    <div class="todo-stat-main">
                        <div class="todo-stat-label">Completed</div>
                        <div class="todo-stat-val">{{ $counts['completed'] }}</div>
                        <div class="todo-stat-sub">Archived achievements</div>
                    </div>
                    <div class="todo-stat-icon is-completed">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </a>
            </div>

            <!-- Fast Quick-Add Task Bar -->
            <div class="todo-card">
                <div class="todo-card-head">
                    <div class="todo-card-title-row">
                        <div class="todo-card-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div>
                            <h2 class="todo-card-title">Quick Add Task</h2>
                            <div class="todo-card-sub">Create a lightweight task with core details.</div>
                        </div>
                    </div>
                </div>
                <div class="todo-card-body">
                    <form action="{{ route('todos.store') }}" method="POST" class="todo-quick-form">
                        @csrf
                        <div class="todo-quick-title">
                            <div class="todo-input-wrap">
                                <span class="todo-input-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </span>
                                <input type="text" name="title" required placeholder="What needs to be done? (e.g. Submit Quotation #2 for Health Dept tender, Collect AGPR token...)" class="todo-input" />
                            </div>
                        </div>

                        <div class="todo-quick-field">
                            <select name="category" class="todo-select">
                                <option value="general">General Task</option>
                                <option value="tender">Tender Bid</option>
                                <option value="quotation">Quotation Follow-up</option>
                                <option value="bill_invoice">Bill & Invoice</option>
                                <option value="cheque_agpr">Cheque & AGPR</option>
                            </select>
                        </div>

                        <div class="todo-quick-field">
                            <select name="priority" class="todo-select">
                                <option value="medium">Medium Priority</option>
                                <option value="urgent">Urgent</option>
                                <option value="high">High Priority</option>
                                <option value="low">Low Priority</option>
                            </select>
                        </div>

                        <div class="todo-quick-field">
                            <input type="date" name="due_date" value="{{ date('Y-m-d') }}" class="todo-input" />
                        </div>

                        <div class="todo-quick-submit">
                            <button type="submit" class="todo-btn todo-btn-navy">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Add Task</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Filters & Tabs Bar -->
            <div class="todo-filters-card">
                <div class="todo-tabs">
                    <a href="{{ route('todos.index', array_merge(request()->query(), ['filter' => 'pending'])) }}"
                       class="todo-tab {{ $filter === 'pending' ? 'is-active' : '' }}">
                        Pending ({{ $counts['pending'] }})
                    </a>
                    <a href="{{ route('todos.index', array_merge(request()->query(), ['filter' => 'due_today'])) }}"
                       class="todo-tab {{ $filter === 'due_today' ? 'is-active' : '' }}">
                        Due Today ({{ $counts['due_today'] }})
                    </a>
                    <a href="{{ route('todos.index', array_merge(request()->query(), ['filter' => 'overdue'])) }}"
                       class="todo-tab {{ $filter === 'overdue' ? 'is-active' : '' }}">
                        Overdue ({{ $counts['overdue'] }})
                    </a>
                    <a href="{{ route('todos.index', array_merge(request()->query(), ['filter' => 'completed'])) }}"
                       class="todo-tab {{ $filter === 'completed' ? 'is-active' : '' }}">
                        Completed ({{ $counts['completed'] }})
                    </a>
                    <a href="{{ route('todos.index', array_merge(request()->query(), ['filter' => 'all'])) }}"
                       class="todo-tab {{ $filter === 'all' ? 'is-active' : '' }}">
                        All ({{ $counts['all'] }})
                    </a>
                </div>

                <form action="{{ route('todos.index') }}" method="GET" class="todo-filter-form">
                    <input type="hidden" name="filter" value="{{ $filter }}">

                    <div class="todo-input-wrap todo-search">
                        <span class="todo-input-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search tasks..." class="todo-input" />
                    </div>

                    <select name="category" onchange="this.form.submit()" class="todo-select">
                        <option value="all" {{ empty($category) || $category === 'all' ? 'selected' : '' }}>All Categories</option>
                        <option value="tender" {{ $category === 'tender' ? 'selected' : '' }}>Tender Bid</option>
                        <option value="quotation" {{ $category === 'quotation' ? 'selected' : '' }}>Quotation</option>
                        <option value="bill_invoice" {{ $category === 'bill_invoice' ? 'selected' : '' }}>Bill & Invoice</option>
                        <option value="cheque_agpr" {{ $category === 'cheque_agpr' ? 'selected' : '' }}>Cheque & AGPR</option>
                        <option value="general" {{ $category === 'general' ? 'selected' : '' }}>General</option>
                    </select>

                    <select name="priority" onchange="this.form.submit()" class="todo-select">
                        <option value="all" {{ empty($priority) || $priority === 'all' ? 'selected' : '' }}>All Priorities</option>
                        <option value="urgent" {{ $priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Low</option>
                    </select>

                    @if($search || ($category && $category !== 'all') || ($priority && $priority !== 'all'))
                        <a href="{{ route('todos.index', ['filter' => $filter]) }}" class="todo-clear-link">Clear</a>
                    @endif
                </form>
            </div>

            <!-- Task Items List -->
            <div class="todo-task-list">
                @forelse($todos as $todo)
                    <div class="todo-task {{ $todo->is_completed ? 'is-completed' : '' }}" id="todo-row-{{ $todo->id }}">
                        <button type="button"
                                @click="toggleTodo({{ $todo->id }})"
                                class="todo-check-btn {{ $todo->is_completed ? 'is-completed' : '' }}"
                                title="{{ $todo->is_completed ? 'Click to mark pending' : 'Click to mark completed' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>

                        <div class="todo-task-main">
                            <div class="todo-task-title-row">
                                <h3 class="todo-task-title" id="todo-title-{{ $todo->id }}">{{ $todo->title }}</h3>

                                @if($todo->priority === 'urgent')
                                    <span class="todo-badge todo-badge-priority-urgent">Urgent</span>
                                @elseif($todo->priority === 'high')
                                    <span class="todo-badge todo-badge-priority-high">High</span>
                                @elseif($todo->priority === 'medium')
                                    <span class="todo-badge todo-badge-priority-medium">Medium</span>
                                @else
                                    <span class="todo-badge todo-badge-priority-low">Low</span>
                                @endif

                                <span class="todo-badge todo-badge-category">{{ $todo->category_label }}</span>
                            </div>

                            <div class="todo-task-title-row" style="margin-bottom: 4px;">
                                @if($todo->tender)
                                    <a href="{{ route('tenders.show', $todo->tender_id) }}"
                                       class="todo-link-badge todo-link-badge-tender"
                                       title="Linked Tender: {{ $todo->tender->title }}">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span class="todo-truncate">{{ $todo->tender->reference_no ?: $todo->tender->title }}</span>
                                    </a>
                                @endif

                                @if($todo->bill)
                                    <a href="{{ route('bills.show', $todo->bill_id) }}"
                                       class="todo-link-badge todo-link-badge-bill"
                                       title="Linked Bill: {{ $todo->bill->bill_number }}">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Bill #{{ $todo->bill->bill_number }}</span>
                                    </a>
                                @endif

                                @if($todo->company)
                                    <span class="todo-link-badge todo-link-badge-company">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span class="todo-truncate">{{ $todo->company->company_name }}</span>
                                    </span>
                                @endif
                            </div>

                            @if($todo->description)
                                <p class="todo-task-desc">{{ $todo->description }}</p>
                            @endif

                            <div class="todo-meta">
                                @if($todo->due_date)
                                    <div class="todo-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @if($todo->is_completed)
                                            <span>Was due {{ $todo->due_date->format('M d, Y') }}</span>
                                        @elseif($todo->is_overdue)
                                            <span class="todo-meta-pill todo-status-overdue">
                                                Overdue: {{ $todo->due_date->format('M d, Y') }} ({{ $todo->due_date->diffForHumans() }})
                                            </span>
                                        @elseif($todo->is_due_today)
                                            <span class="todo-meta-pill todo-status-due-today">
                                                Due Today ({{ $todo->due_date->format('M d') }})
                                            </span>
                                        @else
                                            <span>Due {{ $todo->due_date->format('M d, Y') }} ({{ $todo->due_date->diffForHumans() }})</span>
                                        @endif
                                    </div>
                                @endif

                                @if($todo->is_completed && $todo->completed_at)
                                    <div class="todo-meta-item todo-meta-pill todo-status-completed">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Completed {{ $todo->completed_at->format('M d, Y h:i A') }}</span>
                                    </div>
                                @endif

                                @if($todo->creator)
                                    <div class="todo-meta-item">
                                        <span>Added by {{ $todo->creator->name }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="todo-actions-col">
                            <button type="button"
                                    @click="openEditModal({{ json_encode($todo) }})"
                                    class="todo-icon-btn"
                                    title="Edit Task Details">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>

                            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Delete this task permanently?');" class="todo-icon-btn-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="todo-icon-btn is-danger" title="Delete Task">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="todo-empty">
                        <div class="todo-empty-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <h4 class="todo-empty-title">No tasks found</h4>
                        <p class="todo-empty-text">
                            @if($filter === 'overdue')
                                Great job! You have zero overdue tasks.
                            @elseif($filter === 'completed')
                                No completed tasks in this view yet.
                            @else
                                All clear! Add a new task above to stay on top of tender deadlines and quotations.
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>

            @if($todos->hasPages())
                <div class="todo-pagination">
                    {{ $todos->links() }}
                </div>
            @endif

            <!-- Create Detailed Task Modal -->
            <x-modal name="create-task-modal" :show="false" maxWidth="2xl">
                <form action="{{ route('todos.store') }}" method="POST" class="todo-modal-form">
                    @csrf
                    <div class="todo-modal-head">
                        <div class="todo-modal-title-wrap">
                            <div class="todo-card-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <h3 class="todo-modal-title">Create New Procurement Task</h3>
                        </div>
                        <button type="button" @click="$dispatch('close-modal', 'create-task-modal')" class="todo-modal-close">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="todo-field">
                        <label class="todo-label">Task Title <span class="todo-req">*</span></label>
                        <input type="text" name="title" required placeholder="e.g. Prepare comparative statement for Health Dept tender" class="todo-input">
                    </div>

                    <div class="todo-field">
                        <label class="todo-label">Description / Notes</label>
                        <textarea name="description" rows="3" placeholder="Add any specific instructions, CDR amounts, contact persons, or notes..." class="todo-textarea"></textarea>
                    </div>

                    <div class="todo-form-grid-3">
                        <div>
                            <label class="todo-label">Category <span class="todo-req">*</span></label>
                            <select name="category" required class="todo-select">
                                <option value="tender">Tender Bid</option>
                                <option value="quotation">Quotation Follow-up</option>
                                <option value="bill_invoice">Bill & Invoice</option>
                                <option value="cheque_agpr">Cheque & AGPR</option>
                                <option value="general" selected>General Task</option>
                            </select>
                        </div>
                        <div>
                            <label class="todo-label">Priority <span class="todo-req">*</span></label>
                            <select name="priority" required class="todo-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label class="todo-label">Due Date</label>
                            <input type="date" name="due_date" value="{{ date('Y-m-d') }}" class="todo-input">
                        </div>
                    </div>

                    <div class="todo-form-section">
                        <div class="todo-form-section-title">Optional: Link to Existing Record</div>
                        <div class="todo-form-grid-3">
                            <div>
                                <label class="todo-label">Tender</label>
                                <select name="tender_id" class="todo-select">
                                    <option value="">-- None --</option>
                                    @foreach($tenders as $tender)
                                        <option value="{{ $tender->id }}">{{ $tender->reference_no ?: $tender->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="todo-label">Bill / Invoice</label>
                                <select name="bill_id" class="todo-select">
                                    <option value="">-- None --</option>
                                    @foreach($bills as $bill)
                                        <option value="{{ $bill->id }}">Bill #{{ $bill->bill_number }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="todo-label">Company</label>
                                <select name="company_id" class="todo-select">
                                    <option value="">-- None --</option>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}">{{ $comp->company_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="todo-form-footer">
                        <button type="button" @click="$dispatch('close-modal', 'create-task-modal')" class="todo-btn todo-btn-outline">Cancel</button>
                        <button type="submit" class="todo-btn todo-btn-primary">Create Task</button>
                    </div>
                </form>
            </x-modal>

            <!-- Edit Task Modal -->
            <x-modal name="edit-task-modal" :show="false" maxWidth="2xl">
                <form :action="'/todos/' + (activeTodo ? activeTodo.id : '')" method="POST" class="todo-modal-form">
                    @csrf
                    @method('PUT')
                    <div class="todo-modal-head">
                        <div class="todo-modal-title-wrap">
                            <div class="todo-card-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </div>
                            <h3 class="todo-modal-title">Edit Task</h3>
                        </div>
                        <button type="button" @click="$dispatch('close-modal', 'edit-task-modal')" class="todo-modal-close">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="todo-field">
                        <label class="todo-label">Task Title <span class="todo-req">*</span></label>
                        <input type="text" name="title" x-model="activeTodo.title" required class="todo-input">
                    </div>

                    <div class="todo-field">
                        <label class="todo-label">Description / Notes</label>
                        <textarea name="description" x-model="activeTodo.description" rows="3" class="todo-textarea"></textarea>
                    </div>

                    <div class="todo-form-grid-3">
                        <div>
                            <label class="todo-label">Category <span class="todo-req">*</span></label>
                            <select name="category" x-model="activeTodo.category" required class="todo-select">
                                <option value="tender">Tender Bid</option>
                                <option value="quotation">Quotation Follow-up</option>
                                <option value="bill_invoice">Bill & Invoice</option>
                                <option value="cheque_agpr">Cheque & AGPR</option>
                                <option value="general">General Task</option>
                            </select>
                        </div>
                        <div>
                            <label class="todo-label">Priority <span class="todo-req">*</span></label>
                            <select name="priority" x-model="activeTodo.priority" required class="todo-select">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label class="todo-label">Due Date</label>
                            <input type="date" name="due_date" x-model="activeTodo.due_date" class="todo-input">
                        </div>
                    </div>

                    <div class="todo-form-section">
                        <div class="todo-form-section-title">Linked Record</div>
                        <div class="todo-form-grid-3">
                            <div>
                                <label class="todo-label">Tender</label>
                                <select name="tender_id" x-model="activeTodo.tender_id" class="todo-select">
                                    <option value="">-- None --</option>
                                    @foreach($tenders as $tender)
                                        <option value="{{ $tender->id }}">{{ $tender->reference_no ?: $tender->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="todo-label">Bill / Invoice</label>
                                <select name="bill_id" x-model="activeTodo.bill_id" class="todo-select">
                                    <option value="">-- None --</option>
                                    @foreach($bills as $bill)
                                        <option value="{{ $bill->id }}">Bill #{{ $bill->bill_number }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="todo-label">Company</label>
                                <select name="company_id" x-model="activeTodo.company_id" class="todo-select">
                                    <option value="">-- None --</option>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}">{{ $comp->company_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="todo-form-footer">
                        <button type="button" @click="$dispatch('close-modal', 'edit-task-modal')" class="todo-btn todo-btn-outline">Cancel</button>
                        <button type="submit" class="todo-btn todo-btn-primary">Save Changes</button>
                    </div>
                </form>
            </x-modal>
        </div>
    </div>

    <!-- Alpine Script for Live Checkbox Toggle -->
    <script>
        function todoApp() {
            return {
                activeTodo: {},
                openEditModal(todo) {
                    this.activeTodo = Object.assign({}, todo);
                    // Format due_date for HTML date input (YYYY-MM-DD)
                    if (this.activeTodo.due_date) {
                        this.activeTodo.due_date = this.activeTodo.due_date.substring(0, 10);
                    }
                    this.$dispatch('open-modal', 'edit-task-modal');
                },
                toggleTodo(todoId) {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                    fetch(`/todos/${todoId}/toggle`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        }
                    })
                    .catch(err => {
                        console.error('Error toggling task:', err);
                        window.location.reload();
                    });
                }
            };
        }
    </script>
</x-app-layout>
