<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\KmidController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RecruitmentOpeningController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Beranda Company Profile
Route::get('/', [KmidController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    // Login SSO Google
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::get('/rekrutmen', [RecruitmentOpeningController::class, 'index'])
    ->name('recruitment-openings.index');

Route::post('/rekrutmen/{opening}/lamar', [ApplicationController::class, 'store'])
    ->middleware('auth')
    ->name('applications.store');
Route::get('/lamaran/cv/{document}', [ApplicationController::class, 'downloadCv'])
    ->middleware('signed')
    ->name('applications.cv.download');

// Dashboard Admin - CRUD Manajemen User & Role
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [UserController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [UserController::class, 'index']);
    Route::resource('admin/users', UserController::class, ['as' => 'admin']);
    Route::resource('admin/recruitment-openings', RecruitmentOpeningController::class, ['as' => 'admin'])
        ->except(['index', 'show']);
});

// Modul Penerimaan Member Baru & Member Catalog
Route::get('/member', [MemberController::class, 'index'])->name('member.index');
Route::get('/member/terbaru', [MemberController::class, 'terbaru'])->name('member.terbaru');
Route::get('/penerimaan-member', [MemberController::class, 'index'])->name('penerimaan.index');
