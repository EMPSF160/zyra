@extends('layouts.admin')

@section('title', 'Orders | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Fulfillment</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Client Orders</h1>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Client</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>
                        <strong>{{ $order->order_number }}</strong><br>
                        <span class="text-grey" style="font-size: 0.75rem;">{{ $order->tracking_number }}</span>
                    </td>
                    <td>{{ $order->customer_name }}<br><span class="text-grey" style="font-size: 0.75rem;">{{ $order->city }}, {{ $order->country }}</span></td>
                    <td>{{ $order->items->count() }}</td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <td>
                            <select name="status" class="luxury-input" style="padding: 0.45rem 0.65rem; font-size: 0.8rem;">
                                @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><button type="submit" class="btn-luxury" style="padding: 0.45rem 0.9rem; font-size: 0.68rem;">Update</button></td>
                    </form>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
