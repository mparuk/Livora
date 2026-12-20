<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-900 sm:text-xl">Tambah Penghuni</h1>
    </x-slot>

    <div class="space-y-5">
        <p class="text-sm text-slate-500">Akun login dan profil penghuni akan dibuat bersamaan.</p>
        @include('admin.tenants._form', ['tenant' => null])
    </div>
</x-app-layout>
