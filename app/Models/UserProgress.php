<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    use HasFactory;

    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'content_type',
        'content_id',
        'attempts',
        'correct_attempts',
        'score',
        'best_score',
        'is_completed',
        'first_attempt_at',
        'last_attempt_at',
        'completed_at',
        'time_spent',
        'performance_data',
    ];

    protected $casts = [
        'attempts' => 'integer',
        'correct_attempts' => 'integer',
        'score' => 'integer',
        'best_score' => 'integer',
        'is_completed' => 'boolean',
        'first_attempt_at' => 'datetime',
        'last_attempt_at' => 'datetime',
        'completed_at' => 'datetime',
        'time_spent' => 'integer',
        'performance_data' => 'array',
    ];

    /**
     * Get the user that owns the progress.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the content item (polymorphic relationship).
     */
    public function content()
    {
        return $this->morphTo();
    }

    /**
     * Scope to get completed progress.
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope to get progress by content type.
     */
    public function scopeByContentType($query, $type)
    {
        return $query->where('content_type', $type);
    }

    /**
     * Get the accuracy percentage.
     */
    public function getAccuracyAttribute()
    {
        return $this->attempts > 0 ? round(($this->correct_attempts / $this->attempts) * 100, 2) : 0;
    }

    /**
     * Get the progress percentage.
     */
    public function getProgressPercentageAttribute()
    {
        return $this->is_completed ? 100 : ($this->score > 0 ? min($this->score, 100) : 0);
    }
}
