<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'parent_name' => 'nullable|string|max:255',
            'parent_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'parent_name' => $request->parent_name,
                'parent_email' => $request->parent_email,
                'is_active' => true,
            ]);

            // Assign default role
            $user->assignRole('student');

            // Create access token
            $token = $user->createToken('auth_token')->plainTextToken;

            // Start user session
            $this->startUserSession($user, $request);

            return response()->json([
                'success' => true,
                'message' => 'User registered successfully',
                'data' => [
                    'user' => $user->load('roles'),
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login user.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check credentials
            if (!Auth::attempt($request->only('email', 'password'))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            $user = Auth::user();

            // Check if user is active
            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account is deactivated'
                ], 403);
            }

            // Update last login
            $user->update(['last_login_at' => now()]);

            // Create access token
            $token = $user->createToken('auth_token')->plainTextToken;

            // Start user session
            $this->startUserSession($user, $request);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user->load('roles'),
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Demo login for testing.
     */
    public function demoLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:student,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create or get demo user
            $email = $request->type === 'admin' ? 'admin@demo.com' : 'demo@demo.com';
            $name = $request->type === 'admin' ? 'Admin Demo' : 'Demo User';
            $role = $request->type === 'admin' ? 'admin' : 'student';

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('demo'),
                    'is_active' => true,
                ]
            );

            // Assign role if not already assigned
            if (!$user->hasRole($role)) {
                $user->assignRole($role);
            }

            // Update last login
            $user->update(['last_login_at' => now()]);

            // Create access token
            $token = $user->createToken('auth_token')->plainTextToken;

            // Start user session
            $this->startUserSession($user, $request);

            return response()->json([
                'success' => true,
                'message' => 'Demo login successful',
                'data' => [
                    'user' => $user->load('roles'),
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Demo login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get authenticated user.
     */
    public function me(Request $request)
    {
        try {
            $user = $request->user()->load('roles', 'permissions');

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                    'overall_progress' => $user->overall_progress,
                    'age' => $user->age,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get user data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();

            // End current session
            $currentSession = $user->currentSession;
            if ($currentSession) {
                $currentSession->endSession();
            }

            // Revoke current token
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logout successful'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout from all devices.
     */
    public function logoutAll(Request $request)
    {
        try {
            $user = $request->user();

            // End all active sessions
            $user->sessions()->whereNull('ended_at')->each(function ($session) {
                $session->endSession();
            });

            // Revoke all tokens
            $user->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out from all devices'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Start a user session.
     */
    private function startUserSession(User $user, Request $request)
    {
        // End any existing active session
        $activeSession = $user->currentSession;
        if ($activeSession) {
            $activeSession->endSession();
        }

        // Create new session
        UserSession::create([
            'user_id' => $user->id,
            'started_at' => now(),
            'device_type' => $this->getDeviceType($request),
            'browser' => $request->header('User-Agent'),
            'ip_address' => $request->ip(),
            'session_data' => [
                'login_method' => 'api',
                'timestamp' => now()->toISOString(),
            ]
        ]);
    }

    /**
     * Get device type from user agent.
     */
    private function getDeviceType(Request $request)
    {
        $userAgent = $request->header('User-Agent', '');

        if (preg_match('/mobile|android|iphone|ipad/i', $userAgent)) {
            return 'mobile';
        } elseif (preg_match('/tablet/i', $userAgent)) {
            return 'tablet';
        } else {
            return 'desktop';
        }
    }
}
