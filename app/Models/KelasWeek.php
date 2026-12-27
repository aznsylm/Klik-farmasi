<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasWeek extends Model
{
    public const ALL_STEPS = ['poster', 'article', 'qna', 'video'];

    public const STEP_LABELS = [
        'poster' => 'Poster Visual',
        'article' => 'Artikel Ringkas',
        'qna' => 'Tebak Mitos / Fakta',
        'video' => 'Video Singkat',
    ];

    protected $fillable = [
        'kelas_month_id',
        'week_code',
        'urutan',
        'label',
        'title',
        'is_warmup',
        'status',
        'version_label',
        'published_at',
        'schedule',
        'steps_config',
        'posters',
        'article',
        'qna',
        'video',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_warmup' => 'boolean',
        'published_at' => 'datetime',
        'schedule' => 'array',
        'steps_config' => 'array',
        'posters' => 'array',
        'article' => 'array',
        'qna' => 'array',
        'video' => 'array',
    ];

    public function month(): BelongsTo
    {
        return $this->belongsTo(KelasMonth::class, 'kelas_month_id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(KelasProgress::class, 'kelas_week_id');
    }

    public function hasStepContent(string $step): bool
    {
        return match ($step) {
            'poster' => !empty($this->posters) && is_array($this->posters) && count($this->posters) > 0,
            'article' => !empty($this->article['title']) && !empty($this->article['text']),
            'qna' => !empty($this->qna['statement']) && !empty($this->qna['fact']),
            'video' => !empty($this->video['title']),
            default => false,
        };
    }

    /**
     * Kembalikan urutan lengkap 4 komponen (untuk UI pengaturan admin).
     */
    public function normalizedStepsConfig(): array
    {
        $configured = is_array($this->steps_config) ? $this->steps_config : null;
        $result = [];
        $seen = [];

        if ($configured !== null) {
            foreach ($configured as $item) {
                $key = is_array($item) ? ($item['key'] ?? null) : (is_string($item) ? $item : null);
                if (!$key || !in_array($key, self::ALL_STEPS, true) || isset($seen[$key])) {
                    continue;
                }
                $enabled = is_array($item) ? (bool) ($item['enabled'] ?? true) : true;
                $result[] = [
                    'key' => $key,
                    'label' => self::STEP_LABELS[$key],
                    'enabled' => $enabled,
                    'has_content' => $this->hasStepContent($key),
                ];
                $seen[$key] = true;
            }
        }

        foreach (self::ALL_STEPS as $key) {
            if (isset($seen[$key])) {
                continue;
            }
            $defaultEnabled = $configured === null
                ? ($key === 'poster' || $key === 'qna' ? $this->hasStepContent($key) : $this->hasStepContent($key))
                : false;
            $result[] = [
                'key' => $key,
                'label' => self::STEP_LABELS[$key],
                'enabled' => $defaultEnabled,
                'has_content' => $this->hasStepContent($key),
            ];
        }

        return $result;
    }

    /**
     * Langkah aktif berurutan yang tampil & wajib diselesaikan pasien di minggu ini.
     */
    public function requiredSteps(): array
    {
        $steps = [];
        foreach ($this->normalizedStepsConfig() as $item) {
            if ($item['enabled'] && $item['has_content']) {
                $steps[] = $item['key'];
            }
        }

        return $steps;
    }
}
