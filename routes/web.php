<?php

// use Illuminate\Auth\Events\Login;

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('admin.dashboard');
})->name('home');

//Authenticacions
Route::get('/', [AuthController::class, 'showLogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/reset', [AuthController::class, 'showReset'])->name('showReset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->name('reset_pass');

Route::get('/forgot', [AuthController::class, 'showForgot'])->name('showForgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot_pass');
