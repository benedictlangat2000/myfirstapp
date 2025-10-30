<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScoreController;


Route::get('/', [GameController::class, 'index']);
Route::get('/question', [GameController::class, 'generateQuestion']);
Route::post('/save-score', [GameController::class, 'saveScore']);
// Guest Routes
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup.show');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Protected (authenticated) routes
Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/game', [GameController::class, 'index'])->name('game.index');
});


Route::post('/scores', [ScoreController::class, 'store']);
Route::get('/scores', [ScoreController::class, 'index']);

