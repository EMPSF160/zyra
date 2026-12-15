@extends('layouts.admin')

@section('title', 'Catalog Management | ZYRA')

@section('admin_content')
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.75rem;">
        <div>
            <span class="eyebrow">Inventory</span>
            <h1 class="section-heading" style="margin-top: 0.35rem;">Catalog Pieces</h1>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <button type="button" class="btn-luxury" data-bs-toggle="collapse" data-bs-target="#add-product-panel">+ Add New Product</button>
            <form method="GET" action="{{ route('admin.products') }}" style="display: flex; gap: 0.5rem;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search SKU or name..." class="luxury-input" style="padding: 0.6rem 0.9rem;">
                <button type="submit" class="btn-outline" style="padding: 0.6rem 1.25rem;">Filter</button>
            </form>
        </div>
    </div>

    <!-- Add New Product Form -->
    <div class="collapse show" id="add-product-panel" style="margin-bottom: 2rem;">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="background: var(--white); border: 1px solid var(--gold); padding: 1.5rem;">
            @csrf
            <div style="margin-bottom: 1rem;">
                <span class="eyebrow">New Release</span>
                <h2 class="font-serif" style="font-size: 1.45rem; margin: 0.25rem 0 0;">Add New Product to Catalog &amp; New Arrivals</h2>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="luxury-label">Product Name *</label>
                    <input type="text" name="name" required class="luxury-input" placeholder="e.g. Aurelia Gold Chronograph">
                </div>
                <div class="col-md-3">
                    <label class="luxury-label">Category *</label>
                    <select name="category_id" required class="luxury-input">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ ucfirst($cat->gender) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="luxury-label">Collection *</label>
                    <select name="gender" required class="luxury-input">
                        <option value="unisex">Unisex</option>
                        <option value="men">Men</option>
                        <option value="women">Women</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="luxury-label">SKU (optional)</label>
                    <input type="text" name="sku" class="luxury-input" placeholder="Auto-generated if blank">
                </div>

                <div class="col-md-2">
                    <label class="luxury-label">Price ($) *</label>
                    <input type="number" step="0.01" min="1" name="price" required class="luxury-input" placeholder="295.00">
                </div>
                <div class="col-md-2">
                    <label class="luxury-label">Compare At ($)</label>
                    <input type="number" step="0.01" min="1" name="compare_at_price" class="luxury-input" placeholder="350.00">
                </div>
                <div class="col-md-2">
                    <label class="luxury-label">Stock *</label>
                    <input type="number" min="0" name="stock" required class="luxury-input" value="25">
                </div>
                <div class="col-md-3">
                    <label class="luxury-label">Upload Product Image</label>
                    <input type="file" name="image_file" accept="image/*" class="luxury-input" style="padding: 0.48rem;">
                </div>
                <div class="col-md-3">
                    <label class="luxury-label">Or Image URL / Path</label>
                    <input type="text" name="image_url" class="luxury-input" placeholder="/images/products/...">
                </div>

                <div class="col-md-4">
                    <label class="luxury-label">Material</label>
                    <input type="text" name="material" class="luxury-input" placeholder="Full-grain Italian leather">
                </div>
                <div class="col-md-3">
                    <label class="luxury-label">Dimensions</label>
                    <input type="text" name="dimensions" class="luxury-input" placeholder="40mm / 22 x 15 cm">
                </div>
                <div class="col-md-5">
                    <label class="luxury-label">Description</label>
                    <input type="text" name="description" class="luxury-input" placeholder="Short luxury description of the piece...">
                </div>

                <div class="col-12 d-flex flex-wrap gap-4 align-items-center pt-1">
                    <label style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.45rem; cursor: pointer;">
                        <input type="checkbox" name="is_new_arrival" value="1" checked style="accent-color: var(--black);">
                        <strong>Add to New Arrivals</strong>
                    </label>
                    <label style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.45rem; cursor: pointer;">
                        <input type="checkbox" name="is_best_seller" value="1" style="accent-color: var(--black);">
                        Best Seller
                    </label>
                    <label style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.45rem; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" style="accent-color: var(--black);">
                        Featured on Home
                    </label>
                    <button type="submit" class="btn-luxury ms-auto">Publish Product</button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Piece</th>
                    <th>Category</th>
                    <th>Price ($)</th>
                    <th>Compare At ($)</th>
                    <th>Stock</th>
                    <th>New Arrival</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.85rem;">
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 44px; height: 44px; object-fit: contain; background: var(--ivory); padding: 0.25rem; border: 1px solid var(--border);">
                                <div>
                                    <div style="font-weight: 500;">{{ $product->name }}</div>
                                    <div class="text-grey" style="font-size: 0.75rem;">{{ $product->sku }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name }}</td>
                        <form action="{{ route('admin.products.update', $product) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <td><input type="number" step="0.01" name="price" value="{{ $product->price }}" class="luxury-input" style="width: 95px; padding: 0.45rem;"></td>
                            <td><input type="number" step="0.01" name="compare_at_price" value="{{ $product->compare_at_price }}" class="luxury-input" style="width: 95px; padding: 0.45rem;"></td>
                            <td><input type="number" name="stock" value="{{ $product->stock }}" class="luxury-input" style="width: 75px; padding: 0.45rem;"></td>
                            <td>
                                <label style="font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.35rem; cursor: pointer;">
                                    <input type="checkbox" name="is_new_arrival" value="1" {{ $product->is_new_arrival ? 'checked' : '' }} style="accent-color: var(--black);">
                                    <span>{{ $product->is_new_arrival ? 'Yes' : 'No' }}</span>
                                </label>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn-outline" style="padding: 0.45rem 0.85rem; font-size: 0.68rem;">Save</button>
                        </form>
                                    <form action="{{ route('admin.products.delete', $product) }}" method="POST" onsubmit="return confirm('Remove this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-outline" style="padding: 0.45rem 0.75rem; font-size: 0.68rem; color: #9e3b3b; border-color: #e4c4c4;">Delete</button>
                                    </form>
                                </div>
                            </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $products->links() }}
    </div>
@endsection
