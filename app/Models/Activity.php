<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'content_type',
        'content_id',
        'description',
        'instructions',
        'config',
        'difficulty_level',
        'estimated_duration',
        'max_score',
        'is_active',
        'order_index',
        'metadata',
    ];

    protected $casts = [
        'instructions' => 'array',
        'config' => 'array',
        'estimated_duration' => 'integer',
        'max_score' => 'integer',
        'is_active' => 'boolean',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    /**
     * Get the content item (polymorphic relationship).
     */
    public function content()
    {
        return $this->morphTo();
    }

    /**
     * Get the user activities for this activity.
     */
    public function userActivities()
    {
        return $this->hasMany(UserActivity::class);
    }

    /**
     * Scope to get only active activities.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get activities by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get activities by content type.
     */
    public function scopeByContentType($query, $contentType)
    {
        return $query->where('content_type', $contentType);
    }

    /**
     * Scope to get activities by difficulty level.
     */
    public function scopeByDifficulty($query, $difficulty)
    {
        return $query->where('difficulty_level', $difficulty);
    }

    /**
     * Scope to order by index.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index')->orderBy('name');
    }

    /**
     * Get the activity's completion rate.
     */
    public function getCompletionRateAttribute()
    {
        $totalAttempts = $this->userActivities()->count();
        $completedAttempts = $this->userActivities()->where('is_completed', true)->count();

        return $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 2) : 0;
    }

    /**
     * Get the activity's average score.
     */
    public function getAverageScoreAttribute()
    {
        return $this->userActivities()->where('is_completed', true)->avg('score') ?? 0;
    }
}
