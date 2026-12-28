<?php
namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'content',
        'author',
        'published_at',
        'image',
        'slug',
        'article_type',
        'views',
    ];

    protected $casts = [
        'published_at' => 'datetime', 
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = static::generateUniqueSlug($article->title);
            }
        });

        static::updating(function ($article) {
            if ($article->isDirty('title')) {
                $article->slug = static::generateUniqueSlug($article->title, $article->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    public function reads()
    {
        return $this->hasMany(ArticleRead::class);
    }

    // Get views count filtered by puskesmas (Super Admin / Mahasiswa melihat seluruh puskesmas)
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