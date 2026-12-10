@extends('layouts.admin')

@section('title', 'Refund Management | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Finance &amp; Gateway</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Refund &amp; Payout Management</h1>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Order</th><th>Payment &amp; Payout</th><th>Amount</th><th>Transaction ID</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($refunds as $r)
                    <tr>
                        <td><strong>{{ $r->order?->order_number }}</strong><br><span class="text-grey" style="font-size:0.75rem;">{{ $r->user?->name }}</span></td>
                        <td><strong>{{ strtoupper($r->payment_method) }}</strong><br><span class="text-grey" style="font-size:0.76rem;">{{ $r->payout_details }}</span></td>
                        <td>${{ number_format($r->refund_amount, 2) }}</td>
                        <form action="{{ route('admin.refunds.update', $r) }}" method="POST">
                            @csrf @method('PATCH')
                            <td><input type="text" name="transaction_id" value="{{ $r->transaction_id }}" placeholder="RFND-..." class="luxury-input" style="padding:0.35rem 0.5rem;font-size:0.78rem;"></td>
                            <td>
                                <select name="status" class="luxury-input" style="padding:0.35rem 0.5rem;font-size:0.78rem;">
                                    @foreach($statuses as $st)
                                        <option value="{{ $st }}" {{ $r->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><button class="btn-luxury" style="padding:0.4rem 0.85rem;font-size:0.68rem;">Save &amp; Notify</button></td>
                        </form>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-grey py-4">No refund requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
