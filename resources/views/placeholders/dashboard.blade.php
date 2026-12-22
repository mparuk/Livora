<x-app-layout>
    <x-slot name="header">
        <h1 class="truncate text-lg font-bold text-slate-900 sm:text-xl">
            {{ $role === 'admin' ? 'Dashboard Admin' : 'Dashboard Penghuni' }}
        </h1>
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 p-5 text-white shadow-lg sm:p-7">
            <p class="text-sm text-indigo-100">Selamat datang kembali</p>
            <h2 class="mt-1 text-xl font-bold sm:text-2xl">{{ Auth::user()->name }}</h2>
            <p class="mt-2 max-w-xl text-sm text-indigo-100">
                {{ $role === 'admin' ? 'Kelola penghuni, kamar, keuangan, dan layanan kos dari satu tempat.' : 'Pantau tagihan, status kamar, dan layanan penghuni Anda.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($role === 'admin'
                ? [['Penghuni Aktif','24','blue'],['Kamar Terisi','18','emerald'],['Tagihan Belum Bayar','5','amber'],['Keluhan Baru','3','rose']]
                : [['Tagihan','2','amber'],['Pembayaran','8','emerald'],['Keluhan','1','rose'],['Pengumuman','4','blue']]
                as $card)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ $card[0] }}</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $card[1] }}</p>
                </div>
            @endforeach
        </div>

        <x-data-table :headers="$role === 'admin' ? ['Nama', 'Status', 'Tanggal'] : ['Keterangan', 'Status', 'Tanggal']">
            <tr>
                <td class="px-4 py-4 text-sm font-medium text-slate-900">Contoh data</td>
                <td class="px-4 py-4">
                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum diproses</span>
                </td>
                <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-500">{{ now()->format('d M Y') }}</td>
            </tr>
        </x-data-table>

        <div class="flex flex-wrap gap-3">
            @if($role === 'admin')
                <a href="{{ route('admin.tenants.index') }}" class="btn-primary">Kelola Penghuni</a>
                <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Kelola Kamar</a>
            @else
                <a href="{{ route('penghuni.invoices.index') }}" class="btn-primary">Lihat Tagihan</a>
                <a href="{{ route('penghuni.complaints.index') }}" class="btn-secondary">Buat Keluhan</a>
            @endif
        </div>
    </div>
</x-app-layout>