<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KelasProgress extends Model
{
    protected $table = 'kelas_progress';

    protected $fillable = [
        'user_id',
        'kelas_week_id',
        'step_key',
        'qna_choice',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function week(): BelongsTo
    {
        return $this->belongsTo(KelasWeek::class, 'kelas_week_id');
    }
}
