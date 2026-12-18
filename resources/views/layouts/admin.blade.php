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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/zyra.css">
    <style>
        .admin-shell { display: grid; grid-template-columns: 265px 1fr; min-height: 100vh; background-color: var(--ivory); }
        .admin-sidebar { background-color: var(--white); border-right: 1px solid var(--border); padding: 1.75rem 1.25rem; display: flex; flex-direction: column; justify-content: space-between; }
        .admin-nav { list-style: none; padding: 0; margin: 1.75rem 0 0; display: flex; flex-direction: column; gap: 0.3rem; }
        .admin-nav a { display: flex; align-items: center; gap: 0.65rem; padding: 0.6rem 0.85rem; font-size: 0.74rem; letter-spacing: 0.12em; text-transform: uppercase; border: 1px solid transparent; color: var(--grey); transition: all 0.25s ease; }
        .admin-nav a:hover, .admin-nav a.active { color: var(--black); background-color: var(--ivory); border-color: var(--gold); }
        .admin-main { padding: clamp(1.25rem, 3vw, 2.5rem); overflow-x: auto; }
        .admin-table { width: 100%; border-collapse: collapse; background: var(--white); border: 1px solid var(--border); font-size: 0.84rem; }
        .admin-table th { text-align: left; padding: 0.85rem 0.9rem; font-size: 0.66rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--grey); border-bottom: 1px solid var(--border); background: var(--ivory); }
        .admin-table td { padding: 0.85rem 0.9rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        @media (max-width: 1024px) {
            .admin-shell { grid-template-columns: 1fr; }
            .admin-sidebar { border-right: none; border-bottom: 1px solid var(--border); padding: 1rem; }
            .admin-nav { flex-direction: row; flex-wrap: wrap; margin-top: 1rem; }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div>
                <a href="{{ route('home') }}" class="brand-logo" style="display:inline-flex;align-items:center;"><img src="/images/zyra-logo.jpg" alt="Zyra" style="height: 34px; width: auto; mix-blend-mode: multiply;"></a>
                <div class="eyebrow" style="font-size: 0.62rem; margin-top: 0.35rem;">Maison Administration</div>

                <ul class="admin-nav">
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i> Overview</a></li>
                    <li><a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}"><i data-lucide="package" style="width:15px;height:15px;"></i> Products</a></li>
                    <li><a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}"><i data-lucide="shopping-bag" style="width:15px;height:15px;"></i> Orders &amp; Tracking</a></li>
                    <li><a href="{{ route('admin.cancellations') }}" class="{{ request()->routeIs('admin.cancellations') ? 'active' : '' }}"><i data-lucide="x-circle" style="width:15px;height:15px;"></i> Cancellations</a></li>
                    <li><a href="{{ route('admin.refunds') }}" class="{{ request()->routeIs('admin.refunds') ? 'active' : '' }}"><i data-lucide="rotate-ccw" style="width:15px;height:15px;"></i> Refunds</a></li>
                    <li><a href="{{ route('admin.popups') }}" class="{{ request()->routeIs('admin.popups') ? 'active' : '' }}"><i data-lucide="sparkles" style="width:15px;height:15px;"></i> Promo Pop-ups</a></li>
                    <li><a href="{{ route('admin.promo.leads') }}" class="{{ request()->routeIs('admin.promo.leads') ? 'active' : '' }}"><i data-lucide="user-plus" style="width:15px;height:15px;"></i> Promo Leads</a></li>
                    <li><a href="{{ route('admin.coupons') }}" class="{{ request()->routeIs('admin.coupons') ? 'active' : '' }}"><i data-lucide="ticket" style="width:15px;height:15px;"></i> Coupons</a></li>
                    <li><a href="{{ route('admin.abandoned.carts') }}" class="{{ request()->routeIs('admin.abandoned.carts') ? 'active' : '' }}"><i data-lucide="clock" style="width:15px;height:15px;"></i> Abandoned Carts</a></li>
                    <li><a href="{{ route('admin.whatsapp.settings') }}" class="{{ request()->routeIs('admin.whatsapp.settings') ? 'active' : '' }}"><i data-lucide="message-circle" style="width:15px;height:15px;"></i> WhatsApp API</a></li>
                    <li><a href="{{ route('admin.whatsapp.templates') }}" class="{{ request()->routeIs('admin.whatsapp.templates') ? 'active' : '' }}"><i data-lucide="file-text" style="width:15px;height:15px;"></i> WA Templates</a></li>
                    <li><a href="{{ route('admin.whatsapp.logs') }}" class="{{ request()->routeIs('admin.whatsapp.logs') ? 'active' : '' }}"><i data-lucide="activity" style="width:15px;height:15px;"></i> WA Logs</a></li>
                    <li><a href="{{ route('admin.countries') }}" class="{{ request()->routeIs('admin.countries') ? 'active' : '' }}"><i data-lucide="globe" style="width:15px;height:15px;"></i> Countries</a></li>
                    <li><a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers') ? 'active' : '' }}"><i data-lucide="users" style="width:15px;height:15px;"></i> Clients &amp; Consent</a></li>
                    <li><a href="{{ route('admin.email.preview') }}" target="_blank"><i data-lucide="mail" style="width:15px;height:15px;"></i> Email Template</a></li>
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
            @if($errors->any())
                <div style="padding: 0.85rem 1.25rem; border: 1px solid #9e3b3b; background: var(--white); color: #9e3b3b; margin-bottom: 1.5rem; font-size: 0.86rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('admin_content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
