{{-- Props: label (nama carousel untuk pembaca layar). Slot = item-item (tiap item otomatis berukuran 1 / 2 / 4 per layar). Slot "action" = tombol di tengah, di antara dua panah. Carousel manual: geser lewat panah, swipe, atau scroll. Panah hanya tampil jika item lebih banyak daripada yang muat --}}
@props(['label'])

<div x-data="carousel"
    @resize.window="update()"
    role="region" aria-roledescription="carousel" aria-label="{{ $label }}"
    {{ $attributes }}>

    <div x-ref="track" @scroll.passive="update()"
         class="flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth [scrollbar-width:none] motion-reduce:scroll-auto [&::-webkit-scrollbar]:hidden *:shrink-0 *:basis-full *:snap-start sm:*:basis-[calc((100%-1.5rem)/2)] lg:*:basis-[calc((100%-4.5rem)/4)]">
        {{ $slot }}
    </div>

    <div class="mt-10 flex items-center justify-center gap-4">
        <button type="button" x-show="canScroll" x-cloak @click="move(-1)" :disabled="atStart" aria-label="Sebelumnya"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 bg-white text-brand-black transition hover:border-brand-red hover:bg-brand-red hover:text-white disabled:pointer-events-none disabled:opacity-30">
            <x-ui.icon name="chevron-left" stroke="2.5" class="h-5 w-5" />
        </button>

        {{ $action ?? '' }}

        <button type="button" x-show="canScroll" x-cloak @click="move(1)" :disabled="atEnd" aria-label="Berikutnya"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 bg-white text-brand-black transition hover:border-brand-red hover:bg-brand-red hover:text-white disabled:pointer-events-none disabled:opacity-30">
            <x-ui.icon name="chevron-right" stroke="2.5" class="h-5 w-5" />
        </button>
    </div>
</div>