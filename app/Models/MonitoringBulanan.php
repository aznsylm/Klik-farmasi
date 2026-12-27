<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitoringBulanan extends Model
{
    protected $table = 'monitoring_bulanan';

    public const PERIODES = [
        'baseline' => 'Data Awal',
        'bulan_1' => 'Bulan 1',
        'bulan_2' => 'Bulan 2',
        'bulan_3' => 'Bulan 3',
        'bulan_4' => 'Bulan 4',
        'bulan_5' => 'Bulan 5',
        'bulan_6' => 'Bulan 6',
        'bulan_7' => 'Bulan 7',
        'bulan_8' => 'Bulan 8',
        'bulan_9' => 'Bulan 9',
        'bulan_10' => 'Bulan 10',
        'bulan_11' => 'Bulan 11',
        'bulan_12' => 'Bulan 12',
    ];

    public const SUMBER = [
        'mandiri' => 'Mandiri di Rumah',
        'puskesmas' => 'Puskesmas / Klinik',
        'apotek' => 'Apotek',
    ];

    protected $fillable = [
        'user_id',
        'periode',
        'tanggal_pemeriksaan',
        'tanggal_input',
        'sumber_pengukuran',
        'sistol',
        'diastol',
        'obat_digunakan',
        'perubahan_terapi',
        'herbal_status',
        'herbal_detail',
        'eso_status',
        'eso_symptoms',
        'eso_other',
        'eso_onset',
        'eso_suspected_agent',
        'tindak_lanjut_apoteker',
        'tindak_lanjut_by',
        'tindak_lanjut_at',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
        'tanggal_input' => 'datetime',
        'tindak_lanjut_at' => 'datetime',
        'sistol' => 'integer',
        'diastol' => 'integer',
        'herbal_detail' => 'array',
        'eso_symptoms' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function apoteker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tindak_lanjut_by');
    }

    public function periodeLabel(): string
    {
        return self::PERIODES[$this->periode] ?? ucfirst(str_replace('_', ' ', $this->periode));
    }

    public function periodeOrder(): int
    {
        $keys = array_keys(self::PERIODES);
        $pos = array_search($this->periode, $keys, true);
        return $pos === false ? 99 : $pos;
    }

    public function sumberLabel(): string
    {
        return match ($this->sumber_pengukuran) {
            'puskesmas' => 'Resmi Puskesmas/Klinik',
            'apotek' => 'Apotek',
            default => 'Mandiri di Rumah',
        };
    }

    public function herbalStatusLabel(): string
    {
        return match ($this->herbal_status) {
            'ya' => 'Ya',
            'tidak' => 'Tidak',
            'tidak_yakin' => 'Tidak Yakin',
            default => 'Belum diisi',
        };
    }

    public function esoStatusLabel(): string
    {
        return match ($this->eso_status) {
            'ada' => 'Ada Dugaan ESO',
            'tidak_ada' => 'Tidak Ada Keluhan',
            'tidak_yakin' => 'Tidak Yakin',
            default => 'Belum diisi',
        };
    }
}
