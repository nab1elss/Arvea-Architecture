<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\InquiryController;
use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
Route::get('/api/catalog', [InquiryController::class, 'catalog'])->name('api.catalog');

/* ==================== ADMIN ROUTES ==================== */
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::patch('/inquiries/{inquiry}', [DashboardController::class, 'updateStatus'])->name('inquiries.update');
    Route::delete('/inquiries/{inquiry}', [DashboardController::class, 'destroy'])->name('inquiries.destroy');
});
