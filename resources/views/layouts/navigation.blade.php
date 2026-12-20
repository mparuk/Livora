<aside
    class="fixed inset-y-0 left-0 z-30 w-[280px] max-w-[85vw] transform border-r border-slate-200 bg-slate-950 text-slate-100 transition-transform duration-200 lg:static lg:w-64 lg:shrink-0 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="flex h-16 items-center justify-between px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500 font-bold text-white">L</span>
            <span class="text-lg font-bold tracking-tight">{{ config('app.name', 'Livora') }}</span>
        </a>
        <button type="button" @click="sidebarOpen = false" class="rounded-lg p-2 text-slate-400 hover:bg-slate-800 lg:hidden" aria-label="Tutup menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="space-y-1 px-3 py-4">
        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6"/></svg>
                Dashboard
            </a>
            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Operasional</p>
            <a href="{{ route('admin.tenants.index') }}" class="nav-link {{ request()->routeIs('admin.tenants.*') ? 'nav-link-active' : '' }}">Penghuni</a>
            <a href="{{ route('admin.rooms.index') }}" class="nav-link {{ request()->routeIs('admin.rooms.*') ? 'nav-link-active' : '' }}">Kamar</a>
            <a href="{{ route('admin.facilities.index') }}" class="nav-link {{ request()->routeIs('admin.facilities.*') ? 'nav-link-active' : '' }}">Fasilitas</a>
            <a href="{{ route('admin.leases.index') }}" class="nav-link {{ request()->routeIs('admin.leases.*') ? 'nav-link-active' : '' }}">Sewa</a>
            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Keuangan & Layanan</p>
            <a href="{{ route('admin.invoices.index') }}" class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'nav-link-active' : '' }}">Tagihan</a>
            <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'nav-link-active' : '' }}">Pembayaran</a>
            <a href="{{ route('admin.expenses.index') }}" class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'nav-link-active' : '' }}">Pengeluaran</a>
            <a href="{{ route('admin.complaints.index') }}" class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'nav-link-active' : '' }}">Keluhan</a>
            <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'nav-link-active' : '' }}">Pengumuman</a>
        @else
            <a href="{{ route('penghuni.dashboard') }}" class="nav-link {{ request()->routeIs('penghuni.dashboard') ? 'nav-link-active' : '' }}">Dashboard</a>
            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Layanan Saya</p>
            <a href="{{ route('penghuni.room') }}" class="nav-link {{ request()->routeIs('penghuni.room') ? 'nav-link-active' : '' }}">Kamar Saya</a>
            <a href="{{ route('penghuni.invoices.index') }}" class="nav-link {{ request()->routeIs('penghuni.invoices.*') ? 'nav-link-active' : '' }}">Tagihan</a>
            <a href="{{ route('penghuni.payments.index') }}" class="nav-link {{ request()->routeIs('penghuni.payments.*') ? 'nav-link-active' : '' }}">Pembayaran</a>
            <a href="{{ route('penghuni.complaints.index') }}" class="nav-link {{ request()->routeIs('penghuni.complaints.*') ? 'nav-link-active' : '' }}">Keluhan</a>
            <a href="{{ route('penghuni.announcements.index') }}" class="nav-link {{ request()->routeIs('penghuni.announcements.*') ? 'nav-link-active' : '' }}">Pengumuman</a>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'nav-link-active' : '' }}">Profil</a>
        @endif
    </nav>

    <div class="absolute inset-x-0 bottom-0 border-t border-slate-800 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H5a3 3 0 01-3-3V7a3 3 0 013-3h5a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-slate-950/50 lg:hidden" aria-hidden="true"></div>
