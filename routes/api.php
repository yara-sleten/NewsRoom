<?php

use App\Http\Controllers\Api\ArticleController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AttachmentController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| V1 API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')
    ->middleware(['auth:sanctum', 'throttle:api'])
    ->group(function () {

        Route::apiResource('articles', ArticleController::class);

        Route::apiResource('tags', TagController::class);

        Route::apiResource('comments', CommentController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('attachments', AttachmentController::class);

        Route::get('dashboard', [DashboardController::class, 'index']);
    });

/*
|--------------------------------------------------------------------------
| V2 API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v2')
    ->middleware(['auth:sanctum', 'throttle:api'])
    ->group(function () {

        Route::get('articles', [ArticleController::class, 'indexV2']);

    });