{{-- Props: hero (model dengan hero_image, hero_image_url, hero_title, hero_description, hero_button_label), content (array hero untuk gambaran, bentuk yang sama dengan <x-web.hero>), button-hint (keterangan tombol; jika diisi, isian Teks Tombol tampil), remove-label (teks checkbox hapus foto). Nama isian tetap: hero_image, remove_hero_image, hero_title, hero_description, hero_button_label. Dipakai form hero semua halaman agar tampilannya seragam dengan Beranda --}}
@props(['hero', 'content', 'buttonHint' => null, 'removeLabel' => 'Kembalikan ke foto bawaan website (foto saat ini akan dihapus)'])

<div class="space-y-6">
    <x-admin.section-preview>
        <x-web.hero :hero="$content" />
    </x-admin.section-preview>

    <div class="space-y-3">
        <x-ui.file-upload name="hero_image" label="Foto Hero"
                          :current="$hero->hero_image_url"
                          hint="Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto." />

        @if ($hero->hero_image)
            <x-ui.checkbox name="remove_hero_image" :label="$removeLabel"
                           :checked="(bool) old('remove_hero_image', false)" />
        @endif
    </div>

    <x-ui.input name="hero_title" label="Judul" :value="old('hero_title', $hero->hero_title)" required />

    <x-ui.textarea name="hero_description" label="Deskripsi" rows="4"
                   :value="old('hero_description', $hero->hero_description)"
                   hint="Maksimal 500 karakter." required />

    @if ($buttonHint)
        <x-ui.input name="hero_button_label" label="Teks Tombol"
                    :value="old('hero_button_label', $hero->hero_button_label)"
                    placeholder="Contoh: Hubungi Kami" />
        <p class="-mt-4 text-xs text-neutral-400">{{ $buttonHint }}</p>
    @endif
</div>