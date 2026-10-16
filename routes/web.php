<?php

// use Illuminate\Auth\Events\Login;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
// use App\Models\Booking;
// use App\Models\Room;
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
    
    Route::get('/admin/home', [DashboardController::class, 'adminHome'])
    ->middleware(['auth', 'admin'])
    ->name('adminHome');

    Route::get('/admin/logout', function () {
        return view('staff.dashboard');
    });

    Route::get('/admin/schedules', [DashboardController::class, 'adminSchedules'])->name('admin.schedules');

    Route::get('/admin/bookings', [BookingController::class, 'index'])->name('bookings.index');

    
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');   
    Route::post('/rooms/{id}/book', [RoomController::class, 'book'])->name('bookings.store'); 
    Route::get('/rooms/{id}', [RoomController::class, 'show'])->where('id', '[0-9]+')->name('rooms.show'); //Wildcards stay bottom.
});

//Staff
Route::middleware(['auth', 'staff'])->group(function() {
    Route::get('/staff/home', [DashboardController::class, 'staffHome'])
    ->middleware(['auth', 'staff'])
    ->name('staffHome');

    Route::get('/staff/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/staff/schedules', [DashboardController::class, 'staffSchedules'])->name('staff.schedules');
    
});

//Authenticacions
Route::get('/', [AuthController::class, 'showLogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout'); //Onl allows logged in users

Route::get('/reset', [AuthController::class, 'showReset'])->name('showReset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->name('reset_pass');

Route::get('/forgot', [AuthController::class, 'showForgot'])->name('showForgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot_pass');
