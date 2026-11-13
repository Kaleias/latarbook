<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// API Routes (Public)
Route::post('/api/check-booking', [BookingController::class, 'checkBookingConflict']);

// Testing middleware thingy :D (works)
// Route::get('/test-admin', function () {
//     return 'You are an admin.';
// })->middleware(['auth', 'admin']);

// Route::get('/test-staff', function () {
//     return 'You are staff.';
// })->middleware(['auth', 'staff']);

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function() {
    Route::get('/home', [DashboardController::class, 'adminHome'])->name('adminHome');
    Route::get('/schedules', [DashboardController::class, 'adminSchedules'])->name('admin.schedules');
    
    Route::get('/bookings', [BookingController::class, 'index'])->name('admin.bookings.index');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('admin.bookings.destroy');
    
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');

    Route::get('/admin/requests', [BookingController::class, 'requestsIndex'])->name('admin.requests.index');
    Route::post('/admin/requests/{id}/action', [BookingController::class, 'processRequest'])->name('admin.requests.action');
    
    Route::post('/rooms/{id}/book', [RoomController::class, 'book'])->name('bookings.store'); 
    Route::put('/admin/bookings/{id}', [BookingController::class, 'update'])->name('admin.bookings.update');

    Route::post('/admin/requests/{id}/approve', [BookingController::class, 'approveRequest'])->name('admin.requests.approve');
});

// Staff Routes
Route::middleware(['auth', 'staff'])->prefix('staff')->group(function() {
    Route::get('/schedules', [DashboardController::class, 'staffSchedules'])->name('staff.schedules');
    Route::get('/staff/rooms', [DashboardController::class, 'staffRooms'])->name('staff.rooms');
    
    Route::get('/bookings', [BookingController::class, 'index'])->name('staff.bookings.index'); 
    
    Route::get('/reports', [ReportController::class, 'index'])->name('staff.reports.index');

    Route::post('/staff/rooms/request', [RoomController::class, 'requestBooking'])->name('rooms.request');
});

// Shared Authed Routes (Account Settings & etc )
Route::middleware(['auth'])->group(function () {
    Route::get('/account', [ProfileController::class, 'index'])->name('account.index');
    Route::post('/account/create', [ProfileController::class, 'store'])->name('account.store');
    Route::post('/account/password', [ProfileController::class, 'updatePassword'])->name('account.password');
    Route::post('/account/settings', [ProfileController::class, 'updateSettings'])->name('account.settings');
    Route::post('/account/profile', [ProfileController::class, 'updateProfile'])->name('account.profile');
    Route::post('/rooms/request', [RoomController::class, 'requestBooking'])->name('rooms.request');
    Route::put('/account/{id}', [ProfileController::class, 'updateUser'])->name('account.update');
    Route::delete('/account/{id}', [ProfileController::class, 'destroy'])->name('account.destroy');
    Route::get('/reports/{id}/download', [ReportController::class, 'download'])->name('reports.download');
});

// Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout'); 
Route::get('/reset', [AuthController::class, 'showReset'])->name('showReset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->name('reset_pass');
Route::get('/forgot', [AuthController::class, 'showForgot'])->name('showForgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot_pass');