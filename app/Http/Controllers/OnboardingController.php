<?php

namespace App\Http\Controllers;

use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        if ($user->hasCompletedProfile()) {
            return redirect()->route('pasien.dashboard');
        }

        $puskesmasList = Puskesmas::active()->orderBy('name')->get();
        $intendedSlug = session('intended_puskesmas');
        $preselectedPuskesmas = $intendedSlug
            ? $puskesmasList->firstWhere('slug', $intendedSlug)
            : null;

        return view('auth.lengkapi-profil', compact('user', 'puskesmasList', 'preselectedPuskesmas'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->hasCompletedProfile()) {
            return redirect()->route('pasien.dashboard');
        }

        // Normalisasi nomor WA ke format 62xxx sebelum validasi unique
        $rawPhone = preg_replace('/[^0-9]/', '', (string) $request->input('nomor_hp'));
        $rawPhone = preg_replace('/^(62|0)/', '', $rawPhone);
        $normalizedPhone = $rawPhone !== '' ? '62' . $rawPhone : '';
        $request->merge(['nomor_hp' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'nomor_hp' => ['required', 'regex:/^62[0-9]{8,13}$/', 'unique:users,nomor_hp,' . $user->id],
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'usia' => 'required|integer|min:1|max:120',
            'puskesmas_id' => 'required|exists:puskesmas,id',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nomor_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_hp.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'nomor_hp.unique' => 'Nomor WhatsApp sudah digunakan oleh akun lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'usia.required' => 'Usia wajib diisi.',
            'usia.min' => 'Usia minimal 1 tahun.',
            'usia.max' => 'Usia maksimal 120 tahun.',
            'puskesmas_id.required' => 'Silakan pilih puskesmas atau pilih Umum / Mandiri.',
        ]);

        $puskesmas = Puskesmas::active()->findOrFail($validated['puskesmas_id']);

        $user->update([
            'name' => $validated['name'],
            'nomor_hp' => $normalizedPhone,
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'usia' => $validated['usia'],
            'puskesmas_id' => $puskesmas->id,
            'puskesmas' => $puskesmas->slug,
            'profile_completed_at' => now(),
        ]);

        session()->forget('intended_puskesmas');

        return redirect($user->pasienLandingUrl())
            ->with('success', 'Profil tersimpan. Selamat datang!');
    }
}
