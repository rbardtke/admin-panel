<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — {{ config('app.name') }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Tahoma, Arial, Helvetica, sans-serif;
            font-size: 13px;
            background: #0d0d18;
            color: #ccc;
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        #sidebar {
            width: 220px;
            min-height: 100vh;
            background: #12121f;
            border-right: 1px solid #1e1e33;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        #sidebar-header {
            padding: 20px 16px 14px;
            border-bottom: 1px solid #1e1e33;
        }

        #sidebar-header .brand {
            font-size: 15px;
            font-weight: bold;
            color: #f48406;
            letter-spacing: 0.5px;
        }

        #sidebar-header .subtitle {
            font-size: 10px;
            color: #555;
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        #sidebar nav {
            padding: 12px 0;
            flex: 1;
        }

        #sidebar nav .nav-section {
            font-size: 10px;
            color: #444;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 16px 4px;
        }

        #sidebar nav a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            color: #999;
            text-decoration: none;
            font-size: 12px;
            transition: background 0.15s, color 0.15s;
        }

        #sidebar nav a:hover { background: #1a1a2e; color: #ddd; }
        #sidebar nav a.active { background: #1e1e3a; color: #f0a030; border-left: 3px solid #f48406; padding-left: 13px; }

        #sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid #1e1e33;
            font-size: 11px;
            color: #444;
        }

        #sidebar-footer a { color: #666; text-decoration: none; }
        #sidebar-footer a:hover { color: #999; }

        /* ── Main content ── */
        #main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        #topbar {
            background: #12121f;
            border-bottom: 1px solid #1e1e33;
            padding: 0 24px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #topbar .page-title {
            font-size: 14px;
            font-weight: bold;
            color: #ddd;
        }

        #topbar .topbar-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            font-size: 11px;
            color: #666;
        }

        #topbar .topbar-actions a {
            color: #888;
            text-decoration: none;
        }

        #topbar .topbar-actions a:hover { color: #ccc; }

        #content {
            padding: 24px;
            flex: 1;
        }

        /* ── Alerts ── */
        .alert {
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 12px;
        }
        .alert-success { background: #1a3a1a; color: #80c880; border: 1px solid #2d5a2d; }
        .alert-error   { background: #3a1a1a; color: #c88080; border: 1px solid #5a2d2d; }

        /* ── Cards ── */
        .card {
            background: #12121f;
            border: 1px solid #1e1e33;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .card-header {
            padding: 12px 16px;
            border-bottom: 1px solid #1e1e33;
            font-size: 12px;
            font-weight: bold;
            color: #bbb;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-body { padding: 16px; }

        /* ── Stat grid ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-box {
            background: #12121f;
            border: 1px solid #1e1e33;
            border-radius: 6px;
            padding: 14px 16px;
        }

        .stat-box .label { font-size: 10px; color: #555; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 6px; }
        .stat-box .value { font-size: 22px; font-weight: bold; color: #f0a030; }
        .stat-box .sub   { font-size: 11px; color: #666; margin-top: 2px; }

        /* ── Forms ── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 24px;
        }

        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 11px; color: #888; margin-bottom: 5px; }
        .form-group input[type=text],
        .form-group input[type=number],
        .form-group select,
        .form-group textarea {
            width: 100%;
            background: #0d0d18;
            border: 1px solid #2a2a42;
            color: #ccc;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-family: inherit;
        }
        .form-group textarea { min-height: 180px; resize: vertical; }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f48406;
        }

        .form-section-title {
            font-size: 11px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 12px 0 6px;
            border-bottom: 1px solid #1a1a2e;
            margin-bottom: 12px;
            grid-column: 1 / -1;
        }

        .btn {
            display: inline-block;
            padding: 7px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-family: inherit;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary { background: #f48406; color: #000; font-weight: bold; }
        .btn-primary:hover { background: #ffaa30; }
        .btn-secondary { background: #2a2a42; color: #bbb; }
        .btn-secondary:hover { background: #3a3a5a; color: #ddd; }
        .btn-danger { background: #7a2020; color: #f0a0a0; }
        .btn-danger:hover { background: #9a2a2a; }
        .btn-success { background: #207a20; color: #a0f0a0; }
        .btn-success:hover { background: #2a9a2a; }
        .btn-sm { padding: 4px 12px; font-size: 11px; }

        /* ── Tabs ── */
        .tabs { display: flex; border-bottom: 1px solid #1e1e33; margin-bottom: 20px; }
        .tab {
            padding: 8px 16px;
            cursor: pointer;
            font-size: 12px;
            color: #777;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            text-decoration: none;
        }
        .tab:hover { color: #bbb; }
        .tab.active { color: #f0a030; border-bottom-color: #f48406; }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* ── Table ── */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        table.data-table th {
            padding: 8px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #666;
            border-bottom: 1px solid #1e1e33;
        }
        table.data-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #16162a;
            vertical-align: middle;
        }
        table.data-table tr:last-child td { border-bottom: none; }
        table.data-table tr:hover td { background: #14142a; }

        /* ── Checkbox toggle ── */
        .toggle-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 12px;
            color: #bbb;
        }
    </style>
</head>
<body>

<aside id="sidebar">
    <div id="sidebar-header">
        <div class="brand">{{ config('app.name') }}</div>
        <div class="subtitle">Admin Panel</div>
    </div>
    <nav>
        <div class="nav-section">Overview</div>
        <a href="{{ route('admin-panel.dashboard') }}" class="{{ request()->routeIs('admin-panel.dashboard') ? 'active' : '' }}">
            &#9632; Dashboard
        </a>

        <div class="nav-section">Settings</div>
        <a href="{{ route('admin-panel.server-settings') }}" class="{{ request()->routeIs('admin-panel.server-settings') ? 'active' : '' }}">
            &#9632; Server Settings
        </a>
        <a href="{{ route('admin-panel.rules') }}" class="{{ request()->routeIs('admin-panel.rules') ? 'active' : '' }}">
            &#9632; Rules &amp; Legal
        </a>

        <div class="nav-section">Tools</div>
        <a href="{{ route('admin-panel.developer-shortcuts') }}" class="{{ request()->routeIs('admin-panel.developer-shortcuts') ? 'active' : '' }}">
            &#9632; Developer Shortcuts
        </a>

        <div class="nav-section">Core Admin</div>
        <a href="{{ route('admin.modules.index') }}">&#9632; Modules</a>
        <a href="{{ route('admin.serversettings.index') }}">&#9632; Classic Admin</a>
    </nav>
    <div id="sidebar-footer">
        <a href="{{ route('overview.index') }}">&#8592; Back to game</a>
    </div>
</aside>

<div id="main">
    <div id="topbar">
        <div class="page-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-actions">
            Logged in as <strong style="color:#f0a030; margin-left:4px;">{{ auth()->user()->username ?? '—' }}</strong>
        </div>
    </div>

    <div id="content">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>
