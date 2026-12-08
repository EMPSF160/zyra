@extends('layouts.app')

@section('title', 'Checkout | ZYRA')

@section('content')
    <section class="section-pad" style="padding-top: 3rem;">
        <div class="container">
            <div style="margin-bottom: 2.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
                <span class="eyebrow">Atelier Checkout</span>
                <h1 class="section-heading" style="margin-top: 0.4rem;">Complete Your Order</h1>
            </div>

            <form action="{{ route('checkout.place') }}" method="POST" style="display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 2.5rem; align-items: start;" class="checkout-grid">
                @csrf

                <div style="background: var(--white); border: 1px solid var(--border); padding: clamp(1.5rem, 3vw, 2.5rem); display: flex; flex-direction: column; gap: 1.5rem;">
                    <h2 class="font-serif" style="font-size: 1.6rem;">Shipping &amp; Contact Details</h2>

                    @if($errors->any())
                        <div style="padding: 1rem; border: 1px solid #9e3b3b; background: var(--ivory); font-size: 0.85rem; color: #9e3b3b;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="checkout-row">
                        <div>
                            <label class="luxury-label">Full Name</label>
                            <input type="text" name="customer_name" required class="luxury-input" value="{{ old('customer_name', $user?->name) }}">
                        </div>
                        <div>
                            <label class="luxury-label">Email Address</label>
                            <input type="email" name="customer_email" required class="luxury-input" value="{{ old('customer_email', $user?->email) }}">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="checkout-row">
                        <div>
                            <label class="luxury-label">Phone Number</label>
                            <input type="text" name="customer_phone" required class="luxury-input" value="{{ old('customer_phone', $user?->phone) }}">
                        </div>
                        <div>
                            <label class="luxury-label">Country</label>
                            <input type="text" name="country" required class="luxury-input" value="{{ old('country', $user?->country ?? 'United States') }}">
                        </div>
                    </div>

                    <div>
                        <label class="luxury-label">Street Address</label>
                        <input type="text" name="shipping_address" required class="luxury-input" value="{{ old('shipping_address', $user?->address) }}">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="checkout-row">
                        <div>
                            <label class="luxury-label">City</label>
                            <input type="text" name="city" required class="luxury-input" value="{{ old('city', $user?->city) }}">
                        </div>
                        <div>
                            <label class="luxury-label">Postal / ZIP Code</label>
                            <input type="text" name="postal_code" required class="luxury-input" value="{{ old('postal_code', $user?->postal_code) }}">
                        </div>
                    </div>

                    <div style="padding-top: 1rem; border-top: 1px solid var(--border);">
                        <h2 class="font-serif" style="font-size: 1.5rem; margin-bottom: 1rem;">Payment Method</h2>
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem;" class="checkout-row">
                            <label style="border: 1px solid var(--border-strong); padding: 1rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.84rem;">
                                <input type="radio" name="payment_method" value="card" checked> Credit / Debit Card
                            </label>
                            <label style="border: 1px solid var(--border-strong); padding: 1rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.84rem;">
                                <input type="radio" name="payment_method" value="apple_pay"> Apple Pay
                            </label>
                            <label style="border: 1px solid var(--border-strong); padding: 1rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-size: 0.84rem;">
                                <input type="radio" name="payment_method" value="cod"> Concierge COD
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="luxury-label">Gift Message or Delivery Notes (Optional)</label>
                        <textarea name="notes" rows="3" class="luxury-input">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Order Review -->
                <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem;">
                    <h2 class="font-serif" style="font-size: 1.55rem; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">Your Atelier Bag</h2>

                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                        @foreach($items as $item)
                            @if($item->product)
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <div style="width: 58px; height: 58px; background: var(--ivory); padding: 0.4rem; border: 1px solid var(--border); flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" style="max-height: 100%; object-fit: contain;">
                                    </div>
                                    <div style="flex: 1; font-size: 0.85rem;">
                                        <div style="font-weight: 500;">{{ $item->product->name }}</div>
                                        <div class="text-grey" style="font-size: 0.76rem;">{{ $item->color }} · Qty {{ $item->quantity }}</div>
                                    </div>
                                    <div style="font-size: 0.88rem; font-weight: 500;">
                                        ${{ number_format($item->product->price * $item->quantity, 2) }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 1rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.9rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span class="text-grey">Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span class="text-grey">Shipping</span>
                            <span>{{ $shipping == 0 ? 'Complimentary' : '$' . number_format($shipping, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 0.85rem; border-top: 1px solid var(--border); font-size: 1.15rem; font-weight: 600;">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold" style="width: 100%;">Place Order</button>
                </div>
            </form>
        </div>
    </section>

    <style>
        @media (max-width: 900px) {
            .checkout-grid { grid-template-columns: 1fr !important; }
        }
        @media (max-width: 560px) {
            .checkout-row { grid-template-columns: 1fr !important; }
        }
    </style>
@endsection
