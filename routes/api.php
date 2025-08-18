<?php

use App\Http\Controllers\api\AiRequestController;
use App\Http\Controllers\api\AppDashboardController;
use App\Http\Controllers\api\ArticleController;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\HistoryController;
use Illuminate\Support\Facades\Route;

//Auth
Route::post('login-with-google', [AuthController::class, 'loginWithGoogleToken']);
Route::post('login-test', [AuthController::class, 'login']);

//ath user route
Route::middleware('auth:sanctum')->group(function () {
    Route::post('check-is-ai',[AiRequestController::class, 'checkAiOrNot']);
    Route::get('history',[AiRequestController::class, 'history']);
    Route::get('profile',[AuthController::class, 'profile']);
    Route::post('update-profile',[AuthController::class, 'updateProfile']);
    Route::get('get-last-history',[HistoryController::class, 'lastHistory']);
});


// public Route for everyone
Route::get('article',[ArticleController::class, 'index']);
Route::get('app-dashboard-data',[AppDashboardController::class, 'index']);
