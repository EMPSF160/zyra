@extends('layouts.admin')

@section('title', 'WhatsApp Templates | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Automated Messaging</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">WhatsApp Message Templates</h1>
    </div>

    <div class="row g-3">
        @foreach($templates as $tpl)
            <div class="col-lg-6">
                <form action="{{ route('admin.whatsapp.templates.update', $tpl) }}" method="POST" style="background: var(--white); border: 1px solid var(--border); padding: 1.5rem; height: 100%; display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                    @csrf
                    @method('PATCH')
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="font-serif" style="font-size: 1.3rem;">{{ $tpl->name }}</strong>
                            <span class="eyebrow" style="font-size: 0.62rem;">{{ $tpl->event_type }}</span>
                        </div>
                        <textarea name="body" rows="4" class="luxury-input" style="font-size: 0.84rem;">{{ $tpl->body }}</textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <label style="font-size: 0.82rem; display: flex; align-items: center; gap: 0.4rem;">
                            <input type="checkbox" name="is_active" value="1" {{ $tpl->is_active ? 'checked' : '' }}> Active
                        </label>
                        <button type="submit" class="btn-outline" style="padding: 0.45rem 1rem; font-size: 0.68rem;">Save Template</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
@endsection
