<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('homepage');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AdminController::class, 'password'])->name('password');
    Route::put('/change-password', [AdminController::class, 'updatePassword'])->name('password.update');

    Route::get('/settings/general', [AdminController::class, 'generalSettings'])->name('settings.general');
    Route::put('/settings/general', [AdminController::class, 'updateGeneralSettings'])->name('settings.general.update');

    Route::get('/settings/email', [AdminController::class, 'emailSettings'])->name('settings.email');
    Route::put('/settings/email', [AdminController::class, 'updateEmailSettings'])->name('settings.email.update');
    Route::post('/settings/email/test', [AdminController::class, 'sendTestEmail'])->name('settings.email.test');

    Route::get('/settings/sms', [AdminController::class, 'smsSettings'])->name('settings.sms');
    Route::put('/settings/sms', [AdminController::class, 'updateSmsSettings'])->name('settings.sms.update');
    Route::post('/settings/sms/test', [AdminController::class, 'sendTestSms'])->name('settings.sms.test');

    Route::get('/settings/dgepay', [AdminController::class, 'dgepaySettings'])->name('settings.dgepay');
    Route::put('/settings/dgepay', [AdminController::class, 'updateDgepaySettings'])->name('settings.dgepay.update');
});

Route::middleware('auth')->prefix('school')->name('school.')->group(function () {
    Route::get('/', fn () => 'School Dashboard (/school) — Logged in as: ' . auth()->user()->name)->name('dashboard');
});

Route::middleware('auth')->prefix('parent')->name('parent.')->group(function () {
    Route::get('/', fn () => 'Parent Dashboard (/parent) — Logged in as: ' . auth()->user()->name)->name('dashboard');
});
