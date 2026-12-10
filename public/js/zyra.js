document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        lucide.createIcons();
    }

    if (window.AOS) {
        AOS.init({
            duration: 750,
            once: true,
            offset: 40,
            easing: 'ease-out-cubic',
        });
    }

    // GSAP subtle entrance for editorial hero
    if (window.gsap) {
        const heroEls = document.querySelectorAll('.gsap-hero');
        if (heroEls.length) {
            gsap.from(heroEls, {
                y: 26,
                opacity: 0,
                duration: 0.9,
                stagger: 0.12,
                ease: 'power3.out',
                clearProps: 'transform',
            });
        }
    }

    // Swiper: Best Sellers Slider
    if (window.Swiper && document.querySelector('.best-sellers-swiper')) {
        new Swiper('.best-sellers-swiper', {
            slidesPerView: 1.2,
            spaceBetween: 16,
            navigation: {
                nextEl: '.bs-next',
                prevEl: '.bs-prev',
            },
            breakpoints: {
                480: { slidesPerView: 2, spaceBetween: 18 },
                768: { slidesPerView: 3, spaceBetween: 20 },
                1200: { slidesPerView: 4, spaceBetween: 24 },
            },
        });
    }

    // Search Drawer
    const searchToggle = document.getElementById('search-toggle');
    const searchDrawer = document.getElementById('search-drawer');
    const searchInput = document.getElementById('search-drawer-input');
    if (searchToggle && searchDrawer) {
        searchToggle.addEventListener('click', () => {
            searchDrawer.classList.toggle('open');
            if (searchDrawer.classList.contains('open') && searchInput) {
                searchInput.focus();
            }
        });
    }

    // Mobile Menu Drawer (<= 1024px)
    const mobileOpen = document.getElementById('mobile-menu-open');
    const mobileClose = document.getElementById('mobile-menu-close');
    const mobileDrawer = document.getElementById('mobile-drawer');
    if (mobileOpen && mobileDrawer) {
        mobileOpen.addEventListener('click', () => {
            mobileDrawer.classList.add('open');
            document.body.style.overflow = 'hidden';
        });
    }
    if (mobileClose && mobileDrawer) {
        mobileClose.addEventListener('click', () => {
            mobileDrawer.classList.remove('open');
            document.body.style.overflow = '';
        });
    }

    // Toast Helper
    window.showZyraToast = function (message) {
        const toast = document.getElementById('zyra-toast');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(window._zyraToastTimer);
        window._zyraToastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    };

    // CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // AJAX Wishlist Toggle
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-wishlist-toggle');
        if (!btn) return;
        e.preventDefault();
        const productId = btn.dataset.productId;
        try {
            const res = await fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ product_id: productId }),
            });
            const data = await res.json();
            document.querySelectorAll(`.js-wishlist-toggle[data-product-id="${productId}"]`).forEach((el) => {
                el.classList.toggle('active', data.added);
            });
            window.showZyraToast(data.message);
        } catch (err) {
            console.error(err);
        }
    });

    // AJAX Quick Add to Bag
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-add-to-bag');
        if (!btn) return;
        e.preventDefault();
        const productId = btn.dataset.productId;
        const color = btn.dataset.color || '';
        const quantity = parseInt(btn.dataset.quantity || '1', 10);

        try {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ product_id: productId, color, quantity }),
            });
            const data = await res.json();
            document.querySelectorAll('.js-cart-count').forEach((badge) => {
                badge.textContent = data.cart_count;
                badge.style.display = data.cart_count > 0 ? 'inline-flex' : 'none';
            });
            window.showZyraToast(data.message);
        } catch (err) {
            console.error(err);
        }
    });

    // Quick View Modal
    const qvBackdrop = document.getElementById('qv-backdrop');
    const qvClose = document.getElementById('qv-close');

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-quick-view');
        if (!btn || !qvBackdrop) return;
        e.preventDefault();
        const productId = btn.dataset.productId;

        try {
            const res = await fetch(`/api/products/${productId}`);
            const p = await res.json();

            document.getElementById('qv-img').src = p.image;
            document.getElementById('qv-img').alt = p.name;
            document.getElementById('qv-category').textContent = p.category;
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
            document.getElementById('qv-link').href = p.url;

            const addBtn = document.getElementById('qv-add-btn');
            addBtn.dataset.productId = p.id;
            addBtn.dataset.color = p.colors?.[0]?.name || 'Signature';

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
        } catch (err) {
            console.error(err);
        }
    });

    if (qvClose && qvBackdrop) {
        qvClose.addEventListener('click', () => {
            qvBackdrop.classList.remove('open');
            document.body.style.overflow = '';
        });
        qvBackdrop.addEventListener('click', (e) => {
            if (e.target === qvBackdrop) {
                qvBackdrop.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    }

    const scrollTopBtn = document.getElementById('zyra-scroll-top');
    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
