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
                        <!-- Searchable Country Dropdown with Flags & Dialing Codes -->
                        <div style="position: relative;">
                            <label class="luxury-label">Country / Region</label>
                            @php
                                $defaultCountry = old('country', $user?->country ?? 'United States');
                                $selectedCountry = $countries->firstWhere('name', $defaultCountry) ?? $countries->first();
                            @endphp
                            <input type="hidden" name="country" id="country-name-input" value="{{ $selectedCountry?->name ?? 'United States' }}">
                            <button type="button" id="country-dropdown-btn" class="luxury-input" style="display: flex; justify-content: space-between; align-items: center; text-align: left; background: var(--white);">
                                <span id="country-selected-label">{{ $selectedCountry?->flag ?? '🇺🇸' }} {{ $selectedCountry?->name ?? 'United States' }} ({{ $selectedCountry?->dial_code ?? '+1' }})</span>
                                <i data-lucide="chevron-down" style="width: 16px; height: 16px;"></i>
                            </button>
                            <div id="country-dropdown-panel" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 50; background: var(--white); border: 1px solid var(--border-strong); max-height: 260px; overflow-y: auto; margin-top: 2px;">
                                <div style="padding: 0.5rem; border-bottom: 1px solid var(--border); position: sticky; top: 0; background: var(--white);">
                                    <input type="text" id="country-search-input" placeholder="Search country or dial code..." class="luxury-input" style="padding: 0.45rem 0.65rem; font-size: 0.82rem;">
                                </div>
                                <div id="country-options-list">
                                    @foreach($countries as $c)
                                        <button type="button"
                                                class="country-option"
                                                data-name="{{ $c->name }}"
                                                data-flag="{{ $c->flag }}"
                                                data-dial="{{ $c->dial_code }}"
                                                data-min="{{ $c->phone_min_length }}"
                                                data-max="{{ $c->phone_max_length }}"
                                                style="width: 100%; text-align: left; padding: 0.6rem 0.85rem; font-size: 0.85rem; display: flex; justify-content: space-between; border-bottom: 1px solid var(--border);">
                                            <span>{{ $c->flag }} {{ $c->name }}</span>
                                            <span class="text-grey">{{ $c->dial_code }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="luxury-label">WhatsApp / Phone Number</label>
                            <div style="display: grid; grid-template-columns: 82px 1fr; gap: 0.5rem;">
                                <input type="text" name="phone_country_code" id="phone-dial-input" readonly class="luxury-input" style="background: var(--ivory); text-align: center;" value="{{ old('phone_country_code', $selectedCountry?->dial_code ?? '+1') }}">
                                <input type="tel" name="customer_phone" id="customer-phone-input" required class="luxury-input" value="{{ old('customer_phone', preg_replace('/\D/', '', (string) $user?->phone)) }}" placeholder="2125550142">
                            </div>
                            <small id="phone-hint" class="text-grey" style="font-size: 0.72rem;"></small>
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
                                <input type="radio" name="payment_method" value="cod"> Cash on Delivery
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="luxury-label">Gift Message or Delivery Notes (Optional)</label>
                        <textarea name="notes" rows="3" class="luxury-input">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Order Review & Coupon -->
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

                    <!-- Coupon Code -->
                    <div style="margin-bottom: 1.5rem; padding: 1rem; background: var(--ivory); border: 1px solid var(--border);">
                        <label class="luxury-label">Promotional Coupon</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" name="coupon_code" id="checkout-coupon-input" placeholder="ZYRA15" class="luxury-input" style="padding: 0.55rem 0.75rem; font-size: 0.84rem; text-transform: uppercase;">
                            <button type="button" id="apply-coupon-btn" class="btn-outline" style="padding: 0.55rem 1rem;">Apply</button>
                        </div>
                        <div id="coupon-feedback" style="font-size: 0.78rem; margin-top: 0.5rem;"></div>
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 1rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.9rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span class="text-grey">Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div id="discount-row" style="display: none; justify-content: space-between; color: var(--gold);">
                            <span>Discount</span>
                            <span id="discount-amount">-$0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span class="text-grey">Shipping</span>
                            <span>{{ $shipping == 0 ? 'Complimentary' : '$' . number_format($shipping, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 0.85rem; border-top: 1px solid var(--border); font-size: 1.15rem; font-weight: 600;">
                            <span>Total</span>
                            <span id="checkout-total">${{ number_format($total, 2) }}</span>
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

@push('scripts')
<script>
    const ddBtn = document.getElementById('country-dropdown-btn');
    const ddPanel = document.getElementById('country-dropdown-panel');
    const searchInput = document.getElementById('country-search-input');

    ddBtn?.addEventListener('click', () => {
        ddPanel.style.display = ddPanel.style.display === 'none' ? 'block' : 'none';
        if (ddPanel.style.display === 'block') searchInput.focus();
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#country-dropdown-btn') && !e.target.closest('#country-dropdown-panel')) {
            if (ddPanel) ddPanel.style.display = 'none';
        }
    });

    searchInput?.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        document.querySelectorAll('.country-option').forEach(opt => {
            const text = (opt.dataset.name + ' ' + opt.dataset.dial).toLowerCase();
            opt.style.display = text.includes(q) ? 'flex' : 'none';
        });
    });

    document.querySelectorAll('.country-option').forEach(opt => {
        opt.addEventListener('click', () => {
            document.getElementById('country-name-input').value = opt.dataset.name;
            document.getElementById('country-selected-label').textContent = `${opt.dataset.flag} ${opt.dataset.name} (${opt.dataset.dial})`;
            document.getElementById('phone-dial-input').value = opt.dataset.dial;
            document.getElementById('phone-hint').textContent = `Enter ${opt.dataset.min}–${opt.dataset.max} digits for ${opt.dataset.name}.`;
            ddPanel.style.display = 'none';
        });
    });

    document.getElementById('apply-coupon-btn')?.addEventListener('click', async () => {
        const code = document.getElementById('checkout-coupon-input').value;
        const fb = document.getElementById('coupon-feedback');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        try {
            const res = await fetch('{{ route("checkout.coupon") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ code })
            });
            const data = await res.json();
            fb.textContent = data.message;
            fb.style.color = data.valid ? 'var(--black)' : '#9e3b3b';
            if (data.valid) {
                document.getElementById('discount-row').style.display = 'flex';
                document.getElementById('discount-amount').textContent = `-$${Number(data.discount).toFixed(2)}`;
                document.getElementById('checkout-total').textContent = `$${Number(data.total).toFixed(2)}`;
            }
        } catch (err) {
            fb.textContent = 'Unable to apply coupon right now.';
        }
    });
</script>
@endpush
