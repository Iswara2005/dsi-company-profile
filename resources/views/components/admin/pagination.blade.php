{{-- Props: paginator (hasil paginate()), window (jumlah maksimal nomor halaman yang tampil, bawaan 5). Tidak tampil jika data hanya satu halaman. Jika halaman lebih banyak dari window, nomor yang tidak tampil diganti "..." di sisi yang tersembunyi --}}
@props(['paginator', 'window' => 5])

@if ($paginator->hasPages())
    @php
        // Rentang nomor yang tampil: window nomor di sekitar halaman aktif, tetap di dalam 1..halaman terakhir
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $from = max(1, min($current - intdiv($window, 2), $last - $window + 1));
        $to = min($last, $from + $window - 1);
    @endphp

    <nav class="flex justify-center border-t border-neutral-100 px-6 py-4 sm:justify-end" aria-label="Halaman">
        <ul class="flex flex-wrap items-center justify-center gap-2">
            @if ($from > 1)
                <li>
                    <span class="inline-flex h-9 min-w-9 items-center justify-center px-1 text-sm text-neutral-400">...</span>
                </li>
            @endif

            @foreach (range($from, $to) as $page)
                <li>
                    @if ($page === $current)
                        <span aria-current="page"
                              class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-brand-black bg-brand-black px-3 text-sm font-semibold text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $paginator->url($page) }}"
                           class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-neutral-200 bg-white px-3 text-sm font-semibold text-brand-black transition hover:border-neutral-300 hover:bg-neutral-50">
                            {{ $page }}
                        </a>
                    @endif
                </li>
            @endforeach

            @if ($to < $last)
                <li>
                    <span class="inline-flex h-9 min-w-9 items-center justify-center px-1 text-sm text-neutral-400">...</span>
                </li>
            @endif
        </ul>
    </nav>
@endif