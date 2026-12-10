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
                <div style="background: var(--white); border: 1px solid var(--border); padding: 3.5rem 1.5rem; text-align: center; margin-bottom: 3.5rem;">
                    <h2 class="font-serif" style="font-size: 2rem; margin-bottom: 0.75rem;">Your wishlist is empty</h2>
                    <p class="text-grey" style="margin-bottom: 2rem;">Save pieces you love while exploring the ZYRA Atelier.</p>
                    <a href="{{ route('shop.index') }}" class="btn-luxury">Explore Collection</a>
                </div>

                @if(isset($recommended) && $recommended->isNotEmpty())
                    <div>
                        <div class="section-header">
                            <div>
                                <span class="eyebrow">Curated For You</span>
                                <h2 class="section-heading" style="margin-top: 0.35rem;">Recommended from the Atelier</h2>
                            </div>
                        </div>
                        <div class="product-grid">
                            @foreach($recommended as $rec)
                                <x-product-card :product="$rec" :wishlistIds="$wishlistIds" />
                            @endforeach
                        </div>
                    </div>
                @endif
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
