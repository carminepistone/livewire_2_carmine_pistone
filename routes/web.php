<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PublicController;
use \App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;






Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



Route::get('/', [PublicController::class, 'homepage' ])->name('homepage');
// Route::get('/posts', [PublicController::class, 'posts' ] )->name('posts');
// Route::get('/posts/detail/{name}', [PublicController::class, 'postsDetail' ])->name('postsDetail');


Route::get('/create', [ArticleController::class, 'create'])->name('article.create')->middleware('auth');
Route::get('/edit/{article}', [ArticleController::class, 'edit'])->name('article.edit')->middleware('auth');
Route::get('/show/{article}', [ArticleController::class, 'show'])->name('article.show');


