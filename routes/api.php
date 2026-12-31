<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\PostController;
use Illuminate\Support\Facades\Route;

/*
| All routes here start with /api (set by Laravel), then /v1.
*/

Route::prefix('v1')->group(function () {

    // ---------- Authentication ----------
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

        Route::middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    // ---------- Public ----------
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('posts', [PostController::class, 'index']);
    Route::get('posts/{id}', [PostController::class, 'show'])->whereNumber('id');

    // ---------- JWT protected ----------
    Route::middleware('auth:api')->group(function () {
        Route::post('posts', [PostController::class, 'store']);
        Route::match(['put', 'patch'], 'posts/{id}', [PostController::class, 'update'])->whereNumber('id');
        Route::delete('posts/{id}', [PostController::class, 'destroy'])->whereNumber('id');

        Route::post('posts/{id}/comments', [CommentController::class, 'store'])->whereNumber('id');
        Route::delete('comments/{id}', [CommentController::class, 'destroy'])->whereNumber('id');
    });

});
