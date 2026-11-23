{{-- Props: paginator (hasil paginate()). Tidak tampil jika data hanya satu halaman --}}
@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="flex flex-col items-center justify-between gap-3 border-t border-neutral-100 px-6 py-4 sm:flex-row" aria-label="Halaman">
        <p class="text-sm text-neutral-500">
            Menampilkan {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex cursor-not-allowed items-center rounded-md bg-neutral-100 px-3.5 py-2 text-sm font-semibold text-neutral-300">Sebelumnya</span>
            @else
                <x-ui.button :href="$paginator->previousPageUrl()" variant="secondary" size="xs">Sebelumnya</x-ui.button>
            @endif

            @if ($paginator->hasMorePages())
                <x-ui.button :href="$paginator->nextPageUrl()" variant="secondary" size="xs">Berikutnya</x-ui.button>
            @else
                <span class="inline-flex cursor-not-allowed items-center rounded-md bg-neutral-100 px-3.5 py-2 text-sm font-semibold text-neutral-300">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif