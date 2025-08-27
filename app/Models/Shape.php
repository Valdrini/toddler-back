<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shape extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'audio_url',
        'image_url',
        'properties',
        'examples',
        'activities',
        'description',
        'color',
        'is_active',
        'order_index',
        'metadata',
    ];

    protected $casts = [
        'properties' => 'array',
        'examples' => 'array',
        'activities' => 'array',
        'is_active' => 'boolean',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    /**
     * Get the user progress for this shape.
     */
    public function userProgress()
    {
        return $this->morphMany(UserProgress::class, 'content');
    }

    /**
     * Get the activities for this shape.
     */
    public function shapeActivities()
    {
        return $this->hasMany(Activity::class, 'content_id')->where('content_type', 'shape');
    }

    /**
     * Scope to get only active shapes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by index.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index')->orderBy('name');
    }

    /**
     * Get the shape's completion rate.
     */
    public function getCompletionRateAttribute()
    {
        $totalUsers = User::count();
        $completedUsers = $this->userProgress()->where('is_completed', true)->count();

        return $totalUsers > 0 ? round(($completedUsers / $totalUsers) * 100, 2) : 0;
    }
}
