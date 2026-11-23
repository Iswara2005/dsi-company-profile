{{-- Props: number, title. Slot = deskripsi. Satu langkah pada alur (timeline) vertikal; dipakai di dalam <ol> tanpa jarak tambahan. Garis penghubung otomatis hilang pada langkah terakhir --}}
@props(['number', 'title'])

<li {{ $attributes->merge(['class' => 'group relative flex gap-5 pb-10 last:pb-0']) }}>
    <span class="absolute left-6 top-14 bottom-0 w-px -translate-x-1/2 bg-white/20 group-last:hidden" aria-hidden="true"></span>

    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-brand-red bg-brand-black text-sm font-bold text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white motion-reduce:transition-none">
        {{ $number }}
    </span>

    <div class="pt-1">
        <h3 class="font-semibold text-white">{{ $title }}</h3>
        <p class="mt-1 text-sm leading-relaxed text-neutral-400">{{ $slot }}</p>
    </div>
</li>