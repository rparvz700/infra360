<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AssetFlow') — IT Asset Management</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --bg-base:       #0a0e1a;
            --bg-surface:    #0f1629;
            --bg-elevated:   #161d35;
            --bg-card:       #1a2240;
            --border:        #1e2d4d;
            --border-light:  #253660;
            --text-primary:  #e8edf8;
            --text-secondary:#8899bb;
            --text-muted:    #4d6080;
            --accent:        #00d4ff;
            --accent-dim:    #0099bb;
            --accent-glow:   rgba(0, 212, 255, 0.15);
            --green:         #00e5a0;
            --yellow:        #ffd166;
            --red:           #ff4d6d;
            --orange:        #ff9a3c;
            --purple:        #a78bfa;
            --radius:        10px;
            --radius-lg:     16px;
            --shadow-sm:     0 1px 3px rgba(0,0,0,0.4);
            --shadow-md:     0 4px 20px rgba(0,0,0,0.5);
            --shadow-glow:   0 0 30px rgba(0,212,255,0.08);
            --sidebar-width: 260px;
            --topbar-height: 60px;
            --font-mono:     'JetBrains Mono', monospace;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-base);
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Scrollbar ─────────────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: 3px; }

        /* ── Layout Shell ──────────────────────────────────────────────── */
        .app-shell { display: flex; height: 100vh; overflow: hidden; }

        /* ── Sidebar ───────────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            overflow-y: auto;
            position: relative;
            z-index: 50;
        }
        .sidebar::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 1px; height: 100%;
            background: linear-gradient(to bottom, transparent, var(--accent-dim), transparent);
            opacity: 0.3;
        }
        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sidebar-brand-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dim));
            border-radius: 8px;
            display: grid; place-items: center;
            box-shadow: 0 0 16px var(--accent-glow);
        }
        .sidebar-brand-name {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, var(--text-primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .sidebar-section {
            padding: 20px 12px 8px;
        }
        .sidebar-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 8px;
            margin-bottom: 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius);
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 13.5px;
            transition: all 0.15s ease;
            position: relative;
            margin-bottom: 2px;
        }
        .nav-item:hover {
            background: var(--bg-elevated);
            color: var(--text-primary);
        }
        .nav-item.active {
            background: var(--accent-glow);
            color: var(--accent);
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        .nav-item.active .nav-icon { color: var(--accent); }
        .nav-icon { width: 16px; height: 16px; flex-shrink: 0; }
        .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: #000;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 20px;
            font-family: var(--font-mono);
        }
        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding: 16px;
        }
        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius);
            cursor: pointer;
            transition: background 0.15s;
        }
        .user-chip:hover { background: var(--bg-elevated); }
        .user-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-dim), var(--purple));
            display: grid; place-items: center;
            font-size: 12px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-weight: 600; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 11px; color: var(--text-muted); }

        /* ── Main Area ─────────────────────────────────────────────────── */
        .main-area { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        /* ── Topbar ────────────────────────────────────────────────────── */
        .topbar {
            height: var(--topbar-height);
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            flex-shrink: 0;
        }
        .topbar-search {
            flex: 1;
            max-width: 420px;
            position: relative;
        }
        .topbar-search input {
            width: 100%;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 12px 8px 36px;
            color: var(--text-primary);
            font-size: 13.5px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .topbar-search input:focus {
            border-color: var(--accent-dim);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .topbar-search input::placeholder { color: var(--text-muted); }
        .topbar-search-icon {
            position: absolute;
            left: 10px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            width: 15px; height: 15px;
        }
        .topbar-search-kbd {
            position: absolute;
            right: 10px; top: 50%;
            transform: translateY(-50%);
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 1px 5px;
            font-size: 10px;
            color: var(--text-muted);
            font-family: var(--font-mono);
        }
        .topbar-spacer { flex: 1; }
        .topbar-btn {
            width: 36px; height: 36px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: grid; place-items: center;
            cursor: pointer;
            color: var(--text-secondary);
            transition: all 0.15s;
            position: relative;
        }
        .topbar-btn:hover { background: var(--bg-card); color: var(--text-primary); }
        .topbar-notif-dot {
            position: absolute;
            top: 7px; right: 7px;
            width: 7px; height: 7px;
            background: var(--red);
            border-radius: 50%;
            border: 2px solid var(--bg-surface);
        }
        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-muted);
        }
        .topbar-breadcrumb .crumb-active { color: var(--text-primary); font-weight: 500; }
        .topbar-breadcrumb .crumb-sep { color: var(--border-light); }

        /* ── Page Content ──────────────────────────────────────────────── */
        .page-content {
            flex: 1;
            overflow-y: auto;
            padding: 28px 28px 40px;
        }
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 28px;
            gap: 16px;
        }
        .page-title { font-size: 22px; font-weight: 700; letter-spacing: -0.4px; }
        .page-subtitle { color: var(--text-secondary); font-size: 13.5px; margin-top: 3px; }
        .page-actions { display: flex; gap: 10px; align-items: center; flex-shrink: 0; }

        /* ── Buttons ───────────────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--accent);
            color: #000;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.25);
        }
        .btn-primary:hover {
            background: #33ddff;
            box-shadow: 0 0 28px rgba(0, 212, 255, 0.4);
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: var(--bg-elevated);
            color: var(--text-primary);
            border: 1px solid var(--border-light);
        }
        .btn-secondary:hover { background: var(--bg-card); border-color: var(--accent-dim); }
        .btn-danger {
            background: rgba(255, 77, 109, 0.15);
            color: var(--red);
            border: 1px solid rgba(255, 77, 109, 0.3);
        }
        .btn-danger:hover { background: rgba(255, 77, 109, 0.25); }
        .btn-ghost { background: transparent; color: var(--text-secondary); }
        .btn-ghost:hover { background: var(--bg-elevated); color: var(--text-primary); }
        .btn-sm { padding: 6px 12px; font-size: 12.5px; }
        .btn-icon { padding: 8px; }
        .btn svg { width: 15px; height: 15px; }

        /* ── Cards ─────────────────────────────────────────────────────── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px;
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .card-title { font-size: 15px; font-weight: 600; }
        .card-subtitle { font-size: 12.5px; color: var(--text-muted); margin-top: 2px; }

        /* ── Stats Grid ────────────────────────────────────────────────── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 22px 24px;
            position: relative;
            overflow: hidden;
            transition: border-color 0.2s, transform 0.2s;
        }
        .stat-card:hover { border-color: var(--border-light); transform: translateY(-2px); }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: var(--accent-color, var(--accent));
            opacity: 0.7;
        }
        .stat-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: var(--accent-glow, rgba(0,212,255,0.1));
            display: grid; place-items: center;
            margin-bottom: 14px;
            color: var(--accent-color, var(--accent));
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -1px;
            font-family: var(--font-mono);
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-label { font-size: 12.5px; color: var(--text-secondary); font-weight: 500; }
        .stat-change {
            position: absolute;
            top: 22px; right: 22px;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 20px;
        }
        .stat-change.up { background: rgba(0,229,160,0.15); color: var(--green); }
        .stat-change.down { background: rgba(255,77,109,0.15); color: var(--red); }

        /* ── Tables ────────────────────────────────────────────────────── */
        .table-wrap {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .table-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
            flex-wrap: wrap;
        }
        .table-search {
            position: relative;
            flex: 1;
            min-width: 200px;
            max-width: 320px;
        }
        .table-search input {
            width: 100%;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 7px 10px 7px 32px;
            color: var(--text-primary);
            font-size: 13px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }
        .table-search input:focus { border-color: var(--accent-dim); }
        .table-search-icon { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 14px; height: 14px; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 11px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--text-muted);
            background: var(--bg-elevated);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        thead th:first-child { padding-left: 20px; }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.1s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--bg-elevated); }
        tbody td { padding: 14px 16px; font-size: 13.5px; vertical-align: middle; }
        tbody td:first-child { padding-left: 20px; }
        .checkbox-col { width: 40px; }
        .checkbox-col input[type=checkbox] {
            width: 15px; height: 15px;
            accent-color: var(--accent);
            cursor: pointer;
        }

        /* ── Badges ────────────────────────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge-cyan   { background: rgba(0,212,255,0.12); color: var(--accent); border: 1px solid rgba(0,212,255,0.25); }
        .badge-green  { background: rgba(0,229,160,0.12); color: var(--green);  border: 1px solid rgba(0,229,160,0.25); }
        .badge-yellow { background: rgba(255,209,102,0.12); color: var(--yellow); border: 1px solid rgba(255,209,102,0.25); }
        .badge-red    { background: rgba(255,77,109,0.12); color: var(--red);   border: 1px solid rgba(255,77,109,0.25); }
        .badge-purple { background: rgba(167,139,250,0.12); color: var(--purple); border: 1px solid rgba(167,139,250,0.25); }
        .badge-gray   { background: rgba(137,153,187,0.1); color: var(--text-secondary); border: 1px solid var(--border); }
        .badge-orange { background: rgba(255,154,60,0.12); color: var(--orange); border: 1px solid rgba(255,154,60,0.25); }

        /* ── Forms ─────────────────────────────────────────────────────── */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text-secondary); margin-bottom: 7px; }
        .form-label .required { color: var(--red); margin-left: 3px; }
        .form-control {
            width: 100%;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            -webkit-appearance: none;
        }
        .form-control:focus {
            border-color: var(--accent-dim);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .form-control::placeholder { color: var(--text-muted); }
        .form-control-mono { font-family: var(--font-mono); font-size: 13px; }
        select.form-control { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238899bb' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .form-hint { font-size: 12px; color: var(--text-muted); margin-top: 5px; }
        .form-error { font-size: 12px; color: var(--red); margin-top: 5px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .form-section-title { font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.8px; padding-bottom: 12px; border-bottom: 1px solid var(--border); margin-bottom: 20px; }

        /* ── Pagination ────────────────────────────────────────────────── */
        .pagination { display: flex; align-items: center; gap: 4px; }
        .page-link {
            min-width: 32px; height: 32px;
            display: grid; place-items: center;
            border-radius: 6px;
            font-size: 13px;
            color: var(--text-secondary);
            text-decoration: none;
            border: 1px solid transparent;
            padding: 0 6px;
            transition: all 0.15s;
        }
        .page-link:hover { background: var(--bg-elevated); color: var(--text-primary); }
        .page-link.active { background: var(--accent-glow); color: var(--accent); border-color: rgba(0,212,255,0.25); }
        .page-link.disabled { opacity: 0.4; pointer-events: none; }

        /* ── Alerts ────────────────────────────────────────────────────── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius);
            border-left: 3px solid;
            margin-bottom: 20px;
            font-size: 13.5px;
        }
        .alert-success { background: rgba(0,229,160,0.08); border-color: var(--green); color: var(--green); }
        .alert-error   { background: rgba(255,77,109,0.08); border-color: var(--red);   color: var(--red); }
        .alert-warning { background: rgba(255,209,102,0.08); border-color: var(--yellow); color: var(--yellow); }
        .alert-info    { background: rgba(0,212,255,0.08); border-color: var(--accent); color: var(--accent); }

        /* ── Modal ─────────────────────────────────────────────────────── */
        .modal-backdrop {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 540px;
            box-shadow: var(--shadow-md);
            animation: modalIn 0.2s ease;
        }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.96) translateY(8px); } }
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }
        .modal-title { font-size: 16px; font-weight: 600; }
        .modal-body { padding: 24px; }
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
        }

        /* ── Search Modal ──────────────────────────────────────────────── */
        .search-modal { max-width: 620px; }
        .search-modal-input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            font-size: 17px;
            color: var(--text-primary);
            font-family: inherit;
            padding: 6px 0;
        }
        .search-modal-input::placeholder { color: var(--text-muted); }
        .search-results-group { margin-bottom: 16px; }
        .search-results-group-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); padding: 6px 0; margin-bottom: 4px; }
        .search-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: var(--radius);
            cursor: pointer;
            text-decoration: none;
            color: var(--text-primary);
            transition: background 0.1s;
        }
        .search-result-item:hover, .search-result-item.selected { background: var(--bg-elevated); }
        .search-result-icon { width: 32px; height: 32px; border-radius: 7px; background: var(--bg-elevated); display: grid; place-items: center; color: var(--accent); flex-shrink: 0; }
        .search-result-name { font-size: 14px; font-weight: 500; }
        .search-result-sub { font-size: 12px; color: var(--text-muted); }

        /* ── Timeline ──────────────────────────────────────────────────── */
        .timeline { position: relative; padding-left: 28px; }
        .timeline::before { content: ''; position: absolute; left: 8px; top: 0; bottom: 0; width: 1px; background: var(--border); }
        .timeline-item { position: relative; margin-bottom: 20px; }
        .timeline-dot { position: absolute; left: -24px; top: 4px; width: 10px; height: 10px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--accent); }
        .timeline-time { font-size: 11.5px; color: var(--text-muted); margin-bottom: 3px; font-family: var(--font-mono); }
        .timeline-content { font-size: 13.5px; }

        /* ── Empty State ───────────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-state-icon {
            width: 56px; height: 56px;
            background: var(--bg-elevated);
            border-radius: 16px;
            display: grid; place-items: center;
            margin: 0 auto 16px;
            color: var(--text-muted);
        }
        .empty-state-title { font-size: 15px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px; }
        .empty-state-text { font-size: 13.5px; }

        /* ── Utilities ─────────────────────────────────────────────────── */
        .mono { font-family: var(--font-mono); }
        .text-accent { color: var(--accent); }
        .text-green  { color: var(--green); }
        .text-red    { color: var(--red); }
        .text-yellow { color: var(--yellow); }
        .text-muted  { color: var(--text-muted); }
        .text-secondary { color: var(--text-secondary); }
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .w-full { width: 100%; }
        .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .divider { border: none; border-top: 1px solid var(--border); margin: 20px 0; }
        .color-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        /* ── Animations ────────────────────────────────────────────────── */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .fade-up { animation: fadeUp 0.3s ease both; }
        .fade-up-1 { animation-delay: 0.05s; }
        .fade-up-2 { animation-delay: 0.10s; }
        .fade-up-3 { animation-delay: 0.15s; }
        .fade-up-4 { animation-delay: 0.20s; }

        @media (max-width: 1024px) {
            .sidebar { display: none; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .page-content { padding: 20px 16px; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>

    @stack('styles')
</head>
<body>
<div class="app-shell">

    {{-- ── Sidebar ────────────────────────────────────────────────────── --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8h10M7 11h6"/></svg>
            </div>
            <span class="sidebar-brand-name">AssetFlow</span>
        </div>

        @php $user = auth()->user(); @endphp

        @if($user->isAdmin() || $user->isTechnician())
        <div class="sidebar-section">
            <div class="sidebar-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="nav-icon"></i> Dashboard
            </a>
            <a href="{{ route('admin.search.index') }}" class="nav-item {{ request()->routeIs('admin.search.*') ? 'active' : '' }}">
                <i data-lucide="search" class="nav-icon"></i> Global Search
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Inventory</div>
            <a href="{{ route('admin.assets.index') }}" class="nav-item {{ request()->routeIs('admin.assets.*') ? 'active' : '' }}">
                <i data-lucide="monitor" class="nav-icon"></i> Assets
            </a>
            <a href="{{ route('admin.asset-categories.index') }}" class="nav-item {{ request()->routeIs('admin.asset-categories.*') ? 'active' : '' }}">
                <i data-lucide="folder-open" class="nav-icon"></i> Categories
            </a>
            <a href="{{ route('admin.stock-statuses.index') }}" class="nav-item {{ request()->routeIs('admin.stock-statuses.*') ? 'active' : '' }}">
                <i data-lucide="tag" class="nav-icon"></i> Stock Statuses
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Management</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i data-lucide="users" class="nav-icon"></i> Users
            </a>
            <a href="{{ route('admin.vendors.index') }}" class="nav-item {{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}">
                <i data-lucide="building-2" class="nav-icon"></i> Vendors
            </a>
            <a href="{{ route('admin.locations.index') }}" class="nav-item {{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
                <i data-lucide="map-pin" class="nav-icon"></i> Locations
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">System</div>
            <a href="{{ route('admin.audit-log.index') }}" class="nav-item {{ request()->routeIs('admin.audit-log.*') ? 'active' : '' }}">
                <i data-lucide="shield-check" class="nav-icon"></i> Audit Log
            </a>
        </div>
        @else
        <div class="sidebar-section">
            <div class="sidebar-section-label">My Portal</div>
            <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="nav-icon"></i> My Dashboard
            </a>
            <a href="{{ route('user.assets.index') }}" class="nav-item {{ request()->routeIs('user.assets.*') ? 'active' : '' }}">
                <i data-lucide="monitor" class="nav-icon"></i> My Assets
            </a>
            <a href="{{ route('user.tickets.index') }}" class="nav-item {{ request()->routeIs('user.tickets.*') ? 'active' : '' }}">
                <i data-lucide="ticket" class="nav-icon"></i> My Tickets
            </a>
        </div>
        @endif

        <div class="sidebar-footer">
            <div class="user-chip" x-data="{ open: false }" @click="open = !open">
                <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                <div class="user-info">
                    <div class="user-name">{{ $user->name }}</div>
                    <div class="user-role">{{ $user->roles->first()?->name ?? 'User' }}</div>
                </div>
                <i data-lucide="chevron-up-down" style="width:14px;height:14px;color:var(--text-muted);"></i>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm w-full" style="justify-content:center;">
                    <i data-lucide="log-out"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main ────────────────────────────────────────────────────────── --}}
    <div class="main-area">

        {{-- Topbar --}}
        <header class="topbar">
            {{-- Breadcrumb --}}
            <div class="topbar-breadcrumb">
                <span>@yield('breadcrumb-root', 'AssetFlow')</span>
                @hasSection('breadcrumb')
                <span class="crumb-sep">/</span>
                <span class="crumb-active">@yield('breadcrumb')</span>
                @endif
            </div>

            <div class="topbar-spacer"></div>

            {{-- Search bar (opens modal) --}}
            <div class="topbar-search" x-data>
                <i data-lucide="search" class="topbar-search-icon"></i>
                <input type="text" placeholder="Quick search..." readonly @click="$dispatch('open-search')" class="cursor-pointer">
                <span class="topbar-search-kbd">⌘K</span>
            </div>

            {{-- Notification button --}}
            <div class="topbar-btn">
                <i data-lucide="bell" style="width:16px;height:16px;"></i>
                <span class="topbar-notif-dot"></span>
            </div>

            {{-- Help --}}
            <div class="topbar-btn">
                <i data-lucide="circle-help" style="width:16px;height:16px;"></i>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div style="padding: 0 28px;" id="flash-container">
            @if(session('success'))
            <div class="alert alert-success fade-up" style="margin-top:16px;">
                <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:1px;"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-error fade-up" style="margin-top:16px;">
                <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:1px;"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="page-content">
            @yield('content')
        </main>
    </div>
</div>

{{-- ── Global Search Modal ────────────────────────────────────────────── --}}
<div x-data="searchModal()" x-show="open" @open-search.window="open = true" @keydown.escape.window="open = false" class="modal-backdrop" style="display:none;" @click.self="open = false">
    <div class="modal search-modal" @click.stop>
        <div class="modal-header" style="border-bottom:1px solid var(--border); padding:16px 20px;">
            <div style="display:flex;align-items:center;gap:10px;width:100%;">
                <i data-lucide="search" style="width:18px;height:18px;color:var(--text-muted);flex-shrink:0;"></i>
                <input type="text" class="search-modal-input" placeholder="Search assets, users, vendors..." x-model="query" @input.debounce.300ms="search()" x-ref="searchInput" @keydown.arrow-down.prevent="moveDown()" @keydown.arrow-up.prevent="moveUp()" @keydown.enter.prevent="openSelected()">
                <kbd style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:4px;padding:2px 6px;font-size:11px;color:var(--text-muted);font-family:var(--font-mono);flex-shrink:0;">ESC</kbd>
            </div>
        </div>
        <div class="modal-body" style="min-height:200px;max-height:480px;overflow-y:auto;padding:12px 16px;">
            <template x-if="loading">
                <div style="text-align:center;padding:40px;color:var(--text-muted);">
                    <i data-lucide="loader-circle" style="width:24px;height:24px;animation:spin 1s linear infinite;"></i>
                </div>
            </template>
            <template x-if="!loading && query.length > 1">
                <div>
                    <template x-for="(group, groupName) in results" :key="groupName">
                        <div class="search-results-group" x-show="group.length > 0">
                            <div class="search-results-group-label" x-text="groupName"></div>
                            <template x-for="(item, idx) in group" :key="item.id">
                                <a :href="item.url" class="search-result-item" :class="{ selected: selectedIndex === getFlatIndex(groupName, idx) }">
                                    <div class="search-result-icon">
                                        <i :data-lucide="getIcon(item.type)" style="width:15px;height:15px;"></i>
                                    </div>
                                    <div>
                                        <div class="search-result-name" x-text="item.label"></div>
                                        <div class="search-result-sub" x-text="item.sublabel"></div>
                                    </div>
                                    <template x-if="item.badge">
                                        <span class="badge badge-cyan" style="margin-left:auto;" x-text="item.badge"></span>
                                    </template>
                                </a>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="!loading && query.length <= 1">
                <div class="empty-state" style="padding:32px 16px;">
                    <i data-lucide="search" style="width:28px;height:28px;color:var(--text-muted);display:block;margin:0 auto 8px;"></i>
                    <div style="color:var(--text-muted);font-size:13.5px;">Type to search across assets, users, vendors…</div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
lucide.createIcons();

// Auto-dismiss flash after 4s
setTimeout(() => {
    const fc = document.getElementById('flash-container');
    if (fc) fc.style.display = 'none';
}, 4000);

// Cmd+K / Ctrl+K to open search
document.addEventListener('keydown', e => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        window.dispatchEvent(new CustomEvent('open-search'));
    }
});

function searchModal() {
    return {
        open: false,
        query: '',
        results: {},
        loading: false,
        selectedIndex: -1,
        get flatItems() {
            return Object.values(this.results).flat();
        },
        getFlatIndex(group, idx) {
            let offset = 0;
            for (const [g, items] of Object.entries(this.results)) {
                if (g === group) return offset + idx;
                offset += items.length;
            }
            return -1;
        },
        getIcon(type) {
            return { asset: 'monitor', user: 'user', category: 'folder', vendor: 'building-2' }[type] || 'search';
        },
        async search() {
            if (this.query.length < 2) { this.results = {}; return; }
            this.loading = true;
            try {
                const r = await fetch("{{ route('admin.search.quick') }}"+`?q=${encodeURIComponent(this.query)}`);
                const data = await r.json();
                this.results = data.results || {};
                this.$nextTick(() => lucide.createIcons());
            } finally { this.loading = false; }
        },
        moveDown() { if (this.selectedIndex < this.flatItems.length - 1) this.selectedIndex++; },
        moveUp()   { if (this.selectedIndex > 0) this.selectedIndex--; },
        openSelected() { const item = this.flatItems[this.selectedIndex]; if (item) window.location = item.url; },
        init() {
            this.$watch('open', v => { if (v) this.$nextTick(() => { this.$refs.searchInput?.focus(); lucide.createIcons(); }); });
        }
    };
}
</script>

@stack('scripts')
</body>
</html>
