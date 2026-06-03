<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body { margin: 0; background: #f6f7f9; color: #20242a; }
        header { background: #ffffff; border-bottom: 1px solid #dfe3e8; }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 20px; }
        nav { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: space-between; }
        nav a { color: #2f5e4e; text-decoration: none; font-weight: 700; padding: 8px 10px; border-radius: 6px; }
        nav a:hover { background: #e7f1ec; }
        h1 { margin: 0 0 16px; font-size: 28px; }
        h2 { margin: 0 0 12px; font-size: 18px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .card { background: #ffffff; border: 1px solid #dfe3e8; border-radius: 8px; padding: 16px; }
        .muted { color: #6a717c; }
        table { width: 100%; border-collapse: collapse; background: #ffffff; border: 1px solid #dfe3e8; border-radius: 8px; overflow: hidden; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e7eaee; text-align: left; vertical-align: top; }
        th { background: #eef2f4; font-size: 13px; text-transform: uppercase; letter-spacing: .02em; }
        tr:last-child td { border-bottom: 0; }
        input, select, textarea { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #cbd3da; border-radius: 6px; font: inherit; background: #fff; }
        textarea { min-height: 84px; resize: vertical; }
        label { display: grid; gap: 6px; font-weight: 700; font-size: 13px; }
        button, .button { border: 0; background: #2f5e4e; color: #fff; padding: 10px 14px; border-radius: 6px; font-weight: 800; cursor: pointer; text-decoration: none; display: inline-block; }
        button.secondary, .button.secondary { background: #44505c; }
        .notice { padding: 10px 12px; border-radius: 6px; background: #e7f1ec; margin-bottom: 14px; }
        .error { padding: 10px 12px; border-radius: 6px; background: #fde8e8; margin-bottom: 14px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 999px; background: #edf0f2; font-size: 12px; font-weight: 800; }
        .badge.warn { background: #fff1cc; color: #7a5200; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: end; }
        @media print { header, form, .no-print { display: none !important; } body { background: #fff; } .wrap { max-width: none; } }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <nav>
                <strong>{{ config('app.name') }} / {{ config('app.service_name') }}</strong>
                <span>
                    <a href="{{ route('inventory.index') }}">Pencatatan</a>
                    <a href="{{ route('reports.index') }}">Cetak Laporan</a>
                    <a href="{{ route('chat.index') }}">Notifikasi & Chat</a>
                </span>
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
