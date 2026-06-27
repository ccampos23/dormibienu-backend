<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SleepRecordController;
use App\Http\Controllers\WeeklyGoalController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\StreakController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Authenticated API Routes
Route::middleware('auth:sanctum')->group(function () {
    // User Profile
    Route::get('/me', [AuthController::class, 'me']);

    // Sleep Records
    Route::get('/sleep-records', [SleepRecordController::class, 'index']);
    Route::post('/sleep-records', [SleepRecordController::class, 'store']);
    Route::post('/sleep-records/sync', [SleepRecordController::class, 'sync']);

    // Weekly Goals
    Route::get('/weekly-goals/current', [WeeklyGoalController::class, 'current']);
    Route::post('/weekly-goals', [WeeklyGoalController::class, 'store']);
    Route::post('/weekly-goals/sync', [WeeklyGoalController::class, 'sync']);

    // Achievements
    Route::get('/achievements', [AchievementController::class, 'index']);
    Route::post('/achievements/unlock', [AchievementController::class, 'unlock']);
    Route::post('/achievements/sync', [AchievementController::class, 'sync']);

    // Streaks
    Route::get('/streaks', [StreakController::class, 'show']);
    Route::post('/streaks', [StreakController::class, 'store']);
});
