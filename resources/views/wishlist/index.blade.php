@extends('layouts.app')

@section('title', 'Saved Wishlist | ZYRA')

@section('content')
    <section class="section-pad" style="padding-top: 3rem;">
        <div class="container">
            <div style="margin-bottom: 2.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
                <span class="eyebrow">Curated Favorites</span>
                <h1 class="section-heading" style="margin-top: 0.4rem;">Your Wishlist</h1>
            </div>

            @if($items->isEmpty())
                <div style="background: var(--white); border: 1px solid var(--border); padding: 4.5rem 1.5rem; text-align: center;">
                    <h2 class="font-serif" style="font-size: 2rem; margin-bottom: 0.75rem;">Your wishlist is empty</h2>
                    <p class="text-grey" style="margin-bottom: 2rem;">Save pieces you love while exploring the ZYRA Atelier.</p>
                    <a href="{{ route('shop.index') }}" class="btn-luxury">Explore Collection</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($items as $item)
                        @if($item->product)
                            <x-product-card :product="$item->product" :wishlistIds="$wishlistIds" />
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
