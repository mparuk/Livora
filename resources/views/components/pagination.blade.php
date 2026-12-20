@props(['paginator' => null])

@if($paginator && $paginator->hasPages())
    <nav class="mt-4 overflow-x-auto" role="navigation" aria-label="Navigasi halaman">
        {{ $paginator->onEachSide(1)->links() }}
    </nav>
@elseif($paginator)
    <p class="mt-4 text-sm text-slate-500">
        Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} data
    </p>
@endif
