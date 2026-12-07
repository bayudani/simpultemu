<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $loggedInUser = Auth::user();
            if ($loggedInUser && $loggedInUser->isAdmin() && ! $loggedInUser->hasVerifiedEmail()) {
                $loggedInUser->forceFill(['email_verified_at' => now()])->save();
            }

            $defaultRedirect = ($loggedInUser && ! $loggedInUser->hasVerifiedEmail())
                ? route('verification.notice')
                : route('dashboard');

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil!',
                    'user' => [
                        'name' => $loggedInUser->name,
                        'email' => $loggedInUser->email,
                    ],
                    'redirect' => session()->pull('url.intended', $defaultRedirect),
                ]);
            }

            return redirect()->intended($defaultRedirect);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
                'errors' => [
                    'email' => ['Email atau password salah.'],
                ],
            ], 422);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email:rfc,dns|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email verifikasi saat registrasi: '.$e->getMessage());
        }

        Auth::login($user);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil! Silakan cek email Anda untuk verifikasi akun.',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'redirect' => route('verification.notice'),
            ]);
        }

        return redirect()->route('verification.notice');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            $avatarUrl = $googleUser->getAvatar();
            if ($avatarUrl && strlen($avatarUrl) > 255 && Schema::getColumnType('users', 'avatar') === 'varchar') {
                $avatarUrl = null;
            }

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $avatarUrl ?? $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName() ?? 'Pengguna Google',
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $avatarUrl,
                    'role' => 'user',
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user);

            return redirect('/dashboard');
        } catch (\Exception $e) {
            Log::error('Google OAuth Callback Error: '.$e->getMessage());

            return redirect('/login')->withErrors(['error' => 'Gagal login dengan Google: '.$e->getMessage()]);
        }
    }

    public function showVerifyNotice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard'));
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('dashboard')->with('success', 'Email berhasil diverifikasi! Selamat datang di SimpulTemu.');
    }

    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard'));
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim ulang email verifikasi: '.$e->getMessage());

            return back()->withErrors(['email' => 'Gagal mengirim email verifikasi. Pastikan konfigurasi SMTP server sudah aktif.']);
        }

        return back()->with('status', 'verification-link-sent');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
