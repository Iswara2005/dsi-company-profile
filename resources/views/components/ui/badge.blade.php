{{-- Props: variant (neutral|success|warning|danger|brand) --}}
@props(['variant' => 'neutral'])

@php
    $variants = [
        'neutral' => 'bg-neutral-100 text-neutral-700',
        'success' => 'bg-green-50 text-green-700',
        'warning' => 'bg-amber-50 text-amber-700',
        'danger' => 'bg-red-50 text-red-700',
        'brand' => 'bg-brand-red/10 text-brand-red-dark',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold '.$variants[$variant]]) }}>{{ $slot }}</span>