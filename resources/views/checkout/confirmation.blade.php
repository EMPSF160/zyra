@extends('layouts.app')

@section('title', 'Order Confirmed | ZYRA')

@section('content')
    <section class="section-pad">
        <div class="container" style="max-width: 760px;">
            <div style="background: var(--white); border: 1px solid var(--border); padding: clamp(2rem, 5vw, 3.5rem); text-align: center;">
                <span class="eyebrow">Order Confirmed</span>
                <h1 class="section-heading" style="margin: 0.6rem 0 1rem;">Thank You, {{ $order->customer_name }}</h1>
                <p class="text-grey" style="margin-bottom: 2rem;">
                    Your ZYRA Atelier order <strong>{{ $order->order_number }}</strong> is being prepared with signature packaging.
                </p>

                <div style="background: var(--ivory); border: 1px solid var(--border); padding: 1.25rem; display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2rem; text-align: left; font-size: 0.85rem;">
                    <div>
                        <span class="luxury-label">Order Number</span>
                        <strong>{{ $order->order_number }}</strong>
                    </div>
                    <div>
                        <span class="luxury-label">Tracking Reference</span>
                        <strong>{{ $order->tracking_number }}</strong>
                    </div>
                    <div>
                        <span class="luxury-label">Total Paid</span>
                        <strong>${{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>

                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="btn-luxury">Track Order</a>
                    <a href="{{ route('shop.index') }}" class="btn-outline">Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>
@endsection
