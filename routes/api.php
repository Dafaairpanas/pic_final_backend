<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);


Route::post('/jobs/{job}/apply', [ApplicationController::class, 'apply']);
Route::get('/jobs/{job}/applications', [ApplicationController::class, 'jobApplications']);
Route::get('/applications/my', [ApplicationController::class, 'myApplications']);

Route::post('/applications/{application}/accept', [ApplicationController::class, 'accept']);
Route::post('/applications/{application}/reject', [ApplicationController::class, 'reject']);


Route::post('/reviews', [ReviewController::class, 'store']);
Route::get('/users/{user}/reviews', [ReviewController::class, 'userReviews']);



Route::get('/notifications', [NotificationController::class, 'index']);
Route::post('/notifications', [NotificationController::class, 'store']); // (opsional, untuk testing manual)
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);


Route::get('/users/{user}', [ProfileController::class, 'show']);
Route::put('/profile', [ProfileController::class, 'update']); // (opsional: update profil sendiri)

});
