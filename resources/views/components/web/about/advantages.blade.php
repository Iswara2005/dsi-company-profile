{{-- Props: intro (kalimat pengantar, boleh kosong), image (link foto latar, boleh kosong), advantages (array: icon, title, description). Bagian "Keunggulan Kami" di Tentang Kami; dipakai halaman publik dan gambaran di CMS --}}
@props(['intro' => null, 'image' => null, 'advantages'])

<section id="keunggulan" class="relative isolate overflow-hidden bg-brand-black text-white">
    @if ($image)
        <img src="{{ $image }}" alt="" loading="lazy"
             class="absolute inset-0 -z-20 h-full w-full object-cover opacity-30">
        <div class="absolute inset-0 -z-10 bg-linear-to-b from-brand-black/90 via-brand-black/80 to-brand-black" aria-hidden="true"></div>
    @endif

    <div class="mx-auto max-w-7xl px-6 py-16 lg:py-20">

        {{-- Judul dengan garis merah di kiri dan kanan tulisan --}}
        <div class="flex items-center justify-center gap-5">
            <span class="h-0.5 w-10 bg-brand-red sm:w-20" aria-hidden="true"></span>
            <h2 class="text-3xl font-bold sm:text-4xl">Keunggulan Kami</h2>
            <span class="h-0.5 w-10 bg-brand-red sm:w-20" aria-hidden="true"></span>
        </div>

        @if ($intro)
            <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-300">
                {{ $intro }}
            </p>
        @endif

        {{-- Kotak tersusun 3 per baris; baris terakhir (sisa) otomatis di tengah --}}
        <div class="mx-auto mt-12 flex max-w-5xl flex-wrap justify-center gap-5">
            @foreach ($advantages as $advantage)
                <x-web.advantage-box
                    :icon="$advantage['icon']"
                    :title="$advantage['title']"
                    class="basis-full sm:basis-[calc((100%-1.25rem)/2)] lg:basis-[calc((100%-2.5rem)/3)]">
                    {{ $advantage['description'] }}
                </x-web.advantage-box>
            @endforeach
        </div>
    </div>
</section>