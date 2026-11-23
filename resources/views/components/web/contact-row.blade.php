{{-- Props: icon (nama icon di x-ui.icon), label (keterangan kecil di atas isi), href (opsional; jika diisi seluruh kartu menjadi link), external (true = buka di tab baru). Slot = isi kontak. Satu kartu kontak ringkas, dipakai di dalam <ul> bergrid --}}
@props(['icon', 'label', 'href' => null, 'external' => false])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<li class="h-full">
    <{{ $tag }} @if ($href) href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif @endif
        {{ $attributes->merge(['class' => 'group flex h-full items-start gap-4 border border-neutral-200 bg-white p-6 transition-colors duration-300 hover:border-brand-red motion-reduce:transition-none']) }}>

        <span class="flex h-11 w-11 shrink-0 items-center justify-center border border-brand-red text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white motion-reduce:transition-none">
            <x-ui.icon :name="$icon" class="h-5 w-5" />
        </span>

        <div class="min-w-0">
            <p class="text-sm text-neutral-500">{{ $label }}</p>
            <p class="mt-1 break-words font-semibold leading-snug text-brand-black transition-colors group-hover:text-brand-red motion-reduce:transition-none">{{ $slot }}</p>
        </div>
    </{{ $tag }}>
</li>