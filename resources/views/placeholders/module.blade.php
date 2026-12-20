@php
    $titles = [
        'tenants' => 'Penghuni',
        'rooms' => 'Kamar',
        'facilities' => 'Fasilitas',
        'leases' => 'Sewa',
        'invoices' => 'Tagihan',
        'payments' => 'Pembayaran',
        'expenses' => 'Pengeluaran',
        'complaints' => 'Keluhan',
        'announcements' => 'Pengumuman',
        'kamar-saya' => 'Kamar Saya',
    ];
    $title = $titles[$module] ?? ucwords(str_replace('-', ' ', $module));
@endphp

<x-app-layout>
    <x-slot name="header">
        <h1 class="truncate text-lg font-bold text-slate-900 sm:text-xl">{{ $title }} <span class="font-normal text-slate-400">/ {{ $action }}</span></h1>
    </x-slot>

    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-500">{{ $role === 'admin' ? 'Modul administrasi' : 'Modul penghuni' }}</p>
            </div>
            @if(in_array($action, ['Daftar']) && $role === 'admin')
                <a href="{{ url()->current() }}/create" class="btn-primary">Tambah {{ $title }}</a>
            @endif
        </div>

        @if(in_array($action, ['Tambah', 'Edit']))
            @php
                $formAction = $action === 'Tambah'
                    ? \Illuminate\Support\Str::before(url()->current(), '/create')
                    : \Illuminate\Support\Str::before(url()->current(), '/edit');
            @endphp
            <form method="POST" action="{{ $formAction }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                @csrf
                @if($action === 'Edit') @method('PUT') @endif
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-field name="name" label="Nama" required placeholder="Masukkan nama" />
                    <x-form-field name="status" label="Status" type="select" required>
                        <option value="">Pilih status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak aktif</option>
                    </x-form-field>
                    <x-form-field name="description" label="Keterangan" type="textarea" placeholder="Tambahkan keterangan" class="sm:col-span-2" />
                </div>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route($role === 'admin' ? 'admin.dashboard' : 'penghuni.dashboard') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        @else
            <x-data-table :headers="['Nama', 'Status', 'Tanggal', 'Aksi']">
                <tr>
                    <td class="px-4 py-4 text-sm font-semibold text-slate-900">Contoh {{ $title }}</td>
                    <td class="px-4 py-4">
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Aktif</span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-500">{{ now()->format('d M Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                        <button type="button" class="font-semibold text-indigo-600 hover:text-indigo-800">Detail</button>
                    </td>
                </tr>
            </x-data-table>
            <x-pagination />
        @endif
    </div>
</x-app-layout>
