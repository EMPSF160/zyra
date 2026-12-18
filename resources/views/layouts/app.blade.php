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
            <a href="{{ route('home') }}" class="brand-logo" aria-label="Zyra Home" style="display:inline-flex;align-items:center;">
                <img src="/images/zyra-logo.jpg" alt="Zyra" style="height: 38px; width: auto; mix-blend-mode: multiply;">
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
            <a href="{{ route('home') }}" class="brand-logo" style="display:inline-flex;align-items:center;"><img src="/images/zyra-logo.jpg" alt="Zyra" style="height: 34px; width: auto; mix-blend-mode: multiply;"></a>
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
                    <a href="{{ route('home') }}" class="brand-logo" style="display: inline-block; background: #FFFFFF; padding: 6px 14px; border-radius: 6px; margin-bottom: 1rem;">
                        <img src="/images/zyra-logo.jpg" alt="Zyra" style="height: 34px; width: auto;">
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
        @php
            $defaultPopupCountry = ($popupCountries ?? collect())->firstWhere('iso_code', 'US') ?? ($popupCountries ?? collect())->first();
        @endphp
        <!-- Promotional Lead Capture Pop-up Modal -->
        <div id="promo-popup-backdrop" class="qv-backdrop" data-popup-id="{{ $activePopup->id }}" data-frequency="{{ $activePopup->frequency }}" role="dialog" aria-modal="true" aria-label="{{ $activePopup->title }}" style="padding: 1rem;">
            <div style="background: var(--white); border: 1px solid var(--gold); max-width: 540px; width: 100%; max-height: 92vh; overflow-y: auto; position: relative; padding: clamp(1.5rem, 4vw, 2.5rem);">
                <button type="button" id="promo-popup-close" aria-label="Close Promotion" style="position: absolute; top: 0.9rem; right: 0.9rem; width: 34px; height: 34px; border: 1px solid var(--border); background: var(--white); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; z-index: 5;">
                    <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                </button>

                <div style="text-align: center; margin-bottom: 1.25rem;">
                    <span class="eyebrow">{{ $activePopup->subtitle ?? 'Exclusive Atelier Offer' }}</span>
                    <h2 class="font-serif" style="font-size: clamp(1.65rem, 4vw, 2.25rem); font-weight: 400; margin: 0.35rem 0;">{{ $activePopup->title }}</h2>
                    <div style="font-size: clamp(1.75rem, 4vw, 2.25rem); font-family: var(--font-serif); color: var(--gold); line-height: 1.1; margin-bottom: 0.45rem;">
                        {{ $activePopup->discount_percentage }}% OFF
                    </div>
                    @if($activePopup->description)
                        <p class="text-grey" style="font-size: 0.86rem; line-height: 1.55; margin: 0;">
                            {{ $activePopup->description }}
                        </p>
                    @endif
                </div>

                <!-- Step 1: Lead Capture Form -->
                <form id="promo-lead-form" novalidate style="display: flex; flex-direction: column; gap: 0.85rem;">
                    <input type="hidden" name="promotional_popup_id" value="{{ $activePopup->id }}">
                    <input type="hidden" id="promo-country-id" name="country_id" value="{{ $defaultPopupCountry?->id }}">

                    <div>
                        <label for="promo-full-name" class="luxury-label" style="margin-bottom: 0.3rem;">Full Name <span style="color: var(--gold);">*</span></label>
                        <input type="text" id="promo-full-name" name="full_name" required class="luxury-input" placeholder="e.g. Elena Vance" autocomplete="name">
                    </div>

                    <div>
                        <label for="promo-email" class="luxury-label" style="margin-bottom: 0.3rem;">Email Address <span class="text-grey" style="font-weight: 400; text-transform: none; letter-spacing: 0;">(optional if mobile provided)</span></label>
                        <input type="email" id="promo-email" name="email" class="luxury-input" placeholder="you@example.com" autocomplete="email">
                    </div>

                    <!-- Searchable Country Dropdown with Flags & Dialing Codes -->
                    <div style="position: relative;">
                        <label class="luxury-label" style="margin-bottom: 0.3rem;">Country &amp; Dialing Code</label>
                        <button type="button" id="promo-country-trigger" class="luxury-input" style="width: 100%; text-align: left; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; background: var(--white); cursor: pointer;">
                            <span id="promo-country-label" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.88rem;">
                                <span>{{ $defaultPopupCountry?->flag ?? '🇺🇸' }}</span>
                                <span>{{ $defaultPopupCountry?->name ?? 'United States' }} ({{ $defaultPopupCountry?->dial_code ?? '+1' }})</span>
                            </span>
                            <span style="font-size: 0.7rem; color: var(--grey);">▼</span>
                        </button>
                        <div id="promo-country-menu" style="display: none; position: absolute; left: 0; right: 0; top: calc(100% + 4px); background: var(--white); border: 1px solid var(--gold); z-index: 30; box-shadow: 0 12px 30px rgba(0,0,0,0.12);">
                            <div style="padding: 0.5rem; border-bottom: 1px solid var(--border); background: var(--ivory);">
                                <input type="text" id="promo-country-search" class="luxury-input" placeholder="Search country or code..." style="padding: 0.45rem 0.65rem; font-size: 0.82rem;">
                            </div>
                            <div id="promo-country-list" style="max-height: 170px; overflow-y: auto;">
                                @foreach(($popupCountries ?? collect()) as $c)
                                    <button type="button"
                                        class="promo-country-option"
                                        data-id="{{ $c->id }}"
                                        data-flag="{{ $c->flag }}"
                                        data-name="{{ $c->name }}"
                                        data-dial="{{ $c->dial_code }}"
                                        data-min="{{ $c->phone_min_length }}"
                                        data-max="{{ $c->phone_max_length }}"
                                        style="width: 100%; text-align: left; padding: 0.5rem 0.75rem; display: flex; align-items: center; justify-content: space-between; font-size: 0.84rem; border-bottom: 1px solid rgba(0,0,0,0.04); background: transparent; cursor: pointer;">
                                        <span>{{ $c->flag }} {{ $c->name }}</span>
                                        <span style="color: var(--grey); font-size: 0.78rem;">{{ $c->dial_code }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="promo-mobile" class="luxury-label" style="margin-bottom: 0.3rem;">Mobile Number <span class="text-grey" style="font-weight: 400; text-transform: none; letter-spacing: 0;">(optional if email provided)</span></label>
                        <div style="display: flex; align-items: stretch;">
                            <span id="promo-dial-prefix" style="display: inline-flex; align-items: center; padding: 0 0.85rem; background: var(--ivory); border: 1px solid var(--border); border-right: none; font-size: 0.86rem; font-weight: 500; white-space: nowrap;">
                                {{ $defaultPopupCountry?->flag ?? '🇺🇸' }} {{ $defaultPopupCountry?->dial_code ?? '+1' }}
                            </span>
                            <input type="tel" id="promo-mobile" name="mobile_number" class="luxury-input" placeholder="Mobile number" autocomplete="tel-national" style="flex: 1;">
                        </div>
                        <p style="font-size: 0.72rem; color: var(--grey); margin: 0.3rem 0 0;">At least one valid contact (email or mobile number) is required.</p>
                    </div>

                    <label style="display: flex; align-items: flex-start; gap: 0.55rem; font-size: 0.78rem; color: var(--grey); line-height: 1.45; cursor: pointer; margin-top: 0.15rem;">
                        <input type="checkbox" id="promo-consent" name="consent_given" value="1" checked style="margin-top: 0.2rem; accent-color: var(--black);">
                        <span>I agree to ZYRA's privacy policy and consent to receive my exclusive offer and promotional updates via email or WhatsApp.</span>
                    </label>

                    <div id="promo-form-error" style="display: none; padding: 0.65rem 0.85rem; border: 1px solid #9e3b3b; background: #fdf6f6; color: #9e3b3b; font-size: 0.8rem;"></div>

                    <button type="submit" id="promo-submit-btn" class="btn-luxury" style="width: 100%; margin-top: 0.2rem;">
                        Unlock My Offer
                    </button>
                </form>

                <!-- Step 2: Unlocked Offer Success State -->
                <div id="promo-success-view" style="display: none; text-align: center; padding-top: 0.5rem;">
                    <div style="display: inline-block; padding: 0.35rem 0.85rem; border: 1px solid var(--gold); color: var(--gold); font-size: 0.7rem; letter-spacing: 0.16em; text-transform: uppercase; margin-bottom: 0.85rem;">
                        Offer Unlocked
                    </div>
                    <h3 class="font-serif" style="font-size: 1.45rem; font-weight: 500; margin: 0 0 0.65rem;">
                        Congratulations! Your exclusive offer is ready.
                    </h3>
                    <p class="text-grey" style="font-size: 0.85rem; margin-bottom: 1.15rem;">
                        Use this code at checkout to enjoy your {{ $activePopup->discount_percentage }}% atelier privilege:
                    </p>
                    <div style="display: flex; align-items: center; justify-content: center; gap: 0.65rem; padding: 0.85rem 1rem; background: var(--ivory); border: 1px dashed var(--gold); margin-bottom: 1.35rem; flex-wrap: wrap;">
                        <span id="promo-coupon-code" style="font-weight: 600; letter-spacing: 0.18em; font-size: 1rem;">{{ $activePopup->coupon_code }}</span>
                        <button type="button" id="promo-copy-btn" class="btn-outline" style="padding: 0.4rem 0.9rem; font-size: 0.68rem;">Copy Coupon</button>
                    </div>
                    <a id="promo-shop-now-btn" href="{{ $activePopup->cta_url ?: '/shop' }}" class="btn-luxury" style="width: 100%; display: inline-flex; justify-content: center;">
                        {{ $activePopup->cta_text ?: 'Shop Now' }}
                    </a>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const backdrop = document.getElementById('promo-popup-backdrop');
                if (!backdrop) return;
                const pid = backdrop.dataset.popupId;
                const freq = backdrop.dataset.frequency;
                const key = `zyra_promo_${pid}`;
                const submittedKey = `zyra_promo_submitted_${pid}`;

                let shouldShow = !localStorage.getItem(submittedKey);
                if (shouldShow && freq === 'once_session' && sessionStorage.getItem(key)) shouldShow = false;
                if (shouldShow && freq === 'once_day') {
                    const last = localStorage.getItem(key);
                    if (last && Date.now() - parseInt(last, 10) < 86400000) shouldShow = false;
                }

                if (shouldShow) {
                    setTimeout(() => {
                        backdrop.classList.add('open');
                        if (freq === 'once_session') sessionStorage.setItem(key, '1');
                        if (freq === 'once_day') localStorage.setItem(key, String(Date.now()));
                    }, 600);
                }

                document.getElementById('promo-popup-close')?.addEventListener('click', () => backdrop.classList.remove('open'));
                backdrop.addEventListener('click', (e) => { if (e.target === backdrop) backdrop.classList.remove('open'); });

                // Searchable Country Dropdown
                const trigger = document.getElementById('promo-country-trigger');
                const menu = document.getElementById('promo-country-menu');
                const searchInput = document.getElementById('promo-country-search');
                const countryIdInput = document.getElementById('promo-country-id');
                const countryLabel = document.getElementById('promo-country-label');
                const dialPrefix = document.getElementById('promo-dial-prefix');
                const options = Array.from(document.querySelectorAll('.promo-country-option'));
                let activeMinLen = {{ (int) ($defaultPopupCountry?->phone_min_length ?? 7) }};
                let activeMaxLen = {{ (int) ($defaultPopupCountry?->phone_max_length ?? 15) }};

                trigger?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = menu.style.display === 'block';
                    menu.style.display = isOpen ? 'none' : 'block';
                    if (!isOpen) setTimeout(() => searchInput?.focus(), 40);
                });

                document.addEventListener('click', (e) => {
                    if (menu && !menu.contains(e.target) && e.target !== trigger) {
                        menu.style.display = 'none';
                    }
                });

                searchInput?.addEventListener('input', () => {
                    const q = searchInput.value.trim().toLowerCase();
                    options.forEach((opt) => {
                        const text = `${opt.dataset.name} ${opt.dataset.dial}`.toLowerCase();
                        opt.style.display = text.includes(q) ? 'flex' : 'none';
                    });
                });

                options.forEach((opt) => {
                    opt.addEventListener('click', () => {
                        countryIdInput.value = opt.dataset.id;
                        countryLabel.innerHTML = `<span>${opt.dataset.flag}</span><span>${opt.dataset.name} (${opt.dataset.dial})</span>`;
                        dialPrefix.textContent = `${opt.dataset.flag} ${opt.dataset.dial}`;
                        activeMinLen = parseInt(opt.dataset.min || '7', 10);
                        activeMaxLen = parseInt(opt.dataset.max || '15', 10);
                        menu.style.display = 'none';
                    });
                });

                // Form Validation & Submission
                const form = document.getElementById('promo-lead-form');
                const errorBox = document.getElementById('promo-form-error');
                const submitBtn = document.getElementById('promo-submit-btn');
                const successView = document.getElementById('promo-success-view');

                const showError = (msg) => {
                    errorBox.textContent = msg;
                    errorBox.style.display = 'block';
                };

                form?.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    errorBox.style.display = 'none';

                    const fullName = document.getElementById('promo-full-name').value.trim();
                    const email = document.getElementById('promo-email').value.trim();
                    const mobile = document.getElementById('promo-mobile').value.trim();
                    const digits = mobile.replace(/\D+/g, '');
                    const consent = document.getElementById('promo-consent').checked;

                    if (fullName.length < 2) return showError('Please enter your full name.');
                    if (!email && !digits) return showError('Please provide at least an email address or a mobile number.');
                    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showError('Please enter a valid email address.');
                    if (mobile && (digits.length < activeMinLen || digits.length > activeMaxLen)) {
                        return showError(`Please enter a valid mobile number (${activeMinLen}–${activeMaxLen} digits).`);
                    }
                    if (!consent) return showError('Please accept the privacy and promotional communication consent.');

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Unlocking Offer...';

                    try {
                        const res = await fetch('{{ route("promo.lead.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            body: JSON.stringify({
                                promotional_popup_id: pid,
                                full_name: fullName,
                                email: email || null,
                                country_id: countryIdInput.value || null,
                                mobile_number: digits || null,
                                consent_given: consent ? 1 : 0
                            })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : data?.message;
                            showError(firstErr || 'Unable to submit your request. Please check your details.');
                            return;
                        }

                        document.getElementById('promo-coupon-code').textContent = data.coupon_code;
                        if (data.cta_url) document.getElementById('promo-shop-now-btn').setAttribute('href', data.cta_url);
                        form.style.display = 'none';
                        successView.style.display = 'block';
                        localStorage.setItem(submittedKey, '1');
                    } catch (err) {
                        showError('Network error while unlocking your offer. Please try again.');
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Unlock My Offer';
                    }
                });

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
