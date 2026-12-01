{{-- Props: label (judul kecil di atas gambaran). Isi gambaran lewat slot. Menampilkan bagian website versi diperkecil 55% (hanya untuk dilihat, tidak bisa diklik) --}}
@props(['label' => 'Gambaran di website (tampilan saat ini, berubah setelah disimpan)'])

<div>
    <p class="mb-2 text-sm font-medium text-neutral-700">{{ $label }}</p>

    <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white" aria-hidden="true">
        <div class="pointer-events-none select-none [zoom:0.55]">
            {{ $slot }}
        </div>
    </div>
</div>