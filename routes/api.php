<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Comment\CommentController;
use App\Http\Controllers\Post\PostController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);


Route::middleware('auth:sanctum')->group(function(){
    Route::get('/get-post/{id}', [PostController::class, 'getPost']);
    Route::get('/get-all-post', [PostController::class, 'getAllPost']);
    Route::post('/add-post', [PostController::class, 'addPost']);
    Route::put('/update-post/{id}', [PostController::class, 'UpdatePost']);
    Route::delete('/delete-post/{id}', [PostController::class, 'DeletePost']);



    // Comment
    
    Route::get('/comment/{id}', [CommentController::class, 'getComment']);
    Route::post('/add-comment', [CommentController::class, 'addComment']);
    Route::put('/update-comment/{id}', [CommentController::class, 'Update']);
    Route::delete('/delete-comment/{id}', [CommentController::class, 'deleteComment']);


    Route::post('/add-like', [PostController::class, 'addLike']);

});