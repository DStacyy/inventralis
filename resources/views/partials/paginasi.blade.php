@if ($paginator->hasPages())
<nav class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3 px-1 text-sm" aria-label="Navigasi halaman">
    <p class="opacity-60 tabular-nums">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </p>

    <div class="flex items-center gap-1">
        <button type="button" class="paginasi-btn"
                wire:click="setPage({{ $paginator->currentPage() - 1 }}, '{{ $paginator->getPageName() }}')"
                @disabled($paginator->onFirstPage()) aria-label="Halaman sebelumnya">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>

        @for ($halaman = 1; $halaman <= $paginator->lastPage(); $halaman++)
            <button type="button"
                    class="paginasi-btn {{ $halaman === $paginator->currentPage() ? 'aktif' : '' }}"
                    wire:click="setPage({{ $halaman }}, '{{ $paginator->getPageName() }}')"
                    @if ($halaman === $paginator->currentPage()) aria-current="page" @endif>
                {{ $halaman }}
            </button>
        @endfor

        <button type="button" class="paginasi-btn"
                wire:click="setPage({{ $paginator->currentPage() + 1 }}, '{{ $paginator->getPageName() }}')"
                @disabled(! $paginator->hasMorePages()) aria-label="Halaman berikutnya">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </button>
    </div>
</nav>
@endif