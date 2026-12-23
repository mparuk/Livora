<?php

use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/invoices', function () {
    return view('admin.invoices');
})->name('admin.invoices');

Route::get('/tenant/invoices', function () {
    return view('tenant.invoices');
})->name('tenant.invoices');

Route::get('/receipts/payment', function () {
    return view('receipts.payment');
})->name('receipts.payment');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

foreach (glob(base_path('routes/modules/*.php')) as $file) {
    require $file;
}

