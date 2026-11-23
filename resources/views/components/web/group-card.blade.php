{{-- Props: icon (nama icon di x-ui.icon), iconImage (link ikon unggahan, opsional; menggantikan icon), title, href, active (true = kelompok sedang dipilih). Slot = ringkasan singkat. Kartu pemilih kelompok di halaman Bidang Usaha --}}
@props(['icon', 'iconImage' => null, 'title', 'href', 'active' => false])

<a href="{{ $href }}" @if ($active) aria-current="true" @endif
   {{ $attributes->class([
       'group relative block overflow-hidden border bg-white p-5 transition-colors duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-red',
       'border-brand-red shadow-md' => $active,
       'border-neutral-200 hover:border-brand-red' => ! $active,
   ]) }}>

    <span @class([
        'flex h-11 w-11 items-center justify-center transition-colors duration-300',
        'bg-brand-red text-white' => $active,
        'bg-brand-red/10 text-brand-red group-hover:bg-brand-red group-hover:text-white' => ! $active,
    ])>
        <x-ui.group-icon :name="$icon" :image="$iconImage" class="h-5 w-5" />
    </span>

    <span class="mt-4 block font-semibold text-brand-black">{{ $title }}</span>
    <span class="mt-1 block text-sm leading-relaxed text-neutral-500">{{ $slot }}</span>

    <span @class([
        'absolute inset-x-0 bottom-0 h-1 origin-left bg-brand-red transition-transform duration-500 motion-reduce:transition-none',
        'scale-x-100' => $active,
        'scale-x-0 group-hover:scale-x-100' => ! $active,
    ]) aria-hidden="true"></span>
</a>