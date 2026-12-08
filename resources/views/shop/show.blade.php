@extends('layouts.app')

@section('title', $product->name . ' | ZYRA')

@section('content')
    <section style="padding: 1.25rem 0; border-bottom: 1px solid var(--border); background: var(--white);">
        <div class="container" style="font-size: 0.74rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--grey); display: flex; gap: 0.6rem; flex-wrap: wrap;">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
            <span>/</span>
            <span style="color: var(--black);">{{ $product->name }}</span>
        </div>
    </section>

    <section class="section-pad" style="padding-top: 3rem;">
        <div class="container">
            <div class="pdp-grid">
                <!-- Left: Large Product Gallery -->
                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <div style="background: var(--white); border: 1px solid var(--border); aspect-ratio: 4/4.3; display: flex; align-items: center; justify-content: center; padding: clamp(2rem, 5vw, 4rem); position: relative;">
                        @if($product->discount_percentage)
                            <span class="discount-pill">-{{ $product->discount_percentage }}%</span>
                        @endif
                        <img id="pdp-main-image" src="{{ $product->image }}" alt="{{ $product->name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>

                    @php $gallery = $product->gallery ?? [$product->image]; @endphp
                    @if(count($gallery) > 1)
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
                            @foreach($gallery as $idx => $img)
                                <button type="button"
                                        class="pdp-thumb"
                                        onclick="document.getElementById('pdp-main-image').src='{{ $img }}'"
                                        style="background: var(--white); border: 1px solid {{ $idx === 0 ? 'var(--gold)' : 'var(--border)' }}; aspect-ratio: 1/1; padding: 0.75rem; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ $img }}" alt="{{ $product->name }} view {{ $idx + 1 }}" style="max-height: 100%; object-fit: contain;">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right: Clean Purchasing Panel -->
                <div class="pdp-panel">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                        <span class="eyebrow">{{ $product->category->name }} · {{ ucfirst($product->gender) }}</span>
                        <span style="font-size: 0.72rem; color: var(--grey); letter-spacing: 0.1em;">{{ $product->sku }}</span>
                    </div>

                    <h1 class="font-serif" style="font-size: clamp(2rem, 3vw, 2.75rem); font-weight: 400; line-height: 1.15; margin: 0.5rem 0 1rem;">
                        {{ $product->name }}
                    </h1>

                    <div style="display: flex; align-items: baseline; gap: 0.85rem; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border);">
                        <span style="font-size: 1.45rem; font-weight: 500;">${{ number_format($product->price, 2) }}</span>
                        @if($product->compare_at_price)
                            <span style="font-size: 1rem; color: var(--grey); text-decoration: line-through;">${{ number_format($product->compare_at_price, 2) }}</span>
                            <span style="font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--gold); font-weight: 600;">
                                Save {{ $product->discount_percentage }}%
                            </span>
                        @endif
                    </div>

                    <p class="text-grey" style="font-size: 0.92rem; line-height: 1.75; margin-bottom: 1.75rem;">
                        {{ $product->description }}
                    </p>

                    <form action="{{ route('cart.add') }}" method="POST" id="pdp-add-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <!-- Colour Selection -->
                        @php $colors = $product->colors ?? [['name' => 'Obsidian Black', 'hex' => '#171717']]; @endphp
                        <div style="margin-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span class="luxury-label" style="margin: 0;">Finish</span>
                                <span id="pdp-selected-color" style="font-size: 0.8rem; color: var(--black);">{{ $colors[0]['name'] }}</span>
                            </div>
                            <input type="hidden" name="color" id="pdp-color-input" value="{{ $colors[0]['name'] }}">
                            <div style="display: flex; gap: 0.65rem;">
                                @foreach($colors as $idx => $c)
                                    <button type="button"
                                            class="swatch-btn {{ $idx === 0 ? 'active' : '' }}"
                                            title="{{ $c['name'] }}"
                                            onclick="selectPdpColor(this, '{{ $c['name'] }}')">
                                        <span class="swatch-inner" style="background-color: {{ $c['hex'] }};"></span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div style="margin-bottom: 1.75rem;">
                            <span class="luxury-label">Quantity</span>
                            <div style="display: inline-flex; align-items: center; border: 1px solid var(--border-strong); background: var(--white);">
                                <button type="button" onclick="adjustQty(-1)" style="width: 42px; height: 42px; font-size: 1.1rem;">−</button>
                                <input type="number" name="quantity" id="pdp-qty" value="1" min="1" max="20" style="width: 52px; height: 42px; border: none; text-align: center; font-size: 0.92rem; outline: none;">
                                <button type="button" onclick="adjustQty(1)" style="width: 42px; height: 42px; font-size: 1.1rem;">+</button>
                            </div>
                        </div>

                        <!-- Purchase Buttons -->
                        <div style="display: grid; grid-template-columns: 1fr auto; gap: 0.75rem; margin-bottom: 1.75rem;">
                            <button type="submit" class="btn-luxury" style="width: 100%;">Add to Shopping Bag</button>
                            <button type="button"
                                    class="btn-outline js-wishlist-toggle {{ in_array($product->id, $wishlistIds ?? [], true) ? 'active' : '' }}"
                                    data-product-id="{{ $product->id }}"
                                    style="padding: 0.95rem 1.15rem;"
                                    aria-label="Save to Wishlist">
                                <i data-lucide="heart" style="width: 18px; height: 18px;"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Delivery Checker -->
                    <div style="padding: 1.25rem; background: var(--ivory); border: 1px solid var(--border); margin-bottom: 1.5rem;">
                        <span class="luxury-label">Delivery Estimate</span>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" id="delivery-postal" placeholder="Enter ZIP / Postal Code" class="luxury-input" style="padding: 0.65rem 0.85rem; font-size: 0.84rem;">
                            <button type="button" id="delivery-check-btn" class="btn-outline" style="padding: 0.65rem 1.15rem; white-space: nowrap;">Check</button>
                        </div>
                        <div id="delivery-result" style="font-size: 0.8rem; color: var(--grey); margin-top: 0.6rem;"></div>
                    </div>

                    <!-- Specifications -->
                    <div style="border-top: 1px solid var(--border); padding-top: 1.25rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.84rem;">
                        <div style="display: flex; justify-content: space-between; gap: 1rem;">
                            <span class="text-grey">Material</span>
                            <span style="text-align: right;">{{ $product->material }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; gap: 1rem;">
                            <span class="text-grey">Dimensions</span>
                            <span style="text-align: right;">{{ $product->dimensions }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; gap: 1rem;">
                            <span class="text-grey">Availability</span>
                            <span class="text-gold" style="font-weight: 500;">In Stock ({{ $product->stock }} pieces)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Pieces -->
            @if($relatedProducts->isNotEmpty())
                <div style="margin-top: 5rem; padding-top: 4rem; border-top: 1px solid var(--border);">
                    <div class="section-header">
                        <div>
                            <span class="eyebrow">Complementary Pieces</span>
                            <h2 class="section-heading" style="margin-top: 0.35rem;">You May Also Admire</h2>
                        </div>
                    </div>
                    <div class="product-grid">
                        @foreach($relatedProducts as $rel)
                            <x-product-card :product="$rel" :wishlistIds="$wishlistIds" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function selectPdpColor(btn, colorName) {
        document.querySelectorAll('.pdp-panel .swatch-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('pdp-selected-color').textContent = colorName;
        document.getElementById('pdp-color-input').value = colorName;
    }

    function adjustQty(delta) {
        const input = document.getElementById('pdp-qty');
        const next = Math.max(1, Math.min(20, (parseInt(input.value, 10) || 1) + delta));
        input.value = next;
    }

    document.getElementById('delivery-check-btn')?.addEventListener('click', async () => {
        const postal = document.getElementById('delivery-postal').value;
        const resultEl = document.getElementById('delivery-result');
        try {
            const res = await fetch(`/api/delivery-check?postal_code=${encodeURIComponent(postal)}`);
            const data = await res.json();
            resultEl.textContent = data.message;
            resultEl.style.color = data.available ? 'var(--black)' : '#9e3b3b';
        } catch (e) {
            resultEl.textContent = 'Unable to verify delivery at this moment.';
        }
    });
</script>
@endpush
