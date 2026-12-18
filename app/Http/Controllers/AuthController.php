<?php

namespace App\Http\Controllers;

use App\Mail\AdminAlertMail;
use App\Models\User;
use App\Services\StorefrontService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('account.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $oldSessionId = session()->getId();

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            StorefrontService::mergeGuestDataToUser(Auth::id(), $oldSessionId);

            $user = Auth::user();
            if ($user->whatsapp_consent && $user->phone) {
                WhatsappService::queueMessage(
                    phone: WhatsappService::combinePhone($user->phone_country_code, $user->phone),
                    eventType: 'login_security',
                    variables: ['name' => $user->name, 'time' => now()->format('M d, Y H:i')],
                    userId: $user->id
                );
            }
            if ($user->email) {
                try {
                    Mail::to($user->email)->send(new AdminAlertMail(
                        'ZYRA Sign-In Security Alert',
                        'New Sign-In to Your ZYRA Account',
                        "Hello {$user->name},\n\nYou signed in to ZYRA Atelier on " . now()->format('M d, Y H:i') . ".\nIf this was not you, please reset your password immediately."
                    ));
                } catch (\Throwable) {
                }
            }

            $userPhone = WhatsappService::combinePhone($user->phone_country_code, $user->phone) ?: 'Not provided';
            WhatsappService::sendAdminAlert(
                subject: "ZYRA User Login Alert — {$user->name} ({$user->email})",
                title: "User Logged In: {$user->name}",
                eventType: 'login_admin_alert',
                body: "Name: {$user->name}\nEmail: {$user->email}\nPhone: {$userPhone}\nRole: " . ucfirst($user->role) . "\nIP: " . $request->ip() . "\nTime: " . now()->format('d M Y, h:i A')
            );

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('account.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('account.dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_country_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'whatsapp_consent' => ['nullable', 'boolean'],
        ]);

        $oldSessionId = session()->getId();
        $dial = $validated['phone_country_code'] ?? '+1';
        $consent = $request->boolean('whatsapp_consent', true);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_country_code' => $dial,
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'whatsapp_consent' => $consent,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        StorefrontService::mergeGuestDataToUser($user->id, $oldSessionId);

        if ($consent && $user->phone) {
            WhatsappService::queueMessage(
                phone: $dial . $user->phone,
                eventType: 'welcome',
                variables: [
                    'name' => $user->name,
                    'shop_url' => route('shop.index'),
                ],
                userId: $user->id,
                dedupKey: "welcome_user_{$user->id}"
            );
        }
        if ($user->email) {
            try {
                Mail::to($user->email)->send(new AdminAlertMail(
                    'Welcome to ZYRA Atelier',
                    "Welcome, {$user->name}",
                    "Welcome to ZYRA Atelier, {$user->name}.\nYour private client account is ready.\nExplore our collections: " . route('shop.index')
                ));
            } catch (\Throwable) {
            }
        }

        $userPhone = WhatsappService::combinePhone($user->phone_country_code, $user->phone) ?: 'Not provided';
        WhatsappService::sendAdminAlert(
            subject: "New ZYRA User Registered — {$user->name} ({$user->email})",
            title: "New Customer Registration: {$user->name}",
            eventType: 'register_admin_alert',
            body: "Name: {$user->name}\nEmail: {$user->email}\nPhone: {$userPhone}\nWhatsApp Consent: " . ($consent ? 'Yes' : 'No') . "\nIP: " . $request->ip() . "\nRegistered At: " . now()->format('d M Y, h:i A'),
            dedupKey: "register_admin_{$user->id}"
        );

        return redirect()->route('account.dashboard')->with('success', 'Welcome to ZYRA. Your private account has been created.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
