@extends('layouts.app')

@section('title', $pageTitle . ' | ZYRA')

@section('content')
    <section style="background: var(--white); border-bottom: 1px solid var(--border); padding: clamp(2.5rem, 5vw, 4rem) 0;">
        <div class="container">
            <span class="eyebrow">ZYRA Atelier</span>
            <h1 class="section-heading" style="margin: 0.45rem 0 0.75rem;">{{ $pageTitle }}</h1>
            <p class="text-grey" style="max-width: 600px; font-size: 0.95rem;">{{ $pageSubtitle }}</p>
        </div>
    </section>

    <section class="section-pad" style="padding-top: 2.5rem;">
        <div class="container">
            <!-- Filter & Sort Bar -->
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; padding-bottom: 2rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border);">
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="{{ route('shop.index') }}"
                       style="padding: 0.5rem 1rem; font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; border: 1px solid {{ !isset($category) && !request('category') ? 'var(--black)' : 'var(--border)' }}; background: {{ !isset($category) && !request('category') ? 'var(--black)' : 'var(--white)' }}; color: {{ !isset($category) && !request('category') ? 'var(--ivory)' : 'var(--black)' }};">
                        All
                    </a>
                    @foreach($categories as $cat)
                        @php $isActiveCat = (isset($category) && $category->id === $cat->id) || request('category') === $cat->slug; @endphp
                        <a href="{{ route('category.show', $cat->slug) }}"
                           style="padding: 0.5rem 1rem; font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; border: 1px solid {{ $isActiveCat ? 'var(--gold)' : 'var(--border)' }}; background: {{ $isActiveCat ? 'var(--beige)' : 'var(--white)' }}; color: var(--black);">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ url()->current() }}" style="display: flex; align-items: center; gap: 0.75rem;">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    @if(request('filter')) <input type="hidden" name="filter" value="{{ request('filter') }}"> @endif
                    <label for="sort" class="eyebrow" style="color: var(--grey);">Sort:</label>
                    <select name="sort" id="sort" onchange="this.form.submit()" class="luxury-input" style="width: auto; padding: 0.5rem 1rem; font-size: 0.8rem;">
                        <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Curated</option>
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>

            @if($products->isEmpty())
                <div style="text-align: center; padding: 5rem 1rem; background: var(--white); border: 1px solid var(--border);">
                    <h2 class="font-serif" style="font-size: 2rem; margin-bottom: 0.75rem;">No pieces match your selection</h2>
                    <p class="text-grey" style="margin-bottom: 1.75rem;">Explore our full luxury collection to discover timeless pieces.</p>
                    <a href="{{ route('shop.index') }}" class="btn-luxury">View All Pieces</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        <x-product-card :product="$product" :wishlistIds="$wishlistIds" />
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                    <div style="margin-top: 3.5rem; display: flex; justify-content: center; gap: 0.5rem; flex-wrap: wrap;">
                        @if($products->onFirstPage())
                            <span style="padding: 0.6rem 1rem; border: 1px solid var(--border); color: var(--grey); font-size: 0.78rem;">Previous</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" style="padding: 0.6rem 1rem; border: 1px solid var(--black); font-size: 0.78rem;">Previous</a>
                        @endif

                        <span style="padding: 0.6rem 1rem; border: 1px solid var(--gold); background: var(--beige); font-size: 0.78rem;">
                            Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
                        </span>

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" style="padding: 0.6rem 1rem; border: 1px solid var(--black); font-size: 0.78rem;">Next</a>
                        @else
                            <span style="padding: 0.6rem 1rem; border: 1px solid var(--border); color: var(--grey); font-size: 0.78rem;">Next</span>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
