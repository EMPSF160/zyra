@extends('layouts.admin')

@section('title', 'Orders & Tracking | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Fulfillment &amp; WhatsApp Alerts</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Order &amp; Tracking Management</h1>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Client</th>
                    <th>Total &amp; Payment</th>
                    <th>Courier &amp; Tracking ID</th>
                    <th>Order Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong><br><span class="text-grey" style="font-size:0.75rem;">{{ $order->created_at->format('M d, Y') }}</span></td>
                        <td>{{ $order->customer_name }}<br><span class="text-grey" style="font-size:0.75rem;">{{ $order->phone_country_code }}{{ $order->customer_phone }}</span></td>
                        <td>
                            ${{ number_format($order->total_amount, 2) }}<br>
                            <span class="text-grey" style="font-size:0.74rem;">{{ strtoupper($order->payment_method) }}</span>
                        </td>
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <td>
                                <input type="text" name="courier_company" value="{{ $order->courier_company }}" placeholder="Courier" class="luxury-input mb-1" style="padding:0.35rem 0.5rem;font-size:0.78rem;">
                                <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Tracking ID" class="luxury-input" style="padding:0.35rem 0.5rem;font-size:0.78rem;">
                            </td>
                            <td>
                                <select name="status" class="luxury-input mb-1" style="padding:0.35rem 0.5rem;font-size:0.78rem;">
                                    @foreach($statuses as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <select name="payment_status" class="luxury-input" style="padding:0.35rem 0.5rem;font-size:0.78rem;">
                                    @foreach(['pending', 'paid', 'failed', 'refunded'] as $ps)
                                        <option value="{{ $ps }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>Pay: {{ ucfirst($ps) }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><button type="submit" class="btn-luxury" style="padding:0.45rem 0.9rem;font-size:0.68rem;">Save &amp; Notify</button></td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
