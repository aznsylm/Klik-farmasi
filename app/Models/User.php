<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use \App\Traits\UseWIBTimezone;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kode_peserta',
        'google_id',
        'name',
        'email',
        'avatar',
        'password',
        'nomor_hp',
        'jenis_kelamin',
        'usia',
        'role',
        'kelompok_rct',
        'puskesmas',
        'puskesmas_id',
        'profile_completed_at',
    ];

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            // Selalu sinkronkan puskesmas_id (FK) <-> puskesmas (slug)
            if ($user->isDirty('puskesmas_id') && $user->puskesmas_id) {
                $slug = Puskesmas::where('id', $user->puskesmas_id)->value('slug');
                if ($slug) {
                    $user->puskesmas = $slug;
                }
            } elseif ($user->isDirty('puskesmas') && !empty($user->puskesmas) && empty($user->puskesmas_id)) {
                $pkmId = Puskesmas::where('slug', $user->puskesmas)->value('id');
                if ($pkmId) {
                    $user->puskesmas_id = $pkmId;
                }
            }
        });

        static::created(function (User $user) {
            if ($user->role === 'pasien' && empty($user->kode_peserta)) {
                $user->kode_peserta = 'KF-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
                $user->saveQuietly();
            }
        });
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke tabel baru
    public function pengingatObat(): HasMany
    {
        return $this->hasMany(PengingatObat::class);
    }

    public function latestPengingatObat()
    {
        return $this->hasOne(PengingatObat::class)->latestOfMany();
    }

    public function catatanTekananDarah(): HasMany
    {
        return $this->hasMany(CatatanTekananDarah::class);
    }

    public function whatsappLogs(): HasMany
    {
        return $this->hasMany(WhatsappLog::class);
    }

    public function kelasProgress(): HasMany
    {
        return $this->hasMany(KelasProgress::class);
    }

    public function kelasMonthCompletions(): HasMany
    {
        return $this->hasMany(KelasMonthCompletion::class);
    }

    public function esoRecords(): HasMany
    {
        return $this->hasMany(EsoRecord::class);
    }

    public function monitoringBulanan(): HasMany
    {
        return $this->hasMany(MonitoringBulanan::class);
    }

    public function hasBaselineMonitoring(): bool
    {
        return $this->monitoringBulanan()->where('periode', 'baseline')->exists();
    }

    public function puskesmasUnit()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    public function modePengingat(): string
    {
        if ($this->puskesmas_id && $this->puskesmasUnit) {
            return $this->puskesmasUnit->mode_pengingat ?: 'obat';
        }

        if ($this->puskesmas) {
            return Puskesmas::where('slug', $this->puskesmas)->value('mode_pengingat') ?: 'obat';
        }

        return 'obat';
    }

    public function isSuplemenMode(): bool
    {
        return $this->modePengingat() === 'suplemen';
    }

    public function isKeduanyaMode(): bool
    {
        return $this->modePengingat() === 'keduanya';
    }

    public function reminderItemLabel(): string
    {
        return match ($this->modePengingat()) {
            'suplemen' => 'Suplemen',
            'keduanya' => 'Obat & Suplemen',
            default => 'Obat',
        };
    }

    public function puskesmasName(): string
    {
        if ($this->puskesmas_id && $this->puskesmasUnit) {
            return $this->puskesmasUnit->name;
        }

        if ($this->puskesmas) {
            return ucwords(str_replace('_', ' ', $this->puskesmas));
        }

        return '-';
    }

    public function hasCompletedProfile(): bool
    {
        if ($this->role !== 'pasien') {
            return true;
        }

        return !empty($this->nomor_hp)
            && !empty($this->jenis_kelamin)
            && !empty($this->usia)
            && (!empty($this->puskesmas_id) || !empty($this->puskesmas));
    }

    // Role helper methods
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPasien(): bool
    {
        return $this->role === 'pasien';
    }

    public function hasCrossPuskesmasAccess(): bool
    {
        return in_array($this->role, ['superadmin', 'mahasiswa'], true);
    }

    public function canManageKurikulum(): bool
    {
        return in_array($this->role, ['superadmin', 'mahasiswa', 'admin'], true);
    }

    public function canAccessKelas(): bool
    {
        return ($this->kelompok_rct ?? 'umum') !== 'kontrol';
    }

    public function hasGraduatedKelas(): bool
    {
        $totalMonths = KelasMonth::where('status', 'published')->count() ?: 6;
        $passedMonths = $this->kelasMonthCompletions()->where('passed', true)->count();

        return $passedMonths >= $totalMonths;
    }

    public function nextPendingMonitoringPeriode(): ?string
    {
        $filled = $this->monitoringBulanan()->pluck('periode')->all();
        foreach (array_keys(MonitoringBulanan::PERIODES) as $key) {
            if (!in_array($key, $filled, true)) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Alur otomatis pasca login / onboarding untuk Pasien:
     * 1. Belum isi Data Awal -> Cek Bulanan (Data Awal)
     * 2. Sedang di masa Kelas (Bln 1-6) -> langsung lanjut ke progres Kelas terakhir
     * 3. Sudah tamat Kelas 6 bulan atau kelompok Kontrol -> Beranda (fokus Cek Bln 7-12 & Rapor)
     */
    public function pasienLandingUrl(): string
    {
        if (!$this->hasBaselineMonitoring()) {
            return route('pasien.monitoring.index', ['periode' => 'baseline']);
        }

        if ($this->canAccessKelas() && !$this->hasGraduatedKelas()) {
            return route('pasien.kelas.index');
        }

        return route('pasien.dashboard');
    }

    /**
     * Waktu input/aktivitas klinis terakhir yang sebenarnya (menyatukan v1 TD harian & v2 Monitoring/Kelas).
     * Sengaja menggunakan tanggal_input / updated_at agar tanggal pemeriksaan mundur (backdate) tidak salah memicu alert pasif.
     */
    public function lastClinicalInputAt(): ?\Carbon\Carbon
    {
        $lastMonInput = $this->monitoringBulanan()->max('tanggal_input');
        $lastBpInput = $this->catatanTekananDarah()->max('updated_at') ?: $this->catatanTekananDarah()->max('created_at');
        $lastKelasAct = $this->kelasProgress()->max('completed_at');

        $candidates = array_filter([$lastMonInput, $lastBpInput, $lastKelasAct]);
        if (empty($candidates)) {
            return null;
        }

        return \Carbon\Carbon::parse(max($candidates));
    }

    /**
     * Aturan tunggal status & alert klinis pasien (dipakai seragam di Dashboard Pasien & Detail Pasien Admin/SuperAdmin).
     *
     * @return array{class: string, message: string, action_url?: string, action_label?: string}|null
     */
    public function clinicalStatusAlert(string $audience = 'pasien'): ?array
    {
        $isStaff = $audience === 'staff';

        // 1. Prioritas tertinggi untuk Nakes: Dugaan ESO belum ditindaklanjuti
        if ($isStaff) {
            $esoPending = $this->monitoringBulanan()
                ->whereIn('eso_status', ['ada', 'tidak_yakin'])
                ->where(function ($q) {
                    $q->whereNull('tindak_lanjut_apoteker')->orWhere('tindak_lanjut_apoteker', '');
                })
                ->count();

            if ($esoPending > 0) {
                return [
                    'class' => 'alert-danger',
                    'message' => "Ada {$esoPending} laporan dugaan efek samping obat (ESO) yang perlu tindak lanjut apoteker.",
                ];
            }
        }

        // Ambil tekanan darah terakhir lintas v1 (catatan_tekanan_darah) & v2 (monitoring_bulanan)
        $latestBp = $this->catatanTekananDarah()->orderByDesc('created_at')->orderByDesc('id')->first();
        $latestMon = $this->monitoringBulanan()
            ->whereNotNull('sistol')
            ->whereNotNull('diastol')
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderByDesc('id')
            ->first();

        $sistol = null;
        $diastol = null;
        if ($latestBp && $latestMon) {
            $bpDate = \Carbon\Carbon::parse($latestBp->created_at)->startOfDay();
            $monDate = \Carbon\Carbon::parse($latestMon->tanggal_pemeriksaan)->startOfDay();
            if ($monDate->gte($bpDate)) {
                $sistol = (int) $latestMon->sistol;
                $diastol = (int) $latestMon->diastol;
            } else {
                $sistol = (int) $latestBp->sistol;
                $diastol = (int) $latestBp->diastol;
            }
        } elseif ($latestMon) {
            $sistol = (int) $latestMon->sistol;
            $diastol = (int) $latestMon->diastol;
        } elseif ($latestBp) {
            $sistol = (int) $latestBp->sistol;
            $diastol = (int) $latestBp->diastol;
        }

        // 2. Belum ada data tekanan darah sama sekali
        if ($sistol === null || $diastol === null) {
            return [
                'class' => $isStaff ? 'alert-secondary' : 'alert-info',
                'message' => $isStaff
                    ? 'Pasien belum pernah mencatat tekanan darah atau Data Awal.'
                    : 'Mulai dengan mengisi Data Awal tekanan darah untuk memantau kesehatan Anda.',
                'action_url' => $isStaff ? null : route('pasien.monitoring.index', ['periode' => 'baseline']),
                'action_label' => $isStaff ? null : 'Isi Data Awal',
            ];
        }

        // 3. Tekanan darah terakhir tinggi (>= 140/90 mmHg)
        if ($sistol >= 140 || $diastol >= 90) {
            return [
                'class' => 'alert-danger',
                'message' => $isStaff
                    ? "Tekanan darah terakhir tinggi ({$sistol}/{$diastol} mmHg). Perlu segera dihubungi."
                    : "Tekanan darah terakhir Anda tinggi ({$sistol}/{$diastol} mmHg). Sebaiknya konsultasi dengan apoteker atau dokter.",
            ];
        }

        // 4. Tren sistol meningkat berturut-turut dalam 3 catatan terakhir
        $recentBps = $this->catatanTekananDarah()->orderByDesc('created_at')->orderByDesc('id')->take(3)->get();
        if ($recentBps->count() >= 3) {
            $asc = $recentBps->reverse()->values();
            if ($asc[0]->sistol < $asc[1]->sistol && $asc[1]->sistol < $asc[2]->sistol) {
                return [
                    'class' => 'alert-info',
                    'message' => $isStaff
                        ? 'Tekanan darah pasien terus meningkat dalam 3 catatan terakhir. Perlu perhatian khusus.'
                        : 'Tekanan darah Anda cenderung naik dalam 3 catatan terakhir. Tetap pantau rutin ya.',
                ];
            }
        }

        // 5. Pasif > 30 hari berdasarkan waktu input/aktivitas terakhir yang sebenarnya
        $lastInputAt = $this->lastClinicalInputAt();
        if ($lastInputAt) {
            $daysInactive = (int) $lastInputAt->diffInDays(now());
            if ($daysInactive > 30) {
                return [
                    'class' => 'alert-warning',
                    'message' => $isStaff
                        ? "Pasien sudah {$daysInactive} hari belum mencatat perkembangan. Perlu diingatkan."
                        : "Sudah {$daysInactive} hari sejak catatan terakhir Anda. Yuk perbarui tekanan darah Anda.",
                ];
            }
        }

        return null;
    }

}
