<?php

namespace App\Http\Controllers;

use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Halaman Login Masyarakat / Pasien (Google OAuth).
     */
    public function showLoginForm(Request $request)
    {
        if ($request->filled('puskesmas')) {
            $slug = trim((string) $request->query('puskesmas'));
            if (Puskesmas::active()->where('slug', $slug)->exists()) {
                session(['intended_puskesmas' => $slug]);
            }
        }

        $selectedPuskesmas = null;
        if (session('intended_puskesmas')) {
            $selectedPuskesmas = Puskesmas::active()
                ->where('slug', session('intended_puskesmas'))
                ->first();
        }

        return view('auth.login', compact('selectedPuskesmas'));
    }

    /**
     * Halaman Login Khusus Tenaga Kesehatan (Admin Puskesmas & Super Admin).
     */
    public function showStaffLoginForm()
    {
        return view('auth.portal-nakes-login');
    }

    /**
     * Proses Login Khusus Admin & Super Admin menggunakan Email / No. WA + Password.
     */
    public function staffLogin(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|min:8',
        ], [
            'login.required' => 'Email atau nomor WA wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $loginInput = trim($request->login);
        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'nomor_hp';

        if ($loginType === 'nomor_hp') {
            $digits = preg_replace('/[^0-9]/', '', $loginInput);
            $digits = preg_replace('/^(62|0)/', '', $digits);
            $loginInput = '62' . $digits;
            if (!preg_match('/^62[0-9]{8,13}$/', $loginInput)) {
                return back()->withInput()->with('error', 'Format nomor WA atau email tidak valid.');
            }
        }

        $credentials = [
            $loginType => $loginInput,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Tolak akun pasien di Portal Nakes (hanya admin, mahasiswa, superadmin)
            if (!in_array($user->role, ['admin', 'mahasiswa', 'superadmin'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Akun pasien silakan masuk menggunakan tombol Masuk dengan Google di halaman ini.');
            }

            $request->session()->regenerate();

            if ($user->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard');
            }

            return redirect()->route('admin.dashboard');
        }

        return back()->withInput()->with('error', 'Email/WA tidak ditemukan atau password salah.');
    }

    public function logout(Request $request)
    {
        $wasStaff = Auth::check() && in_array(Auth::user()->role, ['admin', 'mahasiswa', 'superadmin'], true);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($wasStaff) {
            return redirect()->route('portal.nakes.login')->with('success', 'Berhasil logout dari Portal Nakes.');
        }

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
