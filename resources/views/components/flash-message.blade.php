@if(session('success'))
    <div class="mx-4 mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 sm:mx-6 lg:mx-8" role="alert">
        <span class="font-semibold">Berhasil:</span> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mx-4 mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 sm:mx-6 lg:mx-8" role="alert">
        <span class="font-semibold">Gagal:</span> {{ session('error') }}
    </div>
@endif
@if(session('warning'))
    <div class="mx-4 mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 sm:mx-6 lg:mx-8" role="alert">
        <span class="font-semibold">Peringatan:</span> {{ session('warning') }}
    </div>
@endif
@if(session('info'))
    <div class="mx-4 mt-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800 sm:mx-6 lg:mx-8" role="alert">
        <span class="font-semibold">Informasi:</span> {{ session('info') }}
    </div>
@endif

@if ($errors->any())
    <div class="mx-4 mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 sm:mx-6 lg:mx-8" role="alert">
        <p class="font-semibold">Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
