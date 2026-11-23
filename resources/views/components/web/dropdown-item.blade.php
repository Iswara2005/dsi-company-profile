{{-- Props: href, title. Satu kolom berisi judul saja di dalam mega menu navbar --}}
@props(['href', 'title'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'block min-w-0 rounded-md py-1 font-semibold text-brand-black transition-colors hover:text-brand-red focus-visible:text-brand-red focus-visible:outline-2 focus-visible:outline-brand-red']) }}>{{ $title }}</a>