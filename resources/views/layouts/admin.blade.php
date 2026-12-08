<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Atelier | ZYRA')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/zyra.css">
    <style>
        .admin-shell {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
            background-color: var(--ivory);
        }
        .admin-sidebar {
            background-color: var(--white);
            border-right: 1px solid var(--border);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .admin-nav {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            margin-top: 2.5rem;
        }
        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.78rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            border: 1px solid transparent;
            color: var(--grey);
            transition: all 0.25s ease;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            color: var(--black);
            background-color: var(--ivory);
            border-color: var(--gold);
        }
        .admin-main {
            padding: clamp(1.5rem, 3.5vw, 3rem);
            overflow-x: auto;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border: 1px solid var(--border);
            font-size: 0.86rem;
        }
        .admin-table th {
            text-align: left;
            padding: 0.9rem 1rem;
            font-size: 0.68rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--grey);
            border-bottom: 1px solid var(--border);
            background: var(--ivory);
        }
        .admin-table td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        @media (max-width: 1024px) {
            .admin-shell { grid-template-columns: 1fr; }
            .admin-sidebar { border-right: none; border-bottom: 1px solid var(--border); padding: 1.25rem; }
            .admin-nav { flex-direction: row; flex-wrap: wrap; margin-top: 1rem; }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div>
                <a href="{{ route('home') }}" class="brand-logo" style="font-size: 1.55rem;">
                    ZYRA<span class="brand-dot"></span>
                </a>
                <div class="eyebrow" style="font-size: 0.62rem; margin-top: 0.35rem;">Maison Administration</div>

                <ul class="admin-nav">
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i> Overview</a></li>
                    <li><a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}"><i data-lucide="package" style="width:16px;height:16px;"></i> Products</a></li>
                    <li><a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}"><i data-lucide="shopping-bag" style="width:16px;height:16px;"></i> Orders</a></li>
                    <li><a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers') ? 'active' : '' }}"><i data-lucide="users" style="width:16px;height:16px;"></i> Clients</a></li>
                    <li><a href="{{ route('admin.email.preview') }}" target="_blank"><i data-lucide="mail" style="width:16px;height:16px;"></i> Email Template</a></li>
                </ul>
            </div>

            <div style="padding-top: 1.5rem; border-top: 1px solid var(--border); display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="{{ route('home') }}" style="font-size: 0.76rem; letter-spacing: 0.14em; text-transform: uppercase;">← View Storefront</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="font-size: 0.76rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--grey);">Sign Out</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            @if(session('success'))
                <div style="padding: 0.85rem 1.25rem; border: 1px solid var(--gold); background: var(--white); margin-bottom: 1.5rem; font-size: 0.86rem;">
                    {{ session('success') }}
                </div>
            @endif

            @yield('admin_content')
        </main>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
</body>
</html>
