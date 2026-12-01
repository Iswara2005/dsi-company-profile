{{-- Tanpa props. Menampilkan session 'success' dan 'error' sebagai kotak di tengah layar yang hilang otomatis (berhasil 3 detik, gagal 5 detik); bisa ditutup lewat tombol Tutup, klik di luar kotak, atau tombol Esc. Dipasang sekali di layout --}}
@php
    $types = [
        'success' => ['title' => 'Berhasil', 'icon' => 'check-circle', 'circle' => 'bg-green-100 text-green-600', 'seconds' => 3],
        'error' => ['title' => 'Gagal', 'icon' => 'exclamation-circle', 'circle' => 'bg-red-100 text-red-600', 'seconds' => 5],
    ];
@endphp

@foreach ($types as $key => $style)
    @if (session($key))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ $style['seconds'] * 1000 }})"
             x-show="show" x-cloak x-transition.opacity.duration.200ms
             @click.self="show = false" @keydown.escape.window="show = false"
             role="status" aria-live="polite"
             class="fixed inset-0 z-[60] flex items-center justify-center bg-brand-black/40 p-4">
            <div class="w-full max-w-sm rounded-2xl bg-white p-8 text-center shadow-2xl">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full {{ $style['circle'] }}">
                    <x-ui.icon :name="$style['icon']" stroke="2" class="h-9 w-9" />
                </span>

                <p class="mt-5 text-lg font-bold text-brand-black">{{ $style['title'] }}</p>
                <p class="mt-1.5 text-sm leading-relaxed text-neutral-600">{{ session($key) }}</p>

                <x-ui.button variant="secondary" size="sm" class="mt-6" @click="show = false">Tutup</x-ui.button>
            </div>
        </div>
    @endif
@endforeach