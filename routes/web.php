<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\StudentCalendarController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan', [ScanController::class, 'store'])->name('scan.store');
    Route::post('/students/{student}/pay-now', [ScanController::class, 'payNow'])->name('students.pay-now');

    Route::get('/students/{student}/qr', [StudentController::class, 'qr'])->name('students.qr');
    Route::resource('students', StudentController::class)->except('destroy');

    Route::middleware('can:super-admin')->group(function () {
        Route::get('/account/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/account/password', [PasswordController::class, 'update'])->name('password.update');

        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::post('/students/{student}/attendance', [StudentCalendarController::class, 'markAttended'])->name('students.attendance.store');
        Route::delete('/students/{student}/attendance', [StudentCalendarController::class, 'markNotAttended'])->name('students.attendance.destroy');
        Route::post('/students/{student}/payments', [StudentCalendarController::class, 'markPaid'])->name('students.payments.store');
        Route::delete('/students/{student}/payments', [StudentCalendarController::class, 'markUnpaid'])->name('students.payments.destroy');

        Route::resource('batches', BatchController::class)->only(['index', 'store', 'destroy']);

        Route::post('/admins/{admin}/reset-password', [AdminController::class, 'resetPassword'])->name('admins.reset-password');
        Route::resource('admins', AdminController::class);
    });
});
