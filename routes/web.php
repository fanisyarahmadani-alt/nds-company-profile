<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC FRONT-FACING ROUTES (Bisa Diakses Siapa Saja)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/portfolios', [PortfolioController::class, 'index'])->name('portfolios.index');
Route::get('/portfolios/{slug}', [PortfolioController::class, 'show'])->name('portfolios.show');

Route::post('/inquiries', [InquiryController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('inquiries.store');

/*
|--------------------------------------------------------------------------
| 2. GUEST AUTHENTICATION ROUTES (Hanya Untuk yang Belum Login)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| 3. PROTECTED ADMIN PANEL ROUTES (Wajib Login / Middleware 'auth')
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Administrator
    Route::get('/profile', [DashboardController::class, 'editProfile'])->name('profile');

    // Pemrosesan Ganti Password
    Route::post('/profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password');

    // Resource Routes untuk CRUD Layanan & Portofolio (tanpa method show)
    Route::resource('services', AdminServiceController::class)->except(['show']);
    Route::resource('portfolios', AdminPortfolioController::class)->except(['show']);

    // Manajemen Kotak Masuk (Inquiries)
    Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
    Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

    // Pengaturan Global Profil Perusahaan
    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // CRUD Kategori
    Route::resource('categories', CategoryController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});