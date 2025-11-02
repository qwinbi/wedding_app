<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Guest\BookingController as GuestBookingController;
use App\Http\Controllers\Guest\DashboardController as GuestDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [GuestDashboardController::class, 'index'])->name('guest.dashboard');
    Route::get('/gallery', [GuestDashboardController::class, 'gallery'])->name('guest.gallery');
    Route::get('/packages', [GuestDashboardController::class, 'packages'])->name('guest.packages');
    Route::get('/about', [GuestDashboardController::class, 'about'])->name('guest.about');
    Route::get('/search', [GuestDashboardController::class, 'search'])->name('guest.search');
    
    // Guest Booking Routes
    Route::get('/bookings/create', [GuestBookingController::class, 'create'])->name('guest.bookings.create');
    Route::post('/bookings', [GuestBookingController::class, 'store'])->name('guest.bookings.store');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/search', [AdminController::class, 'search'])->name('admin.search');
    
    // Resource Routes
    Route::resource('photos', PhotoController::class)->except(['show']);
    Route::resource('bookings', AdminBookingController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('packages', PackageController::class);
    
    // PDF Export
    Route::get('/bookings/{booking}/export-pdf', [AdminBookingController::class, 'exportPdf'])->name('admin.bookings.export-pdf');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';