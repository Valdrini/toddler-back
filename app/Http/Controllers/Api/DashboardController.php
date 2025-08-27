<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Letter;
use App\Models\Number;
use App\Models\Shape;
use App\Models\Color;
use App\Models\UserSession;
use App\Models\UserActivity;
use App\Models\UserProgress;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get admin dashboard statistics.
     */
    public function adminStats()
    {
        try {
            $stats = [
                'users' => [
                    'total' => User::count(),
                    'active' => User::where('is_active', true)->count(),
                    'inactive' => User::where('is_active', false)->count(),
                    'new_this_month' => User::whereMonth('created_at', now()->month)
                                          ->whereYear('created_at', now()->year)
                                          ->count(),
                    'new_today' => User::whereDate('created_at', today())->count(),
                ],
                'content' => [
                    'letters' => Letter::count(),
                    'numbers' => Number::count(),
                    'shapes' => Shape::count(),
                    'colors' => Color::count(),
                    'total_content' => Letter::count() + Number::count() + Shape::count() + Color::count(),
                ],
                'sessions' => [
                    'total' => UserSession::count(),
                    'active' => UserSession::whereNull('ended_at')->count(),
                    'today' => UserSession::whereDate('started_at', today())->count(),
                    'this_week' => UserSession::whereBetween('started_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])->count(),
                    'average_duration' => UserSession::whereNotNull('duration')->avg('duration'),
                ],
                'activities' => [
                    'total_completed' => UserActivity::where('is_completed', true)->count(),
                    'today_completed' => UserActivity::where('is_completed', true)
                                                   ->whereDate('completed_at', today())
                                                   ->count(),
                    'average_score' => UserActivity::where('is_completed', true)->avg('score'),
                ],
                'progress' => [
                    'total_progress_records' => UserProgress::count(),
                    'completed_lessons' => UserProgress::where('is_completed', true)->count(),
                    'average_completion_rate' => $this->getAverageCompletionRate(),
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get admin statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user dashboard statistics.
     */
    public function userStats(Request $request)
    {
        try {
            $user = $request->user();

            $stats = [
                'progress' => [
                    'overall_progress' => $user->overall_progress,
                    'letters_completed' => $user->progress()->byContentType('letter')->completed()->count(),
                    'numbers_completed' => $user->progress()->byContentType('number')->completed()->count(),
                    'shapes_completed' => $user->progress()->byContentType('shape')->completed()->count(),
                    'colors_completed' => $user->progress()->byContentType('color')->completed()->count(),
                    'total_lessons_completed' => $user->total_lessons_completed,
                ],
                'performance' => [
                    'total_score' => $user->total_score,
                    'current_streak' => $user->current_streak,
                    'longest_streak' => $user->longest_streak,
                    'average_score' => $user->activities()->where('is_completed', true)->avg('score'),
                ],
                'activity' => [
                    'total_sessions' => $user->sessions()->count(),
                    'total_time_spent' => $user->sessions()->sum('duration'),
                    'activities_completed' => $user->activities()->where('is_completed', true)->count(),
                    'last_activity' => optional($user->sessions()->latest()->first())->started_at,
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get user statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get chart data for admin dashboard.
     */
    public function chartData(Request $request)
    {
        try {
            $period = $request->get('period', '7days'); // 7days, 30days, 3months, 1year

            $chartData = [
                'user_activity' => $this->getUserActivityChart($period),
                'learning_progress' => $this->getLearningProgressChart(),
                'session_duration' => $this->getSessionDurationChart($period),
                'content_popularity' => $this->getContentPopularityChart(),
            ];

            return response()->json([
                'success' => true,
                'data' => $chartData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get chart data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get recent activities for dashboard.
     */
    public function recentActivities(Request $request)
    {
        try {
            $limit = $request->get('limit', 10);

            $activities = UserActivity::with(['user', 'activity'])
                ->where('is_completed', true)
                ->latest('completed_at')
                ->limit($limit)
                ->get()
                ->map(function ($activity) {
                    return [
                        'id' => $activity->id,
                        'user_name' => $activity->user->name,
                        'activity_name' => $activity->activity->name,
                        'score' => $activity->score,
                        'duration' => $activity->duration_in_minutes,
                        'completed_at' => $activity->completed_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $activities
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get recent activities',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get average completion rate across all content.
     */
    private function getAverageCompletionRate()
    {
        $totalContent = Letter::count() + Number::count() + Shape::count() + Color::count();
        $totalUsers = User::count();

        if ($totalContent === 0 || $totalUsers === 0) {
            return 0;
        }

        $totalPossibleProgress = $totalContent * $totalUsers;
        $completedProgress = UserProgress::where('is_completed', true)->count();

        return round(($completedProgress / $totalPossibleProgress) * 100, 2);
    }

    /**
     * Get user activity chart data.
     */
    private function getUserActivityChart($period)
    {
        $days = $this->getPeriodDays($period);
        $startDate = now()->subDays($days);

        $data = UserSession::selectRaw('DATE(started_at) as date, COUNT(*) as count')
            ->where('started_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $data->pluck('date'),
            'data' => $data->pluck('count'),
        ];
    }

    /**
     * Get learning progress chart data.
     */
    private function getLearningProgressChart()
    {
        return [
            'labels' => ['Letters', 'Numbers', 'Shapes', 'Colors'],
            'data' => [
                UserProgress::byContentType('letter')->completed()->count(),
                UserProgress::byContentType('number')->completed()->count(),
                UserProgress::byContentType('shape')->completed()->count(),
                UserProgress::byContentType('color')->completed()->count(),
            ],
        ];
    }

    /**
     * Get session duration chart data.
     */
    private function getSessionDurationChart($period)
    {
        $days = $this->getPeriodDays($period);
        $startDate = now()->subDays($days);

        $data = UserSession::selectRaw('DATE(started_at) as date, AVG(duration) as avg_duration')
            ->where('started_at', '>=', $startDate)
            ->whereNotNull('duration')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $data->pluck('date'),
            'data' => $data->pluck('avg_duration')->map(function ($duration) {
                return round($duration / 60, 2); // Convert to minutes
            }),
        ];
    }

    /**
     * Get content popularity chart data.
     */
    private function getContentPopularityChart()
    {
        $letterActivities = UserActivity::whereHas('activity', function ($query) {
            $query->where('content_type', 'letter');
        })->where('is_completed', true)->count();

        $numberActivities = UserActivity::whereHas('activity', function ($query) {
            $query->where('content_type', 'number');
        })->where('is_completed', true)->count();

        $shapeActivities = UserActivity::whereHas('activity', function ($query) {
            $query->where('content_type', 'shape');
        })->where('is_completed', true)->count();

        $colorActivities = UserActivity::whereHas('activity', function ($query) {
            $query->where('content_type', 'color');
        })->where('is_completed', true)->count();

        return [
            'labels' => ['Letters', 'Numbers', 'Shapes', 'Colors'],
            'data' => [$letterActivities, $numberActivities, $shapeActivities, $colorActivities],
        ];
    }

    /**
     * Get number of days for period.
     */
    private function getPeriodDays($period)
    {
        switch ($period) {
            case '7days':
                return 7;
            case '30days':
                return 30;
            case '3months':
                return 90;
            case '1year':
                return 365;
            default:
                return 7;
        }
    }
}
