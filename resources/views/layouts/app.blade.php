<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ZYRA | Premium Accessories')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Swiper & AOS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="/css/zyra.css">

    @stack('styles')
</head>
<body class="{{ View::hasSection('hide_chrome') ? '' : 'has-fixed-nav' }}">

    @unless(View::hasSection('hide_chrome'))
        <div class="fixed-nav-wrapper">
            <!-- Slim Announcement Bar -->
            <div class="announcement-bar">
                Complimentary Express Delivery on Orders Over $250 <span>·</span> The 2027 Atelier Collection
            </div>

            <!-- Minimal Luxury Navbar -->
            <header class="site-header">
        <div class="container navbar-inner">
            <!-- Left: Logo -->
            <a href="{{ route('home') }}" class="brand-logo" aria-label="ZYRA Home">
                ZYRA<span class="brand-dot"></span>
            </a>

            <!-- Center: Desktop Navigation -->
            <ul class="nav-center">
                <li class="nav-item">
                    <a href="{{ route('collections.show', 'men') }}" class="nav-link {{ request()->is('collections/men*') ? 'active' : '' }}">Men</a>
                    <div class="mega-menu">
                        <div class="container mega-grid">
                            <div>
                                <span class="eyebrow" style="margin-bottom: 1rem;">Men's Atelier</span>
                                <ul class="mega-links">
                                    <li><a href="{{ route('collections.show', 'men') }}">All Men's Accessories</a></li>
                                    @foreach($megaMenu['men'] as $cat)
                                        <li><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-cards">
                                @foreach($megaMenu['men'] as $cat)
                                    <a href="{{ route('category.show', $cat->slug) }}" class="mega-card">
                                        <div class="mega-card-img">
                                            <img src="{{ $cat->image }}" alt="{{ $cat->name }}">
                                        </div>
                                        <div class="mega-card-title">{{ $cat->name }}</div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="{{ route('collections.show', 'women') }}" class="nav-link {{ request()->is('collections/women*') ? 'active' : '' }}">Women</a>
                    <div class="mega-menu">
                        <div class="container mega-grid">
                            <div>
                                <span class="eyebrow" style="margin-bottom: 1rem;">Women's Atelier</span>
                                <ul class="mega-links">
                                    <li><a href="{{ route('collections.show', 'women') }}">All Women's Accessories</a></li>
                                    @foreach($megaMenu['women'] as $cat)
                                        <li><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-cards">
                                @foreach($megaMenu['women'] as $cat)
                                    <a href="{{ route('category.show', $cat->slug) }}" class="mega-card">
                                        <div class="mega-card-img">
                                            <img src="{{ $cat->image }}" alt="{{ $cat->name }}">
                                        </div>
                                        <div class="mega-card-title">{{ $cat->name }}</div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="{{ route('collections.show', 'unisex') }}" class="nav-link {{ request()->is('collections/unisex*') ? 'active' : '' }}">Unisex</a>
                    <div class="mega-menu">
                        <div class="container mega-grid">
                            <div>
                                <span class="eyebrow" style="margin-bottom: 1rem;">Unisex Objects</span>
                                <ul class="mega-links">
                                    <li><a href="{{ route('collections.show', 'unisex') }}">All Unisex Pieces</a></li>
                                    @foreach($megaMenu['unisex'] as $cat)
                                        <li><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-cards">
                                @foreach($megaMenu['unisex'] as $cat)
                                    <a href="{{ route('category.show', $cat->slug) }}" class="mega-card">
                                        <div class="mega-card-img">
                                            <img src="{{ $cat->image }}" alt="{{ $cat->name }}">
                                        </div>
                                        <div class="mega-card-title">{{ $cat->name }}</div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="{{ route('shop.index', ['filter' => 'new']) }}" class="nav-link {{ request('filter') === 'new' ? 'active' : '' }}">New Arrivals</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('shop.index') }}" class="nav-link {{ request()->routeIs('shop.index') && !request('filter') ? 'active' : '' }}">Collections</a>
                    <div class="mega-menu">
                        <div class="container mega-grid">
                            <div>
                                <span class="eyebrow" style="margin-bottom: 1rem;">Curated Categories</span>
                                <ul class="mega-links">
                                    <li><a href="{{ route('shop.index') }}">View All Pieces</a></li>
                                    <li><a href="{{ route('shop.index', ['filter' => 'bestsellers']) }}">Best Sellers</a></li>
                                    <li><a href="{{ route('orders.track') }}">Order Tracking</a></li>
                                </ul>
                            </div>
                            <div class="mega-cards">
                                @foreach($megaMenu['all']->take(4) as $cat)
                                    <a href="{{ route('category.show', $cat->slug) }}" class="mega-card">
                                        <div class="mega-card-img">
                                            <img src="{{ $cat->image }}" alt="{{ $cat->name }}">
                                        </div>
                                        <div class="mega-card-title">{{ $cat->name }}</div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>
            </ul>

            <!-- Right: Utility Icons -->
            <div class="nav-actions">
                <button type="button" id="search-toggle" class="icon-btn" aria-label="Search">
                    <i data-lucide="search" style="width: 19px; height: 19px; stroke-width: 1.5;"></i>
                </button>
                <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard')) : route('login') }}" class="icon-btn" aria-label="Account">
                    <i data-lucide="user" style="width: 19px; height: 19px; stroke-width: 1.5;"></i>
                </a>
                <a href="{{ route('wishlist.index') }}" class="icon-btn" aria-label="Wishlist">
                    <i data-lucide="heart" style="width: 19px; height: 19px; stroke-width: 1.5;"></i>
                </a>
                <a href="{{ route('cart.index') }}" class="icon-btn" aria-label="Shopping Bag">
                    <i data-lucide="shopping-bag" style="width: 19px; height: 19px; stroke-width: 1.5;"></i>
                    <span class="badge-count js-cart-count" style="{{ $cartCount > 0 ? '' : 'display:none;' }}">{{ $cartCount }}</span>
                </a>
            </div>

            <!-- Mobile Hamburger (<= 1024px only) -->
            <button type="button" id="mobile-menu-open" class="hamburger-btn" aria-label="Open Navigation Menu">
                <i data-lucide="menu" style="width: 24px; height: 24px; stroke-width: 1.5;"></i>
            </button>
        </div>

        <!-- Search Drawer -->
        <div id="search-drawer" class="search-drawer">
            <div class="container">
                <form action="{{ route('shop.search') }}" method="GET" class="search-form">
                    <i data-lucide="search" style="width: 18px; height: 18px; color: var(--grey);"></i>
                    <input type="text" name="q" id="search-drawer-input" placeholder="Search watches, leather bags, eyewear, silk scarves..." value="{{ request('q') }}">
                    <button type="submit" class="eyebrow" style="color: var(--black);">Search</button>
                </form>
            </div>
        </div>
    </header>
    </div>

    <!-- Mobile Navigation Drawer (<= 1024px) -->
    <div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
        <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border);">
            <a href="{{ route('home') }}" class="brand-logo" style="font-size: 1.5rem;">ZYRA<span class="brand-dot"></span></a>
            <button type="button" id="mobile-menu-close" aria-label="Close Menu">
                <i data-lucide="x" style="width: 24px; height: 24px;"></i>
            </button>
        </div>

        <form action="{{ route('shop.search') }}" method="GET" style="margin: 1.5rem 0; display: flex; gap: 0.5rem; border-bottom: 1px solid var(--black); padding-bottom: 0.5rem;">
            <input type="text" name="q" placeholder="Search ZYRA Atelier..." style="flex:1; border:none; background:transparent; outline:none; font-size:0.95rem;">
            <button type="submit" aria-label="Submit Search" style="padding: 0.45rem 0.9rem; background: var(--black); color: var(--ivory); font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase;">Search</button>
        </form>

        <nav style="display: flex; flex-direction: column; gap: 1.25rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
            <a href="{{ route('collections.show', 'men') }}" class="font-serif" style="font-size: 1.65rem;">Men</a>
            <a href="{{ route('collections.show', 'women') }}" class="font-serif" style="font-size: 1.65rem;">Women</a>
            <a href="{{ route('collections.show', 'unisex') }}" class="font-serif" style="font-size: 1.65rem;">Unisex</a>
            <a href="{{ route('shop.index', ['filter' => 'new']) }}" class="font-serif" style="font-size: 1.65rem;">New Arrivals</a>
            <a href="{{ route('shop.index') }}" class="font-serif" style="font-size: 1.65rem;">All Collections</a>
        </nav>

        <div style="display: flex; flex-direction: column; gap: 1rem; padding-top: 1.5rem; font-size: 0.85rem; letter-spacing: 0.14em; text-transform: uppercase;">
            <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard')) : route('login') }}" style="display:flex; align-items:center; gap:0.75rem;">
                <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                {{ auth()->check() ? 'My Account' : 'Sign In / Register' }}
            </a>
            <a href="{{ route('wishlist.index') }}" style="display:flex; align-items:center; gap:0.75rem;">
                <i data-lucide="heart" style="width: 18px; height: 18px;"></i>
                Wishlist
            </a>
            <a href="{{ route('cart.index') }}" style="display:flex; align-items:center; gap:0.75rem;">
                <i data-lucide="shopping-bag" style="width: 18px; height: 18px;"></i>
                Shopping Bag (<span class="js-cart-count">{{ $cartCount }}</span>)
            </a>
            <a href="{{ route('orders.track') }}" style="display:flex; align-items:center; gap:0.75rem;">
                <i data-lucide="package" style="width: 18px; height: 18px;"></i>
                Order Tracking
            </a>
        </div>
    </div>
    @endunless

    <!-- Flash Messages -->
    @if(session('success') || session('error'))
        <div class="container" style="padding-top: 1.25rem;">
            <div style="padding: 0.9rem 1.25rem; border: 1px solid {{ session('error') ? '#9e3b3b' : 'var(--gold)' }}; background: var(--white); font-size: 0.88rem; display: flex; justify-content: space-between; align-items: center;">
                <span>{{ session('success') ?? session('error') }}</span>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @unless(View::hasSection('hide_chrome'))
        <!-- Minimal Premium Footer -->
        <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand-logo" style="color: var(--ivory); margin-bottom: 1rem;">
                        ZYRA<span class="brand-dot"></span>
                    </a>
                    <p style="font-size: 0.88rem; color: rgba(250, 249, 246, 0.68); max-width: 300px; line-height: 1.7;">
                        The Art of Everyday Luxury. Modern accessories sculpted in full-grain leather, brushed steel, and pure mulberry silk.
                    </p>
                    <div class="footer-social">
                        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="https://x.com" target="_blank" rel="noopener" aria-label="X">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="footer-heading">Collections</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('collections.show', 'men') }}">Men's Atelier</a></li>
                        <li><a href="{{ route('collections.show', 'women') }}">Women's Atelier</a></li>
                        <li><a href="{{ route('collections.show', 'unisex') }}">Unisex Objects</a></li>
                        <li><a href="{{ route('shop.index', ['filter' => 'new']) }}">New Arrivals</a></li>
                        <li><a href="{{ route('shop.index', ['filter' => 'bestsellers']) }}">Best Sellers</a></li>
                    </ul>
                </div>

                <div>
                    <div class="footer-heading">Client Care</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('orders.track') }}">Track Your Order</a></li>
                        <li><a href="{{ route('cart.index') }}">Shopping Bag</a></li>
                        <li><a href="{{ route('wishlist.index') }}">Saved Wishlist</a></li>
                        <li><a href="{{ route('login') }}">Client Account</a></li>
                    </ul>
                </div>

                <div>
                    <div class="footer-heading">Atelier</div>
                    <ul class="footer-links">
                        <li><span>725 Fifth Avenue, New York</span></li>
                        <li><span>concierge@zyra-luxury.com</span></li>
                        <li><span>+1 (212) 555-0190</span></li>
                        <li><a href="{{ route('admin.email.preview') }}">Order Email Template</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} ZYRA Luxury Accessories. All rights reserved.</span>
                <span>The Art of Everyday Luxury</span>
            </div>
        </div>
    </footer>
    @endunless

    <!-- Quick View Modal -->
    <div id="qv-backdrop" class="qv-backdrop" role="dialog" aria-modal="true" aria-label="Product Quick View">
        <div class="qv-modal">
            <button type="button" id="qv-close" aria-label="Close Quick View" style="position: absolute; top: 1rem; right: 1rem; z-index: 10; width: 34px; height: 34px; background: var(--white); border: 1px solid var(--border); display: inline-flex; align-items: center; justify-content: center;">
                <i data-lucide="x" style="width: 18px; height: 18px;"></i>
            </button>
            <div style="background: var(--ivory); display: flex; align-items: center; justify-content: center; padding: 2.5rem; min-height: 360px;">
                <img id="qv-img" src="" alt="" style="max-height: 340px; object-fit: contain;">
            </div>
            <div style="padding: 2.25rem; display: flex; flex-direction: column; justify-content: space-between; gap: 1.25rem;">
                <div>
                    <span id="qv-category" class="eyebrow"></span>
                    <h3 id="qv-title" class="font-serif" style="font-size: 2rem; font-weight: 500; margin: 0.4rem 0 0.75rem;"></h3>
                    <div style="display: flex; align-items: baseline; gap: 0.75rem; margin-bottom: 1rem;">
                        <span id="qv-price" style="font-size: 1.15rem; font-weight: 500;"></span>
                        <span id="qv-compare" style="font-size: 0.9rem; color: var(--grey); text-decoration: line-through;"></span>
                    </div>
                    <p id="qv-desc" style="font-size: 0.88rem; color: var(--grey); line-height: 1.65; margin-bottom: 1rem;"></p>
                    <div style="font-size: 0.78rem; color: var(--grey); margin-bottom: 1rem;">
                        <strong style="color: var(--black); font-weight: 500;">Material:</strong> <span id="qv-material"></span>
                    </div>
                    <div>
                        <span class="luxury-label">Select Finish</span>
                        <div id="qv-swatches" style="display: flex; gap: 0.6rem;"></div>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <button type="button" id="qv-add-btn" class="btn-luxury js-add-to-bag" data-product-id="" data-color="">Add to Bag</button>
                    <a id="qv-link" href="#" class="btn-outline">View Full Details</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="zyra-toast" class="zyra-toast" role="status" aria-live="polite"></div>

    <!-- Scroll to Top Button -->
    <button type="button" id="zyra-scroll-top" class="scroll-top-btn" aria-label="Back to Top" title="Back to Top">
        <i data-lucide="arrow-up" style="width: 18px; height: 18px;"></i>
    </button>

    @if(isset($activePopup) && $activePopup && !View::hasSection('hide_chrome'))
        <!-- Promotional Pop-up Modal -->
        <div id="promo-popup-backdrop" class="qv-backdrop" data-popup-id="{{ $activePopup->id }}" data-frequency="{{ $activePopup->frequency }}" role="dialog" aria-modal="true" aria-label="{{ $activePopup->title }}">
            <div style="background: var(--white); border: 1px solid var(--gold); max-width: 520px; width: 100%; position: relative; padding: clamp(2rem, 5vw, 3rem); text-align: center;">
                <button type="button" id="promo-popup-close" aria-label="Close Promotion" style="position: absolute; top: 1rem; right: 1rem; width: 34px; height: 34px; border: 1px solid var(--border); display: inline-flex; align-items: center; justify-content: center;">
                    <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                </button>
                <span class="eyebrow">{{ $activePopup->subtitle ?? 'Exclusive Atelier Offer' }}</span>
                <h2 class="font-serif" style="font-size: clamp(1.85rem, 4vw, 2.5rem); font-weight: 400; margin: 0.5rem 0;">{{ $activePopup->title }}</h2>
                <div style="font-size: 2.25rem; font-family: var(--font-serif); color: var(--gold); margin-bottom: 0.75rem;">
                    {{ $activePopup->discount_percentage }}% OFF
                </div>
                <p class="text-grey" style="font-size: 0.9rem; line-height: 1.65; margin-bottom: 1.5rem;">
                    {{ $activePopup->description }}
                </p>
                <div style="display: flex; align-items: center; justify-content: center; gap: 0.65rem; padding: 0.85rem 1rem; background: var(--ivory); border: 1px dashed var(--gold); margin-bottom: 1.5rem;">
                    <span id="promo-coupon-code" style="font-weight: 600; letter-spacing: 0.18em; font-size: 0.95rem;">{{ $activePopup->coupon_code }}</span>
                    <button type="button" id="promo-copy-btn" class="btn-outline" style="padding: 0.35rem 0.85rem; font-size: 0.68rem;">Copy Code</button>
                </div>
                <a href="{{ $activePopup->cta_url }}" class="btn-luxury" style="width: 100%;">{{ $activePopup->cta_text }}</a>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const backdrop = document.getElementById('promo-popup-backdrop');
                if (!backdrop) return;
                const pid = backdrop.dataset.popupId;
                const freq = backdrop.dataset.frequency;
                const key = `zyra_promo_${pid}`;
                let shouldShow = true;
                if (freq === 'once_session' && sessionStorage.getItem(key)) shouldShow = false;
                if (freq === 'once_day') {
                    const last = localStorage.getItem(key);
                    if (last && Date.now() - parseInt(last, 10) < 86400000) shouldShow = false;
                }
                if (shouldShow) {
                    setTimeout(() => {
                        backdrop.classList.add('open');
                        if (freq === 'once_session') sessionStorage.setItem(key, '1');
                        if (freq === 'once_day') localStorage.setItem(key, String(Date.now()));
                    }, 900);
                }
                document.getElementById('promo-popup-close')?.addEventListener('click', () => backdrop.classList.remove('open'));
                backdrop.addEventListener('click', (e) => { if (e.target === backdrop) backdrop.classList.remove('open'); });
                document.getElementById('promo-copy-btn')?.addEventListener('click', () => {
                    const code = document.getElementById('promo-coupon-code').textContent.trim();
                    navigator.clipboard?.writeText(code);
                    if (window.showZyraToast) window.showZyraToast(`Coupon ${code} copied to clipboard.`);
                });
            });
        </script>
    @endif

    <!-- Scripts -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="/js/zyra.js"></script>
    @stack('scripts')
</body>
</html>
