<?php
namespace App\Http\Controllers;

use App\Models\ClinicalAuditLog;
use App\Models\Puskesmas;
use App\Models\User;
use App\Models\PengingatObat;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function findAuthorizedPasien($id, array $with = []): User
    {
        $query = User::where('role', 'pasien');
        if (!empty($with)) {
            $query->with($with);
        }
        if (!auth()->user()->hasCrossPuskesmasAccess()) {
            $query->where('puskesmas', auth()->user()->puskesmas);
        }

        return $query->findOrFail($id);
    }

    public function dashboard()
    {
        $hasCrossAccess = auth()->user()->hasCrossPuskesmasAccess();
        $adminPuskesmas = $hasCrossAccess ? null : (auth()->user()->puskesmas ?? Puskesmas::active()->value('slug'));
        
        // Statistik Tekanan Darah
        $tdStats = $this->getTekananDarahStats($adminPuskesmas);
        
        // Count data untuk Features Grid
        $pasienQuery = User::where('role', 'pasien');
        if (!$hasCrossAccess) {
            $pasienQuery->where('puskesmas', $adminPuskesmas);
        }
        $totalPasien = $pasienQuery->count();
        $totalArtikel = \App\Models\Article::count();
        $totalBerita = \App\Models\News::count();
        $totalFaq = \App\Models\Faq::count();
        $totalUnduhan = \App\Models\Download::count();
        $totalTestimoni = \App\Models\Testimonial::count();

        $esoPendingQuery = \App\Models\MonitoringBulanan::whereIn('eso_status', ['ada', 'tidak_yakin'])
            ->where(function ($q) {
                $q->whereNull('tindak_lanjut_apoteker')->orWhere('tindak_lanjut_apoteker', '');
            })
            ->whereHas('user', function ($q) use ($hasCrossAccess, $adminPuskesmas) {
                $q->where('role', 'pasien');
                if (!$hasCrossAccess) {
                    $q->where('puskesmas', $adminPuskesmas);
                }
            });
        $esoPendingCount = $esoPendingQuery->count();

        return view('admin.dashboard', compact(
            'tdStats', 'totalPasien', 'totalArtikel', 'totalBerita',
            'totalFaq', 'totalUnduhan', 'totalTestimoni', 'esoPendingCount'
        ));
    }
    
    private function getTekananDarahStats(?string $puskesmas)
    {
        // Ambil TD terakhir setiap pasien (semua puskesmas untuk Super Admin, atau khusus puskesmas Admin)
        $wherePuskesmas = $puskesmas !== null ? "AND u.puskesmas = ?" : "";
        $bindings = $puskesmas !== null ? [$puskesmas] : [];

        $latestTD = \DB::select("
            SELECT ctd.user_id, u.name, u.nomor_hp, ctd.sistol, ctd.diastol
            FROM catatan_tekanan_darah ctd
            INNER JOIN users u ON ctd.user_id = u.id
            INNER JOIN (
                SELECT user_id, MAX(created_at) as max_date
                FROM catatan_tekanan_darah
                GROUP BY user_id
            ) latest ON ctd.user_id = latest.user_id AND ctd.created_at = latest.max_date
            WHERE u.role = 'pasien' {$wherePuskesmas}
        ", $bindings);
            
        $normal = [];
        $tinggi = [];
        $sangatTinggi = [];
        $stage2 = [];
        
        foreach ($latestTD as $td) {
            $patient = [
                'name' => $td->name,
                'nomor_hp' => $td->nomor_hp,
                'sistol' => $td->sistol,
                'diastol' => $td->diastol,
            ];

            // Klasifikasi AHA/ACC dari tingkat tertinggi agar tidak ada gap/salah kategori
            if ($td->sistol >= 140 || $td->diastol >= 90) {
                // Hipertensi Stage 2: >=140 ATAU >=90
                $stage2[] = $patient;
            } elseif ($td->sistol >= 130 || $td->diastol >= 80) {
                // Hipertensi Stage 1: 130-139 ATAU 80-89
                $sangatTinggi[] = $patient;
            } elseif ($td->sistol >= 120 && $td->diastol < 80) {
                // Pre Hipertensi: 120-129 DAN <80
                $tinggi[] = $patient;
            } else {
                // Normal: <120 DAN <80
                $normal[] = $patient;
            }
        }
        
        return [
            'normal' => ['count' => count($normal), 'patients' => $normal],
            'tinggi' => ['count' => count($tinggi), 'patients' => $tinggi],
            'sangat_tinggi' => ['count' => count($sangatTinggi), 'patients' => $sangatTinggi],
            'stage_2' => ['count' => count($stage2), 'patients' => $stage2],
        ];
    }

    public function index(Request $request)
    {
        $query = User::with('puskesmasUnit')->where('role', 'pasien');
        if (!auth()->user()->hasCrossPuskesmasAccess()) {
            $query->where('puskesmas', auth()->user()->puskesmas);
        } elseif ($request->filled('puskesmas')) {
            $query->where('puskesmas', $request->puskesmas);
        }

        if ($request->filled('kelompok_rct')) {
            if ($request->kelompok_rct === 'riset') {
                $query->whereIn('kelompok_rct', ['intervensi', 'kontrol']);
            } else {
                $query->where('kelompok_rct', $request->kelompok_rct);
            }
        }
    
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('kode_peserta', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('nomor_hp', 'like', "%$search%")
                  ->orWhere('jenis_kelamin', 'like', "%$search%")
                  ->orWhere('usia', 'like', "%$search%");
            });
        }
    
        $users = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $puskesmasList = Puskesmas::orderBy('name')->get();
        return view('admin.pasien.index', compact('users', 'puskesmasList'));
    }
    public function create(Request $request)
    {
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasien');
    }

    public function show($id, Request $request)
    {
        $user = $this->findAuthorizedPasien($id, ['pengingatObat', 'puskesmasUnit']);
        
        $period = $request->get('period', 'week');
        $trackingData = $this->getWhatsappTrackingData($user->id, $period);

        // Data Monitoring Kelas Hipertensi & Monitoring Bulanan (Single Source of Truth)
        $kelasCompletions = \App\Models\KelasMonthCompletion::with('month')
            ->where('user_id', $user->id)
            ->orderBy('kelas_month_id')
            ->get();
        $kelasStepsDone = \App\Models\KelasProgress::where('user_id', $user->id)->count();
        $monitoringRecords = \App\Models\MonitoringBulanan::with('apoteker')
            ->where('user_id', $user->id)
            ->orderBy('tanggal_pemeriksaan', 'desc')
            ->get();

        return view('admin.pasien.detail', compact('user', 'trackingData', 'period', 'kelasCompletions', 'kelasStepsDone', 'monitoringRecords'));
    }
    
    public function update(Request $request, $id)
    {
        $user = $this->findAuthorizedPasien($id);

        // Normalisasi nomor HP ke format 62xxx sebelum validasi unique
        $rawPhone = trim((string) $request->input('nomor_hp'));
        if ($rawPhone !== '' && !preg_match('/[^0-9+\-\s]/', $rawPhone)) {
            $digits = preg_replace('/[^0-9]/', '', $rawPhone);
            $digits = preg_replace('/^(62|0)/', '', $digits);
            if ($digits !== '') {
                $request->merge(['nomor_hp' => '62' . $digits]);
            }
        }

        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'nomor_hp' => [
                'required',
                'regex:/^62[0-9]{8,13}$/',
                'unique:users,nomor_hp,' . $id,
            ],
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'usia' => 'required|integer|min:1|max:120',
            'password' => 'nullable|min:8',
        ];

        if (auth()->user()->hasCrossPuskesmasAccess() && $request->filled('puskesmas')) {
            $rules['puskesmas'] = ['required', 'string', Rule::exists('puskesmas', 'slug')];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama wajib diisi',
            'name.max' => 'Nama maksimal 100 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'nomor_hp.required' => 'Nomor HP wajib diisi',
            'nomor_hp.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890 atau 6281234567890)',
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'usia.required' => 'Usia wajib diisi',
            'usia.integer' => 'Usia harus berupa angka',
            'usia.min' => 'Usia minimal 1 tahun',
            'usia.max' => 'Usia maksimal 120 tahun',
            'password.min' => 'Password minimal 8 karakter',
            'puskesmas.exists' => 'Puskesmas yang dipilih tidak valid',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'nomor_hp' => $validated['nomor_hp'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'usia' => (int) $validated['usia'],
        ];

        if (auth()->user()->hasCrossPuskesmasAccess() && !empty($validated['puskesmas'])) {
            $data['puskesmas'] = $validated['puskesmas'];
        }

        if ($request->filled('password')) {
            $data['password'] = \Hash::make($request->password);
        }

        $user->update($data);

        $detailRoute = route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasienDetail', $id);
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'redirect' => $detailRoute]);
        }

        return redirect($detailRoute)->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = $this->findAuthorizedPasien($id);
        $user->delete();
        
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasien')->with('success', 'Pasien berhasil dihapus.');
    }

    public function addPasien(Request $request)
    {
        // Admin pakai puskesmas sendiri; Super Admin / Mahasiswa bisa pilih puskesmas tujuan
        $puskesmasSlug = auth()->user()->hasCrossPuskesmasAccess()
            ? ($request->input('puskesmas') ?: Puskesmas::active()->value('slug'))
            : auth()->user()->puskesmas;
        $puskesmasModel = Puskesmas::where('slug', $puskesmasSlug)->first();

        // Normalisasi nomor HP ke format 62xxx SEBELUM validasi unique
        $rawPhone = trim((string) $request->input('nomor_hp'));
        if ($rawPhone !== '' && !preg_match('/[^0-9+\-\s]/', $rawPhone)) {
            $digits = preg_replace('/[^0-9]/', '', $rawPhone);
            $digits = preg_replace('/^(62|0)/', '', $digits);
            $rawPhone = $digits !== '' ? '62' . $digits : $rawPhone;
        }
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'nomor_hp' => $rawPhone,
        ]);

        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'nomor_hp' => [
                'required',
                'regex:/^62[0-9]{8,13}$/',
                'unique:users,nomor_hp'
            ],
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'usia' => 'required|integer|min:1|max:120',
            'password' => [
                'required',
                'min:8'
            ]
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.max' => 'Nama maksimal 100 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'nomor_hp.required' => 'Nomor HP wajib diisi',
            'nomor_hp.regex' => 'Format nomor HP tidak valid',
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'usia.required' => 'Usia wajib diisi',
            'usia.integer' => 'Usia harus berupa angka',
            'usia.min' => 'Usia minimal 1 tahun',
            'usia.max' => 'Usia maksimal 120 tahun',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter'
        ]);

        // Format nomor HP (pastikan ada prefix 62)
        $nomor_hp = $request->nomor_hp;
        // Hapus +62 atau 62 di awal jika ada, lalu tambahkan 62
        $nomor_hp = preg_replace('/^(\+62|62)/', '', $nomor_hp);
        $nomor_hp = '62' . $nomor_hp;

        try {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'nomor_hp' => $nomor_hp,
                'jenis_kelamin' => $request->jenis_kelamin,
                'usia' => $request->usia,
                'password' => bcrypt($request->password),
                'role' => 'pasien',
                'puskesmas' => $puskesmasModel ? $puskesmasModel->slug : $puskesmasSlug,
                'puskesmas_id' => $puskesmasModel?->id,
            ]);

            // Check if request is AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Pasien berhasil ditambahkan!']);
            }

            return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasien')
                ->with('success', 'Pasien berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Check if request is AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal menambahkan pasien. Silakan coba lagi.'], 400);
            }
            
            return back()
                ->with('error', 'Gagal menambahkan pasien. Silakan coba lagi.')
                ->withInput();
        }
    }

    // API endpoints for real-time validation
    public function checkEmail(Request $request)
    {
        $email = $request->input('email');
        $excludeId = $request->input('exclude_id');
        
        $query = User::where('email', $email);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        $exists = $query->exists();
        
        return response()->json(['exists' => $exists]);
    }
    
    public function checkPhone(Request $request)
    {
        $phone = $request->input('phone');
        $excludeId = $request->input('exclude_id');
        
        $query = User::where('nomor_hp', $phone);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        $exists = $query->exists();
        
        return response()->json(['exists' => $exists]);
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:8'
        ], [
            'new_password.required' => 'Password baru wajib diisi',
            'new_password.min' => 'Password minimal 8 karakter'
        ]);

        $user = $this->findAuthorizedPasien($id);
        $user->update(['password' => bcrypt($request->new_password)]);

        // Check if request is AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Password berhasil direset!']);
        }

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasienDetail', $user->id)->with('success', 'Password berhasil diubah!');
    }

    public function updateRct(Request $request, $id)
    {
        $user = $this->findAuthorizedPasien($id);

        $validated = $request->validate([
            'kode_peserta' => 'required|string|max:30|unique:users,kode_peserta,' . $user->id,
            'kelompok_rct' => 'required|in:umum,intervensi,kontrol',
        ], [
            'kode_peserta.required' => 'Kode peserta wajib diisi.',
            'kode_peserta.unique' => 'Kode peserta sudah digunakan oleh pasien lain.',
            'kelompok_rct.in' => 'Pilihan kelompok RCT tidak valid.',
        ]);

        $before = [
            'kode_peserta' => $user->kode_peserta,
            'kelompok_rct' => $user->kelompok_rct,
        ];

        $user->update([
            'kode_peserta' => strtoupper(trim($validated['kode_peserta'])),
            'kelompok_rct' => $validated['kelompok_rct'],
        ]);

        ClinicalAuditLog::record($user->id, 'update_rct', User::class, $user->id, [
            'before' => $before,
            'after' => [
                'kode_peserta' => $user->kode_peserta,
                'kelompok_rct' => $user->kelompok_rct,
            ],
        ]);

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasienDetail', $user->id)
            ->with('success', 'Kode peserta & kelompok RCT berhasil diperbarui.');
    }

    private function getWhatsappTrackingData($userId, $period = 'week')
    {
        $user = \App\Models\User::findOrFail($userId);
        $pengingat = $user->pengingatObat()->latest()->first();
        
        if (!$pengingat) {
            return [];
        }

        // Ambil semua obat (aktif dan habis) untuk tracking lengkap
        $obatList = $pengingat->detailObat()->get();
        $trackingData = [];

        foreach ($obatList as $obat) {
            $days = $this->getDaysByPeriod($userId, $obat->id, $period);
            
            // Prioritaskan suplemen di nama tracking untuk pasien mode suplemen
            $displayName = $user->isSuplemenMode()
                ? ($obat->suplemen ?: $obat->nama_obat ?: 'Tidak ada nama')
                : ($obat->nama_obat ?: $obat->suplemen ?: 'Tidak ada nama');
            
            $trackingData[] = [
                'obat' => $obat,
                'display_name' => $displayName,
                'days' => $days,
                'success_rate' => $this->calculateSuccessRate($days)
            ];
        }

        return $trackingData;
    }

    private function getDaysByPeriod($userId, $obatId, $period)
    {
        $days = [];
        
        // Get obat creation date
        $obat = \App\Models\DetailObatPengingat::find($obatId);
        $obatCreatedDate = $obat ? $obat->created_at->toDateString() : null;
        
        if ($period === 'all') {
            // Group by month for all data
            $logs = \App\Models\WhatsappLog::where('user_id', $userId)
                ->where('detail_obat_id', $obatId)
                ->where('jenis_pesan', 'pengingat_obat')
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy(function($log) {
                    return $log->created_at->format('Y-m');
                });

            foreach ($logs as $month => $monthLogs) {
                $sent = $monthLogs->where('status', 'sent')->count();
                $failed = $monthLogs->where('status', 'failed')->count();
                
                $days[] = [
                    'date' => $month,
                    'day' => date('M Y', strtotime($month . '-01')),
                    'status' => $sent > $failed ? 'sent' : ($failed > 0 ? 'failed' : 'pending'),
                    'total' => $monthLogs->count(),
                    'sent' => $sent,
                    'failed' => $failed,
                    'is_today' => false
                ];
            }
        } else {
            $dayCount = $period === 'week' ? 7 : 30;
            
            for ($i = $dayCount - 1; $i >= 0; $i--) {
                $date = \Carbon\Carbon::now()->subDays($i)->toDateString();
                $dayName = \Carbon\Carbon::parse($date)->format($period === 'week' ? 'D' : 'd/m');
                
                // Check if this date is before obat was created
                if ($obatCreatedDate && $date < $obatCreatedDate) {
                    $status = 'not_added';
                } else {
                    $log = \App\Models\WhatsappLog::where('user_id', $userId)
                        ->where('detail_obat_id', $obatId)
                        ->where('jenis_pesan', 'pengingat_obat')
                        ->whereDate('created_at', $date)
                        ->first();
                    
                    $status = 'pending';
                    if ($log) {
                        $status = $log->status === 'sent' ? 'sent' : 'failed';
                    } elseif (\Carbon\Carbon::parse($date)->isFuture()) {
                        $status = 'future';
                    }
                }
                
                $days[] = [
                    'date' => $date,
                    'day' => $dayName,
                    'status' => $status,
                    'is_today' => $date === \Carbon\Carbon::now()->toDateString()
                ];
            }
        }
        
        return $days;
    }

    public function checkDuplicate(Request $request)
    {
        $email = $request->input('email');
        $nomorHp = $request->input('nomor_hp');
        $userId = $request->input('user_id'); // For edit mode
        
        $exists = false;
        
        if ($email) {
            $query = User::where('email', $email);
            if ($userId) {
                $query->where('id', '!=', $userId);
            }
            $exists = $query->exists();
        }
        
        if ($nomorHp && !$exists) {
            $query = User::where('nomor_hp', $nomorHp);
            if ($userId) {
                $query->where('id', '!=', $userId);
            }
            $exists = $query->exists();
        }
        
        return response()->json(['exists' => $exists]);
    }

    private function calculateSuccessRate($days)
    {
        if (isset($days[0]['total'])) {
            // Monthly data
            $totalSent = array_sum(array_column($days, 'sent'));
            $totalAll = array_sum(array_column($days, 'total'));
            return $totalAll > 0 ? round(($totalSent / $totalAll) * 100) : 0;
        }
        
        // Daily data - exclude 'not_added' and 'future' from calculation
        $validDays = array_filter($days, fn($day) => !in_array($day['status'], ['future', 'not_added']));
        $total = count($validDays);
        $success = count(array_filter($validDays, fn($day) => $day['status'] === 'sent'));
        
        return $total > 0 ? round(($success / $total) * 100) : 0;
    }
    
    public function getChartData($userId)
    {
        $user = $this->findAuthorizedPasien($userId);
        
        $data = \App\Models\CatatanTekananDarah::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get();
        
        $labels = [];
        $sistol = [];
        $diastol = [];
        
        foreach ($data as $record) {
            $labels[] = $record->created_at->format('d/m');
            $sistol[] = $record->sistol;
            $diastol[] = $record->diastol;
        }
        
        return response()->json([
            'labels' => $labels,
            'sistol' => $sistol,
            'diastol' => $diastol
        ]);
    }
}