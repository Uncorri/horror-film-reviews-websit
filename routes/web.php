<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FilmsController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FilmsController::class, 'getList'])->name('home');
Route::get('/about', [PagesController::class, 'about'])->name('about');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/films/create', [FilmsController::class, 'create'])->name('film.create');
    Route::post('/films', [FilmsController::class, 'store'])->name('film.store');
    Route::get('/films/{id}/edit', [FilmsController::class, 'edit'])->name('film.edit');
    Route::patch('/films/{id}', [FilmsController::class, 'update'])->name('film.update');
    Route::delete('/films/{id}', [FilmsController::class, 'destroy'])->name('film.destroy');
    Route::delete('/reviews/{id}', [FilmsController::class, 'destroyReview'])->name('review.destroy');
    Route::post('/films/{id}/review', [FilmsController::class, 'storeReview'])->name('film.review.store');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::get('/films/{id}', [FilmsController::class, 'show'])->name('film.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
