{{-- Props: icon (nama icon di x-ui.icon), href (opsional, jika diisi tampil sebagai link). Slot = teks. Satu baris kontak berikon, dipakai di dalam <ul> --}}
@props(['icon', 'href' => null])

<li class="flex items-start gap-3">
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white/10 text-brand-red">
        <x-ui.icon :name="$icon" class="h-4 w-4" />
    </span>
    @if ($href)
        <a href="{{ $href }}" {{ $attributes->merge(['class' => 'pt-1 transition hover:text-brand-red']) }}>{{ $slot }}</a>
    @else
        <span class="pt-1">{{ $slot }}</span>
    @endif
</li>