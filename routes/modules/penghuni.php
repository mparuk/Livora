<?php

use App\Http\Controllers\PlaceholderModuleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    Route::get('/kamar-saya', fn (Request $request) =>
        app(PlaceholderModuleController::class)->index($request, 'penghuni', 'kamar-saya')
    )->name('room');

    $modules = [
        'invoices' => 'Tagihan',
        'payments' => 'Pembayaran',
        'complaints' => 'Keluhan',
        'announcements' => 'Pengumuman',
    ];

    foreach ($modules as $module => $label) {
        Route::get("/{$module}", fn (Request $request) =>
            app(PlaceholderModuleController::class)->index($request, 'penghuni', $module)
        )->name("{$module}.index");

        Route::get("/{$module}/create", fn (Request $request) =>
            app(PlaceholderModuleController::class)->create($request, 'penghuni', $module)
        )->name("{$module}.create");

        Route::post("/{$module}", fn (Request $request) =>
            app(PlaceholderModuleController::class)->store($request, 'penghuni', $module)
        )->name("{$module}.store");

        Route::get("/{$module}/{id}", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->show($request, 'penghuni', $module, $id)
        )->name("{$module}.show");

        Route::get("/{$module}/{id}/edit", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->edit($request, 'penghuni', $module, $id)
        )->name("{$module}.edit");

        Route::put("/{$module}/{id}", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->update($request, 'penghuni', $module, $id)
        )->name("{$module}.update");

        Route::delete("/{$module}/{id}", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->destroy($request, 'penghuni', $module, $id)
        )->name("{$module}.destroy");
    }
});
