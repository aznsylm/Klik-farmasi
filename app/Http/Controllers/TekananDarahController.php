<?php

namespace App\Http\Controllers;

use App\Models\CatatanTekananDarah;
use App\Models\MonitoringBulanan;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class TekananDarahController extends Controller
{
    /**
     * Sinkronisasi 2 arah TD: jika pasien sudah punya catatan monitoring_bulanan pada tanggal
     * atau bulan yang sama, ikut perbarui nilai sistol & diastol agar Rapor 12 Bulan selalu sinkron.
     */
    private function syncBpToMonitoring(int $userId, int $sistol, int $diastol, Carbon $recordedAt): void
    {
        $dateStr = $recordedAt->toDateString();
        $row = MonitoringBulanan::where('user_id', $userId)
            ->whereDate('tanggal_pemeriksaan', $dateStr)
            ->first();

        if (!$row) {
            $row = MonitoringBulanan::where('user_id', $userId)
                ->whereYear('tanggal_pemeriksaan', $recordedAt->year)
                ->whereMonth('tanggal_pemeriksaan', $recordedAt->month)
                ->orderBy('tanggal_pemeriksaan', 'desc')
                ->first();
        }

        if ($row) {
            $row->update([
                'sistol' => $sistol,
                'diastol' => $diastol,
            ]);
        }
    }

    private function findAuthorizedPasien($userId): User
    {
        $query = User::where('role', 'pasien');

        if (!auth()->user()->hasCrossPuskesmasAccess()) {
            $query->where('puskesmas', auth()->user()->puskesmas);
        }

        return $query->findOrFail($userId);
    }

    private function findAuthorizedCatatan($id): CatatanTekananDarah
    {
        return CatatanTekananDarah::whereHas('user', function ($query) {
            $query->where('role', 'pasien');
            if (!auth()->user()->hasCrossPuskesmasAccess()) {
                $query->where('puskesmas', auth()->user()->puskesmas);
            }
        })->findOrFail($id);
    }

    private function resolveDompdfPublicPath(): string
    {
        $candidates = [];

        try {
            $candidates[] = public_path();
        } catch (\Throwable $e) {
            // Ignore and continue with other candidates.
        }

        $candidates[] = base_path('public');
        $candidates[] = base_path('public_html');
        $candidates[] = base_path();

        foreach (array_unique(array_filter($candidates)) as $candidate) {
            if (is_dir($candidate)) {
                $resolved = realpath($candidate);
                if ($resolved !== false) {
                    return $resolved;
                }
            }
        }

        throw new \RuntimeException('Unable to resolve a valid DomPDF public path');
    }

    private function prepareDompdfRuntime(): array
    {
        $runtimePath = $this->getDompdfRuntimePath();
        $publicPath = $this->resolveDompdfPublicPath();

        // DomPDF service provider requires a resolvable public path on some production layouts.
        config(['dompdf.public_path' => $publicPath]);

        return [
            'runtime_path' => $runtimePath,
            'public_path' => $publicPath,
        ];
    }

    private function getDompdfRuntimePath(): string
    {
        $runtimePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'klik-farmasi-dompdf';

        if (!is_dir($runtimePath)) {
            @mkdir($runtimePath, 0755, true);
        }

        return $runtimePath;
    }

    private function getSafePdfFilename(string $baseName): string
    {
        $safeName = preg_replace('/[^A-Za-z0-9._-]+/', '_', $baseName) ?: 'laporan_tekanan_darah';

        return trim($safeName, '._-');
    }

    public function userIndex()
    {
        $userId = auth()->id();
        $recentRecords = CatatanTekananDarah::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        $latestTekananDarah = CatatanTekananDarah::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        return view('pasien.tekanan-darah', compact('recentRecords', 'latestTekananDarah'));
    }

    public function store(Request $request)
    {
        try {
            // Check if user is authenticated
            if (!auth()->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }

            $request->validate([
                'sistol' => 'required|integer|min:60|max:260|gt:diastol',
                'diastol' => 'required|integer|min:40|max:160'
            ], [
                'sistol.gt' => 'Nilai Sistol harus lebih besar daripada Diastol.',
            ]);

            $today = Carbon::now('Asia/Jakarta')->toDateString();
            
            // Check if already input today (anti-redundansi) - check by date part of created_at
            $existing = CatatanTekananDarah::where('user_id', auth()->id())
                ->whereDate('created_at', $today)
                ->where('sumber', 'input_harian')
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah menginput tekanan darah hari ini. Silakan coba lagi besok atau edit data yang sudah ada.'
                ]);
            }

            CatatanTekananDarah::create([
                'user_id' => auth()->id(),
                'pengingat_obat_id' => null, // Catatan harian mandiri (tidak menimpa Data Awal / Cek Bulanan riset)
                'sistol' => $request->sistol,
                'diastol' => $request->diastol,
                'sumber' => 'input_harian'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data tekanan darah berhasil disimpan.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode(' ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error storing blood pressure data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'
            ], 500);
        }
    }

    public function userUpdate(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'sistol' => 'required|integer|min:60|max:260|gt:diastol',
                'diastol' => 'required|integer|min:40|max:160'
            ], [
                'sistol.gt' => 'Nilai Sistol harus lebih besar daripada Diastol.',
            ]);

            $catatan = CatatanTekananDarah::where('id', $id)
                ->where('user_id', auth()->id())
                ->first();

            if (!$catatan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            $catatan->sistol = $validated['sistol'];
            $catatan->diastol = $validated['diastol'];
            $catatan->save();

            // Sinkronisasi 2 arah hanya jika catatan memang berasal dari Cek Bulanan
            if ($catatan->sumber === 'monitoring_bulanan') {
                if (!empty($catatan->periode)) {
                    $periodeKey = array_search($catatan->periode, MonitoringBulanan::PERIODES, true);
                    if ($periodeKey !== false) {
                        MonitoringBulanan::where('user_id', $catatan->user_id)
                            ->where('periode', $periodeKey)
                            ->update(['sistol' => (int) $catatan->sistol, 'diastol' => (int) $catatan->diastol]);
                    }
                } else {
                    $this->syncBpToMonitoring(
                        (int) $catatan->user_id,
                        (int) $catatan->sistol,
                        (int) $catatan->diastol,
                        Carbon::parse($catatan->created_at, 'Asia/Jakarta')
                    );
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Data tekanan darah berhasil diperbarui.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => implode(' ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            \Log::error('User Update Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.'
            ], 500);
        }
    }

    public function getChartData()
    {
        try {
            // Ambil semua data tekanan darah user, urutkan berdasarkan created_at
            $tekananDarah = CatatanTekananDarah::where('user_id', auth()->id())
                ->orderBy('created_at', 'asc')
                ->get();

            // Siapkan data untuk chart
            $chartData = [
                'labels' => [],
                'sistol' => [],
                'diastol' => []
            ];

            // Jika ada data, format untuk chart
            foreach ($tekananDarah as $data) {
                // Gunakan created_at
                $date = Carbon::parse($data->created_at);
                $chartData['labels'][] = $date->format('d M');
                $chartData['sistol'][] = (int) $data->sistol;
                $chartData['diastol'][] = (int) $data->diastol;
            }

            return response()->json($chartData);
            
        } catch (\Exception $e) {
            \Log::error('Error in getChartData:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'labels' => [],
                'sistol' => [],
                'diastol' => []
            ], 500);
        }
    }

    public function getAdminChartData($userId)
    {
        $user = $this->findAuthorizedPasien($userId);
        
        $data = CatatanTekananDarah::where('user_id', $user->id)
            ->orderBy('created_at')
            ->get();
        
        $labels = [];
        $sistol = [];
        $diastol = [];
        $rawData = [];
        
        foreach ($data as $item) {
            $labels[] = Carbon::parse($item->created_at)->format('d/m');
            $sistol[] = $item->sistol;
            $diastol[] = $item->diastol;
            $rawData[] = [
                'id' => $item->id,
                'tanggal' => Carbon::parse($item->created_at)->format('Y-m-d'),
                'sistol' => $item->sistol,
                'diastol' => $item->diastol,
                'sumber' => $item->sumber
            ];
        }
        
        return response()->json([
            'labels' => $labels,
            'sistol' => $sistol,
            'diastol' => $diastol,
            'data' => $rawData
        ]);
    }

    public function getAdminRecords($userId, Request $request)
    {
        $user = $this->findAuthorizedPasien($userId);

        $perPage = 10;
        $page = $request->get('page', 1);
        
        $query = CatatanTekananDarah::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');
            
        $total = $query->count();
        $records = $query->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get()
            ->map(function($record) {
                // Parse created_at in WIB timezone
                $dateWIB = Carbon::parse($record->created_at)->setTimezone('Asia/Jakarta');
                // Store both date-only (for input field) and formatted (for display)
                $record->created_at = $dateWIB->format('Y-m-d');
                $record->created_at_formatted = $dateWIB->format('d M Y');
                return $record;
            });
        
        return response()->json([
            'data' => $records,
            'current_page' => (int) $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage)
        ]);
    }

    public function adminStore(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'sistol' => 'required|integer|min:60|max:260|gt:diastol',
                'diastol' => 'required|integer|min:40|max:160',
                'tanggal' => 'required|date'
            ], [
                'sistol.gt' => 'Nilai Sistol harus lebih besar daripada Diastol.',
            ]);

            $pasien = $this->findAuthorizedPasien($request->user_id);

            $inputDate = Carbon::createFromFormat('Y-m-d', $request->tanggal, 'Asia/Jakarta')->startOfDay();
            $targetDate = $inputDate->toDateString();
            
            // Check if already exists on target date (anti-redundansi) using created_at
            $existing = CatatanTekananDarah::where('user_id', $pasien->id)
                ->whereDate('created_at', $targetDate)
                ->where('sumber', 'admin_input')
                ->first();
                
            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sudah ada data tekanan darah di tanggal tersebut'
                ]);
            }

            $catatan = new CatatanTekananDarah();
            $catatan->user_id = $pasien->id;
            $catatan->pengingat_obat_id = null; // Tidak terikat pengingat obat
            $catatan->sistol = $request->sistol;
            $catatan->diastol = $request->diastol;
            $catatan->sumber = 'admin_input';
            $catatan->created_at = $inputDate;
            $catatan->updated_at = now();
            $catatan->save();

            $this->syncBpToMonitoring((int) $pasien->id, (int) $catatan->sistol, (int) $catatan->diastol, $inputDate);

            return response()->json([
                'success' => true,
                'message' => 'Data tekanan darah berhasil ditambahkan'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak atau pasien tidak ditemukan'], 403);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all())], 422);
        } catch (\Exception $e) {
            \Log::error('Admin Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan data.'], 500);
        }
    }

    public function adminUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'sistol' => 'required|integer|min:60|max:260|gt:diastol',
                'diastol' => 'required|integer|min:40|max:160',
                'tanggal' => 'required|date'
            ], [
                'sistol.gt' => 'Nilai Sistol harus lebih besar daripada Diastol.',
            ]);

            $inputDate = Carbon::createFromFormat('Y-m-d', $request->tanggal, 'Asia/Jakarta')->startOfDay();
            
            $catatan = $this->findAuthorizedCatatan($id);
            $catatan->sistol = $request->sistol;
            $catatan->diastol = $request->diastol;
            $catatan->sumber = 'admin_edit';
            $catatan->created_at = $inputDate;
            $catatan->updated_at = now();
            $catatan->save();

            $this->syncBpToMonitoring((int) $catatan->user_id, (int) $catatan->sistol, (int) $catatan->diastol, $inputDate);

            return response()->json(['success' => true, 'message' => 'Data berhasil diupdate']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak atau data tidak ditemukan'], 403);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all())], 422);
        } catch (\Exception $e) {
            \Log::error('Admin Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat mengupdate data.'], 500);
        }
    }

    public function adminDelete($id)
    {
        try {
            $catatan = $this->findAuthorizedCatatan($id);

            // Sinkronisasi balik ke monitoring_bulanan jika catatan berasal dari Cek Bulanan
            if ($catatan->sumber === 'monitoring_bulanan' && !empty($catatan->periode)) {
                $periodeKey = array_search($catatan->periode, MonitoringBulanan::PERIODES, true);
                if ($periodeKey !== false) {
                    MonitoringBulanan::where('user_id', $catatan->user_id)
                        ->where('periode', $periodeKey)
                        ->update(['sistol' => null, 'diastol' => null]);
                }
            }

            $catatan->delete();

            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak atau data tidak ditemukan'], 403);
        } catch (\Exception $e) {
            \Log::error('Admin Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function generatePDFReport($userId)
    {
        $user = $this->findAuthorizedPasien($userId);

        try {
            $pengingat = $user->pengingatObat()->latest()->first();
            
            $data = CatatanTekananDarah::where('user_id', $user->id)
                ->orderBy('created_at')
                ->get();
        
            $chartData = [];
            foreach ($data as $item) {
                // Klasifikasi AHA/ACC dari tingkat tertinggi agar tidak salah kategori
                if ($item->sistol >= 140 || $item->diastol >= 90) {
                    $category = 'HIPERTENSI STAGE 2';
                } elseif ($item->sistol >= 130 || $item->diastol >= 80) {
                    $category = 'HIPERTENSI STAGE 1';
                } elseif ($item->sistol >= 120 && $item->diastol < 80) {
                    $category = 'PRE HIPERTENSI';
                } else {
                    $category = 'NORMAL';
                }
                
                $chartData[] = [
                    'tanggal' => Carbon::parse($item->created_at)->format('d/m/Y'),
                    'sistol' => $item->sistol,
                    'diastol' => $item->diastol,
                    'kategori' => $category
                ];
            }
        
            $stats = [
                'total' => $data->count(),
                'avg_sistol' => $data->count() > 0 ? round($data->avg('sistol'), 1) : 0,
                'avg_diastol' => $data->count() > 0 ? round($data->avg('diastol'), 1) : 0,
                'max_sistol' => $data->count() > 0 ? $data->max('sistol') : 0,
                'max_diastol' => $data->count() > 0 ? $data->max('diastol') : 0
            ];
            
            // Generate and stream PDF directly to response to avoid filesystem permission issues.
            $dompdfRuntime = $this->prepareDompdfRuntime();
            $runtimePath = $dompdfRuntime['runtime_path'];
            $publicPath = $dompdfRuntime['public_path'];

            $pdf = Pdf::setOption([
                'tempDir' => $runtimePath,
                'fontDir' => $runtimePath,
                'fontCache' => $runtimePath,
                'chroot' => $publicPath,
                'isRemoteEnabled' => false,
            ])->loadView('components.tekanan-darah-pdf', [
                'user' => $user,
                'pengingat' => $pengingat,
                'chartData' => $chartData,
                'stats' => $stats,
                'generatedAt' => Carbon::now()->format('d M Y, H:i')
            ]);

            $downloadName = $this->getSafePdfFilename(
                'Laporan_Tekanan_Darah_' . $user->name . '_' . Carbon::now()->format('Y-m-d') . '.pdf'
            );

            return $pdf->download($downloadName);
                
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error (admin): ' . $e->getMessage(), [
                'user_id' => $userId,
                'exception' => get_class($e),
                    'dompdf_public_path' => config('dompdf.public_path'),
            ]);

            return redirect()->back()->with('error', 'Gagal mengunduh laporan PDF. Silakan coba lagi.');
        }
    }

    public function generateUserPDFReport()
    {
        try {
            $user = auth()->user();
            $pengingat = $user->pengingatObat()->with('detailObat')->latest()->first();
            
            $data = CatatanTekananDarah::where('user_id', $user->id)
                ->orderBy('created_at')
                ->get();
            
            $chartData = [];
            $sistolData = [];
            $diastolData = [];
            
            foreach ($data as $item) {
                // Klasifikasi AHA/ACC dari tingkat tertinggi agar tidak salah kategori
                if ($item->sistol >= 140 || $item->diastol >= 90) {
                    $category = 'HIPERTENSI STAGE 2';
                } elseif ($item->sistol >= 130 || $item->diastol >= 80) {
                    $category = 'HIPERTENSI STAGE 1';
                } elseif ($item->sistol >= 120 && $item->diastol < 80) {
                    $category = 'PRE HIPERTENSI';
                } else {
                    $category = 'NORMAL';
                }
                
                $chartData[] = [
                    'tanggal' => Carbon::parse($item->created_at)->format('d/m/Y'),
                    'sistol' => $item->sistol,
                    'diastol' => $item->diastol,
                    'kategori' => $category
                ];
                
                $sistolData[] = $item->sistol;
                $diastolData[] = $item->diastol;
            }
            
            // Statistik
            $stats = [
                'total' => $data->count(),
                'avg_sistol' => $data->count() > 0 ? round($data->avg('sistol'), 1) : 0,
                'avg_diastol' => $data->count() > 0 ? round($data->avg('diastol'), 1) : 0,
                'max_sistol' => $data->count() > 0 ? $data->max('sistol') : 0,
                'max_diastol' => $data->count() > 0 ? $data->max('diastol') : 0,
                'min_sistol' => $data->count() > 0 ? $data->min('sistol') : 0,
                'min_diastol' => $data->count() > 0 ? $data->min('diastol') : 0,
            ];
            
            // Generate and stream PDF directly to response to avoid filesystem permission issues.
            $dompdfRuntime = $this->prepareDompdfRuntime();
            $runtimePath = $dompdfRuntime['runtime_path'];
            $publicPath = $dompdfRuntime['public_path'];

            $pdf = Pdf::setOption([
                'tempDir' => $runtimePath,
                'fontDir' => $runtimePath,
                'fontCache' => $runtimePath,
                'chroot' => $publicPath,
                'isRemoteEnabled' => false,
            ])->loadView('components.tekanan-darah-pdf', [
                'user' => $user,
                'pengingat' => $pengingat,
                'chartData' => $chartData,
                'stats' => $stats,
                'generatedAt' => Carbon::now()->format('d M Y, H:i')
            ]);

            $downloadName = $this->getSafePdfFilename(
                'Laporan_Tekanan_Darah_' . $user->name . '_' . Carbon::now()->format('Y-m-d') . '.pdf'
            );

            return $pdf->download($downloadName);
                
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error (pasien): ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'exception' => get_class($e),
                    'dompdf_public_path' => config('dompdf.public_path'),
            ]);

            return redirect()->back()->with('error', 'Gagal mengunduh laporan PDF. Silakan coba lagi.');
        }
    }
    
    public function getExistingDates($userId)
    {
        $user = $this->findAuthorizedPasien($userId);

        $dates = CatatanTekananDarah::where('user_id', $user->id)
            ->get()
            ->map(function($item) {
                return Carbon::parse($item->created_at)->format('Y-m-d');
            })
            ->unique()
            ->values()
            ->toArray();
            
        return response()->json(['dates' => $dates]);
    }

    public function viewPDFPage($userId)
    {
        $user = $this->findAuthorizedPasien($userId);
        $pengingat = $user->pengingatObat()->latest()->first();
        
        $data = CatatanTekananDarah::where('user_id', $userId)
            ->where('pengingat_obat_id', $pengingat->id)
            ->orderBy('created_at')
            ->get();
        
        $chartData = [];
        foreach ($data as $item) {
            $chartData[] = [
                'tanggal' => Carbon::parse($item->created_at)->format('d/m/Y'),
                'sistol' => $item->sistol,
                'diastol' => $item->diastol,
                'sumber' => $item->sumber
            ];
        }
        
        $pdf = Pdf::loadView('admin.reports.tekanan-darah-pdf', [
            'user' => $user,
            'pengingat' => $pengingat,
            'chartData' => $chartData,
            'totalData' => $data->count(),
            'avgSistol' => $data->avg('sistol'),
            'avgDiastol' => $data->avg('diastol'),
            'generatedAt' => Carbon::now()->format('d M Y, H:i')
        ]);
        
        $pdfBase64 = base64_encode($pdf->output());
        
        return view('admin.pdf-viewer', compact('user', 'pdfBase64'));
    }
}