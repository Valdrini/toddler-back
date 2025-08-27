<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity_id',
        'session_id',
        'started_at',
        'completed_at',
        'duration',
        'score',
        'attempts',
        'is_completed',
        'answers',
        'performance_data',
        'feedback',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'duration' => 'integer',
        'score' => 'integer',
        'attempts' => 'integer',
        'is_completed' => 'boolean',
        'answers' => 'array',
        'performance_data' => 'array',
    ];

    /**
     * Get the user that owns the activity.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the activity.
     */
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Get the session.
     */
    public function session()
    {
        return $this->belongsTo(UserSession::class, 'session_id');
    }

    /**
     * Scope to get completed activities.
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope to get activities by score range.
     */
    public function scopeByScoreRange($query, $min, $max)
    {
        return $query->whereBetween('score', [$min, $max]);
    }

    /**
     * Complete the activity.
     */
    public function complete($score = null)
    {
        $this->update([
            'completed_at' => now(),
            'is_completed' => true,
            'duration' => now()->diffInSeconds($this->started_at),
            'score' => $score ?? $this->score,
        ]);
    }

    /**
     * Get the activity duration in minutes.
     */
    public function getDurationInMinutesAttribute()
    {
        return $this->duration ? round($this->duration / 60, 2) : 0;
    }

    /**
     * Get the score percentage.
     */
    public function getScorePercentageAttribute()
    {
        $maxScore = $this->activity->max_score ?? 100;
        return $maxScore > 0 ? round(($this->score / $maxScore) * 100, 2) : 0;
    }
}
