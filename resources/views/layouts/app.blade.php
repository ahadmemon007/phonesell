<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Mobile Sell'))</title>
    <meta name="description" content="@yield('meta_description', 'Sell your old mobile phone at the best value with free doorstep pickup.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <style>
        :root {
            --primary: #0b8f86;
            --primary-dark: #076d67;
            --accent: #ff5a5f;
            --ink: #17212b;
            --muted: #64748b;
            --border: #dbe5e5;
            --surface: #ffffff;
            --background: #f4f8f7;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; color: var(--ink); background: var(--background); font-family: Arial, sans-serif; }
        a { color: inherit; }
        .topbar { background: #fff; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 20; }
        .topbar-inner { max-width: 1180px; margin: auto; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 800; font-size: 20px; color: var(--primary-dark); }
        .brand-mark { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, var(--primary), #2bd3c4); display: grid; place-items: center; color: #fff; }
        .nav { display: flex; align-items: center; gap: 18px; font-size: 14px; }
        .nav a { text-decoration: none; color: #334155; }
        .nav a:hover { color: var(--primary-dark); }
        .nav .button { background: var(--primary); color: #fff; padding: 9px 14px; border-radius: 8px; }
        .shell { max-width: 1180px; margin: auto; padding: 28px 20px 60px; }
        .admin-shell { display: grid; grid-template-columns: 230px minmax(0, 1fr); gap: 24px; }
        .sidebar { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 16px; height: fit-content; position: sticky; top: 90px; }
        .sidebar-title { margin: 0 0 12px; font-size: 13px; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; }
        .sidebar a { display: block; padding: 9px 10px; border-radius: 8px; text-decoration: none; font-size: 14px; }
        .sidebar a:hover { background: #eef8f6; color: var(--primary-dark); }
        .breadcrumb { color: var(--muted); font-size: 13px; margin-bottom: 16px; }
        .breadcrumb a { text-decoration: none; }
        .page-hero { background: linear-gradient(135deg, #093f3b, #0b8f86); color: #fff; border-radius: 18px; padding: 34px; margin-bottom: 24px; }
        .page-hero .eyebrow { font-size: 12px; text-transform: uppercase; letter-spacing: .12em; opacity: .75; }
        .page-hero h1 { margin: 10px 0 8px; font-size: clamp(28px, 5vw, 46px); }
        .page-hero p { margin: 0; max-width: 760px; line-height: 1.65; opacity: .92; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .card { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
        .card h2, .card h3 { margin-top: 0; }
        .card p { color: var(--muted); line-height: 1.55; }
        .status { display: inline-flex; align-items: center; gap: 7px; padding: 6px 10px; border-radius: 999px; background: #e7f7f4; color: var(--primary-dark); font-size: 12px; font-weight: 700; }
        .status::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--primary); }
        .route-code { display: block; padding: 12px; border-radius: 8px; background: #f8fafc; border: 1px solid var(--border); overflow-wrap: anywhere; font-family: Consolas, monospace; font-size: 13px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
        .button { display: inline-flex; align-items: center; justify-content: center; padding: 11px 16px; border: 0; border-radius: 8px; background: var(--primary); color: #fff; text-decoration: none; font-weight: 700; cursor: pointer; }
        .button.secondary { background: #fff; color: var(--primary-dark); border: 1px solid var(--border); }
        .footer { border-top: 1px solid var(--border); background: #fff; padding: 24px 20px; color: var(--muted); font-size: 13px; }
        .footer-inner { max-width: 1180px; margin: auto; display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        @media (max-width: 820px) {
            .nav a:not(.button) { display: none; }
            .admin-shell { grid-template-columns: 1fr; }
            .sidebar { position: static; display: flex; gap: 8px; overflow-x: auto; }
            .sidebar-title { display: none; }
            .sidebar a { white-space: nowrap; }
            .grid { grid-template-columns: 1fr; }
            .page-hero { padding: 24px; }
        }
    </style>
</head>
<body>
    @php
        $isAdmin = request()->is('admin') || request()->is('admin/*');
    @endphp
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark">MS</span>
                <span>Mobile Sell</span>
            </a>
            <nav class="nav" aria-label="Main navigation">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/sell-old-mobile-phone') }}">Sell Phone</a>
                <a href="{{ url('/sell-old-mobile-phone/brands') }}">Brands</a>
                <a href="{{ url('/account') }}">My Account</a>
                <a class="button" href="{{ url('/admin') }}">Admin</a>
            </nav>
        </div>
    </header>

    <main class="shell">
        @if ($isAdmin)
            <div class="admin-shell">
                <aside class="sidebar" aria-label="Admin navigation">
                    <p class="sidebar-title">Admin Menu</p>
                    <a href="{{ url('/admin') }}">Dashboard</a>
                    <a href="{{ url('/admin/catalog/brands') }}">Catalog</a>
                    <a href="{{ url('/admin/pricing/versions') }}">Pricing</a>
                    <a href="{{ url('/admin/orders') }}">Orders</a>
                    <a href="{{ url('/admin/pickups') }}">Pickups</a>
                    <a href="{{ url('/admin/finance') }}">Finance</a>
                    <a href="{{ url('/admin/customers') }}">Customers</a>
                    <a href="{{ url('/admin/reports') }}">Reports</a>
                    <a href="{{ url('/admin/settings/general') }}">Settings</a>
                </aside>
                <section>@yield('content')</section>
            </div>
        @else
            @yield('content')
        @endif
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <span>Mobile Sell Laravel Application</span>
            <span>Complete page inventory implementation</span>
        </div>
    </footer>
</body>
</html>
