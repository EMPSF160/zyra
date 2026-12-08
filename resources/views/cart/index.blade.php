@extends('layouts.app')

@section('title', 'Shopping Bag | ZYRA')

@section('content')
    <section class="section-pad" style="padding-top: 3rem;">
        <div class="container">
            <div style="margin-bottom: 2.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
                <span class="eyebrow">Your Selection</span>
                <h1 class="section-heading" style="margin-top: 0.4rem;">Shopping Bag</h1>
            </div>

            @if($items->isEmpty())
                <div style="background: var(--white); border: 1px solid var(--border); padding: 4.5rem 1.5rem; text-align: center;">
                    <h2 class="font-serif" style="font-size: 2rem; margin-bottom: 0.75rem;">Your shopping bag is empty</h2>
                    <p class="text-grey" style="margin-bottom: 2rem;">Discover our curated accessories sculpted in leather, steel, and silk.</p>
                    <a href="{{ route('shop.index') }}" class="btn-luxury">Explore Collection</a>
                </div>
            @else
                <div style="display: grid; grid-template-columns: 1.35fr 0.65fr; gap: 2.5rem; align-items: start;">
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        @foreach($items as $item)
                            @if($item->product)
                                <div style="background: var(--white); border: 1px solid var(--border); padding: 1.25rem; display: grid; grid-template-columns: 110px 1fr auto; gap: 1.5rem; align-items: center;">
                                    <a href="{{ route('product.show', $item->product->slug) }}" style="background: var(--ivory); padding: 0.75rem; aspect-ratio: 1/1; display: flex; align-items: center; justify-content: center;">
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" style="max-height: 100%; object-fit: contain;">
                                    </a>

                                    <div>
                                        <div class="eyebrow" style="font-size: 0.64rem;">{{ $item->product->category?->name }}</div>
                                        <h3 class="font-serif" style="font-size: 1.35rem; margin: 0.25rem 0;">
                                            <a href="{{ route('product.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                        </h3>
                                        <div class="text-grey" style="font-size: 0.82rem; margin-bottom: 0.75rem;">Finish: {{ $item->color ?? 'Signature' }}</div>

                                        <form action="{{ route('cart.update', $item) }}" method="POST" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="20" class="luxury-input" style="width: 68px; padding: 0.4rem 0.5rem; text-align: center;">
                                            <button type="submit" class="btn-outline" style="padding: 0.45rem 0.85rem; font-size: 0.68rem;">Update</button>
                                        </form>
                                    </div>

                                    <div style="text-align: right; display: flex; flex-direction: column; justify-content: space-between; align-items: flex-end; gap: 1rem;">
                                        <span style="font-size: 1.05rem; font-weight: 500;">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--grey); text-decoration: underline;">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Summary Panel -->
                    <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem;">
                        <h2 class="font-serif" style="font-size: 1.65rem; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">Order Summary</h2>
                        <div style="display: flex; flex-direction: column; gap: 0.85rem; font-size: 0.9rem; margin-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between;">
                                <span class="text-grey">Subtotal</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span class="text-grey">Express Delivery</span>
                                <span>{{ $shipping == 0 ? 'Complimentary' : '$' . number_format($shipping, 2) }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding-top: 1rem; border-top: 1px solid var(--border); font-size: 1.1rem; font-weight: 600;">
                                <span>Total</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn-luxury" style="width: 100%; margin-bottom: 0.75rem;">Proceed to Checkout</a>
                        <a href="{{ route('shop.index') }}" class="btn-outline" style="width: 100%;">Continue Shopping</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <style>
        @media (max-width: 900px) {
            section .container > div[style*="grid-template-columns: 1.35fr 0.65fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection
