@extends('layouts.admin')

@section('title', 'Promotional Leads | ZYRA')

@section('admin_content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3" style="margin-bottom: 1.75rem;">
        <div>
            <span class="eyebrow">Lead Capture &amp; Alerts</span>
            <h1 class="section-heading" style="margin-top: 0.35rem;">Promotional Pop-up Leads</h1>
        </div>
        <a href="{{ route('admin.promo.leads.export', request()->query()) }}" class="btn-luxury">Export Leads CSV</a>
    </div>

    <!-- Campaign-wise Lead Counts -->
    <div class="row g-3" style="margin-bottom: 1.75rem;">
        <div class="col-6 col-md-3">
            <div style="background: var(--white); border: 1px solid var(--border); padding: 1.15rem;">
                <div class="eyebrow" style="font-size: 0.62rem;">Total Leads</div>
                <div class="font-serif" style="font-size: 1.9rem; margin-top: 0.25rem;">{{ $leads->total() }}</div>
            </div>
        </div>
        @foreach($campaigns->take(3) as $camp)
            <div class="col-6 col-md-3">
                <div style="background: var(--white); border: 1px solid var(--border); padding: 1.15rem;">
                    <div class="eyebrow" style="font-size: 0.62rem;">{{ $camp->coupon_code }}</div>
                    <div class="font-serif" style="font-size: 1.9rem; margin-top: 0.25rem;">{{ $camp->leads_count }}</div>
                    <div class="text-grey" style="font-size: 0.75rem;">{{ $camp->title }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Admin Alert Configuration -->
    <form action="{{ route('admin.promo.leads.settings') }}" method="POST" style="background: var(--white); border: 1px solid var(--border); padding: 1.35rem; margin-bottom: 1.5rem;">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="luxury-label">Admin Alert WhatsApp Number</label>
                <input type="text" name="admin_notification_phone" class="luxury-input" value="{{ $settings->admin_notification_phone }}" placeholder="+12125550190">
            </div>
            <div class="col-md-5">
                <label class="luxury-label">Admin Alert Notification Email</label>
                <input type="email" name="admin_notification_email" class="luxury-input" value="{{ $settings->admin_notification_email ?? 'admin@zyra-luxury.com' }}" placeholder="admin@zyra-luxury.com">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-outline" style="width: 100%;">Save Alert Targets</button>
            </div>
        </div>
    </form>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('admin.promo.leads') }}" class="row g-2 align-items-end" style="margin-bottom: 1.5rem;">
        <div class="col-md-5">
            <label class="luxury-label">Search Leads</label>
            <input type="text" name="q" class="luxury-input" value="{{ request('q') }}" placeholder="Name, email, mobile, or coupon code...">
        </div>
        <div class="col-md-4">
            <label class="luxury-label">Campaign</label>
            <select name="campaign_id" class="luxury-input">
                <option value="">All Campaigns</option>
                @foreach($campaigns as $camp)
                    <option value="{{ $camp->id }}" {{ (string) request('campaign_id') === (string) $camp->id ? 'selected' : '' }}>
                        {{ $camp->title }} ({{ $camp->leads_count }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-luxury" style="flex: 1;">Filter</button>
            <a href="{{ route('admin.promo.leads') }}" class="btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Campaign &amp; Coupon</th>
                    <th>Admin Alerts</th>
                    <th>Customer Delivery</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td>
                            <strong>{{ $lead->full_name }}</strong>
                            @if($lead->country_name)
                                <br><span class="text-grey" style="font-size: 0.76rem;">{{ $lead->country?->flag }} {{ $lead->country_name }}</span>
                            @endif
                        </td>
                        <td>
                            <div>{{ $lead->email ?: '—' }}</div>
                            <div class="text-grey" style="font-size: 0.78rem;">{{ $lead->full_phone ?: '—' }}</div>
                        </td>
                        <td>
                            <div>{{ $lead->campaign_name }}</div>
                            <span style="font-size: 0.76rem; color: var(--gold); font-weight: 600;">{{ $lead->coupon_code }} ({{ $lead->discount_percentage }}% OFF)</span>
                        </td>
                        <td style="font-size: 0.76rem;">
                            <div>WA: <strong>{{ strtoupper($lead->admin_whatsapp_status) }}</strong></div>
                            <div>Email: <strong>{{ strtoupper($lead->admin_email_status) }}</strong></div>
                        </td>
                        <td style="font-size: 0.76rem;">
                            <div>WA: <strong>{{ strtoupper($lead->customer_whatsapp_status) }}</strong></div>
                            <div>Email: <strong>{{ strtoupper($lead->customer_email_status) }}</strong></div>
                        </td>
                        <td style="font-size: 0.78rem;">
                            {{ ($lead->submitted_at ?? $lead->created_at)->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-grey" style="padding: 2rem;">No promotional leads captured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $leads->links() }}
    </div>
@endsection
