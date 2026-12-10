@extends('layouts.admin')

@section('title', 'Coupons & Discounts | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Promotions</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Coupon &amp; Discount Management</h1>
    </div>

    <form action="{{ route('admin.coupons.store') }}" method="POST" style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem; margin-bottom: 2rem;">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-2"><label class="luxury-label">Code</label><input type="text" name="code" required class="luxury-input" placeholder="LUXE20"></div>
            <div class="col-md-2">
                <label class="luxury-label">Type</label>
                <select name="discount_type" class="luxury-input">
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed ($)</option>
                </select>
            </div>
            <div class="col-md-2"><label class="luxury-label">Value</label><input type="number" step="0.01" name="discount_value" required class="luxury-input" value="15"></div>
            <div class="col-md-2"><label class="luxury-label">Min Order ($)</label><input type="number" step="0.01" name="min_order_amount" class="luxury-input" value="100"></div>
            <div class="col-md-2"><label class="luxury-label">Max Uses</label><input type="number" name="max_uses" class="luxury-input" value="200"></div>
            <div class="col-md-2"><button type="submit" class="btn-luxury w-100" style="padding:0.85rem 1rem;">Add Coupon</button></div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr><th>Code</th><th>Discount</th><th>Min Order</th><th>Usage</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($coupons as $c)
                    <tr>
                        <td><strong>{{ $c->code }}</strong></td>
                        <td>{{ $c->discount_type === 'percentage' ? $c->discount_value . '%' : '$' . number_format($c->discount_value, 2) }}</td>
                        <td>${{ number_format($c->min_order_amount, 2) }}</td>
                        <td>{{ $c->used_count }} / {{ $c->max_uses ?? '∞' }}</td>
                        <td>{{ $c->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="d-flex gap-2">
                            <form action="{{ route('admin.coupons.toggle', $c) }}" method="POST">@csrf @method('PATCH')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">Toggle</button></form>
                            <form action="{{ route('admin.coupons.delete', $c) }}" method="POST">@csrf @method('DELETE')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
