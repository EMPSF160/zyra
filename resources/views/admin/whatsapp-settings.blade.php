@extends('layouts.admin')

@section('title', 'WhatsApp API Settings | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Cloud API &amp; Automation</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">WhatsApp API &amp; Policy Settings</h1>
    </div>

    <form action="{{ route('admin.whatsapp.settings.save') }}" method="POST" style="background: var(--white); border: 1px solid var(--border); padding: 2rem; max-width: 780px;">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="luxury-label">Meta Cloud API Base URL</label>
                <input type="url" name="api_url" required class="luxury-input" value="{{ $settings->api_url }}">
            </div>
            <div class="col-md-6">
                <label class="luxury-label">Phone Number ID</label>
                <input type="text" name="phone_number_id" class="luxury-input" value="{{ $settings->phone_number_id }}" placeholder="e.g. 1092837465">
            </div>
            <div class="col-md-6">
                <label class="luxury-label">Business Account ID</label>
                <input type="text" name="business_account_id" class="luxury-input" value="{{ $settings->business_account_id }}">
            </div>
            <div class="col-md-6">
                <label class="luxury-label">Admin Notification Phone (WhatsApp)</label>
                <input type="text" name="admin_notification_phone" class="luxury-input" value="{{ $settings->admin_notification_phone }}" placeholder="+12125550190">
            </div>
            <div class="col-md-6">
                <label class="luxury-label">Admin Notification Email</label>
                <input type="email" name="admin_notification_email" class="luxury-input" value="{{ $settings->admin_notification_email }}" placeholder="admin@zyra-luxury.com">
            </div>
            <div class="col-12">
                <label class="luxury-label">Permanent Access Token</label>
                <input type="password" name="access_token" class="luxury-input" placeholder="{{ $settings->access_token ? '•••••••••••••••• (Saved)' : 'Paste Meta Cloud API Bearer Token' }}">
            </div>
            <div class="col-12">
                <label class="luxury-label">Abandoned Cart Reminder Intervals (Minutes, comma-separated)</label>
                <input type="text" name="abandoned_cart_intervals" class="luxury-input" value="{{ implode(',', $settings->abandoned_cart_intervals ?? [30, 120, 1440]) }}">
            </div>
            <div class="col-12">
                <label class="luxury-label">Cancellable Order Statuses</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach(\App\Models\Order::STATUSES as $st)
                        <label style="font-size: 0.84rem; display: flex; align-items: center; gap: 0.4rem;">
                            <input type="checkbox" name="cancellable_statuses[]" value="{{ $st }}" {{ in_array($st, $settings->cancellable_statuses ?? [], true) ? 'checked' : '' }}>
                            {{ $st }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="col-12">
                <label style="font-size: 0.86rem; display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" name="is_enabled" value="1" {{ $settings->is_enabled ? 'checked' : '' }}>
                    Enable Automated WhatsApp Notifications
                </label>
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn-luxury">Save Configuration</button>
            </div>
        </div>
    </form>
@endsection
