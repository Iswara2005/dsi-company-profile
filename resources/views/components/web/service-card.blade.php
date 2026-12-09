{{-- Props: title, href (halaman detail), image (foto ukuran kartu, opsional), fullImage (foto resolusi tinggi untuk zoom; jika kosong memakai image). Slot = deskripsi singkat.
     Judul menjadi tautan yang melingkupi seluruh kartu; foto menjadi tombol zoom (membutuhkan x-web.image-lightbox di halaman) --}}
@props(['title', 'href', 'image' => null, 'fullImage' => null])

<article x-data {{ $attributes->merge(['class' => 'group relative flex h-full flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white transition duration-300 hover:-translate-y-1.5 hover:border-brand-red hover:shadow-xl has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-brand-red motion-reduce:transition-none motion-reduce:hover:translate-y-0']) }}>

    {{-- Foto. Klik untuk memperbesar. Garis merah di dasar foto memanjang saat kursor di atas kartu --}}
    <div class="relative aspect-[16/10] overflow-hidden bg-brand-black">
        @if ($image)
            <button type="button"
                    @click="$dispatch('lightbox-open', { src: @js($fullImage ?? $image), title: @js($title) })"
                    aria-label="Perbesar foto {{ $title }}"
                    class="relative z-10 block h-full w-full cursor-zoom-in focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-white">
                <img src="{{ $image }}" alt="{{ $title }}" loading="lazy"
                     class="h-full w-full object-cover grayscale-[30%] transition duration-700 ease-out group-hover:scale-110 group-hover:grayscale-0 motion-reduce:transition-none">

                <span class="pointer-events-none absolute right-3 top-3 flex h-9 w-9 items-center justify-center bg-brand-black/70 text-white transition-colors duration-300 group-hover:bg-brand-red motion-reduce:transition-none">
                    <x-ui.icon name="zoom-in" stroke="2" class="h-5 w-5" />
                </span>
            </button>
        @endif

        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-1 w-0 bg-brand-red transition-all duration-500 group-hover:w-full motion-reduce:transition-none" aria-hidden="true"></div>
    </div>

    {{-- Teks. Judul = tautan ke detail (after:inset-0 membuatnya menutupi seluruh kartu, kecuali foto) --}}
    <div class="flex flex-1 flex-col px-6 pb-6 pt-6">
        <h3 class="text-lg font-semibold leading-snug text-brand-black transition-colors group-hover:text-brand-red">
            <a href="{{ $href }}" class="outline-none after:absolute after:inset-0">{{ $title }}</a>
        </h3>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $slot }}</p>

        <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold text-brand-black transition-colors group-hover:text-brand-red" aria-hidden="true">
            Lihat detail layanan
            <x-ui.icon name="arrow-up-right" stroke="2" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 motion-reduce:transition-none" />
        </span>
    </div>
</article>