<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\LetterController;
use App\Http\Controllers\Api\NumberController;
use App\Http\Controllers\Api\ShapeController;
use App\Http\Controllers\Api\ColorController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('demo-login', [AuthController::class, 'demoLogin']);
});

// Public content routes (for browsing without authentication)
Route::prefix('public')->group(function () {
    Route::get('letters', [LetterController::class, 'index']);
    Route::get('letters/{id}', [LetterController::class, 'show']);
    Route::get('numbers', [NumberController::class, 'index']);
    Route::get('numbers/{id}', [NumberController::class, 'show']);
    Route::get('shapes', [ShapeController::class, 'index']);
    Route::get('shapes/{id}', [ShapeController::class, 'show']);
    Route::get('colors', [ColorController::class, 'index']);
    Route::get('colors/{id}', [ColorController::class, 'show']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('logout-all', [AuthController::class, 'logoutAll']);
    });

    // User dashboard
    Route::get('dashboard/stats', [DashboardController::class, 'userStats']);

    // User progress and activities
    Route::prefix('progress')->group(function () {
        Route::get('/', [ProgressController::class, 'index']);
        Route::post('/', [ProgressController::class, 'store']);
        Route::get('{id}', [ProgressController::class, 'show']);
        Route::put('{id}', [ProgressController::class, 'update']);
    });

    Route::prefix('activities')->group(function () {
        Route::get('/', [ActivityController::class, 'index']);
        Route::post('start', [ActivityController::class, 'start']);
        Route::post('{id}/complete', [ActivityController::class, 'complete']);
        Route::get('{id}', [ActivityController::class, 'show']);
    });

    // Student routes
    Route::middleware('role:student')->group(function () {
        // Student-specific routes can be added here
    });

    // Teacher routes
    Route::middleware('role:teacher')->group(function () {
        // Teacher-specific routes can be added here
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Dashboard
        Route::get('dashboard/stats', [DashboardController::class, 'adminStats']);
        Route::get('dashboard/charts', [DashboardController::class, 'chartData']);
        Route::get('dashboard/recent-activities', [DashboardController::class, 'recentActivities']);

        // User management
        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index']);
            Route::post('/', [UserController::class, 'store']);
            Route::get('{id}', [UserController::class, 'show']);
            Route::put('{id}', [UserController::class, 'update']);
            Route::delete('{id}', [UserController::class, 'destroy']);
            Route::patch('{id}/toggle-status', [UserController::class, 'toggleStatus']);
            Route::get('{id}/progress', [UserController::class, 'progress']);
            Route::get('export', [UserController::class, 'export']);
        });

        // Content management
        Route::prefix('letters')->group(function () {
            Route::get('/', [LetterController::class, 'index']);
            Route::post('/', [LetterController::class, 'store']);
            Route::get('statistics', [LetterController::class, 'statistics']);
            Route::get('{id}', [LetterController::class, 'show']);
            Route::put('{id}', [LetterController::class, 'update']);
            Route::delete('{id}', [LetterController::class, 'destroy']);
            Route::patch('{id}/toggle-status', [LetterController::class, 'toggleStatus']);
            Route::post('update-order', [LetterController::class, 'updateOrder']);
        });

        Route::prefix('numbers')->group(function () {
            Route::get('/', [NumberController::class, 'index']);
            Route::post('/', [NumberController::class, 'store']);
            Route::get('statistics', [NumberController::class, 'statistics']);
            Route::get('{id}', [NumberController::class, 'show']);
            Route::put('{id}', [NumberController::class, 'update']);
            Route::delete('{id}', [NumberController::class, 'destroy']);
            Route::patch('{id}/toggle-status', [NumberController::class, 'toggleStatus']);
            Route::post('update-order', [NumberController::class, 'updateOrder']);
        });

        Route::prefix('shapes')->group(function () {
            Route::get('/', [ShapeController::class, 'index']);
            Route::post('/', [ShapeController::class, 'store']);
            Route::get('statistics', [ShapeController::class, 'statistics']);
            Route::get('{id}', [ShapeController::class, 'show']);
            Route::put('{id}', [ShapeController::class, 'update']);
            Route::delete('{id}', [ShapeController::class, 'destroy']);
            Route::patch('{id}/toggle-status', [ShapeController::class, 'toggleStatus']);
            Route::post('update-order', [ShapeController::class, 'updateOrder']);
        });

        Route::prefix('colors')->group(function () {
            Route::get('/', [ColorController::class, 'index']);
            Route::post('/', [ColorController::class, 'store']);
            Route::get('statistics', [ColorController::class, 'statistics']);
            Route::get('{id}', [ColorController::class, 'show']);
            Route::put('{id}', [ColorController::class, 'update']);
            Route::delete('{id}', [ColorController::class, 'destroy']);
            Route::patch('{id}/toggle-status', [ColorController::class, 'toggleStatus']);
            Route::post('update-order', [ColorController::class, 'updateOrder']);
        });

        // Activity management
        Route::prefix('activities')->group(function () {
            Route::get('/', [ActivityController::class, 'adminIndex']);
            Route::post('/', [ActivityController::class, 'store']);
            Route::get('{id}', [ActivityController::class, 'show']);
            Route::put('{id}', [ActivityController::class, 'update']);
            Route::delete('{id}', [ActivityController::class, 'destroy']);
            Route::patch('{id}/toggle-status', [ActivityController::class, 'toggleStatus']);
        });
    });
});

// Fallback route for API
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'API endpoint not found'
    ], 404);
});
