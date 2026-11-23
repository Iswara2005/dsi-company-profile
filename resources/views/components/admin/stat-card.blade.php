{{-- Props: label, value, icon (nama icon di ui/icon), hint (keterangan kecil, opsional) --}}
@props(['label', 'value', 'icon', 'hint' => null])

<div class="group relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 shadow-xs transition duration-200 hover:border-neutral-300 hover:shadow-md">
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-neutral-500">{{ $label }}</p>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-neutral-200 text-neutral-400 transition group-hover:border-brand-red/30 group-hover:bg-brand-red/5 group-hover:text-brand-red">
            <x-ui.icon :name="$icon" class="h-[18px] w-[18px]" />
        </span>
    </div>

    <p class="mt-4 font-heading text-4xl font-bold leading-none tracking-tight text-brand-black">{{ $value }}</p>

    @if ($hint)
        <p class="mt-2 text-xs text-neutral-400">{{ $hint }}</p>
    @endif

    {{-- Garis merah muncul dari kiri saat kartu di-hover --}}
    <span class="absolute inset-x-0 bottom-0 h-0.5 origin-left scale-x-0 bg-brand-red transition-transform duration-300 group-hover:scale-x-100 motion-reduce:transition-none" aria-hidden="true"></span>
</div>