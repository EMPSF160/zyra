(function () {
    const CATEGORIES = window.ZYRA_CATEGORIES || [];
    const PRODUCTS = window.ZYRA_PRODUCTS || [];

    // Seed sample order if none exists
    if (!localStorage.getItem('zyra_orders')) {
        const sample = [{
            order_number: 'ZYRA-2027-1001',
            tracking_number: 'ZY-TRK-8849201',
            status: 'shipped',
            customer_name: 'Elena Rostova',
            customer_email: 'elena@zyra-luxury.com',
            city: 'New York',
            country: 'United States',
            total_amount: PRODUCTS[0] ? PRODUCTS[0].price : 680,
            created_at: '2026-12-01',
            items: PRODUCTS[0] ? [{
                product_name: PRODUCTS[0].name,
                product_image: PRODUCTS[0].image,
                color: 'Obsidian Black',
                quantity: 1,
                total: PRODUCTS[0].price,
            }] : [],
        }];
        localStorage.setItem('zyra_orders', JSON.stringify(sample));
    }

    function getCart() {
        try { return JSON.parse(localStorage.getItem('zyra_cart') || '[]'); } catch { return []; }
    }
    function saveCart(cart) {
        localStorage.setItem('zyra_cart', JSON.stringify(cart));
        updateCartBadges();
    }
    function getWishlist() {
        try { return JSON.parse(localStorage.getItem('zyra_wishlist') || '[]'); } catch { return []; }
    }
    function saveWishlist(list) {
        localStorage.setItem('zyra_wishlist', JSON.stringify(list));
    }
    function getOrders() {
        try { return JSON.parse(localStorage.getItem('zyra_orders') || '[]'); } catch { return []; }
    }
    function getUser() {
        try { return JSON.parse(localStorage.getItem('zyra_user') || 'null'); } catch { return null; }
    }

    function updateCartBadges() {
        const count = getCart().reduce((s, item) => s + (item.quantity || 1), 0);
        document.querySelectorAll('.js-cart-count').forEach((el) => {
            el.textContent = count;
            el.style.display = count > 0 ? 'inline-flex' : 'none';
        });
    }

    function showToast(msg) {
        const toast = document.getElementById('zyra-toast');
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('show');
        clearTimeout(window._zyraToastTimer);
        window._zyraToastTimer = setTimeout(() => toast.classList.remove('show'), 3200);
    }

    function renderMegaCards(cats) {
        return cats.slice(0, 4).map((c) => `
            <a href="./shop.html?category=${encodeURIComponent(c.slug)}" class="mega-card">
                <div class="mega-card-img"><img src="${c.image}" alt="${c.name}"></div>
                <div class="mega-card-title">${c.name}</div>
            </a>
        `).join('');
    }

    function injectChrome() {
        if (document.body.dataset.hideChrome === 'true') return;
        document.body.classList.add('has-fixed-nav');

        const menCats = CATEGORIES.filter((c) => c.gender === 'men' || c.gender === 'unisex').slice(0, 4);
        const womenCats = CATEGORIES.filter((c) => c.gender === 'women' || c.gender === 'unisex').slice(0, 4);
        const unisexCats = CATEGORIES.filter((c) => c.gender === 'unisex').slice(0, 4);
        const user = getUser();
        const accountHref = user ? (user.role === 'admin' ? './admin.html' : './account.html') : './login.html';

        const urlParams = new URLSearchParams(window.location.search);
        const curGender = urlParams.get('gender');
        const curFilter = urlParams.get('filter');
        const isShopPage = window.location.pathname.endsWith('shop.html');
        const isMenActive = isShopPage && curGender === 'men';
        const isWomenActive = isShopPage && curGender === 'women';
        const isUnisexActive = isShopPage && curGender === 'unisex';
        const isNewActive = isShopPage && curFilter === 'new';
        const isCollectionsActive = isShopPage && !curGender && curFilter !== 'new';

        const headerHtml = `
        <div class="fixed-nav-wrapper">
            <div class="announcement-bar">
                Complimentary Express Delivery on Orders Over $250 <span>·</span> The 2027 Atelier Collection
            </div>
            <header class="site-header">
                <div class="container navbar-inner">
                    <a href="./index.html" class="brand-logo" aria-label="Zyra Home" style="display:inline-flex;align-items:center;">
                        <img src="./public/images/zyra-logo.jpg" alt="Zyra" style="height:38px;width:auto;mix-blend-mode:multiply;">
                    </a>
                    <ul class="nav-center">
                        <li class="nav-item">
                            <a href="./shop.html?gender=men" class="nav-link ${isMenActive ? 'active' : ''}">Men</a>
                            <div class="mega-menu"><div class="container mega-grid">
                                <div><span class="eyebrow" style="margin-bottom:1rem;">Men's Atelier</span>
                                    <ul class="mega-links">
                                        <li><a href="./shop.html?gender=men">All Men's Accessories</a></li>
                                        ${menCats.map((c) => `<li><a href="./shop.html?category=${c.slug}">${c.name}</a></li>`).join('')}
                                    </ul>
                                </div>
                                <div class="mega-cards">${renderMegaCards(menCats)}</div>
                            </div></div>
                        </li>
                        <li class="nav-item">
                            <a href="./shop.html?gender=women" class="nav-link ${isWomenActive ? 'active' : ''}">Women</a>
                            <div class="mega-menu"><div class="container mega-grid">
                                <div><span class="eyebrow" style="margin-bottom:1rem;">Women's Atelier</span>
                                    <ul class="mega-links">
                                        <li><a href="./shop.html?gender=women">All Women's Accessories</a></li>
                                        ${womenCats.map((c) => `<li><a href="./shop.html?category=${c.slug}">${c.name}</a></li>`).join('')}
                                    </ul>
                                </div>
                                <div class="mega-cards">${renderMegaCards(womenCats)}</div>
                            </div></div>
                        </li>
                        <li class="nav-item">
                            <a href="./shop.html?gender=unisex" class="nav-link ${isUnisexActive ? 'active' : ''}">Unisex</a>
                            <div class="mega-menu"><div class="container mega-grid">
                                <div><span class="eyebrow" style="margin-bottom:1rem;">Unisex Objects</span>
                                    <ul class="mega-links">
                                        <li><a href="./shop.html?gender=unisex">All Unisex Pieces</a></li>
                                        ${unisexCats.map((c) => `<li><a href="./shop.html?category=${c.slug}">${c.name}</a></li>`).join('')}
                                    </ul>
                                </div>
                                <div class="mega-cards">${renderMegaCards(unisexCats)}</div>
                            </div></div>
                        </li>
                        <li class="nav-item"><a href="./shop.html?filter=new" class="nav-link ${isNewActive ? 'active' : ''}">New Arrivals</a></li>
                        <li class="nav-item">
                            <a href="./shop.html" class="nav-link ${isCollectionsActive ? 'active' : ''}">Collections</a>
                            <div class="mega-menu"><div class="container mega-grid">
                                <div><span class="eyebrow" style="margin-bottom:1rem;">Curated Categories</span>
                                    <ul class="mega-links">
                                        <li><a href="./shop.html">View All Pieces</a></li>
                                        <li><a href="./shop.html?filter=bestsellers">Best Sellers</a></li>
                                        <li><a href="./track-order.html">Order Tracking</a></li>
                                    </ul>
                                </div>
                                <div class="mega-cards">${renderMegaCards(CATEGORIES)}</div>
                            </div></div>
                        </li>
                    </ul>
                    <div class="nav-actions">
                        <button type="button" id="search-toggle" class="icon-btn" aria-label="Search"><i data-lucide="search" style="width:19px;height:19px;stroke-width:1.5;"></i></button>
                        <a href="${accountHref}" class="icon-btn" aria-label="Account"><i data-lucide="user" style="width:19px;height:19px;stroke-width:1.5;"></i></a>
                        <a href="./wishlist.html" class="icon-btn" aria-label="Wishlist"><i data-lucide="heart" style="width:19px;height:19px;stroke-width:1.5;"></i></a>
                        <a href="./cart.html" class="icon-btn" aria-label="Shopping Bag">
                            <i data-lucide="shopping-bag" style="width:19px;height:19px;stroke-width:1.5;"></i>
                            <span class="badge-count js-cart-count" style="display:none;">0</span>
                        </a>
                    </div>
                    <button type="button" id="mobile-menu-open" class="hamburger-btn" aria-label="Open Navigation Menu">
                        <i data-lucide="menu" style="width:24px;height:24px;stroke-width:1.5;"></i>
                    </button>
                </div>
                <div id="search-drawer" class="search-drawer">
                    <div class="container">
                        <form action="./shop.html" method="GET" class="search-form">
                            <i data-lucide="search" style="width:18px;height:18px;color:var(--grey);"></i>
                            <input type="text" name="q" id="search-drawer-input" placeholder="Search watches, leather bags, eyewear, silk scarves...">
                            <button type="submit" class="eyebrow" style="color:var(--black);">Search</button>
                        </form>
                    </div>
                </div>
            </header>
        </div>
        <div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
            <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:1.5rem;border-bottom:1px solid var(--border);">
                <a href="./index.html" class="brand-logo" style="display:inline-flex;align-items:center;"><img src="./public/images/zyra-logo.jpg" alt="Zyra" style="height:34px;width:auto;mix-blend-mode:multiply;"></a>
                <button type="button" id="mobile-menu-close" aria-label="Close Menu"><i data-lucide="x" style="width:24px;height:24px;"></i></button>
            </div>
            <form action="./shop.html" method="GET" style="margin:1.5rem 0;display:flex;gap:0.5rem;border-bottom:1px solid var(--black);padding-bottom:0.5rem;">
                <input type="text" name="q" placeholder="Search ZYRA Atelier..." style="flex:1;border:none;background:transparent;outline:none;font-size:0.95rem;">
                <button type="submit" aria-label="Submit Search" style="padding:0.45rem 0.9rem;background:var(--black);color:var(--ivory);font-size:0.7rem;letter-spacing:0.14em;text-transform:uppercase;">Search</button>
            </form>
            <nav style="display:flex;flex-direction:column;gap:1.25rem;padding:1rem 0;border-bottom:1px solid var(--border);">
                <a href="./shop.html?gender=men" class="font-serif" style="font-size:1.65rem;">Men</a>
                <a href="./shop.html?gender=women" class="font-serif" style="font-size:1.65rem;">Women</a>
                <a href="./shop.html?gender=unisex" class="font-serif" style="font-size:1.65rem;">Unisex</a>
                <a href="./shop.html?filter=new" class="font-serif" style="font-size:1.65rem;">New Arrivals</a>
                <a href="./shop.html" class="font-serif" style="font-size:1.65rem;">All Collections</a>
            </nav>
            <div style="display:flex;flex-direction:column;gap:1rem;padding-top:1.5rem;font-size:0.85rem;letter-spacing:0.14em;text-transform:uppercase;">
                <a href="${accountHref}" style="display:flex;align-items:center;gap:0.75rem;"><i data-lucide="user" style="width:18px;height:18px;"></i> ${user ? 'My Account' : 'Sign In / Register'}</a>
                <a href="./wishlist.html" style="display:flex;align-items:center;gap:0.75rem;"><i data-lucide="heart" style="width:18px;height:18px;"></i> Wishlist</a>
                <a href="./cart.html" style="display:flex;align-items:center;gap:0.75rem;"><i data-lucide="shopping-bag" style="width:18px;height:18px;"></i> Shopping Bag (<span class="js-cart-count">0</span>)</a>
                <a href="./track-order.html" style="display:flex;align-items:center;gap:0.75rem;"><i data-lucide="package" style="width:18px;height:18px;"></i> Order Tracking</a>
            </div>
        </div>`;

        const footerHtml = `
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div>
                        <a href="./index.html" class="brand-logo" style="display:inline-block;background:#FFFFFF;padding:6px 14px;border-radius:6px;margin-bottom:1rem;"><img src="./public/images/zyra-logo.jpg" alt="Zyra" style="height:34px;width:auto;"></a>
                        <p style="font-size:0.88rem;color:rgba(250,249,246,0.68);max-width:300px;line-height:1.7;">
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
                            <li><a href="./shop.html?gender=men">Men's Atelier</a></li>
                            <li><a href="./shop.html?gender=women">Women's Atelier</a></li>
                            <li><a href="./shop.html?gender=unisex">Unisex Objects</a></li>
                            <li><a href="./shop.html?filter=new">New Arrivals</a></li>
                            <li><a href="./shop.html?filter=bestsellers">Best Sellers</a></li>
                        </ul>
                    </div>
                    <div>
                        <div class="footer-heading">Client Care</div>
                        <ul class="footer-links">
                            <li><a href="./track-order.html">Track Your Order</a></li>
                            <li><a href="./cart.html">Shopping Bag</a></li>
                            <li><a href="./wishlist.html">Saved Wishlist</a></li>
                            <li><a href="./login.html">Client Account</a></li>
                        </ul>
                    </div>
                    <div>
                        <div class="footer-heading">Atelier</div>
                        <ul class="footer-links">
                            <li><span>725 Fifth Avenue, New York</span></li>
                            <li><span>concierge@zyra-luxury.com</span></li>
                            <li><span>+1 (212) 555-0190</span></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>&copy; 2027 ZYRA Luxury Accessories. All rights reserved.</span>
                    <span>The Art of Everyday Luxury</span>
                </div>
            </div>
        </footer>`;

        const modalHtml = `
        <div id="qv-backdrop" class="qv-backdrop" role="dialog" aria-modal="true" aria-label="Product Quick View">
            <div class="qv-modal">
                <button type="button" id="qv-close" aria-label="Close Quick View" style="position:absolute;top:1rem;right:1rem;z-index:10;width:34px;height:34px;background:var(--white);border:1px solid var(--border);display:inline-flex;align-items:center;justify-content:center;">
                    <i data-lucide="x" style="width:18px;height:18px;"></i>
                </button>
                <div style="background:var(--ivory);display:flex;align-items:center;justify-content:center;padding:2.5rem;min-height:360px;">
                    <img id="qv-img" src="" alt="" style="max-height:340px;object-fit:contain;">
                </div>
                <div style="padding:2.25rem;display:flex;flex-direction:column;justify-content:space-between;gap:1.25rem;">
                    <div>
                        <span id="qv-category" class="eyebrow"></span>
                        <h3 id="qv-title" class="font-serif" style="font-size:2rem;font-weight:500;margin:0.4rem 0 0.75rem;"></h3>
                        <div style="display:flex;align-items:baseline;gap:0.75rem;margin-bottom:1rem;">
                            <span id="qv-price" style="font-size:1.15rem;font-weight:500;"></span>
                            <span id="qv-compare" style="font-size:0.9rem;color:var(--grey);text-decoration:line-through;"></span>
                        </div>
                        <p id="qv-desc" style="font-size:0.88rem;color:var(--grey);line-height:1.65;margin-bottom:1rem;"></p>
                        <div style="font-size:0.78rem;color:var(--grey);margin-bottom:1rem;">
                            <strong style="color:var(--black);font-weight:500;">Material:</strong> <span id="qv-material"></span>
                        </div>
                        <div>
                            <span class="luxury-label">Select Finish</span>
                            <div id="qv-swatches" style="display:flex;gap:0.6rem;"></div>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:0.75rem;">
                        <button type="button" id="qv-add-btn" class="btn-luxury js-add-to-bag" data-product-id="" data-color="">Add to Bag</button>
                        <a id="qv-link" href="#" class="btn-outline">View Full Details</a>
                    </div>
                </div>
            </div>
        </div>
        <div id="zyra-toast" class="zyra-toast" role="status" aria-live="polite"></div>
        <button type="button" id="zyra-scroll-top" class="scroll-top-btn" aria-label="Back to Top" title="Back to Top">
            <i data-lucide="arrow-up" style="width:18px;height:18px;"></i>
        </button>
        <div id="promo-popup-backdrop" class="qv-backdrop" role="dialog" aria-modal="true" aria-label="Festive Atelier Privilege" style="padding:1rem;">
            <div style="background:var(--white);border:1px solid var(--gold);max-width:540px;width:100%;max-height:92vh;overflow-y:auto;position:relative;padding:clamp(1.5rem,4vw,2.5rem);">
                <button type="button" id="promo-popup-close" aria-label="Close Promotion" style="position:absolute;top:0.9rem;right:0.9rem;width:34px;height:34px;border:1px solid var(--border);background:var(--white);display:inline-flex;align-items:center;justify-content:center;cursor:pointer;z-index:5;">
                    <i data-lucide="x" style="width:18px;height:18px;"></i>
                </button>
                <div style="text-align:center;margin-bottom:1.25rem;">
                    <span class="eyebrow">2027 Atelier Privilege</span>
                    <h2 class="font-serif" style="font-size:clamp(1.65rem,4vw,2.25rem);font-weight:400;margin:0.35rem 0;">Welcome to ZYRA Atelier</h2>
                    <div style="font-size:clamp(1.75rem,4vw,2.25rem);font-family:var(--font-serif);color:var(--gold);line-height:1.1;margin-bottom:0.45rem;">15% OFF</div>
                    <p class="text-grey" style="font-size:0.86rem;line-height:1.55;margin:0;">Unlock your exclusive first-purchase invitation across timepieces, leather goods, and eyewear.</p>
                </div>
                <form id="promo-lead-form" novalidate style="display:flex;flex-direction:column;gap:0.85rem;">
                    <input type="hidden" id="promo-country-id" value="US">
                    <div>
                        <label for="promo-full-name" class="luxury-label" style="margin-bottom:0.3rem;">Full Name <span style="color:var(--gold);">*</span></label>
                        <input type="text" id="promo-full-name" required class="luxury-input" placeholder="e.g. Elena Vance" autocomplete="name">
                    </div>
                    <div>
                        <label for="promo-email" class="luxury-label" style="margin-bottom:0.3rem;">Email Address <span class="text-grey" style="font-weight:400;text-transform:none;letter-spacing:0;">(optional if mobile provided)</span></label>
                        <input type="email" id="promo-email" class="luxury-input" placeholder="you@example.com" autocomplete="email">
                    </div>
                    <div style="position:relative;">
                        <label class="luxury-label" style="margin-bottom:0.3rem;">Country &amp; Dialing Code</label>
                        <button type="button" id="promo-country-trigger" class="luxury-input" style="width:100%;text-align:left;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;background:var(--white);cursor:pointer;">
                            <span id="promo-country-label" style="display:inline-flex;align-items:center;gap:0.5rem;font-size:0.88rem;"><span>🇺🇸</span><span>United States (+1)</span></span>
                            <span style="font-size:0.7rem;color:var(--grey);">▼</span>
                        </button>
                        <div id="promo-country-menu" style="display:none;position:absolute;left:0;right:0;top:calc(100% + 4px);background:var(--white);border:1px solid var(--gold);z-index:30;box-shadow:0 12px 30px rgba(0,0,0,0.12);">
                            <div style="padding:0.5rem;border-bottom:1px solid var(--border);background:var(--ivory);">
                                <input type="text" id="promo-country-search" class="luxury-input" placeholder="Search country or code..." style="padding:0.45rem 0.65rem;font-size:0.82rem;">
                            </div>
                            <div id="promo-country-list" style="max-height:170px;overflow-y:auto;"></div>
                        </div>
                    </div>
                    <div>
                        <label for="promo-mobile" class="luxury-label" style="margin-bottom:0.3rem;">Mobile Number <span class="text-grey" style="font-weight:400;text-transform:none;letter-spacing:0;">(optional if email provided)</span></label>
                        <div style="display:flex;align-items:stretch;">
                            <span id="promo-dial-prefix" style="display:inline-flex;align-items:center;padding:0 0.85rem;background:var(--ivory);border:1px solid var(--border);border-right:none;font-size:0.86rem;font-weight:500;white-space:nowrap;">🇺🇸 +1</span>
                            <input type="tel" id="promo-mobile" class="luxury-input" placeholder="Mobile number" autocomplete="tel-national" style="flex:1;">
                        </div>
                        <p style="font-size:0.72rem;color:var(--grey);margin:0.3rem 0 0;">At least one valid contact (email or mobile number) is required.</p>
                    </div>
                    <label style="display:flex;align-items:flex-start;gap:0.55rem;font-size:0.78rem;color:var(--grey);line-height:1.45;cursor:pointer;margin-top:0.15rem;">
                        <input type="checkbox" id="promo-consent" value="1" checked style="margin-top:0.2rem;accent-color:var(--black);">
                        <span>I agree to ZYRA's privacy policy and consent to receive my exclusive offer and promotional updates via email or WhatsApp.</span>
                    </label>
                    <div id="promo-form-error" style="display:none;padding:0.65rem 0.85rem;border:1px solid #9e3b3b;background:#fdf6f6;color:#9e3b3b;font-size:0.8rem;"></div>
                    <button type="submit" id="promo-submit-btn" class="btn-luxury" style="width:100%;margin-top:0.2rem;">Unlock My Offer</button>
                </form>
                <div id="promo-success-view" style="display:none;text-align:center;padding-top:0.5rem;">
                    <div style="display:inline-block;padding:0.35rem 0.85rem;border:1px solid var(--gold);color:var(--gold);font-size:0.7rem;letter-spacing:0.16em;text-transform:uppercase;margin-bottom:0.85rem;">Offer Unlocked</div>
                    <h3 class="font-serif" style="font-size:1.45rem;font-weight:500;margin:0 0 0.65rem;">Congratulations! Your exclusive offer is ready.</h3>
                    <p class="text-grey" style="font-size:0.85rem;margin-bottom:1.15rem;">Use this code at checkout to enjoy your 15% atelier privilege:</p>
                    <div style="display:flex;align-items:center;justify-content:center;gap:0.65rem;padding:0.85rem 1rem;background:var(--ivory);border:1px dashed var(--gold);margin-bottom:1.35rem;flex-wrap:wrap;">
                        <span id="promo-coupon-code" style="font-weight:600;letter-spacing:0.18em;font-size:1rem;">ZYRA15</span>
                        <button type="button" id="promo-copy-btn" class="btn-outline" style="padding:0.4rem 0.9rem;font-size:0.68rem;">Copy Coupon</button>
                    </div>
                    <a href="./shop.html" class="btn-luxury" style="width:100%;display:inline-flex;justify-content:center;">Shop Now</a>
                </div>
            </div>
        </div>`;

        document.body.insertAdjacentHTML('afterbegin', headerHtml);
        document.body.insertAdjacentHTML('beforeend', footerHtml + modalHtml);
    }

    window.zyraRenderCard = function (p) {
        const wishlist = getWishlist();
        const isW = wishlist.includes(p.id);
        const hoverImg = p.gallery && p.gallery.length > 1 ? p.gallery[1] : p.image;
        const hasHover = hoverImg && hoverImg !== p.image;
        const defaultColor = (p.colors && p.colors[0] && p.colors[0].name) || 'Signature';

        return `
        <article class="product-card" data-aos="fade-up">
            <div class="product-media ${hasHover ? 'has-hover' : ''}">
                ${p.discount ? `<span class="discount-pill">-${p.discount}%</span>` : ''}
                <button type="button" class="wishlist-btn js-wishlist-toggle ${isW ? 'active' : ''}" data-product-id="${p.id}" aria-label="Save ${p.name} to Wishlist">
                    <i data-lucide="heart" style="width:16px;height:16px;stroke-width:1.6;"></i>
                </button>
                <a href="./product.html?slug=${encodeURIComponent(p.slug)}" class="media-link">
                    <img src="${p.image}" alt="${p.name}" class="primary-img" loading="lazy">
                    ${hasHover ? `<img src="${hoverImg}" alt="${p.name} alternate view" class="hover-img" loading="lazy">` : ''}
                </a>
                <div class="quick-actions">
                    <button type="button" class="quick-action-btn js-quick-view" data-product-id="${p.id}">Quick View</button>
                    <button type="button" class="quick-action-btn js-add-to-bag" data-product-id="${p.id}" data-color="${defaultColor}">Add to Bag</button>
                </div>
            </div>
            <div class="product-info">
                <div>
                    <div class="product-category">${p.category_name}</div>
                    <h3 class="product-title"><a href="./product.html?slug=${encodeURIComponent(p.slug)}">${p.name}</a></h3>
                </div>
                <div class="product-price-row">
                    <div>
                        <span class="product-price">$${p.price.toFixed(2)}</span>
                        ${p.compare_at_price ? `<span class="product-compare" style="margin-left:0.45rem;">$${p.compare_at_price.toFixed(2)}</span>` : ''}
                    </div>
                    ${p.colors && p.colors.length ? `<div class="card-swatches">${p.colors.slice(0, 3).map(c => `<span class="card-swatch-dot" title="${c.name}" style="background-color:${c.hex};"></span>`).join('')}</div>` : ''}
                </div>
            </div>
        </article>`;
    };

    window.ZYRA_STATE = { getCart, saveCart, getWishlist, saveWishlist, getOrders, getUser, showToast, updateCartBadges };

    document.addEventListener('DOMContentLoaded', () => {
        injectChrome();
        updateCartBadges();

        if (window.lucide) lucide.createIcons();
        if (window.AOS) AOS.init({ duration: 750, once: true, offset: 40, easing: 'ease-out-cubic' });
        if (window.gsap) {
            const heroEls = document.querySelectorAll('.gsap-hero');
            if (heroEls.length) {
                gsap.from(heroEls, { y: 26, opacity: 0, duration: 0.9, stagger: 0.12, ease: 'power3.out', clearProps: 'transform' });
            }
        }

        // Search Drawer
        const searchToggle = document.getElementById('search-toggle');
        const searchDrawer = document.getElementById('search-drawer');
        const searchInput = document.getElementById('search-drawer-input');
        if (searchToggle && searchDrawer) {
            searchToggle.addEventListener('click', () => {
                searchDrawer.classList.toggle('open');
                if (searchDrawer.classList.contains('open') && searchInput) searchInput.focus();
            });
        }

        // Mobile Drawer
        const mobileOpen = document.getElementById('mobile-menu-open');
        const mobileClose = document.getElementById('mobile-menu-close');
        const mobileDrawer = document.getElementById('mobile-drawer');
        if (mobileOpen && mobileDrawer) {
            mobileOpen.addEventListener('click', () => { mobileDrawer.classList.add('open'); document.body.style.overflow = 'hidden'; });
        }
        if (mobileClose && mobileDrawer) {
            mobileClose.addEventListener('click', () => { mobileDrawer.classList.remove('open'); document.body.style.overflow = ''; });
        }

        // Wishlist toggle
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.js-wishlist-toggle');
            if (!btn) return;
            e.preventDefault();
            const pid = parseInt(btn.dataset.productId, 10);
            const p = PRODUCTS.find((x) => x.id === pid);
            let list = getWishlist();
            let added = false;
            if (list.includes(pid)) {
                list = list.filter((id) => id !== pid);
                showToast(`${p ? p.name : 'Piece'} removed from wishlist.`);
            } else {
                list.push(pid);
                added = true;
                showToast(`${p ? p.name : 'Piece'} saved to wishlist.`);
            }
            saveWishlist(list);
            document.querySelectorAll(`.js-wishlist-toggle[data-product-id="${pid}"]`).forEach((el) => el.classList.toggle('active', added));
        });

        // Add to Bag
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.js-add-to-bag');
            if (!btn) return;
            e.preventDefault();
            const pid = parseInt(btn.dataset.productId, 10);
            const p = PRODUCTS.find((x) => x.id === pid);
            if (!p) return;
            const color = btn.dataset.color || ((p.colors && p.colors[0] && p.colors[0].name) || 'Signature');
            const qty = parseInt(btn.dataset.quantity || '1', 10);
            const cart = getCart();
            const existing = cart.find((i) => i.product_id === pid && i.color === color);
            if (existing) {
                existing.quantity += qty;
            } else {
                cart.push({ product_id: pid, color, quantity: qty });
            }
            saveCart(cart);
            showToast(`${p.name} added to your bag.`);
        });

        // Quick View Modal
        const qvBackdrop = document.getElementById('qv-backdrop');
        const qvClose = document.getElementById('qv-close');
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.js-quick-view');
            if (!btn || !qvBackdrop) return;
            e.preventDefault();
            const pid = parseInt(btn.dataset.productId, 10);
            const p = PRODUCTS.find((x) => x.id === pid);
            if (!p) return;

            document.getElementById('qv-img').src = p.image;
            document.getElementById('qv-img').alt = p.name;
            document.getElementById('qv-category').textContent = p.category_name;
            document.getElementById('qv-title').textContent = p.name;
            document.getElementById('qv-price').textContent = `$${p.price.toFixed(2)}`;
            const compareEl = document.getElementById('qv-compare');
            if (p.compare_at_price) {
                compareEl.textContent = `$${p.compare_at_price.toFixed(2)}`;
                compareEl.style.display = 'inline';
            } else {
                compareEl.style.display = 'none';
            }
            document.getElementById('qv-desc').textContent = p.description;
            document.getElementById('qv-material').textContent = p.material || 'Atelier Craftsmanship';
            document.getElementById('qv-link').href = `./product.html?slug=${encodeURIComponent(p.slug)}`;

            const addBtn = document.getElementById('qv-add-btn');
            addBtn.dataset.productId = p.id;
            addBtn.dataset.color = (p.colors && p.colors[0] && p.colors[0].name) || 'Signature';

            const swatchWrap = document.getElementById('qv-swatches');
            swatchWrap.innerHTML = '';
            (p.colors || []).forEach((c, idx) => {
                const s = document.createElement('button');
                s.type = 'button';
                s.className = `swatch-btn ${idx === 0 ? 'active' : ''}`;
                s.title = c.name;
                s.innerHTML = `<span class="swatch-inner" style="background-color:${c.hex}"></span>`;
                s.addEventListener('click', () => {
                    swatchWrap.querySelectorAll('.swatch-btn').forEach((b) => b.classList.remove('active'));
                    s.classList.add('active');
                    addBtn.dataset.color = c.name;
                });
                swatchWrap.appendChild(s);
            });

            qvBackdrop.classList.add('open');
            document.body.style.overflow = 'hidden';
        });

        if (qvClose && qvBackdrop) {
            qvClose.addEventListener('click', () => { qvBackdrop.classList.remove('open'); document.body.style.overflow = ''; });
            qvBackdrop.addEventListener('click', (e) => {
                if (e.target === qvBackdrop) { qvBackdrop.classList.remove('open'); document.body.style.overflow = ''; }
            });
        }

        const scrollTopBtn = document.getElementById('zyra-scroll-top');
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Promotional Lead Capture Pop-up (Static Mirror)
        const promoBackdrop = document.getElementById('promo-popup-backdrop');
        if (promoBackdrop) {
            const countries = [
                { iso: 'US', flag: '🇺🇸', name: 'United States', dial: '+1', min: 10, max: 10 },
                { iso: 'IN', flag: '🇮🇳', name: 'India', dial: '+91', min: 10, max: 10 },
                { iso: 'GB', flag: '🇬🇧', name: 'United Kingdom', dial: '+44', min: 10, max: 11 },
                { iso: 'AE', flag: '🇦🇪', name: 'United Arab Emirates', dial: '+971', min: 9, max: 9 },
                { iso: 'FR', flag: '🇫🇷', name: 'France', dial: '+33', min: 9, max: 9 },
                { iso: 'IT', flag: '🇮🇹', name: 'Italy', dial: '+39', min: 9, max: 11 },
                { iso: 'DE', flag: '🇩🇪', name: 'Germany', dial: '+49', min: 10, max: 12 },
                { iso: 'CA', flag: '🇨🇦', name: 'Canada', dial: '+1', min: 10, max: 10 },
                { iso: 'AU', flag: '🇦🇺', name: 'Australia', dial: '+61', min: 9, max: 9 },
                { iso: 'SG', flag: '🇸🇬', name: 'Singapore', dial: '+65', min: 8, max: 8 },
            ];
            const listEl = document.getElementById('promo-country-list');
            const menuEl = document.getElementById('promo-country-menu');
            const triggerEl = document.getElementById('promo-country-trigger');
            const searchEl = document.getElementById('promo-country-search');
            const labelEl = document.getElementById('promo-country-label');
            const dialPrefixEl = document.getElementById('promo-dial-prefix');
            const countryIdEl = document.getElementById('promo-country-id');
            let minLen = 10;
            let maxLen = 10;

            if (listEl) {
                listEl.innerHTML = countries.map((c) => `
                    <button type="button" class="promo-country-option" data-iso="${c.iso}" data-flag="${c.flag}" data-name="${c.name}" data-dial="${c.dial}" data-min="${c.min}" data-max="${c.max}" style="width:100%;text-align:left;padding:0.5rem 0.75rem;display:flex;align-items:center;justify-content:space-between;font-size:0.84rem;border-bottom:1px solid rgba(0,0,0,0.04);background:transparent;cursor:pointer;">
                        <span>${c.flag} ${c.name}</span>
                        <span style="color:var(--grey);font-size:0.78rem;">${c.dial}</span>
                    </button>`).join('');
            }

            const options = Array.from(document.querySelectorAll('.promo-country-option'));
            triggerEl?.addEventListener('click', (e) => {
                e.stopPropagation();
                const open = menuEl.style.display === 'block';
                menuEl.style.display = open ? 'none' : 'block';
                if (!open) setTimeout(() => searchEl?.focus(), 40);
            });
            document.addEventListener('click', (e) => {
                if (menuEl && !menuEl.contains(e.target) && e.target !== triggerEl) menuEl.style.display = 'none';
            });
            searchEl?.addEventListener('input', () => {
                const q = searchEl.value.trim().toLowerCase();
                options.forEach((o) => {
                    o.style.display = `${o.dataset.name} ${o.dataset.dial}`.toLowerCase().includes(q) ? 'flex' : 'none';
                });
            });
            options.forEach((o) => {
                o.addEventListener('click', () => {
                    countryIdEl.value = o.dataset.iso;
                    labelEl.innerHTML = `<span>${o.dataset.flag}</span><span>${o.dataset.name} (${o.dataset.dial})</span>`;
                    dialPrefixEl.textContent = `${o.dataset.flag} ${o.dataset.dial}`;
                    minLen = parseInt(o.dataset.min || '7', 10);
                    maxLen = parseInt(o.dataset.max || '15', 10);
                    menuEl.style.display = 'none';
                });
            });

            if (!localStorage.getItem('zyra_promo_submitted_1') && !sessionStorage.getItem('zyra_promo_seen_1')) {
                setTimeout(() => {
                    promoBackdrop.classList.add('open');
                    sessionStorage.setItem('zyra_promo_seen_1', '1');
                }, 600);
            }

            document.getElementById('promo-popup-close')?.addEventListener('click', () => promoBackdrop.classList.remove('open'));
            promoBackdrop.addEventListener('click', (e) => { if (e.target === promoBackdrop) promoBackdrop.classList.remove('open'); });

            const promoForm = document.getElementById('promo-lead-form');
            const errEl = document.getElementById('promo-form-error');
            promoForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                errEl.style.display = 'none';
                const fullName = document.getElementById('promo-full-name').value.trim();
                const email = document.getElementById('promo-email').value.trim();
                const mobile = document.getElementById('promo-mobile').value.trim();
                const digits = mobile.replace(/\D+/g, '');
                const consent = document.getElementById('promo-consent').checked;

                const fail = (m) => { errEl.textContent = m; errEl.style.display = 'block'; };
                if (fullName.length < 2) return fail('Please enter your full name.');
                if (!email && !digits) return fail('Please provide at least an email address or a mobile number.');
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return fail('Please enter a valid email address.');
                if (mobile && (digits.length < minLen || digits.length > maxLen)) return fail(`Please enter a valid mobile number (${minLen}–${maxLen} digits).`);
                if (!consent) return fail('Please accept the privacy and promotional communication consent.');

                const leads = JSON.parse(localStorage.getItem('zyra_promo_leads') || '[]');
                leads.push({ fullName, email, country: countryIdEl.value, mobile: digits ? `${dialPrefixEl.textContent.split(' ').pop()}${digits}` : '', coupon: 'ZYRA15', submittedAt: new Date().toISOString() });
                localStorage.setItem('zyra_promo_leads', JSON.stringify(leads));
                localStorage.setItem('zyra_promo_submitted_1', '1');

                promoForm.style.display = 'none';
                document.getElementById('promo-success-view').style.display = 'block';
            });

            document.getElementById('promo-copy-btn')?.addEventListener('click', () => {
                navigator.clipboard?.writeText('ZYRA15');
                showToast('Coupon ZYRA15 copied to clipboard.');
            });
        }
    });
})();
