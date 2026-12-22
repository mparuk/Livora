@php
    $user = $tenant?->user;
    $action = $tenant
        ? route('admin.tenants.update', $tenant)
        : route('admin.tenants.store');
@endphp

<form method="POST" action="{{ $action }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
    @csrf
    @if($tenant)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <x-form-field name="name" label="Nama lengkap" :value="$user?->name" required autocomplete="name" />
        <x-form-field name="email" label="Email akun" type="email" :value="$user?->email" required autocomplete="email" />
        <x-form-field name="phone" label="Nomor telepon" :value="$user?->phone" placeholder="08xxxxxxxxxx" />
        <x-form-field
            name="password"
            label="{{ $tenant ? 'Password baru (opsional)' : 'Password akun' }}"
            type="password"
            :required="! $tenant"
            autocomplete="new-password"
            :help="$tenant ? 'Kosongkan jika password tidak ingin diubah.' : 'Minimal 8 karakter.'"
        />
        <x-form-field
            name="password_confirmation"
            label="Konfirmasi password"
            type="password"
            :required="! $tenant"
            autocomplete="new-password"
        />

        <x-form-field name="gender" label="Jenis kelamin" type="select">
            <option value="">Pilih jenis kelamin</option>
            <option value="male" @selected(old('gender', $tenant?->gender) === 'male')>Laki-laki</option>
            <option value="female" @selected(old('gender', $tenant?->gender) === 'female')>Perempuan</option>
        </x-form-field>
        <x-form-field name="identity_number" label="Nomor identitas" :value="$tenant?->identity_number" />
        <x-form-field name="occupation" label="Pekerjaan" :value="$tenant?->occupation" />
        <x-form-field name="emergency_name" label="Nama kontak darurat" :value="$tenant?->emergency_name" />
        <x-form-field name="emergency_phone" label="Telepon kontak darurat" :value="$tenant?->emergency_phone" />
        <x-form-field
            name="origin_address"
            label="Alamat asal"
            type="textarea"
            :value="$tenant?->origin_address"
            class="sm:col-span-2"
        />
    </div>

    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.tenants.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">{{ $tenant ? 'Simpan perubahan' : 'Buat penghuni' }}</button>
    </div>
</form>
