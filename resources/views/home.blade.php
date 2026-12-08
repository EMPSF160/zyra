@extends('layouts.app')

@section('title', 'ZYRA | Premium Accessories — The Art of Everyday Luxury')

@section('content')
    <!-- 1. Asymmetrical Editorial Hero -->
    <section class="hero-editorial">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow gsap-hero">Atelier Collection · 2027</span>
                <h1 class="hero-title gsap-hero">
                    The Art of <em>Everyday</em> Luxury
                </h1>
                <p class="hero-desc gsap-hero">
                    Architectural timepieces, full-grain Italian leather, and sculpted eyewear designed with quiet precision for modern permanence.
                </p>
                <div class="gsap-hero" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: inherit;">
                    <a href="{{ route('shop.index') }}" class="btn-luxury">
                        Shop Collection
                        <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
                    </a>
                    <a href="{{ route('shop.index', ['filter' => 'new']) }}" class="btn-outline">
                        New Arrivals
                    </a>
                </div>
            </div>

            <div class="hero-visual gsap-hero">
                <div class="hero-main-frame">
                    @if($heroProduct)
                        <img src="{{ $heroProduct->image }}" alt="{{ $heroProduct->name }}">
                        <a href="{{ route('product.show', $heroProduct->slug) }}"
                           style="position: absolute; bottom: 1.25rem; left: 1.25rem; right: 1.25rem; display: flex; justify-content: space-between; align-items: center; padding-top: 0.75rem; border-top: 1px solid var(--border); font-size: 0.78rem;">
                            <span style="letter-spacing: 0.12em; text-transform: uppercase;">{{ $heroProduct->name }}</span>
                            <span class="text-gold" style="font-weight: 600;">${{ number_format($heroProduct->price, 0) }}</span>
                        </a>
                    @endif
                </div>

                @if($newArrivals->count() > 1)
                    @php $sidePiece = $newArrivals->skip(1)->first(); @endphp
                    <a href="{{ route('product.show', $sidePiece->slug) }}" class="hero-side-card">
                        <img src="{{ $sidePiece->image }}" alt="{{ $sidePiece->name }}">
                        <div class="eyebrow" style="font-size: 0.62rem;">Featured</div>
                        <div class="font-serif" style="font-size: 1.05rem; margin-top: 0.2rem;">{{ $sidePiece->name }}</div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Atelier Pillars Strip -->
    <section class="atelier-strip">
        <div class="container atelier-strip-grid">
            <div class="atelier-strip-item"><i data-lucide="award" style="width:15px;height:15px;color:var(--gold);"></i><span>Italian Full-Grain Leather</span></div>
            <div class="atelier-strip-item"><i data-lucide="watch" style="width:15px;height:15px;color:var(--gold);"></i><span>Sapphire Crystal Horology</span></div>
            <div class="atelier-strip-item"><i data-lucide="gift" style="width:15px;height:15px;color:var(--gold);"></i><span>Signature Gift Presentation</span></div>
            <div class="atelier-strip-item"><i data-lucide="truck" style="width:15px;height:15px;color:var(--gold);"></i><span>Insured Express Courier</span></div>
        </div>
    </section>

    <!-- 2. Men, Women & Unisex Collection Sections -->
    <section class="section-pad">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div>
                    <span class="eyebrow">Curated Universes</span>
                    <h2 class="section-heading" style="margin-top: 0.4rem;">The Collections</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="btn-outline">Explore All</a>
            </div>

            <div class="collections-trio">
                @php
                    $trio = [
                        [
                            'title' => 'Men',
                            'subtitle' => 'Timepieces, Carryalls & Fine Leather',
                            'route' => route('collections.show', 'men'),
                            'img' => $menHighlight->first()?->image ?? '/images/products/watches/image-107.png',
                        ],
                        [
                            'title' => 'Women',
                            'subtitle' => 'Sculptural Handbags, Silk & Belts',
                            'route' => route('collections.show', 'women'),
                            'img' => $womenHighlight->first()?->image ?? '/images/products/women bags/image-155.png',
                        ],
                        [
                            'title' => 'Unisex',
                            'subtitle' => 'Eyewear, Tech Cases & Objects',
                            'route' => route('collections.show', 'unisex'),
                            'img' => $unisexHighlight->first()?->image ?? '/images/products/sunglasses/image-118.png',
                        ],
                    ];
                @endphp

                @foreach($trio as $col)
                    <a href="{{ $col['route'] }}" class="collection-tile" data-aos="fade-up">
                        <div>
                            <span class="eyebrow">ZYRA Atelier</span>
                            <h3 class="font-serif" style="font-size: 2.25rem; font-weight: 400; margin-top: 0.3rem;">{{ $col['title'] }}</h3>
                            <p class="text-grey" style="font-size: 0.88rem; margin-top: 0.35rem;">{{ $col['subtitle'] }}</p>
                        </div>

                        <div class="collection-tile-img">
                            <img src="{{ $col['img'] }}" alt="{{ $col['title'] }} Collection">
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 1rem; border-top: 1px solid var(--border); font-size: 0.74rem; letter-spacing: 0.16em; text-transform: uppercase;">
                            <span>Discover {{ $col['title'] }}</span>
                            <i data-lucide="arrow-up-right" style="width: 16px; height: 16px; color: var(--gold);"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. New Arrivals Grid -->
    <section class="section-pad" style="padding-top: 0;">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div>
                    <span class="eyebrow">Seasonal Editions</span>
                    <h2 class="section-heading" style="margin-top: 0.4rem;">New Arrivals</h2>
                </div>
                <a href="{{ route('shop.index', ['filter' => 'new']) }}" class="btn-outline">View All New</a>
            </div>

            <div class="product-grid">
                @foreach($newArrivals as $product)
                    <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Editorial Promotional Banner -->
    <section class="editorial-banner">
        <div class="container editorial-split">
            <div data-aos="fade-right">
                <span class="eyebrow">Horology &amp; Craft</span>
                <h2 class="section-heading" style="margin: 0.75rem 0 1.25rem;">
                    Precision in Brushed Steel &amp; Champagne Gold
                </h2>
                <p class="text-grey" style="font-size: 0.96rem; max-width: 460px; margin-bottom: 2rem;">
                    Each ZYRA timepiece and leather piece undergoes forty-two hand-finishing stages. Designed to age with quiet character across decades.
                </p>
                <a href="{{ route('category.show', 'watches') }}" class="btn-luxury">Explore Timepieces</a>
            </div>

            <div data-aos="fade-left" style="background: var(--white); border: 1px solid var(--border); padding: 3rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 4/3;">
                <img src="{{ $menHighlight->first()?->image ?? '/images/products/watches/image-107.png' }}" alt="ZYRA Signature Timepiece" style="max-height: 320px; object-fit: contain;">
            </div>
        </div>
    </section>

    <!-- 5. Best Sellers (Swiper.js Slider) -->
    <section class="section-pad">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div>
                    <span class="eyebrow">Most Coveted</span>
                    <h2 class="section-heading" style="margin-top: 0.4rem;">Best Sellers</h2>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <button type="button" class="bs-prev" aria-label="Previous Best Sellers" style="width: 42px; height: 42px; border: 1px solid var(--border-strong); display: inline-flex; align-items: center; justify-content: center; background: var(--white);">
                        <i data-lucide="chevron-left" style="width: 18px; height: 18px;"></i>
                    </button>
                    <button type="button" class="bs-next" aria-label="Next Best Sellers" style="width: 42px; height: 42px; border: 1px solid var(--border-strong); display: inline-flex; align-items: center; justify-content: center; background: var(--white);">
                        <i data-lucide="chevron-right" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>
            </div>

            <div class="swiper best-sellers-swiper">
                <div class="swiper-wrapper">
                    @foreach($bestSellers as $product)
                        <div class="swiper-slide" style="height: auto;">
                            <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Brand Story Section -->
    <section class="section-pad brand-story-section">
        <div class="container editorial-split">
            <div data-aos="fade-up" style="background: var(--ivory); border: 1px solid var(--border); padding: 3rem; display: flex; align-items: center; justify-content: center; aspect-ratio: 4/3;">
                <img src="{{ $womenHighlight->first()?->image ?? '/images/products/women bags/image-155.png' }}" alt="ZYRA Atelier Craftsmanship" style="max-height: 320px; object-fit: contain;">
            </div>

            <div data-aos="fade-up">
                <span class="eyebrow">The Maison</span>
                <h2 class="section-heading" style="margin: 0.75rem 0 1.25rem;">
                    Quiet Luxury, Built for Everyday Rituals
                </h2>
                <p class="text-grey" style="font-size: 0.96rem; margin-bottom: 1.25rem; line-height: 1.8;">
                    Founded on the belief that true luxury whispers, ZYRA strips away excess ornamentation in favor of pure proportion, vegetable-tanned leathers, and signature champagne-gold hardware.
                </p>
                <p class="text-grey" style="font-size: 0.96rem; margin-bottom: 2rem; line-height: 1.8;">
                    From your morning timepiece to your evening silk square, every object is conceived to move effortlessly between cities, seasons, and wardrobes.
                </p>
                <a href="{{ route('shop.index') }}" class="btn-gold">Discover the Maison</a>
            </div>
        </div>
    </section>

    <!-- 7. Newsletter Subscription -->
    <section class="section-pad newsletter-section">
        <div class="container" data-aos="fade-up">
            <span class="eyebrow">Private Access</span>
            <h2 class="section-heading" style="margin: 0.5rem 0 1rem;">Join the ZYRA Atelier</h2>
            <p class="text-grey" style="max-width: 480px; margin: 0 auto; font-size: 0.94rem;">
                Receive early invitations to limited seasonal releases, private archive sales, and editorial dispatches.
            </p>

            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                @csrf
                <input type="email" name="email" required placeholder="Enter your email address" aria-label="Email address">
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>
@endsection
