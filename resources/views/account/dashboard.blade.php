@extends('layouts.app')

@section('title', 'My Account | ZYRA')

@section('content')
    <section class="section-pad" style="padding-top: 3rem;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; padding-bottom: 1.5rem; margin-bottom: 2.5rem; border-bottom: 1px solid var(--border);">
                <div>
                    <span class="eyebrow">Private Client Portal</span>
                    <h1 class="section-heading" style="margin-top: 0.4rem;">Welcome, {{ $user->name }}</h1>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-outline" style="padding: 0.7rem 1.4rem;">Sign Out</button>
                </form>
            </div>

            <div style="display: grid; grid-template-columns: 1.3fr 0.7fr; gap: 2.5rem; align-items: start;" class="account-grid">
                <!-- Order History -->
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem;">
                        <h2 class="font-serif" style="font-size: 1.75rem; margin-bottom: 1.25rem;">Order History</h2>

                        @if($orders->isEmpty())
                            <p class="text-grey" style="font-size: 0.9rem;">You have not placed any orders yet.</p>
                        @else
                            <div style="display: flex; flex-direction: column; gap: 1rem;">
                                @foreach($orders as $order)
                                    <div style="border: 1px solid var(--border); padding: 1.25rem; background: var(--ivory);">
                                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.75rem;">
                                            <div>
                                                <strong style="font-size: 0.92rem;">{{ $order->order_number }}</strong>
                                                <span class="text-grey" style="font-size: 0.8rem; margin-left: 0.5rem;">{{ $order->created_at->format('M d, Y') }}</span>
                                            </div>
                                            <span style="padding: 0.25rem 0.65rem; background: var(--gold); color: var(--black); font-size: 0.68rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase;">
                                                {{ $order->status }}
                                            </span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.86rem; flex-wrap: wrap; gap: 0.5rem;">
                                            <span class="text-grey">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'piece' : 'pieces' }} · ${{ number_format($order->total_amount, 2) }}</span>
                                            <div style="display: flex; gap: 1rem;">
                                                <a href="{{ route('account.orders.show', $order) }}" style="text-decoration: underline;">Order Details &amp; Cancel</a>
                                                <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" style="text-decoration: underline;">Track Shipment</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Saved Wishlist -->
                    <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                            <h2 class="font-serif" style="font-size: 1.75rem;">Saved Wishlist</h2>
                            <a href="{{ route('wishlist.index') }}" class="eyebrow" style="color: var(--black); text-decoration: underline;">View All</a>
                        </div>

                        @if($wishlistItems->isEmpty())
                            <p class="text-grey" style="font-size: 0.9rem;">No saved pieces yet.</p>
                        @else
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                                @foreach($wishlistItems->take(3) as $w)
                                    @if($w->product)
                                        <a href="{{ route('product.show', $w->product->slug) }}" style="border: 1px solid var(--border); padding: 0.75rem; background: var(--ivory); display: block;">
                                            <img src="{{ $w->product->image }}" alt="{{ $w->product->name }}" style="height: 110px; width: 100%; object-fit: contain; margin-bottom: 0.5rem;">
                                            <div style="font-size: 0.8rem; font-weight: 500;">{{ $w->product->name }}</div>
                                            <div class="text-gold" style="font-size: 0.78rem;">${{ number_format($w->product->price, 2) }}</div>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Profile Form -->
                <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem;">
                    <h2 class="font-serif" style="font-size: 1.75rem; margin-bottom: 1.25rem;">Profile &amp; Address</h2>
                    <form action="{{ route('account.profile.update') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                        @csrf
                        <div>
                            <label class="luxury-label">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="luxury-input">
                        </div>
                        <div>
                            <label class="luxury-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="luxury-input">
                        </div>
                        <div>
                            <label class="luxury-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="luxury-input">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                            <div>
                                <label class="luxury-label">City</label>
                                <input type="text" name="city" value="{{ old('city', $user->city) }}" class="luxury-input">
                            </div>
                            <div>
                                <label class="luxury-label">Postal Code</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="luxury-input">
                            </div>
                        </div>
                        <div>
                            <label class="luxury-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', $user->country) }}" class="luxury-input">
                        </div>
                        <label style="display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.82rem; color: var(--grey); cursor: pointer;">
                            <input type="checkbox" name="whatsapp_consent" value="1" {{ $user->whatsapp_consent ? 'checked' : '' }} style="margin-top: 3px;">
                            <span>Subscribe to WhatsApp order, cart &amp; promotional notifications.</span>
                        </label>
                        <button type="submit" class="btn-luxury" style="margin-top: 0.5rem;">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <style>
        @media (max-width: 900px) {
            .account-grid { grid-template-columns: 1fr !important; }
        }
    </style>
@endsection
