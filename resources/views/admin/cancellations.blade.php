@extends('layouts.admin')

@section('title', 'Product Cancellations | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Order Operations</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Product Cancellation Management</h1>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Order</th><th>Scope / Piece</th><th>Reason &amp; Comments</th><th>Refund Amount</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($cancellations as $c)
                    <tr>
                        <td><strong>{{ $c->order?->order_number }}</strong></td>
                        <td>{{ $c->scope === 'item' ? ($c->item?->product_name ?? 'Item') : 'Entire Order' }}</td>
                        <td><strong>{{ $c->reason }}</strong><br><span class="text-grey" style="font-size:0.78rem;">{{ $c->comments }}</span></td>
                        <td>${{ number_format($c->refund_amount, 2) }}</td>
                        <form action="{{ route('admin.cancellations.update', $c) }}" method="POST">
                            @csrf @method('PATCH')
                            <td>
                                <select name="status" class="luxury-input" style="padding:0.35rem 0.5rem;font-size:0.78rem;">
                                    @foreach(['submitted', 'approved', 'rejected'] as $st)
                                        <option value="{{ $st }}" {{ $c->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><button class="btn-outline" style="padding:0.35rem 0.75rem;font-size:0.68rem;">Update</button></td>
                        </form>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-grey py-4">No cancellation requests submitted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
