<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KelasMonthCompletion extends Model
{
    protected $fillable = [
        'user_id',
        'kelas_month_id',
        'score',
        'first_attempt_score',
        'attempt_count',
        'passed',
        'bp_summary',
        'eso_summary',
        'completed_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'first_attempt_score' => 'integer',
        'attempt_count' => 'integer',
        'passed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function month(): BelongsTo
    {
        return $this->belongsTo(KelasMonth::class, 'kelas_month_id');
    }
}
