<?php

use Illuminate\Support\Facades\Route;

// SEMENTARA

Route::get('/admin/dashboard', fn () => view('placeholders.dashboard', ['role' => 'admin']))->name('admin.dashboard');
Route::get('/penghuni/dashboard', fn () => view('placeholders.dashboard', ['role' => 'penghuni']))->name('penghuni.dashboard');
