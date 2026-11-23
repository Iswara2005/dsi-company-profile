@csrf

<div class="space-y-6">
    <x-ui.select name="group_slug" label="Kelompok" :options="$groups"
                 :value="old('group_slug', $activity->group_slug ?? '')"
                 placeholder="Pilih kelompok" required />

    <x-ui.input name="title" label="Judul Layanan" :value="old('title', $activity->title ?? '')"
                placeholder="mis. Perdagangan Besar Piranti Lunak" required />

    <x-ui.textarea name="short" label="Deskripsi Singkat" rows="2"
                   :value="old('short', $activity->short ?? '')"
                   hint="Tampil di kartu pada halaman daftar layanan. Maksimal 255 karakter." required />

    <x-ui.textarea name="description" label="Deskripsi Lengkap" rows="6"
                   :value="old('description', $activity->description ?? '')"
                   hint="Tampil di halaman detail. Pisahkan paragraf dengan satu baris kosong." required />

    <div class="space-y-3">
        <x-ui.file-upload name="image" label="Foto"
                          :current="isset($activity) ? $activity->image_url : null"
                          hint="Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Jika kosong, website memakai foto kelompok." />

        @if (isset($activity) && $activity->image)
            <x-ui.checkbox name="remove_image" label="Hapus foto ini dan pakai foto kelompok"
                           :checked="(bool) old('remove_image', false)" />
        @endif
    </div>

    <x-admin.scope-editor name="scope" :rows="old('scope', $activity->scope ?? [])" />

    <x-ui.checkbox name="show_steps" label="Tampilkan langkah konsultasi IoT di halaman detail (bagian \"Cara Kami Membantu\")"
                   :checked="(bool) old('show_steps', $activity->show_steps ?? false)" />
</div>

<div class="mt-8 flex items-center justify-end gap-3 border-t border-neutral-100 pt-6">
    <x-ui.button :href="route('admin.business-activities.index')" variant="secondary">Batal</x-ui.button>
    <x-ui.button type="submit">Simpan</x-ui.button>
</div>