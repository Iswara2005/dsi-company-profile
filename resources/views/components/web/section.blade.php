{{-- Props: id (anchor menu), tone (light|muted|dark). Isi lewat slot, sudah dibungkus container max-w-7xl --}}
@props(['id', 'tone' => 'light'])

@php
    $tones = [
        'light' => 'bg-white text-brand-black',
        'muted' => 'bg-neutral-50 text-brand-black',
        'dark' => 'bg-brand-black text-white',
    ];
@endphp

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'scroll-mt-20 py-20 lg:py-28 '.$tones[$tone]]) }}>
    <div class="mx-auto max-w-7xl px-6">
        {{ $slot }}
    </div>
</section>
