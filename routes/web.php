<?php

use App\Http\Controllers\ApiChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomManagementController;
use Illuminate\Support\Facades\Route;

// API Routes
Route::post('/api/check-booking', [BookingController::class, 'checkBookingConflict'])->middleware('auth');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/home', [DashboardController::class, 'adminHome'])->name('adminHome');
    Route::get('/schedules', [DashboardController::class, 'adminSchedules'])->name('admin.schedules');

    Route::get('/bookings', [BookingController::class, 'index'])->name('admin.bookings.index');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('admin.bookings.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::post('/requests/{id}/action', [BookingController::class, 'processRequest'])->name('admin.requests.action');

    Route::get('/requests', [BookingController::class, 'requestsIndex'])->name('admin.requests.index');

    Route::post('/rooms/{id}/book', [RoomController::class, 'book'])->name('bookings.store');
    Route::put('/bookings/{id}', [BookingController::class, 'update'])->name('admin.bookings.update');

    Route::get('/admin/rooms', [RoomManagementController::class, 'index'])->name('admin.rooms.index');
    Route::post('/admin/rooms', [RoomManagementController::class, 'store'])->name('admin.rooms.store');
    Route::put('/admin/rooms/{id}', [RoomManagementController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/admin/rooms/{id}', [RoomManagementController::class, 'destroy'])->name('admin.rooms.destroy');
});

// Staff Routes
Route::middleware(['auth', 'staff'])->prefix('staff')->group(function () {
    Route::get('/schedules', [DashboardController::class, 'staffSchedules'])->name('staff.schedules');
    Route::get('/rooms', [DashboardController::class, 'staffRooms'])->name('staff.rooms');

    Route::get('/bookings', [BookingController::class, 'index'])->name('staff.bookings.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('staff.reports.index');

    Route::post('/rooms/request', [RoomController::class, 'requestBooking'])->name('rooms.request');

    Route::get('my-requests', [BookingController::class, 'myRequests'])->name('staff.requests.index');
});

// Shared Authed Routes (Account Settings & etc )
Route::middleware(['auth'])->group(function () {
    Route::get('/account', [ProfileController::class, 'index'])->name('account.index');
    Route::post('/account/password', [ProfileController::class, 'updatePassword'])->name('account.password');
    Route::post('/account/settings', [ProfileController::class, 'updateSettings'])->name('account.settings');
    Route::post('/account/profile', [ProfileController::class, 'updateProfile'])->name('account.profile');
    // GET for normal files, POST for password-protected files
    Route::match(['get', 'post'], '/reports/{id}/download', [ReportController::class, 'download'])->name('reports.download');

    Route::post('/chat', [ApiChatController::class, 'chat'])->middleware('throttle:10,1')->name('chat');
    Route::post('/chat/clear', [ApiChatController::class, 'clear'])->name('chat.clear');

    Route::post('/notifications/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

// Admin-only Account & Department Management
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/account/create', [ProfileController::class, 'store'])->name('account.store');
    Route::put('/account/{id}', [ProfileController::class, 'updateUser'])->name('account.update');
    Route::delete('/account/{id}', [ProfileController::class, 'destroy'])->name('account.destroy');

    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
});

// Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/reset', [AuthController::class, 'showReset'])->name('showReset_pass');
Route::post('/reset', [AuthController::class, 'reset'])->middleware('throttle:password-reset')->name('reset_pass');
Route::get('/forgot', [AuthController::class, 'showForgot'])->name('showForgot_pass');
Route::post('/forgot', [AuthController::class, 'forgot'])->middleware('throttle:password-forgot')->name('forgot_pass');
