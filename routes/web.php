<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/gallery');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Profile Routes
Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/settings/profile', [ProfileController::class, 'edit'])->middleware('auth');
Route::put('/settings/profile', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

// Gallery Routes
Route::get('/gallery', [FotoController::class, 'index'])->name('gallery.index');
Route::get('/gallery/create', [FotoController::class, 'create'])->middleware('auth');
Route::post('/gallery', [FotoController::class, 'store'])->middleware('auth');
Route::get('/gallery/{id}', [FotoController::class, 'show'])->name('gallery.show');
Route::get('/gallery/{id}/edit', [FotoController::class, 'edit'])->middleware('auth');
Route::put('/gallery/{id}', [FotoController::class, 'update'])->middleware('auth');
Route::delete('/gallery/{id}', [FotoController::class, 'destroy'])->middleware('auth');

// Album Routes
Route::resource('albums', AlbumController::class)->middleware('auth');

// Comment Routes
Route::post('/komentar', [KomentarController::class, 'store'])->middleware('auth');
Route::delete('/komentar/{id}', [KomentarController::class, 'destroy'])->middleware('auth');

// Like Routes
Route::post('/like', [LikeController::class, 'toggle'])->middleware('auth');
