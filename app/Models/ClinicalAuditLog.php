<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class ClinicalAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'subject_user_id',
        'action',
        'model_type',
        'model_id',
        'changes',
        'created_at',
    ];

    protected $casts = [
        'changes' => 'array',
        'created_at' => 'datetime',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subject_user_id');
    }

    public static function record(
        int $subjectUserId,
        string $action,
        string $modelType,
        ?int $modelId = null,
        array $changes = []
    ): self {
        return self::create([
            'actor_id' => Auth::id(),
            'subject_user_id' => $subjectUserId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }
}
