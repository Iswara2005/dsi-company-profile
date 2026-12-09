@extends('layouts.public')

@section('title', 'Tentang Kami | '.config('company.name'))
@section('description', Str::limit((string) $hero['description'], 160))
@section('og_image', (string) $hero['image'])

@section('content')

<x-web.hero :hero="$hero" />

{{-- ============ PROFIL PERUSAHAAN ============ --}}
<x-web.about.profile :image="$about['image']" :profile="$about['profile']" />

{{-- ============ VISI DAN MISI ============ --}}
<x-web.about.vision-mission :vision="$about['vision']" :missions="$about['missions']" />

{{-- ============ KEUNGGULAN KAMI ============ --}}
<x-web.about.advantages :intro="$about['advantages_intro']" :image="$about['advantages_image']" :advantages="$about['advantages']" />

{{-- ============ AJAKAN MENGHUBUNGI (CTA) ============ --}}
<x-web.cta-band
    tone="light"
    title="Ingin tahu lebih lanjut tentang [[kami]]?">
    Hubungi kami untuk menanyakan produk dan layanan.
</x-web.cta-band>

@endsection