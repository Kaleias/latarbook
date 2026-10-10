<?php

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('authentication.login');
})->name('login');

Route::get('/forgotpassword', function () {
    return view('authentication.index');
})->name('forgot_pass');

Route::get('/', function () {
    return view('admin.dashboard');
})->name('home');
