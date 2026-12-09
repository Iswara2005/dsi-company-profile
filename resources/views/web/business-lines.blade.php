@extends('layouts.public')

@section('title', ($selectedGroup ? $selectedGroup['title'].' | ' : 'Bidang Usaha | ').config('company.name'))
@section('description', Str::limit((string) ($selectedGroup['summary'] ?? $hero['description']), 160))
@section('og_image', (string) $hero['image'])

@section('content')

<x-web.hero :hero="$hero" />


{{-- ============ PILIH KELOMPOK BIDANG USAHA ============ --}}
<x-web.section id="kelompok">
    <x-web.section-heading title="Bidang Usaha Kami" :centered="true" />

    <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-600">
        Pilih salah satu kelompok untuk menyaring daftar layanan di bawah, atau lihat semuanya.
    </p>

    {{-- Jumlah kolom menyesuaikan jumlah kelompok (auto-fit); kelompok baru dari CMS otomatis ikut tampil --}}
    <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]">
        @foreach ($businessGroups as $group)
            <x-web.group-card
                :icon="$group['icon']"
                :icon-image="$group['icon_image']"
                :title="$group['title']"
                :href="route('business-lines', ['kelompok' => $group['slug']]).'#kegiatan'"
                :active="($selectedGroup['slug'] ?? null) === $group['slug']">
                {{ $group['summary'] }}
            </x-web.group-card>
        @endforeach
    </div>
</x-web.section>


{{-- ============ DAFTAR LAYANAN (KEGIATAN USAHA) ============ --}}
<x-web.section id="kegiatan" tone="muted">
    <x-web.section-heading
        :title="$selectedGroup ? $selectedGroup['title'] : 'Semua Layanan'"
        eyebrow="Layanan"
        :centered="true" />

    <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-600">
        @if ($selectedGroup)
            {{ $selectedGroup['summary'] }}.
        @else
            Seluruh kegiatan usaha {{ config('company.name') }}.
        @endif
        Klik kartu untuk melihat detail, atau klik foto untuk memperbesarnya.
    </p>

    @if ($selectedGroup)
        <div class="mt-8 flex justify-center">
            <x-web.category-pill :href="route('business-lines').'#kegiatan'">
                Tampilkan semua layanan
            </x-web.category-pill>
        </div>
    @endif

    <p class="mt-6 text-center text-sm text-neutral-500">{{ count($activities) }} layanan</p>

    <div class="mt-10">
        @if (count($activities) > 0)
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($activities as $activity)
                    <x-web.service-card
                        :title="$activity['title']"
                        :href="route('business-lines.show', $activity['slug'])"
                        :image="$activity['cover_thumb']"
                        :full-image="$activity['cover_full']">
                        {{ $activity['short'] }}
                    </x-web.service-card>
                @endforeach
            </div>
        @else
            <p class="text-center text-neutral-600">Belum ada layanan di kelompok ini.</p>
        @endif
    </div>
</x-web.section>


{{-- Penampil foto layar penuh (dipasang sekali per halaman; dibuka dari tombol foto di service-card) --}}
<x-web.image-lightbox />


<x-web.cta-band
    tone="light"
    title="Butuh barang atau [[solusi teknologi]] untuk bisnis Anda?">
    Hubungi kami untuk menanyakan produk, layanan, atau berkonsultasi tentang IoT.
</x-web.cta-band>

@endsection