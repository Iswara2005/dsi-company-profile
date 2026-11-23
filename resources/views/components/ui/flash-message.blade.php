{{-- Tanpa props. Menampilkan session 'success' dan 'error' sebagai toast yang hilang otomatis; dipasang sekali di layout --}}
@php
    $types = [
        'success' => ['class' => 'border-green-200 bg-green-50 text-green-800', 'icon' => 'check-circle'],
        'error' => ['class' => 'border-red-200 bg-red-50 text-red-800', 'icon' => 'exclamation-circle'],
    ];
@endphp

@foreach ($types as $key => $style)
    @if (session($key))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-cloak
             x-transition.opacity.duration.200ms role="status"
             class="fixed right-4 top-4 z-[60] flex w-[calc(100%-2rem)] max-w-sm items-start gap-3 rounded-lg border p-4 text-sm shadow-lg {{ $style['class'] }}">
            <x-ui.icon :name="$style['icon']" class="mt-0.5 h-5 w-5" />
            <p class="flex-1 leading-relaxed">{{ session($key) }}</p>
            <button type="button" @click="show = false" aria-label="Tutup" class="-m-1 rounded p-1 opacity-60 transition hover:opacity-100">
                <x-ui.icon name="x-mark" class="h-4 w-4" />
            </button>
        </div>
    @endif
@endforeach