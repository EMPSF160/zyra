@extends('layouts.admin')

@section('title', 'Admin Overview | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Executive Summary</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Atelier Overview</h1>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1.25rem; margin-bottom: 2.5rem;">
        <div style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem;">
            <span class="luxury-label">Total Revenue</span>
            <div class="font-serif" style="font-size: 2.25rem;">${{ number_format($stats['revenue'], 2) }}</div>
        </div>
        <div style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem;">
            <span class="luxury-label">Total Orders</span>
            <div class="font-serif" style="font-size: 2.25rem;">{{ $stats['orders_count'] }}</div>
        </div>
        <div style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem;">
            <span class="luxury-label">Catalog Pieces</span>
            <div class="font-serif" style="font-size: 2.25rem;">{{ $stats['products_count'] }}</div>
        </div>
        <div style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem;">
            <span class="luxury-label">Registered Clients</span>
            <div class="font-serif" style="font-size: 2.25rem;">{{ $stats['customers_count'] }}</div>
        </div>
    </div>

    <h2 class="font-serif" style="font-size: 1.65rem; margin-bottom: 1rem;">Recent Orders</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Client</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->customer_name }}<br><span class="text-grey" style="font-size:0.78rem;">{{ $order->customer_email }}</span></td>
                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <td><span style="padding:0.2rem 0.6rem; background:var(--beige); border:1px solid var(--gold); font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em;">{{ $order->status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
