<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EsoRecord extends Model
{
    protected $fillable = [
        'user_id',
        'periode',
        'recorded_date',
        'has_complaint',
        'symptoms',
        'other_complaint',
        'uses_herbal',
    ];

    protected $casts = [
        'recorded_date' => 'date',
        'has_complaint' => 'boolean',
        'symptoms' => 'array',
        'uses_herbal' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function complaintCount(): int
    {
        if (!$this->has_complaint) {
            return 0;
        }

        $count = is_array($this->symptoms) ? count($this->symptoms) : 0;
        if (!empty($this->other_complaint)) {
            $count++;
        }

        return max(1, $count);
    }
}
