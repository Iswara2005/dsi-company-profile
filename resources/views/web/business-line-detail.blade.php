@extends('layouts.public')

@section('title', $activity['title'].' | '.config('company.name'))
@section('description', Str::limit((string) $activity['short'], 160))
@section('og_image', (string) $activity['cover_hero'])

@push('structured-data')
    <x-web.json-ld :data="$breadcrumb" />
@endpush

@section('content')

<x-web.hero :hero="$hero" />


{{-- ============ DETAIL LAYANAN ============ --}}
<x-web.section id="detail">

    <nav aria-label="Navigasi halaman" class="mb-10 text-sm text-neutral-500">
        <ol class="flex flex-wrap items-center gap-2">
            <li><a href="{{ route('business-lines') }}" class="transition-colors hover:text-brand-red">Bidang Usaha</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('business-lines', ['kelompok' => $group['slug']]) }}#kegiatan" class="transition-colors hover:text-brand-red">{{ $group['title'] }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-semibold text-brand-black">Detail</li>
        </ol>
    </nav>

    <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">

        {{-- Kiri: judul, deskripsi, dan cakupan layanan --}}
        <div class="lg:col-span-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">{{ $group['title'] }}</p>

            <h2 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-balance sm:text-4xl">{{ $activity['title'] }}</h2>

            <div class="mt-6 space-y-4 leading-relaxed text-neutral-600">
                @foreach ($activity['description'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if (! empty($activity['scope']))
                <div class="mt-14">
                    <x-web.section-heading title="Cakupan Layanan" :side="true" />

                    <ol class="mt-8 border-b border-neutral-200">
                        @foreach ($activity['scope'] as $item)
                            <x-web.scope-item
                                :number="$loop->iteration"
                                :title="$item['title']"
                                :items="$item['items'] ?? []">
                                {{ $item['description'] }}
                            </x-web.scope-item>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>

        {{-- Kanan: menempel saat digulir --}}
        <aside class="lg:col-span-4">
            <div class="space-y-8 lg:sticky lg:top-28">

                <div class="border border-t-4 border-neutral-200 border-t-brand-red bg-white p-6">
                    <p class="font-semibold text-brand-black">Tanyakan layanan ini</p>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                        Sampaikan jenis barang dan jumlah yang Anda butuhkan, kami bantu cek ketersediaannya.
                    </p>
                    <x-ui.button :href="route('contact')" class="mt-5 w-full">
                        Tanya via WhatsApp
                    </x-ui.button>
                </div>

                @if ($relatedActivities)
                    <div>
                        <p class="text-sm font-semibold text-brand-black">Layanan lain di kelompok ini</p>

                        <ul class="mt-3 divide-y divide-neutral-200 border-y border-neutral-200">
                            @foreach ($relatedActivities as $related)
                                <li>
                                    <a href="{{ route('business-lines.show', $related['slug']) }}"
                                       class="group flex items-start justify-between gap-4 py-4 text-sm leading-snug text-neutral-600 transition-colors hover:text-brand-red">
                                        {{ $related['title'] }}
                                        <x-ui.icon name="arrow-up-right" stroke="2" class="mt-0.5 h-4 w-4 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 motion-reduce:transition-none" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <a href="{{ route('business-lines') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-brand-black transition-colors hover:text-brand-red">
                    <x-ui.icon name="chevron-left" stroke="2.5" class="h-4 w-4" />
                    Kembali ke Bidang Usaha
                </a>
            </div>
        </aside>
    </div>
</x-web.section>


{{-- ============ LANGKAH-LANGKAH (hanya jika kegiatan punya 'steps', mis. IoT) ============ --}}
@if (! empty($activity['steps']))
    <x-web.section id="langkah" tone="muted">
        <x-web.section-heading title="Cara Kami Membantu" :side="true" />

        <p class="mt-6 max-w-2xl leading-relaxed text-neutral-600">{{ config('company.iot_summary') }}</p>

        <ol class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($activity['steps'] as $step)
                <li class="border-t-2 border-brand-red pt-5">
                    <span class="font-heading text-sm font-extrabold text-brand-red">{{ $step['number'] }}</span>
                    <h3 class="mt-2 font-semibold text-brand-black">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">{{ $step['description'] }}</p>
                </li>
            @endforeach
        </ol>
    </x-web.section>
@endif


<x-web.cta-band
    tone="light"
    title="Tertarik dengan [[kegiatan ini]]?">
    Hubungi kami untuk menanyakan produk atau layanan yang Anda butuhkan.
</x-web.cta-band>

@endsection