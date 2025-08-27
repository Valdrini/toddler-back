<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'date_of_birth',
        'gender',
        'parent_name',
        'parent_email',
        'avatar',
        'is_active',
        'last_login_at',
        'total_score',
        'total_lessons_completed',
        'current_streak',
        'longest_streak',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'total_score' => 'integer',
        'total_lessons_completed' => 'integer',
        'current_streak' => 'integer',
        'longest_streak' => 'integer',
        'preferences' => 'array',
    ];

    /**
     * Get the user's progress records.
     */
    public function progress()
    {
        return $this->hasMany(UserProgress::class);
    }

    /**
     * Get the user's sessions.
     */
    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }

    /**
     * Get the user's activity records.
     */
    public function activities()
    {
        return $this->hasMany(UserActivity::class);
    }

    /**
     * Get the user's current active session.
     */
    public function currentSession()
    {
        return $this->hasOne(UserSession::class)->whereNull('ended_at')->latest();
    }

    /**
     * Calculate user's overall progress percentage.
     */
    public function getOverallProgressAttribute()
    {
        $totalContent = Letter::count() + Number::count() + Shape::count() + Color::count();
        $completedContent = $this->progress()->where('is_completed', true)->count();

        return $totalContent > 0 ? round(($completedContent / $totalContent) * 100, 2) : 0;
    }

    /**
     * Get user's age in years.
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->diffInYears(now()) : null;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is teacher.
     */
    public function isTeacher()
    {
        return $this->hasRole('teacher');
    }

    /**
     * Check if user is student.
     */
    public function isStudent()
    {
        return $this->hasRole('student');
    }
}
