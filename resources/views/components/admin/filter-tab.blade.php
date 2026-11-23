{{-- Props: href (wajib), active (true = tab sedang dipilih). Isi (teks tab) lewat slot --}}
@props(['href', 'active' => false])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => 'inline-flex items-center rounded-lg border px-4 py-2 text-sm font-semibold transition '.($active
        ? 'border-brand-black bg-brand-black text-white'
        : 'border-neutral-200 bg-white text-brand-black hover:border-neutral-300 hover:bg-neutral-50')]) }}>{{ $slot }}</a>