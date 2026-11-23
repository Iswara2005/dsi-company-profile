@extends('layouts.public')

@section('title', config('company.name').' | Perdagangan Besar & Konsultasi IoT')

@section('content')

{{-- ============ BERANDA / HERO ============ --}}
<x-web.hero :hero="$home['hero']" />


{{-- ============ RINGKASAN BIDANG USAHA ============ --}}
<x-web.section id="bidang-usaha">
    <x-web.section-heading title="Bidang Usaha Kami" :centered="true" />

    <x-web.carousel label="Bidang usaha" class="mt-14">
        @foreach ($businessGroups as $group)
            <x-web.feature-card
                :overlay="true"
                :icon="$group['icon']"
                :icon-image="$group['icon_image']"
                :title="$group['title']"
                :image="$group['image']"
                :href="route('business-lines', ['kelompok' => $group['slug']]).'#kegiatan'">
                {{ $group['summary'] }}
            </x-web.feature-card>
        @endforeach

        <x-slot:action>
            <x-ui.button :href="route('business-lines')">Lihat Semua Layanan</x-ui.button>
        </x-slot:action>
    </x-web.carousel>
</x-web.section>


{{-- ============ KEUNGGULAN ============ --}}
<x-web.section id="keunggulan" tone="muted">
    <x-web.section-heading title="Mengapa Memilih Kami" :centered="true" />

    @if ($home['highlights_intro'])
        <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-600">
            {{ $home['highlights_intro'] }}
        </p>
    @endif

    <div class="mt-14 grid gap-6 md:grid-cols-2">
        @foreach ($home['highlights'] as $highlight)
            <x-web.advantage
                :icon="$highlight['icon']"
                :title="$highlight['title']"
                :image="$highlight['image'] ?? null">
                {{ $highlight['description'] }}
            </x-web.advantage>
        @endforeach
    </div>
</x-web.section>


{{-- ============ RINGKASAN KONSULTASI IoT ============ --}}
{{-- Panel hitam di dalam section putih, agar terpisah dari footer yang juga hitam --}}
<x-web.section id="iot">
    <div class="relative isolate overflow-hidden bg-brand-black text-white">

        {{-- Foto latar (opsional, dari config iot_image) --}}
        @if (config('company.iot_image'))
            <img src="{{ config('company.iot_image') }}" alt="" loading="lazy"
                 class="absolute inset-0 -z-20 h-full w-full object-cover opacity-40">
            <div class="absolute inset-0 -z-10 bg-linear-to-r from-brand-black via-brand-black/90 to-brand-black/60" aria-hidden="true"></div>
        @endif

        {{-- Blok merah di pojok kanan atas (sudut tajam, sisi kiri miring 45°).
             Ukuran diatur lewat --cut: tinggi = --cut, lebar = 7 x --cut --}}
        <div class="pointer-events-none absolute right-0 top-0 -z-10 h-[var(--cut)] w-[calc(var(--cut)*7)] bg-brand-red [--cut:1.5rem] [clip-path:polygon(0_0,100%_0,100%_100%,var(--cut)_100%)] md:[--cut:2rem] lg:[--cut:2.5rem]" aria-hidden="true"></div>

        <div class="grid items-center gap-12 p-8 sm:p-12 lg:grid-cols-2 lg:gap-20 lg:p-16">
            <div>
                <x-web.section-heading title="Konsultasi & Perancangan Internet of Things" />

                <p class="mt-6 leading-relaxed text-neutral-300">{{ config('company.iot_summary') }}</p>

                <x-ui.button :href="route('business-lines.show', 'konsultasi-perancangan-iot')" size="lg" class="mt-8">
                    Lihat Solusi IoT
                </x-ui.button>
            </div>

            <ol>
                @foreach (config('company.iot_steps') as $step)
                    <x-web.step-item :number="$step['number']" :title="$step['title']">
                        {{ $step['description'] }}
                    </x-web.step-item>
                @endforeach
            </ol>
        </div>
    </div>
</x-web.section>


{{-- ============ AJAKAN MENGHUBUNGI (CTA) ============ --}}
<x-web.cta-band
    tone="light"
    title="Butuh barang atau [[solusi teknologi]] untuk bisnis Anda?">
    Hubungi kami untuk menanyakan produk, layanan, atau berkonsultasi tentang IoT.
</x-web.cta-band>

@endsection