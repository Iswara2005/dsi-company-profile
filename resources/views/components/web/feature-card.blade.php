{{-- Props: icon (nama icon di x-ui.icon), iconImage (link ikon unggahan, opsional; menggantikan icon), title, image (link foto, opsional), items (daftar kegiatan usaha, hanya untuk tampilan berdaftar), href (opsional; jika diisi seluruh kartu menjadi link), overlay (true = kartu hanya foto, informasi muncul saat kursor di atas foto; false = foto di atas, teks di bawah). Slot = deskripsi singkat --}}
@props(['icon', 'iconImage' => null, 'title', 'image' => null, 'items' => [], 'href' => null, 'overlay' => false])

@php
    $tag = $href ? 'a' : 'div';

    // Mode overlay: info disembunyikan sampai di-hover hanya jika foto sudah ada dan perangkat mendukung hover.
    // Di layar sentuh (tanpa hover) info selalu terlihat.
    $reveal = (bool) $image;
    $fade = $reveal ? '[@media(hover:hover)]:opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100' : '';
    $rise = $reveal ? '[@media(hover:hover)]:translate-y-6 [@media(hover:hover)]:opacity-0 group-hover:translate-y-0 group-hover:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:opacity-100' : '';
    $pop = $reveal ? '[@media(hover:hover)]:scale-75 [@media(hover:hover)]:opacity-0 group-hover:scale-100 group-hover:opacity-100 group-focus-visible:scale-100 group-focus-visible:opacity-100' : '';
@endphp

@if ($overlay)
    <{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'group relative isolate block aspect-[4/5] overflow-hidden rounded-2xl bg-brand-black focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-red']) }}>

        @if ($image)
            <img src="{{ $image }}" alt="{{ $title }}" loading="lazy"
                 class="absolute inset-0 -z-10 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 group-focus-visible:scale-105 motion-reduce:transition-none">
        @endif

        {{-- Lapisan gelap agar tulisan putih terbaca --}}
        <div class="absolute inset-0 bg-linear-to-t from-brand-black via-brand-black/60 to-brand-black/10 transition-opacity duration-500 motion-reduce:transition-none {{ $fade }}" aria-hidden="true"></div>

        {{-- Tombol panah di pojok kanan atas --}}
        @if ($href)
            <span class="absolute right-5 top-5 flex h-11 w-11 items-center justify-center rounded-full bg-white text-brand-black transition duration-500 ease-out group-hover:bg-brand-red group-hover:text-white motion-reduce:transition-none {{ $pop }}" aria-hidden="true">
                <x-ui.icon name="arrow-up-right" stroke="2" class="h-5 w-5" />
            </span>
        @endif

        {{-- Informasi kartu --}}
        <div class="absolute inset-x-0 bottom-0 p-6 text-white transition duration-500 ease-out motion-reduce:transition-none {{ $rise }}">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-red">
                <x-ui.group-icon :name="$icon" :image="$iconImage" class="h-6 w-6" />
            </div>
            <h3 class="mt-4 text-xl font-semibold leading-snug">{{ $title }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-neutral-200">{{ $slot }}</p>
            <div class="mt-5 h-0.5 w-12 bg-brand-red transition-all duration-500 group-hover:w-24 motion-reduce:transition-none"></div>
        </div>
    </{{ $tag }}>
@else
    <{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'group block overflow-hidden rounded-xl border border-neutral-200 bg-white transition duration-300 hover:-translate-y-1.5 hover:border-brand-red hover:shadow-xl motion-reduce:transition-none motion-reduce:hover:translate-y-0']) }}>

        {{-- Foto. Garis merah di dasar foto memanjang saat kursor di atas kartu --}}
        <div class="relative aspect-[16/10] overflow-hidden bg-brand-black">
            @if ($image)
                <img src="{{ $image }}" alt="{{ $title }}" loading="lazy"
                     class="h-full w-full object-cover grayscale-[30%] transition duration-700 ease-out group-hover:scale-110 group-hover:grayscale-0 motion-reduce:transition-none">
            @endif
            <div class="absolute inset-x-0 bottom-0 h-1 w-0 bg-brand-red transition-all duration-500 group-hover:w-full motion-reduce:transition-none" aria-hidden="true"></div>
        </div>

        {{-- Badge ikon yang menumpang di batas foto --}}
        <div class="relative -mt-7 ml-6 flex h-14 w-14 items-center justify-center rounded-lg bg-brand-red text-white shadow-lg transition duration-300 group-hover:-translate-y-1 group-hover:rotate-6 motion-reduce:transition-none motion-reduce:group-hover:rotate-0">
            <x-ui.group-icon :name="$icon" :image="$iconImage" class="h-6 w-6" />
        </div>

        <div class="px-6 pb-7 pt-4">
            <h3 class="text-lg font-semibold text-brand-black transition-colors group-hover:text-brand-red">{{ $title }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $slot }}</p>

            @if ($items)
                <ul class="mt-5 space-y-3 border-t border-neutral-100 pt-5 text-sm leading-relaxed text-neutral-700">
                    @foreach ($items as $item)
                        <li class="flex gap-3">
                            <span class="mt-2.5 h-0.5 w-3 shrink-0 bg-brand-red" aria-hidden="true"></span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </{{ $tag }}>
@endif