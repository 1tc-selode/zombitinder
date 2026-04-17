<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SwipeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Profiles
    Route::get('/profile',        [ProfileController::class, 'show']);
    Route::post('/profile',       [ProfileController::class, 'store']);
    Route::get('/profiles',       [ProfileController::class, 'index']);

    // Swipes
    Route::post('/swipe',         [SwipeController::class, 'swipe']);

    // Matches
    Route::get('/matches',        [MatchController::class, 'index']);

    // Messages
    Route::get('/matches/{matchId}/messages',  [MessageController::class, 'index']);
    Route::post('/matches/{matchId}/messages', [MessageController::class, 'store']);

    // Events
    Route::post('/events/eat',    [EventController::class, 'eat']);
});
