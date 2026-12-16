<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Queen Cake — Sistem Pemesanan & Produksi')</title>
    <style>
        :root {
            --bg: #FFF8FA;
            --card: #FFFFFF;
            --text: #3B1A26;
            --muted: #7A5261;
            --border: #F7DCE3;
            --plum: #5A2338;
            --primary: #D94E78;
            --primary-dark: #BE3B63;
            --primary-soft: #FCE7EE;
            --teal: #1E7E48;
            --teal-soft: #E6F6EC;
            --amber: #9C6214;
            --amber-soft: #FEF5E2;
            --red: #B8325C;
            --red-soft: #FCE7EE;
            --blue: #B8325C;
            --blue-soft: #FCE7EE;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .topbar {
            background: #5A2338;
            color: #FFFFFF;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 20;
            box-shadow: 0 3px 12px rgba(90, 35, 56, .16);
        }
        .topbar-inner {
            max-width: 1220px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 60px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand {
            font-weight: 800;
            font-size: 18px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .brand small {
            font-weight: 500;
            font-size: 12px;
            color: #f9a8d4;
        }
        .nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .nav a, .nav button {
            color: #e2e8f0;
            font-size: 13.5px;
            font-weight: 600;
            padding: 7px 12px;
            border-radius: 6px;
            border: none;
            background: transparent;
            cursor: pointer;
            text-decoration: none;
        }
        .nav a:hover, .nav button:hover, .nav a.active {
            background: rgba(255, 255, 255, .14);
            color: #fff;
            text-decoration: none;
        }
        .nav .btn-accent {
            background: #D94E78;
            color: #FFFFFF;
            border-radius: 10px;
            padding: 7px 14px;
        }
        .nav .btn-accent:hover {
            background: #BE3B63;
        }
        .container {
            max-width: 1220px;
            margin: 24px auto;
            padding: 0 20px 48px;
        }
        .grid { display: grid; gap: 18px; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); }
        .grid-3 { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .grid-4 { grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 8px 24px -8px rgba(90, 35, 56, .08), 0 2px 8px -2px rgba(217, 78, 120, .05);
        }
        .card h2, .card h3 { margin-top: 0; color: var(--plum); }
        .kpi-val { font-size: 26px; font-weight: 800; color: var(--plum); margin: 4px 0; font-variant-numeric: tabular-nums; }
        .kpi-lbl { font-size: 12.5px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .4px; }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--teal-soft); border-color: #CBEBD7; color: var(--teal); }
        .alert-danger { background: var(--red-soft); border-color: #F5CEDB; color: var(--red); }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .badge-blue { background: #FCE7EE; color: #B8325C; border: 1px solid #F5CEDB; }
        .badge-teal { background: #E6F6EC; color: #1E7E48; border: 1px solid #CBEBD7; }
        .badge-amber { background: var(--amber-soft); color: var(--amber); border: 1px solid #F6E0B5; }
        .badge-red { background: #FCE7EE; color: #B8325C; border: 1px solid #F5CEDB; }
        .badge-pink { background: #FCE7EE; color: #B8325C; border: 1px solid #F5CEDB; }
        .badge-slate { background: #FDF2F6; color: #5A2338; border: 1px solid #F7DCE3; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        th, td {
            text-align: left;
            padding: 11px 10px;
            border-bottom: 1px solid #FAEAEE;
            vertical-align: middle;
        }
        th {
            background: #FDF2F6;
            font-weight: 700;
            color: #5A2338;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .35px;
            border-bottom: 1px solid #F7DCE3;
        }
        .table-wrap { overflow-x: auto; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: background-color .15s ease, border-color .15s ease, transform .15s ease;
        }
        .btn:hover { text-decoration: none; }
        .btn-sm { padding: 6px 11px; font-size: 12px; border-radius: 9px; }
        .btn-primary { background: #D94E78; color: #FFFFFF; }
        .btn-primary:hover { background: #BE3B63; color: #FFFFFF; }
        .btn-teal { background: #1E7E48; color: #FFFFFF; }
        .btn-teal:hover { background: #166538; color: #FFFFFF; }
        .btn-amber { background: #d97706; color: #fff; }
        .btn-danger { background: #B8325C; color: #fff; }
        .btn-outline { background: #FFFFFF; border-color: #F5CEDB; color: #5A2338; }
        .btn-outline:hover { background: #FFF0F5; border-color: #D94E78; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #5A2338; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"],
        input[type="date"], input[type="datetime-local"], select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #EED1DA;
            border-radius: 10px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: #FFFFFF;
        }
        input:focus, select:focus, textarea:focus {
            outline: 2px solid rgba(217, 78, 120, .25);
            border-color: #D94E78;
        }
        .form-row { margin-bottom: 12px; }
        .text-muted { color: var(--muted); font-size: 13px; }
        .text-right { text-align: right; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 14px; }
        .mb-3 { margin-bottom: 14px; }
    </style>
    @stack('styles')
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('katalog.index') }}" class="brand">
                Queen Cake
            </a>
            <nav class="nav">
                <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'active' : '' }}">Katalog &amp; Pesan</a>
                <a href="{{ route('pesanan.lacak') }}" class="{{ request()->routeIs('pesanan.lacak') ? 'active' : '' }}">Lacak Pesanan</a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">Pesanan</a>
                        <a href="{{ route('admin.produksi.index') }}" class="{{ request()->routeIs('admin.produksi.*') ? 'active' : '' }}">Produksi &amp; Stok</a>
                        <a href="{{ route('admin.katalog.index') }}" class="{{ request()->routeIs('admin.katalog.*') ? 'active' : '' }}">Kelola Kue</a>
                        <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">Laporan</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit">Keluar ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-accent">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan input:</strong>
                <ul style="margin:6px 0 0 18px; padding:0;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
