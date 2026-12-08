<?php

use App\Http\Controllers\Admin\EpisodeSourceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\StreamController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register/{token}', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/{token}', [AuthController::class, 'register'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [CatalogController::class, 'index'])->name('home');
    Route::get('/anime/{anime}', [CatalogController::class, 'show'])->name('anime.show');
    Route::post('/anime/{anime}/bookmark', [LibraryController::class, 'toggle'])->name('bookmark.toggle');
    Route::post('/anime/{anime}/episode-sources', [EpisodeSourceController::class, 'store'])->name('admin.episode-sources.store');
    Route::get('/library', [LibraryController::class, 'index'])->name('library');
    Route::get('/watch/{episode}', [PlayerController::class, 'show'])->name('watch');
    Route::put('/watch/{episode}/progress', [PlayerController::class, 'progress'])->name('watch.progress');
    Route::get('/stream/{episode}', StreamController::class)->name('stream');
});
