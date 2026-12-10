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
                    <th>Leads</th>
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
                        <td><a href="{{ route('admin.promo.leads', ['campaign_id' => $popup->id]) }}" style="color:var(--gold);font-weight:600;">{{ $popup->leads_count ?? 0 }}</a></td>
                        <td>{{ $popup->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn-outline" data-bs-toggle="collapse" data-bs-target="#edit-popup-{{ $popup->id }}" style="padding:0.35rem 0.7rem;font-size:0.68rem;">Edit</button>
                            <form action="{{ route('admin.popups.toggle', $popup) }}" method="POST">@csrf @method('PATCH')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">{{ $popup->is_active ? 'Deactivate' : 'Activate' }}</button></form>
                            <form action="{{ route('admin.popups.delete', $popup) }}" method="POST">@csrf @method('DELETE')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">Delete</button></form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-popup-{{ $popup->id }}">
                        <td colspan="6" style="background: var(--ivory); padding: 1.25rem;">
                            <form action="{{ route('admin.popups.update', $popup) }}" method="POST" class="row g-2">
                                @csrf
                                @method('PATCH')
                                <div class="col-md-4"><label class="luxury-label">Title</label><input type="text" name="title" required class="luxury-input" value="{{ $popup->title }}"></div>
                                <div class="col-md-4"><label class="luxury-label">Subtitle</label><input type="text" name="subtitle" class="luxury-input" value="{{ $popup->subtitle }}"></div>
                                <div class="col-md-2"><label class="luxury-label">Discount %</label><input type="number" name="discount_percentage" required class="luxury-input" value="{{ $popup->discount_percentage }}"></div>
                                <div class="col-md-2"><label class="luxury-label">Coupon</label><input type="text" name="coupon_code" required class="luxury-input" value="{{ $popup->coupon_code }}"></div>
                                <div class="col-md-6"><label class="luxury-label">Description</label><input type="text" name="description" class="luxury-input" value="{{ $popup->description }}"></div>
                                <div class="col-md-3"><label class="luxury-label">CTA Text</label><input type="text" name="cta_text" required class="luxury-input" value="{{ $popup->cta_text }}"></div>
                                <div class="col-md-3"><label class="luxury-label">CTA URL</label><input type="text" name="cta_url" required class="luxury-input" value="{{ $popup->cta_url }}"></div>
                                <div class="col-md-3">
                                    <label class="luxury-label">Audience</label>
                                    <select name="target_audience" class="luxury-input">
                                        <option value="all" {{ $popup->target_audience === 'all' ? 'selected' : '' }}>All Customers</option>
                                        <option value="new" {{ $popup->target_audience === 'new' ? 'selected' : '' }}>New Customers</option>
                                        <option value="existing" {{ $popup->target_audience === 'existing' ? 'selected' : '' }}>Existing Customers</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="luxury-label">Frequency</label>
                                    <select name="frequency" class="luxury-input">
                                        <option value="once_session" {{ $popup->frequency === 'once_session' ? 'selected' : '' }}>Once per Session</option>
                                        <option value="once_day" {{ $popup->frequency === 'once_day' ? 'selected' : '' }}>Once per Day</option>
                                        <option value="always" {{ $popup->frequency === 'always' ? 'selected' : '' }}>Every Visit</option>
                                    </select>
                                </div>
                                <div class="col-md-3"><label class="luxury-label">Start Date</label><input type="datetime-local" name="starts_at" class="luxury-input" value="{{ optional($popup->starts_at)->format('Y-m-d\TH:i') }}"></div>
                                <div class="col-md-3"><label class="luxury-label">Expiry Date</label><input type="datetime-local" name="expires_at" class="luxury-input" value="{{ optional($popup->expires_at)->format('Y-m-d\TH:i') }}"></div>
                                <div class="col-12 pt-1"><button type="submit" class="btn-luxury" style="padding:0.55rem 1.25rem;font-size:0.72rem;">Save Changes</button></div>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
