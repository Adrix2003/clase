<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get("/articles",[ArticleController::class, "index"] );

Route::get("/article",[ArticleController::class, "view"] );

Route::post("/article/store", [ArticleController::class, "store"])->name('article.store')->middleware(['log.request']);


Route::get('/posts', [PostController::class, 'index',]);
Route::post('/posts', [PostController::class, 'store']);
