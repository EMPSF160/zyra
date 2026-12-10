@extends('layouts.admin')

@section('title', 'Abandoned Carts | ZYRA')

@section('admin_content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <span class="eyebrow">Recovery Automation</span>
            <h1 class="section-heading" style="margin-top: 0.35rem;">Abandoned Carts &amp; Reminders</h1>
            <p class="text-grey mb-0" style="font-size:0.86rem;">Configured reminder intervals: {{ implode(', ', $settings->abandoned_cart_intervals ?? [30, 120, 1440]) }} minutes.</p>
        </div>
        <form action="{{ route('admin.abandoned.run') }}" method="POST">
            @csrf
            <button type="submit" class="btn-luxury">Run Reminder Check Now</button>
        </form>
    </div>

    <div class="table-responsive mb-4">
        <table class="admin-table">
            <thead>
                <tr><th>Client</th><th>Pieces in Bag</th><th>Last Updated</th></tr>
            </thead>
            <tbody>
                @forelse($carts as $userId => $items)
                    @php $u = $items->first()->user; @endphp
                    <tr>
                        <td><strong>{{ $u?->name ?? 'Guest' }}</strong><br><span class="text-grey" style="font-size:0.76rem;">{{ $u?->phone_country_code }}{{ $u?->phone }}</span></td>
                        <td>{{ $items->map(fn($i) => ($i->product?->name ?? 'Piece') . ' x' . $i->quantity)->implode(', ') }}</td>
                        <td>{{ $items->max('updated_at')?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-grey py-4">No active abandoned user carts right now.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="font-serif" style="font-size: 1.5rem; margin-bottom: 1rem;">Recent Sent Reminders</h2>
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Phone</th><th>Interval</th><th>Sent At</th></tr></thead>
            <tbody>
                @forelse($reminders as $r)
                    <tr><td>{{ $r->phone }}</td><td>{{ $r->interval_minutes }} mins</td><td>{{ $r->sent_at->format('M d, Y H:i') }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-grey py-3">No reminders dispatched yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
