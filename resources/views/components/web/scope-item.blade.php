{{-- Props: number (nomor urut), title, items (daftar rincian spesifik, opsional). Slot = deskripsi singkat. Satu baris cakupan layanan; dipakai di dalam <ol> --}}
@props(['number', 'title', 'items' => []])

<li {{ $attributes->merge(['class' => 'grid gap-5 border-t border-neutral-200 py-8 sm:grid-cols-[3rem_1fr]']) }}>
    <span class="flex h-9 w-9 items-center justify-center border border-brand-red text-xs font-bold text-brand-red">
        {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}
    </span>

    <div>
        <h3 class="text-lg font-semibold text-brand-black">{{ $title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-neutral-600">{{ $slot }}</p>

        @if ($items)
            <ul class="mt-4 grid gap-x-8 gap-y-2.5 text-sm text-neutral-700 sm:grid-cols-2">
                @foreach ($items as $item)
                    <li class="flex gap-3">
                        <span class="mt-2.5 h-0.5 w-3 shrink-0 bg-brand-red" aria-hidden="true"></span>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</li>