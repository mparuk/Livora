<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-900 sm:text-xl">Ubah Data Penghuni</h1>
    </x-slot>

    <div class="space-y-5">
        <p class="text-sm text-slate-500">Perbarui akun dan profil {{ $tenant->user->name }}.</p>
        @include('admin.tenants._form', ['tenant' => $tenant])
    </div>
</x-app-layout>
