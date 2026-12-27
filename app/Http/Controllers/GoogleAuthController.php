<?php

namespace App\Http\Controllers;

use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        if ($request->filled('puskesmas')) {
            $slug = trim((string) $request->query('puskesmas'));
            if (Puskesmas::active()->where('slug', $slug)->exists()) {
                session(['intended_puskesmas' => $slug]);
            }
        }

        if (!class_exists(Socialite::class) || !config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('login')
                ->with('error', 'Login Google belum dikonfigurasi. Pastikan laravel/socialite sudah terinstal serta GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET sudah diisi di .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        if (!class_exists(Socialite::class)) {
            return redirect()->route('login')->with('error', 'Package laravel/socialite belum terinstal.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth callback gagal: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $rawGoogle = $googleUser->user ?? [];
        $isEmailVerified = $rawGoogle['email_verified'] ?? ($rawGoogle['verified_email'] ?? true);

        if (!$email || !$isEmailVerified) {
            return redirect()->route('login')
                ->with('error', 'Akun Google Anda tidak memiliki alamat email yang terverifikasi.');
        }

        // Cari akun berdasarkan google_id atau email (menjaga kompatibilitas akun pasien lama)
        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            // Admin, Mahasiswa Peneliti & Super Admin wajib menggunakan Portal Nakes
            if (in_array($user->role, ['admin', 'mahasiswa', 'superadmin'], true)) {
                return redirect()->route('portal.nakes.login')
                    ->with('error', 'Akun Tenaga Kesehatan / Admin wajib masuk melalui Portal Nakes menggunakan email & password.');
            }

            // Tautkan google_id & avatar ke akun pasien lama jika belum
            $updates = [];
            if (!$user->google_id) {
                $updates['google_id'] = $googleId;
            }
            if ($googleUser->getAvatar() && $user->avatar !== $googleUser->getAvatar()) {
                $updates['avatar'] = $googleUser->getAvatar();
            }
            if (!$user->email_verified_at) {
                $updates['email_verified_at'] = now();
            }
            if (!empty($updates)) {
                $user->update($updates);
            }
        } else {
            // Buat akun pasien baru otomatis dari Google
            $user = User::create([
                'google_id' => $googleId,
                'name' => $googleUser->getName() ?: 'Pengguna Klik Farmasi',
                'email' => $email,
                'avatar' => $googleUser->getAvatar(),
                'role' => 'pasien',
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        if (!$user->hasCompletedProfile()) {
            return redirect()->route('onboarding.show');
        }

        return redirect()->intended($user->pasienLandingUrl());
    }
}
