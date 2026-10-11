<?php

// use Illuminate\Auth\Events\Login;

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.dashboard');
})->name('home');

//Authenticacions
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/reset', [AuthController::class, 'showReset'])->name('reset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->name('reset_pass');

Route::get('/forgot', [AuthController::class, 'showForgot'])->name('forgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot_pass');
