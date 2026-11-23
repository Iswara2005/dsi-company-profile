{{-- Props: icon (nama icon di x-ui.icon), title, image (link foto latar, opsional; kosong = latar hitam). Slot = deskripsi singkat. Kartu keunggulan berlatar foto. Saat kursor di atas kartu: kartu dan foto zoom in, foto sedikit lebih cerah --}}
@props(['icon', 'title', 'image' => null])

<div {{ $attributes->merge(['class' => 'group relative isolate flex min-h-64 flex-col overflow-hidden rounded-xl bg-brand-black p-7 text-white transition duration-500 ease-out hover:z-10 hover:scale-[1.03] hover:shadow-2xl motion-reduce:transition-none motion-reduce:hover:scale-100']) }}>
    @if ($image)
        <img src="{{ $image }}" alt="" loading="lazy"
             class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
    @endif

    {{-- Lapisan gelap agar tulisan putih terbaca; menipis sedikit saat hover sehingga foto terlihat lebih cerah --}}
    <div class="absolute inset-0 -z-10 bg-linear-to-t from-brand-black via-brand-black/70 to-brand-black/30 transition-opacity duration-500 group-hover:opacity-85 motion-reduce:transition-none" aria-hidden="true"></div>

    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-red text-white">
        <x-ui.icon :name="$icon" class="h-6 w-6" />
    </div>

    <div class="mt-auto pt-10">
        <h3 class="text-lg font-semibold">{{ $title }}</h3>
        {{-- min-h-12 (tinggi 2 baris) menjaga judul antar kartu tetap sejajar walau panjang deskripsinya berbeda --}}
        <p class="mt-2 min-h-12 text-sm leading-relaxed text-neutral-200">{{ $slot }}</p>
    </div>

    {{-- Garis merah di dasar kartu memanjang saat kursor di atas kartu --}}
    <div class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-brand-red transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none" aria-hidden="true"></div>
</div>