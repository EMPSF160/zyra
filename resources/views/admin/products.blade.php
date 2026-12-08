@extends('layouts.admin')

@section('title', 'Catalog Management | ZYRA')

@section('admin_content')
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
        <div>
            <span class="eyebrow">Inventory</span>
            <h1 class="section-heading" style="margin-top: 0.35rem;">Catalog Pieces</h1>
        </div>
        <form method="GET" action="{{ route('admin.products') }}" style="display: flex; gap: 0.5rem;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search SKU or name..." class="luxury-input" style="padding: 0.6rem 0.9rem;">
            <button type="submit" class="btn-luxury" style="padding: 0.6rem 1.25rem;">Filter</button>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Piece</th>
                <th>Category</th>
                <th>Price ($)</th>
                <th>Compare At ($)</th>
                <th>Stock</th>
                <th>Action</th>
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
                        <td><button type="submit" class="btn-outline" style="padding: 0.45rem 0.9rem; font-size: 0.68rem;">Save</button></td>
                    </form>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
