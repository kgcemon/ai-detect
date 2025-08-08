<?php

use App\Http\Controllers\AiRequestController;
use App\Http\Controllers\api\AuthController;
use Illuminate\Support\Facades\Route;


Route::post('login-with-google', [AuthController::class, 'loginWithGoogleToken']);
Route::post('login-test', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('check-is-ai',[AiRequestController::class, 'checkAiOrNot']);
    Route::get('history',[AiRequestController::class, 'history']);
});
