<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'source', 'link', 'thumbnail_url', 'excerpt', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function thumbnailSrc(): string
    {
        $val = trim((string) $this->thumbnail_url);
        if ($val === '') {
            return asset('assets/pencegahan.webp');
        }
        if (preg_match('/^https?:\/\//i', $val)) {
            return $val;
        }

        return asset('storage/' . ltrim($val, '/'));
    }

    public function hasLocalThumbnail(): bool
    {
        $val = trim((string) $this->thumbnail_url);
        return $val !== '' && !preg_match('/^https?:\/\//i', $val);
    }
}
