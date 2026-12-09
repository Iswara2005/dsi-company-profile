{{-- Props: schema (array JSON-LD perusahaan, opsional). Judul, deskripsi, dan foto dibaca dari @section('title'), @section('description'), @section('og_image') yang diisi tiap halaman publik; jika kosong dipakai data bawaan perusahaan. Dipasang sekali di <head> layouts/public. Halaman bisa menambah data terstruktur lewat @push('structured-data') --}}
@props(['schema' => null])

<title>@yield('title', config('company.name'))</title>
<meta name="description" content="@if (trim($__env->yieldContent('description')) !== '')@yield('description')@else{{ config('company.description') }}@endif">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="{{ url()->current() }}">

{{-- Open Graph (pratinjau saat tautan dibagikan di WhatsApp, Facebook, LinkedIn) --}}
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('company.name') }}">
<meta property="og:title" content="@yield('title', config('company.name'))">
<meta property="og:description" content="@if (trim($__env->yieldContent('description')) !== '')@yield('description')@else{{ config('company.description') }}@endif">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@if (trim($__env->yieldContent('og_image')) !== '')@yield('og_image')@else{{ asset('images/og-default.png') }}@endif">

@if ($schema)
    <x-web.json-ld :data="$schema" />
@endif
@stack('structured-data')
