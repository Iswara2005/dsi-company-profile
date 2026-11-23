{{-- Props: href, active (true = kategori sedang dipilih). Slot = nama kategori. Tombol pilihan kategori (filter) --}}
@props(['href', 'active' => false])

<a href="{{ $href }}" @if ($active) aria-current="true" @endif
   {{ $attributes->class([
       'inline-flex items-center border px-5 py-2.5 text-sm font-semibold transition-colors duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-red',
       'border-brand-red bg-brand-red text-white' => $active,
       'border-neutral-300 bg-white text-brand-black hover:border-brand-red hover:text-brand-red' => ! $active,
   ]) }}>{{ $slot }}</a>