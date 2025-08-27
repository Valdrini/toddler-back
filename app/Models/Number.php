<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Number extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'word',
        'audio_url',
        'image_url',
        'examples',
        'activities',
        'description',
        'is_active',
        'order_index',
        'metadata',
    ];

    protected $casts = [
        'number' => 'integer',
        'examples' => 'array',
        'activities' => 'array',
        'is_active' => 'boolean',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    /**
     * Get the user progress for this number.
     */
    public function userProgress()
    {
        return $this->morphMany(UserProgress::class, 'content');
    }

    /**
     * Get the activities for this number.
     */
    public function numberActivities()
    {
        return $this->hasMany(Activity::class, 'content_id')->where('content_type', 'number');
    }

    /**
     * Scope to get only active numbers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by number value.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('number');
    }

    /**
     * Get the number's completion rate.
     */
    public function getCompletionRateAttribute()
    {
        $totalUsers = User::count();
        $completedUsers = $this->userProgress()->where('is_completed', true)->count();

        return $totalUsers > 0 ? round(($completedUsers / $totalUsers) * 100, 2) : 0;
    }
}
