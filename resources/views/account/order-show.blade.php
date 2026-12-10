@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' | ZYRA')

@section('content')
    <section class="section-pad" style="padding-top: 3rem;">
        <div class="container" style="max-width: 980px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; padding-bottom: 1.5rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border);">
                <div>
                    <a href="{{ route('account.dashboard') }}" class="eyebrow" style="color: var(--grey);">← Back to My Account</a>
                    <h1 class="section-heading" style="margin-top: 0.4rem;">Order {{ $order->order_number }}</h1>
                </div>
                <span style="padding: 0.4rem 0.9rem; background: var(--gold); color: var(--black); font-size: 0.72rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase;">
                    {{ $order->status }}
                </span>
            </div>

            <!-- Payment & Shipping Overview -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div style="background: var(--white); border: 1px solid var(--border); padding: 1.25rem;">
                    <span class="luxury-label">Original Payment Method</span>
                    <div style="font-weight: 500;">{{ strtoupper($order->payment_method) }} · {{ ucfirst($order->payment_status) }}</div>
                    @if($order->payment_transaction_id)
                        <div class="text-grey" style="font-size: 0.76rem;">Ref: {{ $order->payment_transaction_id }}</div>
                    @endif
                </div>
                <div style="background: var(--white); border: 1px solid var(--border); padding: 1.25rem;">
                    <span class="luxury-label">Courier &amp; Tracking</span>
                    <div style="font-weight: 500;">{{ $order->courier_company ?? 'DHL Express' }}</div>
                    <div class="text-grey" style="font-size: 0.78rem;">{{ $order->tracking_number }}</div>
                </div>
                <div style="background: var(--white); border: 1px solid var(--border); padding: 1.25rem;">
                    <span class="luxury-label">Order Total</span>
                    <div class="font-serif" style="font-size: 1.55rem;">${{ number_format($order->total_amount, 2) }}</div>
                </div>
            </div>

            <!-- Order Items & Individual Cancellation -->
            <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem; margin-bottom: 2rem;">
                <h2 class="font-serif" style="font-size: 1.65rem; margin-bottom: 1.25rem;">Order Pieces</h2>
                @foreach($order->items as $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            @if($item->product_image)
                                <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" style="width: 58px; height: 58px; object-fit: contain; background: var(--ivory); padding: 0.35rem; border: 1px solid var(--border);">
                            @endif
                            <div>
                                <div style="font-weight: 500;">{{ $item->product_name }}</div>
                                <div class="text-grey" style="font-size: 0.8rem;">Qty {{ $item->quantity }} · {{ $item->color }} · ${{ number_format($item->total, 2) }}</div>
                                <span style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: {{ $item->status === 'active' ? 'var(--gold)' : '#9e3b3b' }};">
                                    {{ $item->status }}
                                </span>
                            </div>
                        </div>

                        @if($canCancel && $item->status === 'active')
                            <button type="button" class="btn-outline" style="padding: 0.5rem 1rem; font-size: 0.68rem;" onclick="openCancelForm('item', {{ $item->id }}, '{{ addslashes($item->product_name) }}')">
                                Cancel Product
                            </button>
                        @endif
                    </div>
                @endforeach

                @if($canCancel && $order->items->where('status', 'active')->count() > 0)
                    <div style="margin-top: 1.5rem; text-align: right;">
                        <button type="button" class="btn-luxury" onclick="openCancelForm('order', null, 'Entire Order')">Cancel Entire Order</button>
                    </div>
                @elseif(!$canCancel)
                    <p class="text-grey" style="margin-top: 1rem; font-size: 0.84rem;">
                        Cancellation is closed because this order is currently <strong>{{ $order->status }}</strong>.
                    </p>
                @endif
            </div>

            <!-- Cancellation Form (toggled on click) -->
            <div id="cancel-form-card" style="display: none; background: var(--white); border: 1px solid var(--gold); padding: 2rem; margin-bottom: 2rem;">
                <h2 class="font-serif" style="font-size: 1.65rem; margin-bottom: 0.5rem;">Cancel: <span id="cancel-target-label"></span></h2>
                <form action="{{ route('account.orders.cancel', $order) }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1.25rem;">
                    @csrf
                    <input type="hidden" name="scope" id="cancel-scope">
                    <input type="hidden" name="order_item_id" id="cancel-item-id">

                    <div>
                        <label class="luxury-label">Cancellation Reason</label>
                        <select name="reason" required class="luxury-input">
                            <option value="Ordered by mistake.">Ordered by mistake.</option>
                            <option value="Found a better price.">Found a better price.</option>
                            <option value="Changed my mind.">Changed my mind.</option>
                            <option value="Delivery taking too long.">Delivery taking too long.</option>
                            <option value="Wrong product ordered.">Wrong product ordered.</option>
                            <option value="Other.">Other.</option>
                        </select>
                    </div>

                    <div>
                        <label class="luxury-label">Additional Comments (Optional)</label>
                        <textarea name="comments" rows="3" class="luxury-input" placeholder="Share any additional details..."></textarea>
                    </div>

                    @if($order->payment_method === 'cod')
                        <div>
                            <label class="luxury-label">COD Refund Payout Details (Bank IBAN / Account / UPI)</label>
                            <input type="text" name="payout_details" required class="luxury-input" placeholder="Account Holder, Bank Name, Account/IBAN or UPI ID">
                        </div>
                    @endif

                    <div style="display: flex; gap: 0.75rem;">
                        <button type="submit" class="btn-luxury">Confirm Cancellation</button>
                        <button type="button" class="btn-outline" onclick="document.getElementById('cancel-form-card').style.display='none'">Dismiss</button>
                    </div>
                </form>
            </div>

            <!-- Refunds Status -->
            @if($order->refunds->isNotEmpty())
                <div style="background: var(--white); border: 1px solid var(--border); padding: 2rem;">
                    <h2 class="font-serif" style="font-size: 1.65rem; margin-bottom: 1.25rem;">Refund Status</h2>
                    @foreach($order->refunds as $refund)
                        <div style="padding: 1rem; border: 1px solid var(--border); background: var(--ivory); margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                            <div>
                                <div><strong>${{ number_format($refund->refund_amount, 2) }}</strong> via {{ strtoupper($refund->payment_method) }}</div>
                                <div class="text-grey" style="font-size: 0.8rem;">Transaction ID: {{ $refund->transaction_id ?? 'Pending Assignment' }}</div>
                                @if($refund->payout_details)
                                    <div class="text-grey" style="font-size: 0.78rem;">Destination: {{ $refund->payout_details }}</div>
                                @endif
                            </div>
                            <span style="padding: 0.3rem 0.75rem; background: var(--beige); border: 1px solid var(--gold); font-size: 0.72rem; font-weight: 600; text-transform: uppercase;">
                                {{ $refund->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function openCancelForm(scope, itemId, label) {
        document.getElementById('cancel-scope').value = scope;
        document.getElementById('cancel-item-id').value = itemId || '';
        document.getElementById('cancel-target-label').textContent = label;
        const card = document.getElementById('cancel-form-card');
        card.style.display = 'block';
        card.scrollIntoView({ behavior: 'smooth' });
    }
</script>
@endpush
