{{-- Props: title (wajib), description. Slot bernama: actions (tombol di sisi kanan) --}}
@props(['title', 'description' => null, 'actions' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-brand-black">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 text-sm text-neutral-500">{{ $description }}</p>
        @endif
    </div>

    @if ($actions)
        <div class="flex shrink-0 items-center gap-3">{{ $actions }}</div>
    @endif
</div>