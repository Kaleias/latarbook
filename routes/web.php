<?php

// use Illuminate\Auth\Events\Login;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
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
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function() {
    
    Route::get('/logout', function () {
        return view('staff.dashboard');
    });

    Route::get('/home', [DashboardController::class, 'adminHome'])->name('adminHome');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/schedules', [DashboardController::class, 'adminSchedules'])->name('admin.schedules');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    //Wildcards stay bottom.
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');   
    Route::post('/rooms/{id}/book', [RoomController::class, 'book'])->name('bookings.store'); 
    Route::get('/rooms/{id}', [RoomController::class, 'show'])->where('id', '[0-9]+')->name('rooms.show'); 
    });

//Staff
Route::middleware(['auth', 'staff'])->prefix('staff')->group(function() {
    Route::get('/reports', [ReportController::class, 'index'])->name('staff.reports.index');
    Route::get('/home', [DashboardController::class, 'staffHome'])->name('staffHome');
    Route::get('/reports', [ReportController::class, 'index'])->name('staff.reports.index');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/schedules', [DashboardController::class, 'staffSchedules'])->name('staff.schedules');
});

//Authenticacions
Route::get('/', [AuthController::class, 'showLogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout'); //Onl allows logged in users

Route::get('/reset', [AuthController::class, 'showReset'])->name('showReset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->name('reset_pass');

Route::get('/forgot', [AuthController::class, 'showForgot'])->name('showForgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot_pass');
