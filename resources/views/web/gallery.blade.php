@extends('layouts.public')

@section('title', 'Galeri | '.config('company.name'))
@section('description', Str::limit((string) $hero['description'], 160))
@section('og_image', (string) $hero['image'])

@section('content')

<x-web.hero :hero="$hero" />


{{-- ============ GALERI FOTO ============ --}}
<x-web.section id="galeri">
    <x-web.section-heading title="Galeri Kami" :centered="true" />

    <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-600">
        Dokumentasi kegiatan kami. Klik foto untuk memperbesarnya.
    </p>

    <div class="mt-10">
        @if ($items)
            <x-web.gallery-grid :items="$items" />
        @else
            <p class="text-center text-neutral-600">Belum ada foto.</p>
        @endif
    </div>
</x-web.section>


<x-web.cta-band
    tone="light"
    title="Ingin melihat [[lebih lanjut]]?">
    Hubungi kami untuk menanyakan produk dan layanan.
</x-web.cta-band>

@endsection