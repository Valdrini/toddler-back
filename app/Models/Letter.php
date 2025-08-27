<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter',
        'phonetic',
        'type',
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
        'examples' => 'array',
        'activities' => 'array',
        'is_active' => 'boolean',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    /**
     * Get the user progress for this letter.
     */
    public function userProgress()
    {
        return $this->morphMany(UserProgress::class, 'content');
    }

    /**
     * Get the activities for this letter.
     */
    public function letterActivities()
    {
        return $this->hasMany(Activity::class, 'content_id')->where('content_type', 'letter');
    }

    /**
     * Scope to get only active letters.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get letters by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to order by index.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index')->orderBy('letter');
    }

    /**
     * Get the letter's completion rate.
     */
    public function getCompletionRateAttribute()
    {
        $totalUsers = User::count();
        $completedUsers = $this->userProgress()->where('is_completed', true)->count();

        return $totalUsers > 0 ? round(($completedUsers / $totalUsers) * 100, 2) : 0;
    }
}
