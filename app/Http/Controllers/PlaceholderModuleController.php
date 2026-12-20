<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceholderModuleController extends Controller
{
    public function index(Request $request, string $role, string $module): View
    {
        return view('placeholders.module', [
            'role' => $role,
            'module' => $module,
            'action' => 'Daftar',
        ]);
    }

    public function create(Request $request, string $role, string $module): View
    {
        return view('placeholders.module', [
            'role' => $role,
            'module' => $module,
            'action' => 'Tambah',
        ]);
    }

    public function show(Request $request, string $role, string $module, string $id): View
    {
        return view('placeholders.module', [
            'role' => $role,
            'module' => $module,
            'action' => 'Detail',
        ]);
    }

    public function edit(Request $request, string $role, string $module, string $id): View
    {
        return view('placeholders.module', [
            'role' => $role,
            'module' => $module,
            'action' => 'Edit',
        ]);
    }

    public function store(Request $request, string $role, string $module): RedirectResponse
    {
        return back()->with('success', "Data {$module} berhasil disiapkan untuk disimpan.");
    }

    public function update(Request $request, string $role, string $module, string $id): RedirectResponse
    {
        return back()->with('success', "Data {$module} berhasil diperbarui.");
    }

    public function destroy(Request $request, string $role, string $module, string $id): RedirectResponse
    {
        return back()->with('success', "Data {$module} berhasil dihapus.");
    }
}
