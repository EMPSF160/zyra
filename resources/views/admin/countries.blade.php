@extends('layouts.admin')

@section('title', 'Countries & Phone Codes | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">International Delivery</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Country &amp; Phone Code Management</h1>
    </div>

    <form action="{{ route('admin.countries.store') }}" method="POST" style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem; margin-bottom: 2rem;">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-3"><label class="luxury-label">Country Name</label><input type="text" name="name" required class="luxury-input" placeholder="Portugal"></div>
            <div class="col-md-1"><label class="luxury-label">ISO</label><input type="text" name="iso_code" required class="luxury-input" placeholder="PT"></div>
            <div class="col-md-2"><label class="luxury-label">Flag</label><input type="text" name="flag" required class="luxury-input" placeholder="🇵🇹"></div>
            <div class="col-md-2"><label class="luxury-label">Dial Code</label><input type="text" name="dial_code" required class="luxury-input" placeholder="+351"></div>
            <div class="col-md-1"><label class="luxury-label">Min</label><input type="number" name="phone_min_length" required class="luxury-input" value="9"></div>
            <div class="col-md-1"><label class="luxury-label">Max</label><input type="number" name="phone_max_length" required class="luxury-input" value="9"></div>
            <div class="col-md-2"><button type="submit" class="btn-luxury w-100" style="padding:0.85rem 1rem;">Add</button></div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Country</th><th>ISO</th><th>Dial Code</th><th>Phone Digits</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @foreach($countries as $c)
                    <tr>
                        <td>{{ $c->flag }} {{ $c->name }}</td>
                        <td>{{ $c->iso_code }}</td>
                        <td>{{ $c->dial_code }}</td>
                        <td>{{ $c->phone_min_length }}–{{ $c->phone_max_length }}</td>
                        <td>{{ $c->is_active ? 'Active' : 'Disabled' }}</td>
                        <td>
                            <form action="{{ route('admin.countries.toggle', $c) }}" method="POST">@csrf @method('PATCH')<button class="btn-outline" style="padding:0.35rem 0.7rem;font-size:0.68rem;">Toggle</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
