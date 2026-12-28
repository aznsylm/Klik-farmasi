<?php

namespace App\Http\Controllers;

use App\Models\MonitoringBulanan;
use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $totalAdmin = User::whereIn('role', ['admin', 'mahasiswa'])->count();
        $totalPasien = User::where('role', 'pasien')->count();
        $totalPuskesmas = Puskesmas::count();
        $activePuskesmas = Puskesmas::active()->count();
        $totalUsers = $totalAdmin + $totalPasien;
        $esoPendingCount = MonitoringBulanan::whereIn('eso_status', ['ada', 'tidak_yakin'])
            ->where(function ($q) {
                $q->whereNull('tindak_lanjut_apoteker')->orWhere('tindak_lanjut_apoteker', '');
            })
            ->count();
        $puskesmasList = Puskesmas::orderBy('name')->get();
        $gaStats = app(\App\Services\GoogleAnalyticsService::class)->getPublicStats();

        return view('superadmin.dashboard', compact(
            'totalAdmin',
            'totalPasien',
            'totalPuskesmas',
            'activePuskesmas',
            'totalUsers',
            'esoPendingCount',
            'puskesmasList',
            'gaStats'
        ));
    }

    public function admin(Request $request)
    {
        $query = User::with('puskesmasUnit')
            ->whereIn('role', ['admin', 'mahasiswa'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('puskesmas_id')) {
            $query->where('puskesmas_id', $request->puskesmas_id);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nomor_hp', 'like', "%{$search}%")
                  ->orWhere('puskesmas', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();
        $puskesmasList = Puskesmas::orderBy('name')->get();

        return view('superadmin.admin', compact('users', 'puskesmasList'));
    }

    public function pasien(Request $request)
    {
        $query = User::with('puskesmasUnit')
            ->withCount(['catatanTekananDarah', 'monitoringBulanan'])
            ->where('role', 'pasien')
            ->orderBy('created_at', 'desc');

        if ($request->filled('puskesmas_id')) {
            $query->where('puskesmas_id', $request->puskesmas_id);
        }

        if ($request->filled('kelompok_rct')) {
            if ($request->kelompok_rct === 'riset') {
                $query->whereIn('kelompok_rct', ['intervensi', 'kontrol']);
            } else {
                $query->where('kelompok_rct', $request->kelompok_rct);
            }
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('kode_peserta', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nomor_hp', 'like', "%{$search}%")
                  ->orWhere('puskesmas', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();
        $puskesmasList = Puskesmas::orderBy('name')->get();

        return view('superadmin.pasien', compact('users', 'puskesmasList'));
    }

    public function storeUser(Request $request)
    {
        $role = $request->input('role', 'admin');
        $normalizedPhone = $this->normalizePhoneInput($request->input('nomor_hp'));

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'nomor_hp' => $normalizedPhone,
        ]);

        $rules = [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'nomor_hp' => ['required', 'regex:/^62[0-9]{8,13}$/', 'unique:users,nomor_hp'],
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,mahasiswa,pasien',
            'jenis_kelamin' => $role === 'pasien' ? 'required|in:Laki-laki,Perempuan' : 'nullable|in:Laki-laki,Perempuan',
            'usia' => $role === 'pasien' ? 'required|integer|min:1|max:120' : 'nullable|integer|min:17|max:120',
            'puskesmas' => $role === 'mahasiswa' ? 'nullable|string|max:255' : 'required|string|max:255',
        ];

        $messages = [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_hp.regex' => 'Nomor WhatsApp harus angka valid (contoh: 081234567890 atau 6281234567890).',
            'nomor_hp.unique' => 'Nomor WhatsApp sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'usia.required' => 'Usia wajib diisi.',
            'puskesmas.required' => 'Puskesmas wajib dipilih.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $puskesmasModel = null;
        if ($role !== 'mahasiswa' && $request->filled('puskesmas')) {
            $puskesmasModel = Puskesmas::where('id', $request->puskesmas_id)
                ->orWhere('slug', $request->puskesmas)
                ->first();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nomor_hp' => $normalizedPhone,
            'password' => Hash::make($request->password),
            'role' => $role,
            'jenis_kelamin' => $request->jenis_kelamin ?: null,
            'usia' => $request->filled('usia') ? (int) $request->usia : null,
            'puskesmas' => $role === 'mahasiswa' ? null : ($puskesmasModel ? $puskesmasModel->slug : $request->puskesmas),
            'puskesmas_id' => $role === 'mahasiswa' ? null : $puskesmasModel?->id,
            'email_verified_at' => now(),
            'profile_completed_at' => now(),
        ]);

        $label = match ($role) {
            'mahasiswa' => 'Mahasiswa Peneliti',
            'admin' => 'Admin Puskesmas',
            default => 'Pasien',
        };

        return back()->with('success', "{$label} berhasil ditambahkan.");
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'superadmin') {
            return back()->with('error', 'Akun Super Admin tidak dapat diubah melalui menu ini.');
        }

        $role = $request->input('role', $user->role);
        $normalizedPhone = $this->normalizePhoneInput($request->input('nomor_hp'));

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'nomor_hp' => $normalizedPhone,
        ]);

        $rules = [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'nomor_hp' => ['required', 'regex:/^62[0-9]{8,13}$/', 'unique:users,nomor_hp,' . $id],
            'role' => 'required|in:admin,mahasiswa,pasien',
            'jenis_kelamin' => $role === 'pasien' ? 'required|in:Laki-laki,Perempuan' : 'nullable|in:Laki-laki,Perempuan',
            'usia' => $role === 'pasien' ? 'required|integer|min:1|max:120' : 'nullable|integer|min:17|max:120',
            'puskesmas' => $role === 'mahasiswa' ? 'nullable|string|max:255' : 'required|string|max:255',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $messages = [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_hp.regex' => 'Nomor WhatsApp harus angka valid (contoh: 081234567890 atau 6281234567890).',
            'nomor_hp.unique' => 'Nomor WhatsApp sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'usia.required' => 'Usia wajib diisi.',
            'puskesmas.required' => 'Puskesmas wajib dipilih.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'nomor_hp' => $normalizedPhone,
            'role' => $role,
            'jenis_kelamin' => $request->jenis_kelamin ?: null,
            'usia' => $request->filled('usia') ? (int) $request->usia : null,
        ];

        if ($role === 'mahasiswa') {
            $updateData['puskesmas'] = null;
            $updateData['puskesmas_id'] = null;
        } else {
            $puskesmasModel = Puskesmas::where('id', $request->puskesmas_id)
                ->orWhere('slug', $request->puskesmas)
                ->first();
            if ($puskesmasModel) {
                $updateData['puskesmas'] = $puskesmasModel->slug;
                $updateData['puskesmas_id'] = $puskesmasModel->id;
            }
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'superadmin') {
            return back()->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    private function normalizePhoneInput(?string $phone): string
    {
        $trimmed = trim((string) $phone);
        if ($trimmed === '' || preg_match('/[^0-9+\-\s]/', $trimmed)) {
            return $trimmed;
        }
        $digits = preg_replace('/[^0-9]/', '', $trimmed);
        $digits = preg_replace('/^(62|0)/', '', $digits);
        return $digits !== '' ? '62' . $digits : $trimmed;
    }
}
