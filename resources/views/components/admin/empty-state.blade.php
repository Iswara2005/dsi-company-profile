{{-- Props: icon (nama icon di ui/icon), title (wajib), description. Slot: tombol aksi (opsional) --}}
@props(['icon' => 'photo', 'title', 'description' => null])

<div class="flex flex-col items-center px-6 py-16 text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-dashed border-neutral-300 text-neutral-400">
        <x-ui.icon :name="$icon" class="h-6 w-6" />
    </span>
    <p class="mt-5 text-sm font-semibold text-brand-black">{{ $title }}</p>
    @if ($description)
        <p class="mt-1.5 max-w-xs text-sm leading-relaxed text-neutral-500">{{ $description }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-6">{{ $slot }}</div>
    @endif
</div>