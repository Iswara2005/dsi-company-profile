{{-- Props: items (array: title, image). Grid foto dengan pratinjau (lightbox) memakai Alpine: klik foto untuk memperbesar; Esc untuk menutup; panah kiri/kanan untuk berpindah foto. Di layar sentuh, judul foto selalu terlihat --}}
@props(['items'])

<div x-data="photoGallery(@js($items))"
    @keydown.escape.window="current !== null && close()"
    @keydown.arrow-right.window="current !== null && next()"
    @keydown.arrow-left.window="current !== null && prev()">

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
            <button type="button" @click="open({{ $loop->index }})" aria-label="Perbesar foto: {{ $item['title'] }}"
                    class="group relative aspect-[4/3] transform-gpu overflow-hidden bg-brand-black text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-red">

                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy" decoding="async"
                     class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 group-focus-visible:scale-110 motion-reduce:transition-none motion-reduce:group-hover:scale-100">

                {{-- Lapisan gelap dan judul foto: muncul saat hover/fokus (selalu terlihat di layar sentuh) --}}
                <div class="absolute inset-0 bg-linear-to-t from-brand-black/80 via-transparent to-transparent transition-opacity duration-500 motion-reduce:transition-none [@media(hover:hover)]:opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100" aria-hidden="true"></div>

                <div class="absolute inset-x-0 bottom-0 p-5 text-white transition duration-500 ease-out motion-reduce:transition-none [@media(hover:hover)]:translate-y-4 [@media(hover:hover)]:opacity-0 group-hover:translate-y-0 group-hover:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:opacity-100">
                    <p class="font-semibold">{{ $item['title'] }}</p>
                </div>

                <div class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-brand-red transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none" aria-hidden="true"></div>
            </button>
        @endforeach
    </div>

    {{-- Pratinjau foto (lightbox) --}}
    <div x-show="current !== null" x-cloak
         x-transition:enter="transition-opacity duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="close()"
         role="dialog" aria-modal="true" aria-label="Pratinjau foto"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4 sm:p-10">

        <button type="button" x-ref="close" @click="close()" aria-label="Tutup pratinjau"
                class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center bg-white text-brand-black transition-colors hover:bg-brand-red hover:text-white sm:right-6 sm:top-6">
            <x-ui.icon name="x-mark" stroke="2.5" class="h-5 w-5" />
        </button>

        <button type="button" @click="prev()" aria-label="Foto sebelumnya"
                class="absolute left-4 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center bg-white text-brand-black transition-colors hover:bg-brand-red hover:text-white sm:left-6">
            <x-ui.icon name="chevron-left" stroke="2.5" class="h-5 w-5" />
        </button>

        <button type="button" @click="next()" aria-label="Foto berikutnya"
                class="absolute right-4 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center bg-white text-brand-black transition-colors hover:bg-brand-red hover:text-white sm:right-6">
            <x-ui.icon name="chevron-right" stroke="2.5" class="h-5 w-5" />
        </button>

        <template x-if="current !== null">
            <figure class="flex max-h-full max-w-5xl flex-col items-center px-14 sm:px-20">
                <img :src="photos[current].image" :alt="photos[current].title"
                     class="max-h-[70vh] w-auto max-w-full object-contain">

                <figcaption class="mt-5 text-center text-white">
                    <span class="block font-semibold" x-text="photos[current].title"></span>
                    <span class="mt-2 block text-xs text-neutral-400" x-text="(current + 1) + ' / ' + photos.length"></span>
                </figcaption>
            </figure>
        </template>
    </div>
</div>