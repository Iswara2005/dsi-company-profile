{{-- Props: variant (primary|secondary|danger|outline-light|light), size (xs|sm|md|lg), type (button|submit), href (jika diisi, tampil sebagai link) --}}
@props(['variant' => 'primary', 'size' => 'md', 'type' => 'button', 'href' => null])

@php
    $variants = [
        'primary' => 'bg-brand-red text-white hover:bg-brand-red-dark',
        'secondary' => 'bg-neutral-100 text-brand-black hover:bg-neutral-200',
        'danger' => 'bg-red-700 text-white hover:bg-red-800',
        'outline-light' => 'border border-white/40 text-white hover:border-white hover:bg-white/10',
        'light' => 'bg-white text-brand-red hover:bg-neutral-100',
    ];
    $sizes = [
        'xs' => 'px-3.5 py-2',
        'sm' => 'px-5 py-2.5',
        'md' => 'px-6 py-3',
        'lg' => 'px-7 py-3.5',
    ];
    $classes = 'inline-flex items-center justify-center rounded-md text-sm font-semibold transition '.$variants[$variant].' '.$sizes[$size];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif