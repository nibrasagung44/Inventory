<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            
            --primary: #2f5e4e;
            --primary-hover: #e7f1ec;
            --border: #dfe3e8;
            --bg: #f6f7f9;
            --surface: #fff;
            --text: #20242a;
            --muted: #6a717c;
            --secondary: #44505c;
            --warning-bg: #fff4d8;
            --warning-text: #7a4b00;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        /* Layout */
        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 20px;
        }

        header .wrap {
            padding-block: 14px;
        }

        main.wrap {
            display: grid;
            gap: 20px;
            padding-top: 24px;
        }

        .app-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            color: var(--text);
            font-weight: 800;
            text-decoration: none;
        }

        /* Nav items container */
        .nav-links {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Nav links + logout button */
        .nav-item {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            padding: 8px 10px;
            border-radius: 6px;
            background: none;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font: inherit;
            line-height: 1.2;
            white-space: nowrap;
        }

        .nav-item:hover,
        .nav-item.is-active {
            background: var(--primary-hover);
        }

        .nav-form {
            margin: 0;
        }

        /* Typography */
        h1 { margin: 0 0 16px; font-size: 28px; }
        h2 { margin: 0 0 12px; font-size: 18px; }

        .muted { color: var(--muted); }

        /* Cards & layout */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px;
        }

        .notification-item {
            border-top: 1px solid #e7eaee;
            padding: 12px 0;
        }

        .notification-item:first-of-type {
            border-top: none;
            padding-top: 0;
        }

        .auth-panel {
            max-width: 460px;
            margin: 40px auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            text-align: center;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e7eaee;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eef2f4;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        /* Form */
        input, select, textarea {
            width: 100%;
            max-width: 100%;
            padding: 10px;
            border: 1px solid #cbd3da;
            border-radius: 6px;
            font: inherit;
            background: var(--surface);
        }

        textarea {
            min-height: 84px;
            resize: vertical;
        }

        label {
            display: grid;
            gap: 6px;
            font-weight: 700;
            font-size: 13px;
        }

        /* Buttons */
        button:not(.nav-item),
        .button {
            background: var(--primary);
            color: #fff;
            padding: 10px 14px;
            border-radius: 6px;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            font: inherit;
            line-height: 1.2;
        }

        button:not(.nav-item):hover,
        .button:hover {
            filter: brightness(0.96);
        }

        button.secondary,
        .button.secondary {
            background: var(--secondary);
        }

        .google-button {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
        }

        /* Alerts */
        .notice {
            padding: 10px 12px;
            border-radius: 6px;
            background: var(--primary-hover);
        }

        .error {
            padding: 10px 12px;
            border-radius: 6px;
            background: #fde8e8;
        }

        /* Misc */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 999px;
            background: #edf0f2;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.2;
        }

        .badge.warn {
            background: var(--warning-bg);
            color: var(--warning-text);
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            margin-block: 12px;
        }

        form.actions {
            margin: 0;
        }

        .actions form {
            margin: 0;
        }

        .actions input,
        .actions select {
            width: auto;
            min-width: 96px;
            flex: 1 1 110px;
        }

        .actions button,
        .actions .button {
            flex: 0 0 auto;
        }

        main nav[role="navigation"] {
            display: grid;
            gap: 10px;
            color: var(--muted);
            font-size: 14px;
        }

        main nav[role="navigation"] > div:first-child {
            display: none;
        }

        main nav[role="navigation"] > div:last-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        main nav[role="navigation"] a,
        main nav[role="navigation"] span[aria-current] span,
        main nav[role="navigation"] span[aria-disabled] span {
            display: inline-flex;
            align-items: center;
            min-height: 36px;
            padding: 8px 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
        }

        main nav[role="navigation"] span[aria-current] span {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        main nav[role="navigation"] span[aria-disabled] span {
            color: var(--muted);
            background: #f1f3f5;
        }

        main nav[role="navigation"] svg {
            width: 20px;
            height: 20px;
        }

        @media (max-width: 720px) {
            .wrap {
                padding-inline: 14px;
            }

            .app-nav,
            .nav-links {
                align-items: stretch;
                width: 100%;
            }

            .nav-links {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .nav-item {
                white-space: normal;
            }
        }

        /* Print */
        @media print {
            header, form, .no-print { display: none !important; }
            body { background: #fff; }
            .wrap { max-width: none; }
        }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <nav class="app-nav" aria-label="Navigasi utama">
                <strong class="brand">{{ config('app.name') }} / {{ config('app.service_name') }}</strong>

                <div class="nav-links">
                    @auth
                        <a class="nav-item {{ request()->routeIs('inventory.*') ? 'is-active' : '' }}" href="{{ route('inventory.index') }}">Pencatatan</a>
                        <a class="nav-item {{ request()->routeIs('reports.*') ? 'is-active' : '' }}" href="{{ route('reports.index') }}">Cetak Laporan</a>
                        <a class="nav-item {{ request()->routeIs('payments.*') ? 'is-active' : '' }}" href="{{ route('payments.index') }}">Pembayaran</a>
                        <a class="nav-item {{ request()->routeIs('chat.*') ? 'is-active' : '' }}" href="{{ route('chat.index') }}">Notifikasi & Chat</a>

                        <form method="post" action="{{ route('logout') }}" class="nav-form">
                            @csrf
                            <button type="submit" class="nav-item">Keluar</button>
                        </form>
                    @else
                        <a class="nav-item" href="{{ route('login') }}">Masuk</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>
    <main class="wrap">
        @if (session('status'))
            <div class="notice">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
