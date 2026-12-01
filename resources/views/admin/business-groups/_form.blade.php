@csrf

<div class="space-y-6">
    @isset($preview)
        <x-admin.section-preview label="Gambaran kartu di website (tampilan saat ini, berubah setelah disimpan)">
            <div class="mx-auto w-[34rem] max-w-full p-6">
                <x-web.feature-card
                    :icon="$preview['icon']"
                    :icon-image="$preview['icon_image']"
                    :title="$preview['title']"
                    :image="$preview['image']">
                    {{ $preview['summary'] }}
                </x-web.feature-card>
            </div>
        </x-admin.section-preview>
    @endisset

    <x-ui.input name="title" label="Nama Kelompok" :value="old('title', $group->title ?? '')"
                placeholder="mis. Komputer & Piranti Lunak" required />

    <x-ui.textarea name="summary" label="Ringkasan" rows="2"
                   :value="old('summary', $group->summary ?? '')"
                   hint="Tampil di kartu kelompok pada beranda dan halaman Bidang Usaha. Maksimal 255 karakter." required />

    <div class="space-y-3">
        <x-ui.file-upload name="image" label="Foto Kelompok"
                          :current="isset($group) ? $group->image_url : null"
                          :required="! isset($group)"
                          hint="Tampil di kartu beranda dan menjadi foto cadangan untuk layanan yang belum punya foto. JPG, PNG, atau WebP, maksimal 2 MB. Saat mengedit, kosongkan jika tidak ingin mengganti foto." />

        @if (isset($group) && ! empty($defaultImage) && $group->image !== $defaultImage)
            <x-ui.checkbox name="reset_image" label="Kembalikan ke foto bawaan (foto saat ini akan dihapus)"
                           :checked="(bool) old('reset_image', false)" />
        @endif
    </div>

    <div class="space-y-5 rounded-lg border border-neutral-200 p-4">
        <div>
            <p class="text-sm font-semibold text-brand-black">Ikon</p>
            <p class="mt-0.5 text-xs text-neutral-400">Pilih ikon bawaan, atau unggah ikon sendiri. Jika ikon unggahan ada, itu yang dipakai di website.</p>
        </div>

        <x-ui.icon-picker name="icon" label="Ikon Bawaan" :options="config('admin.group_icons')"
                          :value="old('icon', $group->icon ?? 'squares')" />

        <x-ui.file-upload name="icon_image" label="Ikon Unggahan (opsional)" fit="contain"
                          accept="image/png,image/webp"
                          :current="isset($group) ? $group->icon_image_url : null"
                          hint="PNG atau WebP satu warna dengan latar transparan, berbentuk persegi (mis. 256 x 256 px), maksimal 512 KB. Di website warnanya otomatis mengikuti warna merek (merah, putih saat aktif), jadi warna asli ikon tidak dipakai." />

        @if (isset($group) && $group->icon_image)
            <x-ui.checkbox name="remove_icon_image" label="Hapus ikon unggahan dan pakai ikon bawaan"
                           :checked="(bool) old('remove_icon_image', false)" />
        @endif
    </div>
</div>

<div class="mt-8 flex items-center justify-end gap-3 border-t border-neutral-100 pt-6">
    <x-ui.button :href="route('admin.business-groups.index')" variant="secondary">Batal</x-ui.button>
    <x-ui.button type="submit">Simpan</x-ui.button>
</div>