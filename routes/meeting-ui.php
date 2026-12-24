<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/meeting-ui', '/meeting-ui/login')->name('meeting-ui');

Route::get('/meeting-ui/login', [AuthenticatedSessionController::class, 'createLogin'])
    ->name('meeting-ui.login');
Route::post('/meeting-ui/login', [AuthenticatedSessionController::class, 'storeLogin'])
    ->middleware('throttle:login')
    ->name('meeting-ui.login.store');

Route::get('/meeting-ui/admin/login', [AuthenticatedSessionController::class, 'createAdmin'])
    ->name('meeting-ui.admin.login');
Route::post('/meeting-ui/admin/login', [AuthenticatedSessionController::class, 'storeAdmin'])
    ->middleware('throttle:login')
    ->name('meeting-ui.admin.login.store');
Route::get('/meeting-ui/user/login', [AuthenticatedSessionController::class, 'createUser'])
    ->name('meeting-ui.user.login');
Route::post('/meeting-ui/user/login', [AuthenticatedSessionController::class, 'storeUser'])
    ->middleware('throttle:login')
    ->name('meeting-ui.user.login.store');
Route::get('/meeting-ui/user/register', [RegisteredUserController::class, 'create'])
    ->name('meeting-ui.user.register');
Route::post('/meeting-ui/user/register', [RegisteredUserController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('meeting-ui.user.register.store');

Route::middleware('auth')->group(function () {
    Route::post('/meeting-ui/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('meeting-ui.logout');

    Route::prefix('/meeting-ui/admin')
        ->name('meeting-ui.admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('/rooms', [RoomController::class, 'adminIndex'])->name('rooms.index');
            Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
            Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
            Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
            Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
            Route::patch('/rooms/{room}/deactivate', [RoomController::class, 'deactivate'])->name('rooms.deactivate');

            Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
            Route::post('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
            Route::post('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');

            Route::get('/schedules', [ScheduleController::class, 'adminIndex'])->name('schedules.index');
            Route::get('/schedules/{booking}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
            Route::put('/schedules/{booking}', [ScheduleController::class, 'update'])->name('schedules.update');
        });

    Route::prefix('/meeting-ui/user')
        ->name('meeting-ui.user.')
        ->middleware('role:user')
        ->group(function () {
            Route::get('/dashboard', UserDashboardController::class)->name('dashboard');
            Route::get('/rooms', [RoomController::class, 'userIndex'])->name('rooms.index');
            Route::get('/rooms/{room}', [RoomController::class, 'userShow'])->name('rooms.show');
            Route::get('/schedules', [ScheduleController::class, 'userIndex'])->name('schedules.index');
            Route::get('/bookings', [UserBookingController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/create', [UserBookingController::class, 'create'])->name('bookings.create');
            Route::post('/bookings', [UserBookingController::class, 'store'])->name('bookings.store');
            Route::get('/bookings/{booking}', [UserBookingController::class, 'show'])->name('bookings.show');
        });
});
