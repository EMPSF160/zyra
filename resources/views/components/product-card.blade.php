@props(['product', 'wishlistIds' => []])

@php
    $isWishlisted = in_array($product->id, $wishlistIds ?? [], true);
    $hoverImg = $product->hover_image;
    $hasHover = $hoverImg && $hoverImg !== $product->image;
    $defaultColor = $product->colors[0]['name'] ?? 'Signature';
@endphp

<article class="product-card" data-aos="fade-up">
    <div class="product-media {{ $hasHover ? 'has-hover' : '' }}">
        @if($product->discount_percentage)
            <span class="discount-pill">-{{ $product->discount_percentage }}%</span>
        @endif

        <button type="button"
                class="wishlist-btn js-wishlist-toggle {{ $isWishlisted ? 'active' : '' }}"
                data-product-id="{{ $product->id }}"
                aria-label="Save {{ $product->name }} to Wishlist">
            <i data-lucide="heart" style="width: 16px; height: 16px; stroke-width: 1.6;"></i>
        </button>

        <a href="{{ route('product.show', $product->slug) }}" class="media-link">
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="primary-img" loading="lazy">
            @if($hasHover)
                <img src="{{ $hoverImg }}" alt="{{ $product->name }} alternate view" class="hover-img" loading="lazy">
            @endif
        </a>

        <div class="quick-actions">
            <button type="button" class="quick-action-btn js-quick-view" data-product-id="{{ $product->id }}">
                Quick View
            </button>
            <button type="button" class="quick-action-btn js-add-to-bag" data-product-id="{{ $product->id }}" data-color="{{ $defaultColor }}">
                Add to Bag
            </button>
        </div>
    </div>

    <div class="product-info">
        <div>
            <div class="product-category">{{ $product->category?->name ?? 'Atelier' }}</div>
            <h3 class="product-title">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>
        </div>

        <div class="product-price-row">
            <div>
                <span class="product-price">${{ number_format($product->price, 2) }}</span>
                @if($product->compare_at_price)
                    <span class="product-compare" style="margin-left: 0.45rem;">${{ number_format($product->compare_at_price, 2) }}</span>
                @endif
            </div>
            @if(!empty($product->colors))
                <div class="card-swatches">
                    @foreach(array_slice($product->colors, 0, 3) as $c)
                        <span class="card-swatch-dot" title="{{ $c['name'] ?? '' }}" style="background-color: {{ $c['hex'] ?? '#171717' }};"></span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</article>
