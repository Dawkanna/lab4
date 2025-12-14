<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShowMessageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PostCommentController;
use App\Http\Controllers\ServiceController;


Route::get('/product', [ProductController::class, 'index']);


Route::get('/single', ShowMessageController::class);


Route::get('/admin', [AdminController::class, 'dashboard'])
    ->middleware('role');
Route::get('/admin/profile', [AdminController::class, 'profile']);


Route::get('/accessdenied', function () {
    return "ACCESS DENIED!";
});

Route::resource('posts', PostController::class);

Route::resources([
    'articles' => ArticleController::class,
    'reviews' => ReviewController::class,
]);
Route::resource('customers', CustomerController::class)
        ->only(['index', 'show']);

Route::resource('posts.comments', PostCommentController::class);
Route::get('/service', [ServiceController::class, 'index']);