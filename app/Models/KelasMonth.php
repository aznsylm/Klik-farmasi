<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasMonth extends Model
{
    protected $fillable = [
        'month_number',
        'label',
        'title',
        'cadence',
        'passing_score',
        'status',
        'version_label',
        'published_at',
        'quiz_questions',
    ];

    protected $casts = [
        'month_number' => 'integer',
        'passing_score' => 'integer',
        'published_at' => 'datetime',
        'quiz_questions' => 'array',
    ];

    public function weeks(): HasMany
    {
        return $this->hasMany(KelasWeek::class, 'kelas_month_id')->orderBy('urutan');
    }

    public function completions(): HasMany
    {
        return $this->hasMany(KelasMonthCompletion::class, 'kelas_month_id');
    }
}
