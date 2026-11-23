@extends('layouts.public')

@section('title', 'Tentang Kami | '.config('company.name'))

@section('content')

<x-web.hero :hero="config('company.heroes.about')" />


{{-- ============ PROFIL PERUSAHAAN ============ --}}
<x-web.section id="profil">
    <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">

        {{-- Foto kotak tanpa lengkung. Saat kursor di atas foto, muncul garis dan siluet merah di tepinya (hanya transisi box-shadow, ringan) --}}
        <div class="group relative isolate">
            <div class="relative overflow-hidden bg-brand-black transition-shadow duration-300 hover:shadow-[0_0_0_3px_var(--color-brand-red),0_0_28px_4px_rgba(250,2,3,0.45)] motion-reduce:transition-none">
                @if ($about['image'])
                    <img src="{{ $about['image'] }}" alt="" loading="lazy"
                         class="aspect-[4/3] w-full object-cover grayscale-[40%] transition duration-700 ease-out group-hover:scale-105 group-hover:grayscale-0 motion-reduce:transition-none">
                @else
                    <div class="aspect-[4/3] w-full" aria-hidden="true"></div>
                @endif
            </div>
        </div>

        <div>
            <x-web.section-heading title="Profil Perusahaan" :side="true" />

            <div class="mt-6 space-y-5 text-justify leading-relaxed text-neutral-600">
                @foreach ($about['profile'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </div>
</x-web.section>


{{-- ============ VISI DAN MISI ============ --}}
{{-- Pita hitam selebar halaman berisi Visi (dengan potongan merah miring di kanan), lalu panel putih Misi yang menumpuk di atas dasar pita.
     Misi = daftar bernomor 2 kolom; jumlah misi di config bebas bertambah, daftar otomatis mengalir ke bawah. --}}
<section id="visi-misi" class="scroll-mt-20 bg-neutral-50 pb-20 lg:pb-28">

    {{-- Visi --}}
    <div class="relative isolate overflow-hidden bg-brand-black pb-32 pt-16 text-white lg:pb-36 lg:pt-20">
        <div class="absolute inset-y-0 right-0 -z-10 hidden w-32 bg-brand-red [clip-path:polygon(44px_0,100%_0,100%_100%,0_100%)] sm:block lg:w-48 xl:w-64" aria-hidden="true"></div>

        <div class="mx-auto max-w-7xl px-6">
            <x-web.section-heading title="Visi" :side="true" />

            <p class="mt-8 max-w-3xl text-2xl font-semibold leading-snug text-balance sm:pr-24 sm:text-3xl lg:pr-0">
                {{ $about['vision'] }}
            </p>
        </div>
    </div>

    {{-- Misi: panel putih menumpuk di atas pita hitam --}}
    <div class="relative mx-auto -mt-20 max-w-7xl px-6 lg:-mt-24">
        <div class="border border-t-4 border-neutral-200 border-t-brand-red bg-white p-8 sm:p-10">
            <x-web.section-heading title="Misi" :side="true" />

            <ol class="mt-8 grid border-b border-neutral-200 lg:grid-cols-2 lg:gap-x-12">
                @foreach ($about['missions'] as $mission)
                    <li class="group flex items-start gap-4 border-t border-neutral-200 py-5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center border border-brand-red text-xs font-bold text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white motion-reduce:transition-none">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="pt-1.5 text-sm leading-relaxed text-neutral-700">{{ $mission }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ============ KEUNGGULAN KAMI ============ --}}
<section id="keunggulan" class="relative isolate overflow-hidden bg-brand-black text-white">
    @if ($about['advantages_image'])
        <img src="{{ $about['advantages_image'] }}" alt="" loading="lazy"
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

        @if ($about['advantages_intro'])
            <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-300">
                {{ $about['advantages_intro'] }}
            </p>
        @endif

        {{-- Kotak tersusun 3 per baris; baris terakhir (sisa) otomatis di tengah --}}
        <div class="mx-auto mt-12 flex max-w-5xl flex-wrap justify-center gap-5">
            @foreach ($about['advantages'] as $advantage)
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

{{-- ============ AJAKAN MENGHUBUNGI (CTA) ============ --}}
<x-web.cta-band
    tone="light"
    title="Ingin tahu lebih lanjut tentang [[kami]]?">
    Hubungi kami untuk menanyakan produk dan layanan.
</x-web.cta-band>

@endsection