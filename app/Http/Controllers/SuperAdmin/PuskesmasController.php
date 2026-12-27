<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PuskesmasController extends Controller
{
    public function index(Request $request)
    {
        $query = Puskesmas::withCount(['admins', 'pasien'])->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mode')) {
            $query->where('mode_pengingat', $request->mode);
        }

        $puskesmasList = $query->paginate(10)->withQueryString();

        return view('superadmin.puskesmas.index', compact('puskesmasList'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'nomor_wa_konsultasi' => $this->normalizeWaInput($request->input('nomor_wa_konsultasi')),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:120|unique:puskesmas,name',
            'mode_pengingat' => 'required|in:obat,suplemen,keduanya',
            'alamat' => 'nullable|string|max:500',
            'nomor_wa_konsultasi' => ['nullable', 'regex:/^62[0-9]{8,13}$/'],
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama puskesmas wajib diisi.',
            'name.min' => 'Nama puskesmas minimal 3 karakter.',
            'name.unique' => 'Nama puskesmas sudah terdaftar.',
            'nomor_wa_konsultasi.regex' => 'Nomor WA konsultasi harus berupa angka yang valid (contoh: 081234567890 atau 6281234567890).',
        ]);

        $baseSlug = Str::slug($validated['name'], '_');
        $slug = $baseSlug;
        $counter = 1;
        while (Puskesmas::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . $counter++;
        }

        Puskesmas::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'mode_pengingat' => $validated['mode_pengingat'],
            'alamat' => !empty(trim((string) ($validated['alamat'] ?? ''))) ? trim($validated['alamat']) : null,
            'nomor_wa_konsultasi' => $validated['nomor_wa_konsultasi'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Puskesmas berhasil ditambahkan.');
    }

    public function update(Request $request, Puskesmas $puskesmas)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'nomor_wa_konsultasi' => $this->normalizeWaInput($request->input('nomor_wa_konsultasi')),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:120|unique:puskesmas,name,' . $puskesmas->id,
            'mode_pengingat' => 'required|in:obat,suplemen,keduanya',
            'alamat' => 'nullable|string|max:500',
            'nomor_wa_konsultasi' => ['nullable', 'regex:/^62[0-9]{8,13}$/'],
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama puskesmas wajib diisi.',
            'name.min' => 'Nama puskesmas minimal 3 karakter.',
            'name.unique' => 'Nama puskesmas sudah terdaftar.',
            'nomor_wa_konsultasi.regex' => 'Nomor WA konsultasi harus berupa angka yang valid (contoh: 081234567890 atau 6281234567890).',
        ]);

        $puskesmas->update([
            'name' => $validated['name'],
            'mode_pengingat' => $validated['mode_pengingat'],
            'alamat' => !empty(trim((string) ($validated['alamat'] ?? ''))) ? trim($validated['alamat']) : null,
            'nomor_wa_konsultasi' => $validated['nomor_wa_konsultasi'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Data puskesmas berhasil diperbarui.');
    }

    public function toggleStatus(Puskesmas $puskesmas)
    {
        $puskesmas->update(['is_active' => !$puskesmas->is_active]);
        $status = $puskesmas->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Puskesmas {$puskesmas->name} berhasil {$status}.");
    }

    public function destroy(Puskesmas $puskesmas)
    {
        if ($puskesmas->users()->exists()) {
            return back()->with('error', 'Puskesmas tidak dapat dihapus karena masih memiliki staf atau pasien terdaftar. Nonaktifkan saja jika tidak digunakan.');
        }

        $puskesmas->delete();

        return back()->with('success', 'Puskesmas berhasil dihapus.');
    }

    /**
     * Normalisasi input WA ke format 62xxx. Jika mengandung huruf/simbol tak valid,
     * biarkan string asli lolos ke validator agar pesan error validasi muncul ke user.
     */
    private function normalizeWaInput(?string $wa): ?string
    {
        $trimmed = trim((string) $wa);
        if ($trimmed === '') {
            return null;
        }
        if (preg_match('/[^0-9+\-\s]/', $trimmed)) {
            return $trimmed;
        }
        $digits = preg_replace('/[^0-9]/', '', $trimmed);
        $digits = preg_replace('/^(62|0)/', '', $digits);
        return $digits !== '' ? '62' . $digits : $trimmed;
    }
}
