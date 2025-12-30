<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* LOGIN */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

/* DASHBOARD (CRUD in one page) */
Route::get('/dashboard', [ArticleController::class, 'dashboard'])->middleware('auth');
Route::post('/articles', [ArticleController::class, 'store'])->middleware('auth');
Route::put('/articles/{id}', [ArticleController::class, 'update'])->middleware('auth');
Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->middleware('auth');

/* PUBLIC */
Route::get('/', [ArticleController::class, 'index']);
Route::get('/articles/{id}', [ArticleController::class, 'show']);