<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Puskesmas extends Model
{
    use HasFactory;

    protected $table = 'puskesmas';

    protected $fillable = [
        'name',
        'slug',
        'mode_pengingat',
        'alamat',
        'nomor_wa_konsultasi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'puskesmas_id');
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class, 'puskesmas_id')->where('role', 'admin');
    }

    public function pasien(): HasMany
    {
        return $this->hasMany(User::class, 'puskesmas_id')->where('role', 'pasien');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isSuplemenMode(): bool
    {
        return $this->mode_pengingat === 'suplemen';
    }

    public function isKeduanyaMode(): bool
    {
        return $this->mode_pengingat === 'keduanya';
    }

    public function modeLabel(): string
    {
        return match ($this->mode_pengingat) {
            'suplemen' => 'Suplemen Kehamilan',
            'keduanya' => 'Obat & Suplemen',
            default => 'Obat Hipertensi',
        };
    }
}
