<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('placeholders.dashboard', ['role' => 'admin']);
    })->name('admin.dashboard');

    Route::get('/penghuni/dashboard', function () {
        abort_unless(auth()->user()->isPenghuni(), 403);

        return view('placeholders.dashboard', ['role' => 'penghuni']);
    })->name('penghuni.dashboard');
});
