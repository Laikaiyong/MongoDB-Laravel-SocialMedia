<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Auth Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth Routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

    // Post Routes
    Route::prefix('/posts')->group(function () {
        Route::get('/', [PostController::class, 'index']);
        Route::post('/', [PostController::class, 'create']);
        Route::get('/search', [PostController::class, 'search']);
        Route::get('/{post}', [PostController::class, 'show']);
        Route::put('/{post}', [PostController::class, 'update']);
        Route::delete('/{post}', [PostController::class, 'delete']);

        // Like Routes for Posts
        Route::post('/{post}/like', [LikeController::class, 'togglePostLike']);
        Route::get('/{post}/likes', [LikeController::class, 'getPostLikes']);

        // Comment Routes for Posts
        Route::get('/{post}/comments', [CommentController::class, 'index']);
        Route::post('/{post}/comments', [CommentController::class, 'create']);
    });

    // Comment Routes
    Route::prefix('/comments')->group(function () {
        Route::put('/{comment}', [CommentController::class, 'update']);
        Route::delete('/{comment}', [CommentController::class, 'delete']);
        Route::get('/{comment}/replies', [CommentController::class, 'getReplies']);

        // Like Routes for Comments
        Route::post('/{comment}/like', [LikeController::class, 'toggleCommentLike']);
        Route::get('/{comment}/likes', [LikeController::class, 'getCommentLikes']);
    });

    // User Routes
    Route::prefix('/users')->group(function () {
        Route::get('/search', [UserController::class, 'search']);
        Route::get('/suggestions', [UserController::class, 'getSuggestions']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::get('/{user}/posts', [UserController::class, 'getUserPosts']);
        Route::get('/{user}/followers', [UserController::class, 'getFollowers']);
        Route::get('/{user}/following', [UserController::class, 'getFollowing']);

        // Follow Routes
        Route::post('/{user}/follow', [UserController::class, 'toggleFollow']);
    });
});
