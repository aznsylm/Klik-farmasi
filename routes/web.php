<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\KelasHipertensiController;
use App\Http\Controllers\MonitoringBulananController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PengingatObatController;
use App\Http\Controllers\TekananDarahController;



Route::get('/', [PageController::class, 'berandaMedicio'])->name('beranda');

// Original templates (DISABLED - Replaced by Medicio Template)
// Route::get('/beranda-original', [PageController::class, 'beranda'])->name('beranda.original');
// Route::get('/artikel/hipertensi-kehamilan-original', [PageController::class, 'artikelKehamilan'])->name('artikel.kehamilan.original');
// Route::get('/artikel/hipertensi-non-kehamilan-original', [PageController::class, 'artikelNonKehamilan'])->name('artikel.non-kehamilan.original');
// Route::get('/tanya-jawab/hipertensi-kehamilan-original', [PageController::class, 'tanyaJawabKehamilan'])->name('tanya-jawab.kehamilan.original');
// Route::get('/tanya-jawab/hipertensi-non-kehamilan-original', [PageController::class, 'tanyaJawabNonKehamilan'])->name('tanya-jawab.non-kehamilan.original');
// Route::get('/unduhan-original', [PageController::class, 'unduhan'])->name('unduhan.original');
// Route::get('/tim-pengelola-original', [PageController::class, 'timPengelola'])->name('tim-pengelola.original');
// Route::get('/berita-original', [PageController::class, 'berita'])->name('berita.original');
// Route::get('/petunjuk-original', [PageController::class, 'petunjuk'])->name('petunjuk.original');
// Route::get('/pengingat-original', [PengingatObatController::class, 'showForm'])->name('pengingat.original');

// Medicio Template Routes (Now default)
Route::get('/artikel/hipertensi-kehamilan', [PageController::class, 'artikelKehamilanMedicio'])->name('artikel.kehamilan');
Route::get('/artikel/hipertensi-non-kehamilan', [PageController::class, 'artikelNonKehamilanMedicio'])->name('artikel.non-kehamilan');
Route::get('/tanya-jawab/hipertensi-kehamilan', [PageController::class, 'tanyaJawabKehamilanMedicio'])->name('tanya-jawab.kehamilan');
Route::get('/tanya-jawab/hipertensi-non-kehamilan', [PageController::class, 'tanyaJawabNonKehamilanMedicio'])->name('tanya-jawab.non-kehamilan');
Route::get('/unduhan', [PageController::class, 'unduhanMedicio'])->name('unduhan');
Route::get('/tim-pengelola', [PageController::class, 'timPengelolaMedicio'])->name('tim-pengelola');
Route::get('/berita', [PageController::class, 'beritaMedicio'])->name('berita');
Route::get('/petunjuk', [PageController::class, 'petunjukMedicio'])->name('petunjuk');
Route::get('/pengingat', [PengingatObatController::class, 'showForm'])->name('pengingat');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
Route::view('/terms', 'pages.terms')->name('terms');

// Preview Publik Kelas Hipertensi (Guest -> tampilan Medicio; Pasien login -> otomatis ke /pasien/kelas-hipertensi)
Route::get('/kelas-hipertensi', [KelasHipertensiController::class, 'publicPreview'])->name('kelas.preview');
Route::get('/sahabat-hipertensi', function () {
    return redirect()->route('pasien.sahabat.index');
})->name('sahabat.redirect');

// Testing Medicio Template
Route::get('/beranda-medicio', [PageController::class, 'berandaMedicio'])->name('beranda.medicio');

// Article detail routes tetap sama
Route::get('/artikel/hipertensi-kehamilan/{slug}', [PageController::class, 'artikelDetail'])->name('artikel.detail.kehamilan');
Route::get('/artikel/hipertensi-non-kehamilan/{slug}', [PageController::class, 'artikelDetail'])->name('artikel.detail.non-kehamilan');
Route::get('/download/{id}/track', [PageController::class, 'trackDownload'])->name('download.track');
Route::post('/pengingat', [PengingatObatController::class, 'store'])->middleware(['auth', 'profile.completed'])->name('pengingat.store');

// Redirect old routes to keep original functionality
Route::get('/artikel', [PageController::class, 'artikel'])->name('artikel');

// API routes for validation (khusus admin/mahasiswa/superadmin + rate limited)
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin,mahasiswa,superadmin', 'throttle:30,1'])->group(function () {
    Route::post('/api/check-email', [AdminController::class, 'checkEmail']);
    Route::post('/api/check-phone', [AdminController::class, 'checkPhone']);
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isSuperAdmin()) {
        return redirect()->route('superadmin.dashboard');
    } elseif (in_array($user->role, ['admin', 'mahasiswa'], true)) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'pasien') {
        return redirect($user->pasienLandingUrl());
    }

    abort(403, 'Role pengguna tidak dikenali.');
})->middleware(['auth'])->name('dashboard');

// Dashboard Super Admin
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin', [\App\Http\Controllers\SuperAdminController::class, 'admin'])->name('admin');
    Route::get('/pasien', [\App\Http\Controllers\SuperAdminController::class, 'pasien'])->name('pasien');
    
    Route::post('/users', [\App\Http\Controllers\SuperAdminController::class, 'storeUser'])->name('storeUser');
    Route::put('/users/{id}', [\App\Http\Controllers\SuperAdminController::class, 'updateUser'])->name('updateUser');
    Route::delete('/users/{id}', [\App\Http\Controllers\SuperAdminController::class, 'deleteUser'])->name('deleteUser');

    // CRUD Puskesmas (Multi-Puskesmas Dinamis)
    Route::get('/puskesmas', [\App\Http\Controllers\SuperAdmin\PuskesmasController::class, 'index'])->name('puskesmas.index');
    Route::post('/puskesmas', [\App\Http\Controllers\SuperAdmin\PuskesmasController::class, 'store'])->name('puskesmas.store');
    Route::put('/puskesmas/{puskesmas}', [\App\Http\Controllers\SuperAdmin\PuskesmasController::class, 'update'])->name('puskesmas.update');
    Route::patch('/puskesmas/{puskesmas}/toggle', [\App\Http\Controllers\SuperAdmin\PuskesmasController::class, 'toggleStatus'])->name('puskesmas.toggle');
    Route::delete('/puskesmas/{puskesmas}', [\App\Http\Controllers\SuperAdmin\PuskesmasController::class, 'destroy'])->name('puskesmas.destroy');

    // Monitoring Klinis Pasien, Riset, Kurikulum & Konten di bawah prefix /superadmin (tanpa pindah ke /admin)
    Route::get('/pasien/{id}', [AdminController::class, 'show'])->name('pasienDetail');
    Route::get('/pasien/{id}/rapor', [MonitoringBulananController::class, 'staffRapor'])->name('pasien.rapor');
    Route::post('/pasien/{id}/monitoring', [MonitoringBulananController::class, 'staffStore'])->name('pasien.monitoring.store');
    Route::delete('/monitoring/{monitoring}', [MonitoringBulananController::class, 'staffDestroy'])->name('monitoring.destroy');
    Route::get('/status-kelas', [\App\Http\Controllers\Admin\RisetController::class, 'statusKelas'])->name('riset.status-kelas');
    Route::get('/riset/export/monitoring-csv', [\App\Http\Controllers\Admin\RisetController::class, 'exportMonitoringCsv'])->name('riset.export.monitoring');
    Route::get('/riset/export/evaluasi-csv', [\App\Http\Controllers\Admin\RisetController::class, 'exportEvaluasiCsv'])->name('riset.export.evaluasi');
    Route::get('/riset/export/wide-spss-csv', [\App\Http\Controllers\Admin\RisetController::class, 'exportWideSpssCsv'])->name('riset.export.wide');

    Route::prefix('kurikulum')->name('kurikulum.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'index'])->name('index');
        Route::get('/bulan/{month}/edit', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'editMonth'])->name('month.edit');
        Route::put('/bulan/{month}', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'updateMonth'])->name('month.update');
        Route::patch('/bulan/{month}/toggle', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'toggleMonthStatus'])->name('month.toggle');
        Route::get('/bulan/{month}/minggu', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'weeks'])->name('weeks');
        Route::patch('/bulan/{month}/minggu/steps-config', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'updateWeeksStepsConfig'])->name('weeks.steps-config');
        Route::get('/bulan/{month}/minggu/create', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'createWeek'])->name('weeks.create');
        Route::post('/bulan/{month}/minggu', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'storeWeek'])->name('weeks.store');
        Route::get('/minggu/{week}/edit', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'editWeek'])->name('weeks.edit');
        Route::put('/minggu/{week}', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'updateWeek'])->name('weeks.update');
        Route::delete('/minggu/{week}', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'destroyWeek'])->name('weeks.destroy');
    });

    Route::get('/artikel', [\App\Http\Controllers\Admin\ArticleController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/create', [\App\Http\Controllers\Admin\ArticleController::class, 'create'])->name('artikel.create');
    Route::get('/artikel/{article}/edit', [\App\Http\Controllers\Admin\ArticleController::class, 'edit'])->name('artikel.edit');

    Route::get('/berita', [\App\Http\Controllers\Admin\NewsController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [\App\Http\Controllers\Admin\NewsController::class, 'create'])->name('berita.create');
    Route::get('/berita/{news}/edit', [\App\Http\Controllers\Admin\NewsController::class, 'edit'])->name('berita.edit');

    Route::get('/tanya-jawab', [\App\Http\Controllers\Admin\FaqController::class, 'index'])->name('tanya-jawab.index');
    Route::get('/tanya-jawab/create', [\App\Http\Controllers\Admin\FaqController::class, 'create'])->name('tanya-jawab.create');
    Route::get('/tanya-jawab/{faq}/edit', [\App\Http\Controllers\Admin\FaqController::class, 'edit'])->name('tanya-jawab.edit');

    Route::get('/unduhan', [\App\Http\Controllers\Admin\DownloadController::class, 'index'])->name('unduhan.index');
    Route::get('/unduhan/create', [\App\Http\Controllers\Admin\DownloadController::class, 'create'])->name('unduhan.create');
    Route::get('/unduhan/{download}/edit', [\App\Http\Controllers\Admin\DownloadController::class, 'edit'])->name('unduhan.edit');

    Route::get('/testimoni', [\App\Http\Controllers\Admin\TestimonialController::class, 'index'])->name('testimoni.index');
    Route::get('/testimoni/create', [\App\Http\Controllers\Admin\TestimonialController::class, 'create'])->name('testimoni.create');
    Route::get('/testimoni/{testimonial}/edit', [\App\Http\Controllers\Admin\TestimonialController::class, 'edit'])->name('testimoni.edit');
});

// Dashboard Admin (dapat diakses Admin Puskesmas, Mahasiswa Peneliti & Super Admin)
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin,mahasiswa,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kelola Data Pasien
    Route::get('/pasien', [AdminController::class, 'index'])->name('pasien');
    Route::post('/pasien', [AdminController::class, 'addPasien'])->name('addPasien');
    Route::get('/pasien/{id}', [AdminController::class, 'show'])->name('pasienDetail');
    Route::put('/pasien/{id}', [AdminController::class, 'update'])->name('pasienUpdate');
    Route::delete('/pasien/{id}', [AdminController::class, 'destroy'])->name('deletePasien');

    // Kelola Artikel
    Route::resource('artikel', \App\Http\Controllers\Admin\ArticleController::class)->except(['show'])->parameters(['artikel' => 'article']);
    // Kelola Berita
    Route::resource('berita', \App\Http\Controllers\Admin\NewsController::class)->except(['show'])->parameters(['berita' => 'news']);
    // Kelola Tanya Jawab
    Route::resource('tanya-jawab', \App\Http\Controllers\Admin\FaqController::class)->except(['show'])->parameters(['tanya-jawab' => 'faq']);
    // Kelola Unduhan
    Route::resource('unduhan', \App\Http\Controllers\Admin\DownloadController::class)->except(['show'])->parameters(['unduhan' => 'download']);
    // Kelola Testimoni
    Route::resource('testimoni', \App\Http\Controllers\Admin\TestimonialController::class)->except(['show'])->parameters(['testimoni' => 'testimonial']);
    
    // Reset Password Pasien & Pengaturan RCT (Kode Peserta + Kelompok RCT)
    Route::post('/pasien/{id}/reset-password', [AdminController::class, 'resetPassword'])->name('pasien.resetPassword');
    Route::patch('/pasien/{id}/rct', [AdminController::class, 'updateRct'])->name('pasien.update-rct');
    
    // Check duplicate email/phone
    Route::post('/check-duplicate', [AdminController::class, 'checkDuplicate'])->name('check-duplicate');
    
    // Kelola Obat Pasien
    Route::post('/obat', [\App\Http\Controllers\DetailObatController::class, 'store'])->name('obat.store');
    Route::put('/obat/{id}', [\App\Http\Controllers\DetailObatController::class, 'update'])->name('obat.update');
    Route::delete('/obat/{id}', [\App\Http\Controllers\DetailObatController::class, 'destroy'])->name('obat.delete');
    Route::post('/obat/update-status', [\App\Http\Controllers\DetailObatController::class, 'adminUpdateStatus'])->name('obat.update-status');
    
    // Kelola Tekanan Darah Pasien
    Route::get('/pasien/{id}/tekanan-darah/chart', [TekananDarahController::class, 'getAdminChartData'])->name('pasien.tekanan-darah.chart');
    Route::get('/pasien/{id}/tekanan-darah/records', [TekananDarahController::class, 'getAdminRecords'])->name('pasien.tekanan-darah.records');
    Route::get('/pasien/{id}/tekanan-darah/dates', [TekananDarahController::class, 'getExistingDates'])->name('pasien.tekanan-darah.dates');
    Route::get('/pasien/{id}/tekanan-darah/pdf', [TekananDarahController::class, 'generatePDFReport'])->name('pasien.tekanan-darah.pdf');
    Route::post('/tekanan-darah', [TekananDarahController::class, 'adminStore'])->name('tekanan-darah.store');
    Route::put('/tekanan-darah/{id}', [TekananDarahController::class, 'adminUpdate'])->name('tekanan-darah.update');
    Route::delete('/tekanan-darah/{id}', [TekananDarahController::class, 'adminDelete'])->name('tekanan-darah.delete');

    // Dashboard Riset: Daftar Status WA Manual, Tindak Lanjut Apoteker, & Ekspor CSV SPSS
    Route::prefix('riset')->name('riset.')->group(function () {
        Route::get('/status-kelas', [\App\Http\Controllers\Admin\RisetController::class, 'statusKelas'])->name('status-kelas');
        Route::patch('/monitoring/{monitoring}/tindak-lanjut', [\App\Http\Controllers\Admin\RisetController::class, 'updateTindakLanjut'])->name('monitoring.tindak-lanjut');
        Route::get('/export/monitoring-csv', [\App\Http\Controllers\Admin\RisetController::class, 'exportMonitoringCsv'])->name('export.monitoring');
        Route::get('/export/evaluasi-csv', [\App\Http\Controllers\Admin\RisetController::class, 'exportEvaluasiCsv'])->name('export.evaluasi');
        Route::get('/export/wide-spss-csv', [\App\Http\Controllers\Admin\RisetController::class, 'exportWideSpssCsv'])->name('export.wide');
    });

    // Rapor Formal 12 Bulan & CRUD Monitoring Bulanan Pasien (Admin unit, Mahasiswa & Super Admin)
    Route::get('/pasien/{id}/rapor', [MonitoringBulananController::class, 'staffRapor'])->name('pasien.rapor');
    Route::post('/pasien/{id}/monitoring', [MonitoringBulananController::class, 'staffStore'])->name('pasien.monitoring.store');
    Route::delete('/monitoring/{monitoring}', [MonitoringBulananController::class, 'staffDestroy'])->name('monitoring.destroy');

    // CRUD Kurikulum Kelas Hipertensi (Admin Puskesmas, Mahasiswa Peneliti & Super Admin)
    Route::prefix('kurikulum')
        ->name('kurikulum.')
        ->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'index'])->name('index');
            Route::get('/bulan/{month}/edit', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'editMonth'])->name('month.edit');
            Route::put('/bulan/{month}', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'updateMonth'])->name('month.update');
            Route::patch('/bulan/{month}/toggle', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'toggleMonthStatus'])->name('month.toggle');

            Route::get('/bulan/{month}/minggu', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'weeks'])->name('weeks');
            Route::patch('/bulan/{month}/minggu/steps-config', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'updateWeeksStepsConfig'])->name('weeks.steps-config');
            Route::get('/bulan/{month}/minggu/create', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'createWeek'])->name('weeks.create');
            Route::post('/bulan/{month}/minggu', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'storeWeek'])->name('weeks.store');
            Route::get('/minggu/{week}/edit', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'editWeek'])->name('weeks.edit');
            Route::put('/minggu/{week}', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'updateWeek'])->name('weeks.update');
            Route::delete('/minggu/{week}', [\App\Http\Controllers\Admin\KurikulumKelasController::class, 'destroyWeek'])->name('weeks.destroy');
        });
});

// Onboarding Lengkapi Profil Pasien (setelah login Google pertama kali)
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':pasien'])->group(function () {
    Route::get('/lengkapi-profil', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/lengkapi-profil', [OnboardingController::class, 'store'])->name('onboarding.store');
});

// Dashboard User - Multiple Pages
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':pasien', 'profile.completed'])->prefix('pasien')->name('pasien.')->group(function () {
    // Dashboard - Overview
    Route::get('/dashboard', function() {
        $user = auth()->user();
        $latestPengingat = $user->pengingatObat()->latest()->first();
        return view('pasien.dashboard', compact('user', 'latestPengingat'));
    })->name('dashboard');
    
    // Tekanan Darah - Chart & Input
    Route::get('/tekanan-darah', [TekananDarahController::class, 'userIndex'])->name('tekanan-darah');
    
    // Daftar Obat
    Route::get('/obat', function() {
        $user = auth()->user();
        $latestPengingat = $user->pengingatObat()->latest()->first();
        return view('pasien.obat', compact('latestPengingat'));
    })->name('obat');
    
    // Konsultasi
    Route::get('/konsultasi', function() {
        return view('pasien.konsultasi');
    })->name('konsultasi');
    
    // PDF Download
    Route::get('/tekanan-darah/pdf', [TekananDarahController::class, 'generateUserPDFReport'])->name('tekanan-darah.pdf');

    // Monitoring Bulanan Terpadu (Baseline s/d Bulan 12) & Rapor Kumulatif 12 Bulan
    Route::get('/monitoring', [MonitoringBulananController::class, 'index'])->name('monitoring.index');
    Route::post('/monitoring', [MonitoringBulananController::class, 'store'])->name('monitoring.store');
    Route::get('/rapor', [MonitoringBulananController::class, 'rapor'])->name('rapor.index');

    // Kelas Hipertensi (Bulan 1–6) & Sahabat Hipertensi (Bulan 6–12) di dalam Dashboard Pasien
    Route::get('/kelas-hipertensi', [KelasHipertensiController::class, 'index'])->name('kelas.index');
    Route::post('/kelas-hipertensi/step', [KelasHipertensiController::class, 'completeStep'])->name('kelas.step.complete');
    Route::post('/kelas-hipertensi/quiz', [KelasHipertensiController::class, 'submitQuiz'])->name('kelas.quiz.submit');

    // Route legacy Sahabat Hipertensi diarahkan ke Rapor 12 Bulan (Single Source of Truth)
    Route::get('/sahabat-hipertensi', function () {
        return redirect()->route('pasien.rapor.index');
    })->name('sahabat.index');
    Route::post('/sahabat-hipertensi/record', [KelasHipertensiController::class, 'storeSahabatRecord'])->name('sahabat.record.store');
    Route::get('/sahabat-hipertensi/export-csv', [KelasHipertensiController::class, 'exportCsv'])->name('sahabat.export.csv');
    Route::get('/sahabat-hipertensi/laporan-cetak', [KelasHipertensiController::class, 'printableReport'])->name('sahabat.laporan.cetak');
});

// API Routes for Dashboard Pasien
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':pasien', 'profile.completed'])->group(function () {
    Route::get('/api/blood-pressure-data', [TekananDarahController::class, 'getChartData']);
    Route::post('/api/save-blood-pressure', [TekananDarahController::class, 'store']);
    Route::put('/api/user-blood-pressure/{id}', [TekananDarahController::class, 'userUpdate']);
    Route::post('/api/obat/update-status', [\App\Http\Controllers\DetailObatController::class, 'updateStatus'])->name('pasien.obat.update-status');
});

// Legacy routes for backward compatibility
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':pasien'])->group(function () {
    Route::post('/tekanan-darah', [TekananDarahController::class, 'store'])->name('tekanan-darah.store');
    Route::get('/tekanan-darah/chart', [TekananDarahController::class, 'getChartData'])->name('tekanan-darah.chart');
});

// Auth Masyarakat / Pasien (Google OAuth — tanpa /register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('auth.google.callback');

    // Portal Login Khusus Tenaga Kesehatan (Admin Puskesmas & Super Admin)
    Route::get('/portal-nakes/login', [AuthController::class, 'showStaffLoginForm'])->name('portal.nakes.login');
    Route::post('/portal-nakes/login', [AuthController::class, 'staffLogin'])->middleware('throttle:10,1')->name('portal.nakes.login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Link Login Pasien Khusus Testing Lokal (otomatis tidak aktif di production)
if (app()->isLocal()) {
    Route::get('/dev-login', function (\Illuminate\Http\Request $request) {
        $email = trim((string) $request->query('email', ''));
        $user = \App\Models\User::where('email', $email)
            ->where('role', 'pasien')
            ->first();

        if (!$user) {
            abort(404, 'Akun pasien testing tidak ditemukan.');
        }

        \Illuminate\Support\Facades\Auth::login($user, true);
        $request->session()->regenerate();

        return redirect($user->pasienLandingUrl());
    })->name('dev.login.pasien');
}




