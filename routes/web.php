<?php

// use Illuminate\Auth\Events\Login;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// Testing middleware thingy :D (works)
// Route::get('/test-admin', function () {
//     return 'You are an admin.';
// })->middleware(['auth', 'admin']);

// Route::get('/test-staff', function () {
//     return 'You are staff.';
// })->middleware(['auth', 'staff']);

//Admin
Route::middleware(['auth', 'admin'])->group(function() {
    
    Route::get('/admin/home', function () {
        return view('admin.dashboard', [
            'rooms' => \App\Models\Room::all(),
        ]);
        // return 'You are an admin';
    })->name('adminHome');  

    Route::post('/rooms/{id}/book', function ($id) {
        dd(request()->all(), $id);
    })->name('bookings.store'); 

    Route::get('/rooms/{id}', [RoomController::class, 'show'])->where('id', '[0-9]+')->name('rooms.show'); //Wildcards stay bottom.
});

//Staff
Route::middleware(['auth', 'staff'])->group(function() {
    Route::get('/staff/home', function () {
        return view('staff.dashboard');
    })->name('staffHome');   
});

//Authenticacions
Route::get('/', [AuthController::class, 'showLogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout'); //Onlt allows logged in users

Route::get('/reset', [AuthController::class, 'showReset'])->name('showReset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->name('reset_pass');

Route::get('/forgot', [AuthController::class, 'showForgot'])->name('showForgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot_pass');
