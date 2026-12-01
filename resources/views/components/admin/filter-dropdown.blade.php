{{-- Props: label (nama pilihan yang sedang aktif), count (angka di samping label, opsional). Daftar pilihan diisi lewat slot memakai <x-admin.filter-option> --}}
@props(['label', 'count' => null])

<div x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false"
     class="relative inline-block text-left">
    <button type="button" @click="open = ! open" :aria-expanded="open" aria-haspopup="true"
            :class="{ 'border-neutral-300 bg-neutral-50': open }"
            class="inline-flex min-w-60 items-center justify-between gap-4 rounded-xl border border-neutral-200 bg-white px-4 py-2.5 text-sm font-semibold text-brand-black shadow-sm transition hover:border-neutral-300 hover:bg-neutral-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red/40">
        <span class="inline-flex items-center gap-2.5">
            <x-ui.icon name="clock" class="h-4 w-4 text-neutral-400" />
            {{ $label }}
            @if ($count !== null)
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-xs font-semibold text-neutral-600">{{ $count }}</span>
            @endif
        </span>

        <span :class="{ 'rotate-180': open }" class="inline-flex text-neutral-400 transition-transform">
            <x-ui.icon name="chevron-down" stroke="2.5" class="h-4 w-4" />
        </span>
    </button>

    <div x-show="open" x-cloak x-transition.opacity
         class="absolute left-0 z-20 mt-2 w-64 overflow-hidden rounded-xl border border-neutral-200 bg-white py-1.5 shadow-lg ring-1 ring-black/5">
        {{ $slot }}
    </div>
</div>