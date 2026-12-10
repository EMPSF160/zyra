@extends('layouts.admin')

@section('title', 'Promotional Pop-ups | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Campaigns</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Promotional Pop-up Management</h1>
    </div>

    <form action="{{ route('admin.popups.store') }}" method="POST" style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem; margin-bottom: 2rem;">
        @csrf
        <h2 class="font-serif" style="font-size: 1.4rem; margin-bottom: 1rem;">Create Promotional Pop-up</h2>
        <div class="row g-3">
            <div class="col-md-4"><label class="luxury-label">Title</label><input type="text" name="title" required class="luxury-input" placeholder="Festive Atelier Privilege"></div>
            <div class="col-md-4"><label class="luxury-label">Subtitle</label><input type="text" name="subtitle" class="luxury-input" placeholder="Limited Edition"></div>
            <div class="col-md-2"><label class="luxury-label">Discount %</label><input type="number" name="discount_percentage" required class="luxury-input" value="15"></div>
            <div class="col-md-2"><label class="luxury-label">Coupon Code</label><input type="text" name="coupon_code" required class="luxury-input" placeholder="ZYRA15"></div>
            <div class="col-md-6"><label class="luxury-label">Description</label><input type="text" name="description" class="luxury-input" placeholder="Enjoy 15% off your next luxury piece."></div>
            <div class="col-md-3"><label class="luxury-label">CTA Text</label><input type="text" name="cta_text" required class="luxury-input" value="Shop Now"></div>
            <div class="col-md-3"><label class="luxury-label">CTA URL</label><input type="text" name="cta_url" required class="luxury-input" value="/shop"></div>
            <div class="col-md-3">
                <label class="luxury-label">Target Audience</label>
                <select name="target_audience" class="luxury-input">
                    <option value="all">All Customers</option>
                    <option value="new">New Customers</option>
                    <option value="existing">Existing Customers</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="luxury-label">Display Frequency</label>
                <select name="frequency" class="luxury-input">
                    <option value="once_session">Once per Session</option>
                    <option value="once_day">Once per Day</option>
                    <option value="always">Every Visit</option>
                </select>
            </div>
            <div class="col-md-3"><label class="luxury-label">Start Date</label><input type="datetime-local" name="starts_at" class="luxury-input"></div>
            <div class="col-md-3"><label class="luxury-label">Expiry Date</label><input type="datetime-local" name="expires_at" class="luxury-input"></div>
            <div class="col-12"><button type="submit" class="btn-luxury">Create Pop-up</button></div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Discount &amp; Code</th>
                    <th>Audience &amp; Frequency</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($popups as $popup)
                    <tr>
                        <td><strong>{{ $popup->title }}</strong><br><span class="text-grey" style="font-size:0.76rem;">{{ $popup->subtitle }}</span></td>
                        <td>{{ $popup->discount_percentage }}% · <strong>{{ $popup->coupon_code }}</strong></td>
                        <td>{{ ucfirst($popup->target_audience) }} · {{ str_replace('_', ' ', $popup->frequency) }}</td>
                        <td>{{ $popup->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="d-flex gap-2">
                            <form action="{{ route('admin.popups.toggle', $popup) }}" method="POST">@csrf @method('PATCH')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">{{ $popup->is_active ? 'Deactivate' : 'Activate' }}</button></form>
                            <form action="{{ route('admin.popups.delete', $popup) }}" method="POST">@csrf @method('DELETE')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
