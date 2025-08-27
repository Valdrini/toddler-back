<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'hex_code',
        'rgb_code',
        'audio_url',
        'image_url',
        'examples',
        'activities',
        'description',
        'category',
        'is_active',
        'order_index',
        'metadata',
    ];

    protected $casts = [
        'examples' => 'array',
        'activities' => 'array',
        'is_active' => 'boolean',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    /**
     * Get the user progress for this color.
     */
    public function userProgress()
    {
        return $this->morphMany(UserProgress::class, 'content');
    }

    /**
     * Get the activities for this color.
     */
    public function colorActivities()
    {
        return $this->hasMany(Activity::class, 'content_id')->where('content_type', 'color');
    }

    /**
     * Scope to get only active colors.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get colors by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to order by index.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index')->orderBy('name');
    }

    /**
     * Get the color's completion rate.
     */
    public function getCompletionRateAttribute()
    {
        $totalUsers = User::count();
        $completedUsers = $this->userProgress()->where('is_completed', true)->count();

        return $totalUsers > 0 ? round(($completedUsers / $totalUsers) * 100, 2) : 0;
    }
}
