@extends('layouts.app')

@section('title', 'Create Account | ZYRA')
@section('hide_chrome', '1')

@section('content')
    <section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2.5rem 1.25rem;">
        <div style="width: 100%; max-width: 480px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <a href="{{ route('home') }}" class="brand-logo" style="justify-content: center; display: inline-flex;">
                    <img src="/images/zyra-logo.jpg" alt="Zyra" style="height: 44px; width: auto; mix-blend-mode: multiply;">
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

                <form action="{{ route('register.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.15rem;">
                    @csrf
                    <div>
                        <label class="luxury-label">Full Name</label>
                        <input type="text" name="name" required class="luxury-input" value="{{ old('name') }}" placeholder="Elena Rostova">
                    </div>
                    <div>
                        <label class="luxury-label">Email Address</label>
                        <input type="email" name="email" required class="luxury-input" value="{{ old('email') }}" placeholder="elena@example.com">
                    </div>
                    <div>
                        <label class="luxury-label">Phone Number (WhatsApp)</label>
                        <div style="display: grid; grid-template-columns: 95px 1fr; gap: 0.5rem;">
                            <input type="text" name="phone_country_code" class="luxury-input" value="{{ old('phone_country_code', '+1') }}" placeholder="+1">
                            <input type="tel" name="phone" required class="luxury-input" value="{{ old('phone') }}" placeholder="2125550142">
                        </div>
                    </div>
                    <div>
                        <label class="luxury-label">Password</label>
                        <div class="password-wrap">
                            <input type="password" name="password" id="reg-pass" required class="luxury-input" placeholder="••••••••">
                            <button type="button" class="password-eye-btn" onclick="togglePass('reg-pass', this)" aria-label="Toggle password visibility">
                                <i data-lucide="eye" style="width: 17px; height: 17px;"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="luxury-label">Confirm Password</label>
                        <div class="password-wrap">
                            <input type="password" name="password_confirmation" id="reg-pass-confirm" required class="luxury-input" placeholder="••••••••">
                            <button type="button" class="password-eye-btn" onclick="togglePass('reg-pass-confirm', this)" aria-label="Toggle confirm password visibility">
                                <i data-lucide="eye" style="width: 17px; height: 17px;"></i>
                            </button>
                        </div>
                    </div>

                    <label style="display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.8rem; color: var(--grey); cursor: pointer;">
                        <input type="checkbox" name="whatsapp_consent" value="1" checked style="margin-top: 3px;">
                        <span>Receive order updates, security alerts &amp; private atelier invitations via WhatsApp.</span>
                    </label>

                    <button type="submit" class="btn-luxury" style="width: 100%; margin-top: 0.25rem;">Create Account</button>
                </form>

                <div class="auth-divider">Or sign up with</div>
                <div class="auth-social-row">
                    <a href="{{ route('home') }}" class="auth-social-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27 3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10 5.35 0 9.25-3.67 9.25-9.09 0-1.15-.15-1.81-.15-1.81z"/></svg>
                        Google
                    </a>
                    <a href="{{ route('home') }}" class="auth-social-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M16.36 1.64c0 1.14-.47 2.27-1.26 3.07-.8.82-2.06 1.44-3.19 1.35-.14-1.11.44-2.29 1.2-3.04.81-.81 2.17-1.41 3.25-1.38zm3.78 14.37c-.45 1.03-.98 1.98-1.69 2.86-.89 1.11-1.82 2.22-3.2 2.24-1.34.03-1.78-.79-3.32-.79-1.54 0-2.03.77-3.3.82-1.34.05-2.36-1.19-3.26-2.3-1.78-2.22-3.13-6.27-1.3-9.01.9-1.36 2.52-2.22 4.27-2.25 1.33-.03 2.59.9 3.31.9.72 0 2.25-1.11 3.79-.95.64.03 2.46.26 3.63 1.97-.09.06-2.16 1.26-2.13 3.77.03 3 2.63 4 2.66 4.02-.03.08-.41 1.43-1.46 2.72z"/></svg>
                        Apple
                    </a>
                    <a href="{{ route('home') }}" class="auth-social-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        Facebook
                    </a>
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border); text-align: center; font-size: 0.86rem;">
                    <span class="text-grey">Already registered?</span>
                    <a href="{{ route('login') }}" style="color: var(--black); font-weight: 500; text-decoration: underline; margin-left: 0.35rem;">Sign In</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function togglePass(id, btn) {
        const inp = document.getElementById(id);
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        btn.innerHTML = `<i data-lucide="${show ? 'eye-off' : 'eye'}" style="width:17px;height:17px;"></i>`;
        if (window.lucide) lucide.createIcons();
    }
</script>
@endpush
