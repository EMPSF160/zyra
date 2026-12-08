@extends('layouts.app')

@section('title', 'Create Account | ZYRA')
@section('hide_chrome', '1')

@section('content')
    <section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2.5rem 1.25rem;">
        <div style="width: 100%; max-width: 460px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <a href="{{ route('home') }}" class="brand-logo" style="justify-content: center;">
                    ZYRA<span class="brand-dot"></span>
                </a>
            </div>
            <div style="background: var(--white); border: 1px solid var(--border); padding: clamp(2rem, 5vw, 3rem);">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <span class="eyebrow">Join the Atelier</span>
                    <h1 class="font-serif" style="font-size: 2.35rem; font-weight: 400; margin-top: 0.4rem;">Create Account</h1>
                </div>

                @if($errors->any())
                    <div style="padding: 0.85rem; border: 1px solid #9e3b3b; background: var(--ivory); font-size: 0.84rem; color: #9e3b3b; margin-bottom: 1.25rem;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.25rem;">
                    @csrf
                    <div>
                        <label class="luxury-label">Full Name</label>
                        <input type="text" name="name" required class="luxury-input" value="{{ old('name') }}">
                    </div>
                    <div>
                        <label class="luxury-label">Email Address</label>
                        <input type="email" name="email" required class="luxury-input" value="{{ old('email') }}">
                    </div>
                    <div>
                        <label class="luxury-label">Password</label>
                        <input type="password" name="password" required class="luxury-input">
                    </div>
                    <div>
                        <label class="luxury-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="luxury-input">
                    </div>

                    <button type="submit" class="btn-luxury" style="width: 100%;">Create Account</button>
                </form>

                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border); text-align: center; font-size: 0.86rem;">
                    <span class="text-grey">Already registered?</span>
                    <a href="{{ route('login') }}" style="color: var(--black); font-weight: 500; text-decoration: underline; margin-left: 0.35rem;">Sign In</a>
                </div>
            </div>
        </div>
    </section>
@endsection
