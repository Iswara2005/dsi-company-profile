{{-- Props: href (wajib), active (true = pilihan sedang dipakai), count (angka jumlah data, opsional). Teks pilihan lewat slot. Dipakai di dalam <x-admin.filter-dropdown> --}}
@props(['href', 'active' => false, 'count' => null])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => 'flex items-center justify-between gap-3 border-l-2 px-4 py-2.5 text-sm transition '.($active
        ? 'border-brand-red bg-neutral-50 font-semibold text-brand-black'
        : 'border-transparent text-neutral-700 hover:bg-neutral-50')]) }}>
    <span>{{ $slot }}</span>

    @if ($count !== null)
        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $active ? 'bg-brand-black text-white' : 'bg-neutral-100 text-neutral-600' }}">{{ $count }}</span>
    @endif
</a>