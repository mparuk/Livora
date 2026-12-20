<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-900 sm:text-xl">Detail Penghuni</h1>
    </x-slot>

    <div class="space-y-5">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $tenant->user->name }}</h2>
                    <p class="mt-1 break-all text-sm text-slate-500">{{ $tenant->user->email }}</p>
                    <span class="mt-3 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $tenant->user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $tenant->user->is_active ? 'Akun aktif' : 'Akun nonaktif' }}
                    </span>
                </div>
                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="btn-primary">Ubah data</a>
            </div>

            <dl class="mt-6 grid gap-x-6 gap-y-5 border-t border-slate-100 pt-5 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Telepon</dt><dd class="mt-1 text-sm text-slate-900">{{ $tenant->user->phone ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis kelamin</dt><dd class="mt-1 text-sm text-slate-900">{{ $tenant->gender === 'male' ? 'Laki-laki' : ($tenant->gender === 'female' ? 'Perempuan' : '—') }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor identitas</dt><dd class="mt-1 text-sm text-slate-900">{{ $tenant->identity_number ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pekerjaan</dt><dd class="mt-1 text-sm text-slate-900">{{ $tenant->occupation ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat asal</dt><dd class="mt-1 whitespace-pre-line text-sm text-slate-900">{{ $tenant->origin_address ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kontak darurat</dt><dd class="mt-1 text-sm text-slate-900">{{ $tenant->emergency_name ?: '—' }}{{ $tenant->emergency_phone ? ' · '.$tenant->emergency_phone : '' }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-semibold text-slate-900">Status sewa</h2>
            @if($tenant->activeLease)
                <p class="mt-2 text-sm text-slate-700">
                    Sewa aktif · Kamar {{ $tenant->activeLease->room->number }}
                    · {{ $tenant->activeLease->start_date->format('d M Y') }}
                </p>
                <p class="mt-1 text-xs text-amber-700">Penghuni dengan sewa aktif tidak dapat dihapus.</p>
            @else
                <p class="mt-2 text-sm text-slate-500">Tidak ada sewa aktif.</p>
            @endif
        </section>

        <a href="{{ route('admin.tenants.index') }}" class="btn-secondary">Kembali ke daftar</a>
    </div>
</x-app-layout>
