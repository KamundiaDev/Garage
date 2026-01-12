<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceJobController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('customers', CustomerController::class)->middleware('auth');
Route::resource('services', ServiceController::class)->middleware(['auth','role:admin,service']);
Route::resource('products', ProductController::class)->middleware(['auth','role:admin,shop']);
Route::resource('service-jobs', ServiceJobController::class)->middleware(['auth']);
Route::post('/service-jobs/{serviceJob}/generate-invoice', [InvoiceController::class, 'store'])
    ->name('service-jobs.generate-invoice')
    ->middleware(['auth']);
Route::resource('invoices', InvoiceController::class)->middleware('auth');



require __DIR__.'/auth.php';
