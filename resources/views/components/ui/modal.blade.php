{{-- Props: name (wajib), title. Dibuka lewat $dispatch('open-modal', 'nama') dari elemen yang berada di dalam x-data; ditutup lewat tombol Batal, klik latar, atau tombol Esc. Isi lewat slot --}}
@props(['name', 'title' => null])

<div x-data="{ open: false }"
     @open-modal.window="if ($event.detail === '{{ $name }}') open = true"
     @close-modal.window="if ($event.detail === '{{ $name }}') open = false"
     @keydown.escape.window="open = false">

    <template x-teleport="body">
        <div x-show="open" x-cloak x-transition.opacity.duration.150ms
             class="fixed inset-0 z-[70] flex items-center justify-center p-4"
             role="dialog" aria-modal="true">

            <div class="absolute inset-0 bg-brand-black/60" @click="open = false" aria-hidden="true"></div>

            <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-2xl">
                @if ($title)
                    <h2 class="text-lg font-bold text-brand-black">{{ $title }}</h2>
                @endif
                {{ $slot }}
            </div>
        </div>
    </template>
</div>