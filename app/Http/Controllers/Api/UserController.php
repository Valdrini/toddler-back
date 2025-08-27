<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        try {
            $query = User::with(['roles', 'progress']);

            // Search functionality
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('is_active', $request->status === 'active');
            }

            // Filter by role
            if ($request->has('role')) {
                $query->role($request->role);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->get('per_page', 15);
            $users = $query->paginate($perPage);

            // Add computed fields
            $users->getCollection()->transform(function ($user) {
                $user->overall_progress = $user->overall_progress;
                $user->age = $user->age;
                return $user;
            });

            return response()->json([
                'success' => true,
                'data' => $users,
                'meta' => [
                    'total_users' => User::count(),
                    'active_users' => User::where('is_active', true)->count(),
                    'inactive_users' => User::where('is_active', false)->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'parent_name' => 'nullable|string|max:255',
            'parent_email' => 'nullable|email|max:255',
            'role' => 'required|string|in:admin,teacher,student',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $userData = $request->except(['password', 'role', 'avatar']);
            $userData['password'] = Hash::make($request->password);
            $userData['is_active'] = true;

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $userData['avatar'] = $avatarPath;
            }

            $user = User::create($userData);

            // Assign role
            $user->assignRole($request->role);

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user->load('roles')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        try {
            $user = User::with(['roles', 'progress', 'sessions', 'activities'])
                        ->findOrFail($id);

            // Add computed fields
            $user->overall_progress = $user->overall_progress;
            $user->age = $user->age;

            // Get user statistics
            $stats = [
                'total_sessions' => $user->sessions()->count(),
                'total_time_spent' => $user->sessions()->sum('duration'),
                'average_session_duration' => $user->sessions()->avg('duration'),
                'total_activities_completed' => $user->activities()->where('is_completed', true)->count(),
                'average_score' => $user->activities()->where('is_completed', true)->avg('score'),
                'current_streak' => $user->current_streak,
                'longest_streak' => $user->longest_streak,
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                    'stats' => $stats
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|nullable|string|min:6',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'parent_name' => 'nullable|string|max:255',
            'parent_email' => 'nullable|email|max:255',
            'is_active' => 'sometimes|boolean',
            'role' => 'sometimes|string|in:admin,teacher,student',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            $userData = $request->except(['password', 'role', 'avatar']);

            // Handle password update
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $userData['avatar'] = $avatarPath;
            }

            $user->update($userData);

            // Update role if provided
            if ($request->filled('role')) {
                $user->syncRoles([$request->role]);
            }

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user->load('roles')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            // Prevent deleting the last admin
            if ($user->hasRole('admin') && User::role('admin')->count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete the last admin user'
                ], 422);
            }

            // Delete avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle user status (active/inactive).
     */
    public function toggleStatus($id)
    {
        try {
            $user = User::findOrFail($id);

            $user->update(['is_active' => !$user->is_active]);

            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user progress summary.
     */
    public function progress($id)
    {
        try {
            $user = User::with(['progress.content'])->findOrFail($id);

            $progressData = [
                'overall_progress' => $user->overall_progress,
                'letters_progress' => $user->progress()->byContentType('letter')->get(),
                'numbers_progress' => $user->progress()->byContentType('number')->get(),
                'shapes_progress' => $user->progress()->byContentType('shape')->get(),
                'colors_progress' => $user->progress()->byContentType('color')->get(),
                'completed_count' => $user->progress()->completed()->count(),
                'total_score' => $user->total_score,
                'current_streak' => $user->current_streak,
                'longest_streak' => $user->longest_streak,
            ];

            return response()->json([
                'success' => true,
                'data' => $progressData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get user progress',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export users data.
     */
    public function export(Request $request)
    {
        try {
            $format = $request->get('format', 'csv');

            $users = User::with('roles')->get();

            $data = $users->map(function ($user) {
                return [
                    'ID' => $user->id,
                    'Name' => $user->name,
                    'Email' => $user->email,
                    'Role' => $user->roles->pluck('name')->implode(', '),
                    'Status' => $user->is_active ? 'Active' : 'Inactive',
                    'Join Date' => $user->created_at->format('Y-m-d'),
                    'Last Login' => $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : 'Never',
                    'Total Score' => $user->total_score,
                    'Lessons Completed' => $user->total_lessons_completed,
                    'Current Streak' => $user->current_streak,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
                'format' => $format
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export users',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
