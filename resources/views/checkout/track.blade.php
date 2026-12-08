@extends('layouts.app')

@section('title', 'Track Order | ZYRA')

@section('content')
    <section class="section-pad">
        <div class="container" style="max-width: 820px;">
            <div style="text-align: center; margin-bottom: 2.5rem;">
                <span class="eyebrow">Client Concierge</span>
                <h1 class="section-heading" style="margin: 0.45rem 0 0.75rem;">Track Your Order</h1>
                <p class="text-grey">Enter your order number (e.g., <strong>ZYRA-2027-1001</strong>) or tracking reference.</p>
            </div>

            <form action="{{ route('orders.track') }}" method="GET" style="display: flex; gap: 0.75rem; max-width: 560px; margin: 0 auto 3rem;">
                <input type="text" name="order_number" value="{{ $query }}" placeholder="ZYRA-2027-1001" class="luxury-input" required>
                <button type="submit" class="btn-luxury" style="white-space: nowrap;">Track</button>
            </form>

            @if($query !== '' && !$order)
                <div style="background: var(--white); border: 1px solid var(--border); padding: 2.5rem; text-align: center;">
                    <p class="text-grey">No order found matching <strong>{{ $query }}</strong>. Please verify your reference number.</p>
                </div>
            @elseif($order)
                @php
                    $steps = ['pending', 'processing', 'shipped', 'delivered'];
                    $currentIdx = array_search($order->status, $steps, true);
                    $currentIdx = $currentIdx === false ? 0 : $currentIdx;
                @endphp
                <div style="background: var(--white); border: 1px solid var(--border); padding: clamp(1.5rem, 4vw, 2.5rem);">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding-bottom: 1.5rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border);">
                        <div>
                            <span class="eyebrow">Order {{ $order->order_number }}</span>
                            <h2 class="font-serif" style="font-size: 1.75rem; margin-top: 0.25rem;">Status: {{ ucfirst($order->status) }}</h2>
                        </div>
                        <div style="text-align: right; font-size: 0.85rem;">
                            <div class="text-grey">Tracking: {{ $order->tracking_number }}</div>
                            <div>Destination: {{ $order->city }}, {{ $order->country }}</div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2.5rem;">
                        @foreach($steps as $i => $step)
                            <div style="border-top: 2px solid {{ $i <= $currentIdx ? 'var(--gold)' : 'var(--border)' }}; padding-top: 0.75rem;">
                                <div style="font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; color: {{ $i <= $currentIdx ? 'var(--black)' : 'var(--grey)' }}; font-weight: {{ $i <= $currentIdx ? '600' : '400' }};">
                                    {{ ucfirst($step) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                        @foreach($order->items as $item)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid var(--border); font-size: 0.9rem;">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    @if($item->product_image)
                                        <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" style="width: 48px; height: 48px; object-fit: contain; background: var(--ivory); padding: 0.25rem;">
                                    @endif
                                    <div>
                                        <div style="font-weight: 500;">{{ $item->product_name }}</div>
                                        <div class="text-grey" style="font-size: 0.78rem;">Qty {{ $item->quantity }} · {{ $item->color }}</div>
                                    </div>
                                </div>
                                <span>${{ number_format($item->total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
