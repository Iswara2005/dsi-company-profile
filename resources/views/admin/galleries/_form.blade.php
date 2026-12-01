@csrf

{{-- ===== 1. Judul (dan gambaran saat edit) ===== --}}
<x-admin.card title="Informasi Foto" description="Judul tampil saat foto disentuh kursor dan di bawah foto yang diperbesar di halaman Galeri.">
    <div class="space-y-6">
        @isset($gallery)
            <x-admin.section-preview label="Foto yang sedang Anda edit: {{ $gallery->title }} (tampilan di halaman Galeri, berubah setelah disimpan)">
                <div class="mx-auto w-[34rem] max-w-full p-6">
                    <div class="relative aspect-[4/3] overflow-hidden bg-brand-black">
                        <img src="{{ $gallery->image_url }}" alt="" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-linear-to-t from-brand-black/80 via-transparent to-transparent"></div>
                        <p class="absolute inset-x-0 bottom-0 p-5 font-semibold text-white">{{ $gallery->title }}</p>
                        <div class="absolute inset-x-0 bottom-0 h-1 bg-brand-red"></div>
                    </div>
                </div>
            </x-admin.section-preview>
        @endisset

        <x-ui.input name="title" label="Judul Foto" :value="old('title', $gallery->title ?? '')"
                    placeholder="mis. Ruang Meeting" required />
    </div>
</x-admin.card>

{{-- ===== 2. File foto ===== --}}
<x-admin.card title="File Foto" description="Foto yang ditampilkan di halaman Galeri website.">
    <x-ui.file-upload name="image" label="Foto"
                      :current="isset($gallery) ? $gallery->image_url : null"
                      :required="! isset($gallery)"
                      hint="Format JPG, PNG, atau WebP, maksimal 2 MB. Saat mengedit, kosongkan jika tidak ingin mengganti foto." />
</x-admin.card>

<div class="flex items-center justify-end gap-3">
    <x-ui.button :href="route('admin.galleries.index')" variant="secondary">Kembali</x-ui.button>
    <x-ui.button type="submit">Simpan</x-ui.button>
</div>