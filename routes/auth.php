<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
// use App\Http\Controllers\Auth\EmailVerificationNotificationController;
// use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
// use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Auth routes (HARUS di-include di dalam grup Route::prefix('{vendor}'))
|--------------------------------------------------------------------------
| Catatan:
| - Jangan pakai leading slash pada path (pakai 'login', bukan '/login')
| - File ini TIDAK boleh di-include di luar grup {vendor}
| - WAJIB pakai guard spesifik: guest:web dan auth:web (TENANT = web)
*/

Route::middleware('guest:web')->group(function () {

    // (Optional) matikan register (kalau perlu aktifkan ulang controller-nya)
    Route::get('register', function () {
        return redirect()->back();
    })->name('register');

    // Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.post');

    // Forgot / Reset password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth:web')->group(function () {



    // Confirm password
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Ganti password
    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Logout (POST)
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
