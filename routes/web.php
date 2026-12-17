<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/invoices', function () {
    return view('admin.invoices');
})->name('admin.invoices');
