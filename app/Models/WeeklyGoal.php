<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklyGoal extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'iso_week',
        'iso_year',
        'min_hours',
        'required_days',
        'bedtime_limit_millis',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
