<?php

namespace App\Http\Controllers;

use App\Models\DetailObatPengingat;
use App\Models\PengingatObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetailObatController extends Controller
{
    private function findAuthorizedPengingat($pengingatId): PengingatObat
    {
        return PengingatObat::with('user.puskesmasUnit')->whereHas('user', function ($query) {
            $query->where('role', 'pasien');
            if (!Auth::user()->hasCrossPuskesmasAccess()) {
                $query->where('puskesmas', Auth::user()->puskesmas);
            }
        })->findOrFail($pengingatId);
    }

    private function findAuthorizedObat($id): DetailObatPengingat
    {
        return DetailObatPengingat::with('pengingatObat.user.puskesmasUnit')
            ->whereHas('pengingatObat.user', function ($query) {
                $query->where('role', 'pasien');
                if (!Auth::user()->hasCrossPuskesmasAccess()) {
                    $query->where('puskesmas', Auth::user()->puskesmas);
                }
            })
            ->findOrFail($id);
    }

    public function store(Request $request)
    {
        // Pastikan pengingat milik pasien yang berhak diakses admin/superadmin
        $pengingat = $this->findAuthorizedPengingat($request->pengingat_obat_id);
        $mode = $pengingat->user ? $pengingat->user->modePengingat() : 'obat';

        $rules = [
            'pengingat_obat_id' => 'required|exists:pengingat_obat,id',
            'jumlah_obat' => 'required|string|max:100',
            'waktu_minum' => ['required', 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
        ];

        if ($mode === 'suplemen') {
            $rules['suplemen'] = 'required|string|max:255';
            $rules['nama_obat'] = 'nullable|string|max:255';
        } elseif ($mode === 'keduanya') {
            $rules['nama_obat'] = 'required_without:suplemen|nullable|string|max:255';
            $rules['suplemen'] = 'required_without:nama_obat|nullable|string|max:255';
        } else {
            $rules['nama_obat'] = 'required|string|max:255';
            $rules['suplemen'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        // Get next urutan
        $maxUrutan = DetailObatPengingat::where('pengingat_obat_id', $pengingat->id)->max('urutan');
        
        $obat = DetailObatPengingat::create([
            'pengingat_obat_id' => $pengingat->id,
            'nama_obat' => !empty($request->nama_obat) ? $request->nama_obat : null,
            'jumlah_obat' => $request->jumlah_obat,
            'waktu_minum' => $request->waktu_minum,
            'suplemen' => !empty($request->suplemen) ? $request->suplemen : null,
            'urutan' => ($maxUrutan ?? 0) + 1,
            'status_obat' => 'aktif' // Default status aktif
        ]);

        // Auto-update pengingat status
        $hasActiveObat = $pengingat->detailObat()->where('status_obat', 'aktif')->exists();
        $pengingat->update(['status' => $hasActiveObat ? 'aktif' : 'tidak_aktif']);

        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Obat berhasil ditambahkan!']);
        }

        return back()->with('obat_success', 'Obat berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $obat = $this->findAuthorizedObat($id);
        $patient = $obat->pengingatObat?->user;
        $mode = $patient ? $patient->modePengingat() : 'obat';

        $rules = [
            'jumlah_obat' => 'required|string|max:100',
            'waktu_minum' => ['required', 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
        ];

        if ($mode === 'suplemen') {
            $rules['suplemen'] = 'required|string|max:255';
            $rules['nama_obat'] = 'nullable|string|max:255';
        } elseif ($mode === 'keduanya') {
            $rules['nama_obat'] = 'required_without:suplemen|nullable|string|max:255';
            $rules['suplemen'] = 'required_without:nama_obat|nullable|string|max:255';
        } else {
            $rules['nama_obat'] = 'required|string|max:255';
            $rules['suplemen'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        // Prepare data based on what's available in request
        $data = [
            'jumlah_obat' => $request->jumlah_obat,
            'waktu_minum' => $request->waktu_minum,
        ];
        
        // Only update nama_obat if it's provided in request
        if ($request->has('nama_obat')) {
            $data['nama_obat'] = !empty($request->nama_obat) ? $request->nama_obat : null;
        }
        
        // Only update suplemen if it's provided in request
        if ($request->has('suplemen')) {
            $data['suplemen'] = !empty($request->suplemen) ? $request->suplemen : null;
        }
        
        $obat->update($data);

        // Auto-update pengingat status
        $pengingat = $obat->pengingatObat;
        $hasActiveObat = $pengingat->detailObat()->where('status_obat', 'aktif')->exists();
        $pengingat->update(['status' => $hasActiveObat ? 'aktif' : 'tidak_aktif']);

        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Obat berhasil diperbarui!']);
        }

        return back()->with('obat_success', 'Obat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $obat = $this->findAuthorizedObat($id);
        $pengingat = $obat->pengingatObat;
        $obat->delete();

        // Auto-update pengingat status after deletion
        $hasActiveObat = $pengingat->detailObat()->where('status_obat', 'aktif')->exists();
        $pengingat->update(['status' => $hasActiveObat ? 'aktif' : 'tidak_aktif']);

        // Check if request is AJAX
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Obat berhasil dihapus!']);
        }

        return back()->with('obat_success', 'Obat berhasil dihapus!');
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:detail_obat,id',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        $obat = DetailObatPengingat::with('pengingatObat')->findOrFail($request->obat_id);

        if (!$obat->pengingatObat || $obat->pengingatObat->user_id !== Auth::id()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Tidak diizinkan mengubah data ini.'], 403);
            }
            return back()->with('error', 'Tidak diizinkan mengubah data ini.');
        }

        $obat->update(['status_obat' => $request->status]);

        $pengingat = $obat->pengingatObat;
        $hasActiveObat = $pengingat->detailObat()->where('status_obat', 'aktif')->exists();
        $newPengingatStatus = $hasActiveObat ? 'aktif' : 'tidak_aktif';
        $pengingat->update(['status' => $newPengingatStatus]);

        $statusText = $request->status === 'aktif' ? 'Aktif' : 'Habis';
        $msg = "Status obat berhasil diubah menjadi {$statusText}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'pengingat_status' => $newPengingatStatus,
            ]);
        }

        return back()->with('success', $msg);
    }

    public function adminUpdateStatus(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:detail_obat,id',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        $obat = $this->findAuthorizedObat($request->obat_id);
        $obat->update(['status_obat' => $request->status]);

        // Update pengingat status based on obat status
        $pengingat = $obat->pengingatObat;
        $hasActiveObat = $pengingat->detailObat()->where('status_obat', 'aktif')->exists();
        
        $newPengingatStatus = $hasActiveObat ? 'aktif' : 'tidak_aktif';
        $pengingat->update(['status' => $newPengingatStatus]);

        $statusText = $request->status === 'aktif' ? 'Aktif' : 'Tidak Aktif';
        return back()->with('success', "Status obat berhasil diubah menjadi {$statusText}!");
    }
}