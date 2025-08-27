<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'started_at',
        'ended_at',
        'duration',
        'activities_completed',
        'total_score',
        'session_data',
        'device_type',
        'browser',
        'ip_address',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration' => 'integer',
        'activities_completed' => 'integer',
        'total_score' => 'integer',
        'session_data' => 'array',
    ];

    /**
     * Get the user that owns the session.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the activities for this session.
     */
    public function activities()
    {
        return $this->hasMany(UserActivity::class, 'session_id');
    }

    /**
     * Scope to get active sessions.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('ended_at');
    }

    /**
     * Scope to get completed sessions.
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('ended_at');
    }

    /**
     * End the session.
     */
    public function endSession()
    {
        $this->update([
            'ended_at' => now(),
            'duration' => now()->diffInSeconds($this->started_at),
        ]);
    }

    /**
     * Check if session is active.
     */
    public function getIsActiveAttribute()
    {
        return is_null($this->ended_at);
    }

    /**
     * Get session duration in minutes.
     */
    public function getDurationInMinutesAttribute()
    {
        return $this->duration ? round($this->duration / 60, 2) : 0;
    }
}
