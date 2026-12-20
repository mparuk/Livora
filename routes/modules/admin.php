<?php

use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\PlaceholderModuleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    $modules = [
        'rooms' => 'Kamar',
        'facilities' => 'Fasilitas',
        'leases' => 'Sewa',
        'invoices' => 'Tagihan',
        'payments' => 'Pembayaran',
        'expenses' => 'Pengeluaran',
        'complaints' => 'Keluhan',
        'announcements' => 'Pengumuman',
    ];

    foreach ($modules as $module => $label) {
        Route::get("/{$module}", fn (Request $request) =>
            app(PlaceholderModuleController::class)->index($request, 'admin', $module)
        )->name("{$module}.index");

        Route::get("/{$module}/create", fn (Request $request) =>
            app(PlaceholderModuleController::class)->create($request, 'admin', $module)
        )->name("{$module}.create");

        Route::post("/{$module}", fn (Request $request) =>
            app(PlaceholderModuleController::class)->store($request, 'admin', $module)
        )->name("{$module}.store");

        Route::get("/{$module}/{id}", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->show($request, 'admin', $module, $id)
        )->name("{$module}.show");

        Route::get("/{$module}/{id}/edit", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->edit($request, 'admin', $module, $id)
        )->name("{$module}.edit");

        Route::put("/{$module}/{id}", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->update($request, 'admin', $module, $id)
        )->name("{$module}.update");

        Route::delete("/{$module}/{id}", fn (Request $request, string $id) =>
            app(PlaceholderModuleController::class)->destroy($request, 'admin', $module, $id)
        )->name("{$module}.destroy");
    }

    Route::resource('tenants', TenantController::class);
});
