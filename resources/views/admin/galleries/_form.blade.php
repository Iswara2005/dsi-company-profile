@csrf

<div class="space-y-6">
    <x-ui.input name="title" label="Judul Foto" :value="old('title', $gallery->title ?? '')"
                placeholder="mis. Ruang Meeting" required />

    <x-ui.file-upload name="image" label="Foto"
                      :current="isset($gallery) ? $gallery->image_url : null"
                      :required="! isset($gallery)"
                      hint="Format JPG, PNG, atau WebP, maksimal 2 MB. Saat mengedit, kosongkan jika tidak ingin mengganti foto." />
</div>

<div class="mt-8 flex items-center justify-end gap-3 border-t border-neutral-100 pt-6">
    <x-ui.button :href="route('admin.galleries.index')" variant="secondary">Batal</x-ui.button>
    <x-ui.button type="submit">Simpan</x-ui.button>
</div>