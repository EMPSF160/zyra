@extends('layouts.app')

@section('title', $pageTitle . ' | ZYRA')

@section('content')
    <section style="background: var(--white); border-bottom: 1px solid var(--border); padding: clamp(2.5rem, 5vw, 4rem) 0;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1.25rem;">
            <div>
                <span class="eyebrow">ZYRA Atelier</span>
                <h1 class="section-heading" style="margin: 0.45rem 0 0.75rem;">{{ $pageTitle }}</h1>
                <p class="text-grey" style="max-width: 600px; font-size: 0.95rem;">{{ $pageSubtitle }}</p>
            </div>
            @if(auth()->check() && auth()->user()->isAdmin())
                <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                    <button type="button" id="open-admin-add-product" class="btn-luxury">+ Add New Arrival</button>
                    <a href="{{ route('admin.products') }}" class="btn-outline">Manage Catalog</a>
                </div>
            @endif
        </div>
    </section>

    @if(auth()->check() && auth()->user()->isAdmin())
        <div id="admin-add-product-backdrop" class="qv-backdrop" role="dialog" aria-modal="true" aria-label="Add New Arrival Product" style="padding: 1rem;">
            <div style="background: var(--white); border: 1px solid var(--gold); max-width: 640px; width: 100%; max-height: 92vh; overflow-y: auto; position: relative; padding: clamp(1.5rem, 4vw, 2.25rem);">
                <button type="button" id="close-admin-add-product" aria-label="Close" style="position: absolute; top: 0.9rem; right: 0.9rem; width: 34px; height: 34px; border: 1px solid var(--border); background: var(--white); display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">
                    <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                </button>
                <span class="eyebrow">Admin Quick Add</span>
                <h2 class="font-serif" style="font-size: 1.75rem; font-weight: 400; margin: 0.3rem 0 1.25rem;">Add Product to New Arrivals</h2>

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.9rem;">
                    @csrf
                    <div style="grid-column: span 2;">
                        <label class="luxury-label">Product Name *</label>
                        <input type="text" name="name" required class="luxury-input" placeholder="e.g. Aurelia Gold Chronograph">
                    </div>
                    <div>
                        <label class="luxury-label">Category *</label>
                        <select name="category_id" required class="luxury-input">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ ucfirst($cat->gender) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="luxury-label">Collection *</label>
                        <select name="gender" required class="luxury-input">
                            <option value="unisex">Unisex</option>
                            <option value="men">Men</option>
                            <option value="women">Women</option>
                        </select>
                    </div>
                    <div>
                        <label class="luxury-label">Price ($) *</label>
                        <input type="number" step="0.01" min="1" name="price" required class="luxury-input" placeholder="295.00">
                    </div>
                    <div>
                        <label class="luxury-label">Stock *</label>
                        <input type="number" min="0" name="stock" required class="luxury-input" value="25">
                    </div>
                    <div>
                        <label class="luxury-label">Upload Image</label>
                        <input type="file" name="image_file" accept="image/*" class="luxury-input" style="padding: 0.45rem;">
                    </div>
                    <div>
                        <label class="luxury-label">Or Image Path / URL</label>
                        <input type="text" name="image_url" class="luxury-input" placeholder="/images/products/...">
                    </div>
                    <div style="grid-column: span 2;">
                        <label class="luxury-label">Description</label>
                        <input type="text" name="description" class="luxury-input" placeholder="Short description of the new arrival...">
                    </div>
                    <div style="grid-column: span 2; display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; padding-top: 0.25rem;">
                        <label style="font-size: 0.84rem; display: flex; align-items: center; gap: 0.45rem; cursor: pointer;">
                            <input type="checkbox" name="is_new_arrival" value="1" checked style="accent-color: var(--black);">
                            <strong>Add to New Arrivals</strong>
                        </label>
                        <label style="font-size: 0.84rem; display: flex; align-items: center; gap: 0.45rem; cursor: pointer;">
                            <input type="checkbox" name="is_best_seller" value="1" style="accent-color: var(--black);">
                            Best Seller
                        </label>
                        <button type="submit" class="btn-luxury" style="margin-left: auto;">Publish to New Arrivals</button>
                    </div>
                </form>
            </div>
        </div>
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const openBtn = document.getElementById('open-admin-add-product');
                const closeBtn = document.getElementById('close-admin-add-product');
                const modal = document.getElementById('admin-add-product-backdrop');
                openBtn?.addEventListener('click', () => modal?.classList.add('open'));
                closeBtn?.addEventListener('click', () => modal?.classList.remove('open'));
                modal?.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });
            });
        </script>
        @endpush
    @endif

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
