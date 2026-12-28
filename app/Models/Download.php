<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Download extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image', 'file_link', 'views'];

    public function reads()
    {
        return $this->hasMany(DownloadRead::class);
    }

    // Get views count filtered by puskesmas (Super Admin / Mahasiswa melihat lintas puskesmas)
    public function getViewsByPuskesmas($puskesmas = null)
    {
        $hasCrossAccess = Auth::check() && Auth::user()->hasCrossPuskesmasAccess();
        if (!$puskesmas && Auth::check() && !$hasCrossAccess) {
            $puskesmas = Auth::user()->puskesmas;
        }

        return $this->reads()
            ->whereHas('user', function ($query) use ($puskesmas, $hasCrossAccess) {
                $query->where('role', 'pasien');
                if (!$hasCrossAccess && $puskesmas) {
                    $query->where('puskesmas', $puskesmas);
                }
            })
            ->count();
    }

    // Get readers list filtered by puskesmas with access count
    public function getReadersByPuskesmas($puskesmas = null)
    {
        $hasCrossAccess = Auth::check() && Auth::user()->hasCrossPuskesmasAccess();
        if (!$puskesmas && Auth::check() && !$hasCrossAccess) {
            $puskesmas = Auth::user()->puskesmas;
        }

        if (!$hasCrossAccess && !$puskesmas) {
            return collect();
        }

        return $this->reads()
            ->with('user.puskesmasUnit')
            ->whereHas('user', function ($query) use ($puskesmas, $hasCrossAccess) {
                $query->where('role', 'pasien');
                if (!$hasCrossAccess && $puskesmas) {
                    $query->where('puskesmas', $puskesmas);
                }
            })
            ->orderBy('access_count', 'desc')
            ->get();
    }
}
