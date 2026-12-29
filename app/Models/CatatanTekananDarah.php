<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanTekananDarah extends Model
{
    use HasFactory;
    use \App\Traits\UseWIBTimezone;

    protected $table = 'catatan_tekanan_darah';

    protected $fillable = [
        'user_id',
        'pengingat_obat_id',
        'sistol',
        'diastol',
        'lokasi_ukur',
        'periode',
        'catatan',
        'sumber'
    ];

    protected $casts = [
        'sistol' => 'integer',
        'diastol' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengingatObat()
    {
        return $this->belongsTo(PengingatObat::class);
    }

    /**
     * Klasifikasi tekanan darah tunggal (Standar Kemenkes RI / PERHI — cek dari kategori tertinggi).
     * Target terkendali: < 140/90 mmHg.
     */
    public static function classify(int $sistol, int $diastol): array
    {
        if ($sistol >= 180 || $diastol >= 120) {
            return [
                'label' => 'Krisis Hipertensi',
                'short' => 'Krisis (Segera IGD)',
                'color' => 'danger',
                'text_class' => 'text-danger',
                'badge_class' => 'badge-danger',
                'is_emergency' => true,
            ];
        }

        if ($sistol >= 160 || $diastol >= 100) {
            return [
                'label' => 'Hipertensi Derajat 2',
                'short' => 'Hipertensi Derajat 2',
                'color' => 'danger',
                'text_class' => 'text-danger',
                'badge_class' => 'badge-danger',
                'is_emergency' => false,
            ];
        }

        if ($sistol >= 140 || $diastol >= 90) {
            return [
                'label' => 'Hipertensi Derajat 1',
                'short' => 'Hipertensi Derajat 1',
                'color' => 'warning',
                'text_class' => 'text-warning',
                'badge_class' => 'badge-warning',
                'is_emergency' => false,
            ];
        }

        if ($sistol >= 120 || $diastol >= 80) {
            return [
                'label' => 'Pra-Hipertensi',
                'short' => 'Pra-Hipertensi',
                'color' => 'info',
                'text_class' => 'text-info',
                'badge_class' => 'badge-info',
                'is_emergency' => false,
            ];
        }

        return [
            'label' => 'Normal',
            'short' => 'Normal',
            'color' => 'success',
            'text_class' => 'text-success',
            'badge_class' => 'badge-success',
            'is_emergency' => false,
        ];
    }

    public function kategori(): array
    {
        return self::classify((int) $this->sistol, (int) $this->diastol);
    }

    public function getStatusAttribute(): array
    {
        $k = $this->kategori();
        return ['status' => $k['label'], 'color' => $k['color']];
    }
}
