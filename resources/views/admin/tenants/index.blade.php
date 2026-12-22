<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-900 sm:text-xl">Data Penghuni</h1>
    </x-slot>

    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">Kelola akun dan profil penghuni kos.</p>
            <a href="{{ route('admin.tenants.create') }}" class="btn-primary">Tambah penghuni</a>
        </div>

        <div class="space-y-3 sm:hidden">
            @forelse($tenants as $tenant)
                <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="truncate font-semibold text-slate-900">{{ $tenant->user->name }}</h2>
                            <p class="mt-1 break-all text-sm text-slate-500">{{ $tenant->user->email }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $tenant->user->phone ?: 'Nomor telepon belum diisi' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $tenant->user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $tenant->user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-3 border-t border-slate-100 pt-3 text-sm font-semibold">
                        <a href="{{ route('admin.tenants.show', $tenant) }}" class="text-indigo-600">Lihat</a>
                        <a href="{{ route('admin.tenants.edit', $tenant) }}" class="text-slate-600">Ubah</a>
                        <form method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}" onsubmit="return confirm('Yakin ingin menghapus penghuni ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                    Belum ada data penghuni.
                </div>
            @endforelse
        </div>

        <div class="hidden sm:block">
            <x-data-table :headers="['Nama', 'Email', 'Telepon', 'Status akun', 'Aksi']">
                @forelse($tenants as $tenant)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-slate-900">{{ $tenant->user->name }}</td>
                        <td class="px-4 py-4 text-sm text-slate-600">{{ $tenant->user->email }}</td>
                        <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600">{{ $tenant->user->phone ?: '—' }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $tenant->user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $tenant->user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-sm">
                            <div class="flex items-center gap-3 font-semibold">
                                <a href="{{ route('admin.tenants.show', $tenant) }}" class="text-indigo-600 hover:text-indigo-800">Lihat</a>
                                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="text-slate-600 hover:text-slate-900">Ubah</a>
                                <form method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}" onsubmit="return confirm('Yakin ingin menghapus penghuni ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada data penghuni.</td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>

        <x-pagination :paginator="$tenants" />
    </div>
</x-app-layout>
