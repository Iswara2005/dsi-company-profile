@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <x-admin.page-header title="Beranda" description="Atur isi halaman Beranda di website: bagian utama (hero) dan keunggulan perusahaan." />

    <form method="POST" action="{{ route('admin.home.update') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @csrf
        @method('PUT')

        <x-admin.card title="Bagian Utama (Hero)" description="Foto besar dengan judul di bagian paling atas Beranda. Tulisan di hero selalu berwarna putih.">
            <div class="space-y-6">
                <x-admin.section-preview>
                    <x-web.hero :hero="$content['hero']" />
                </x-admin.section-preview>

                <div class="space-y-3">
                    <x-ui.file-upload name="hero_image" label="Foto Hero"
                                      :current="$home->hero_image_url"
                                      hint="Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto." />

                    @if ($home->hero_image)
                        <x-ui.checkbox name="remove_hero_image" label="Kembalikan ke foto bawaan website (foto saat ini akan dihapus)"
                                       :checked="(bool) old('remove_hero_image', false)" />
                    @endif
                </div>

                <x-ui.input name="hero_title" label="Judul" :value="old('hero_title', $home->hero_title)" required />

                <x-ui.textarea name="hero_description" label="Deskripsi" rows="4"
                               :value="old('hero_description', $home->hero_description)"
                               hint="Maksimal 500 karakter." required />

                <x-ui.input name="hero_button_label" label="Teks Tombol"
                            :value="old('hero_button_label', $home->hero_button_label)"
                            placeholder="Contoh: Lihat Bidang Usaha" />
                <p class="-mt-4 text-xs text-neutral-400">Opsional. Tombol mengarah ke halaman Bidang Usaha. Kosongkan jika hero tanpa tombol.</p>
            </div>
        </x-admin.card>

        <x-admin.card title="Mengapa Memilih Kami" description="Bagian keunggulan perusahaan di tengah halaman Beranda.">
            <div class="space-y-6">
                <x-admin.section-preview>
                    <x-web.home.highlights :intro="$content['highlights_intro']" :highlights="$content['highlights']" />
                </x-admin.section-preview>

                <x-ui.textarea name="highlights_intro" label="Pengantar" rows="3"
                               :value="old('highlights_intro', $home->highlights_intro)"
                               hint="Opsional. Kalimat pengantar di bawah judul. Maksimal 1000 karakter." />

                <x-admin.repeater name="highlights" :rows="$highlightRows"
                                  title="Daftar Keunggulan"
                                  description="Tiap baris menjadi satu kartu. Kartu tersusun 2 per baris di layar lebar."
                                  add-label="Tambah Keunggulan" row-label="Keunggulan"
                                  empty-text='Belum ada keunggulan. Klik "Tambah Keunggulan" untuk menambahkan.'
                                  :fields="[
                                      ['key' => 'icon', 'type' => 'icon', 'label' => 'Ikon', 'options' => config('admin.group_icons')],
                                      ['key' => 'title', 'type' => 'text', 'label' => 'Judul keunggulan', 'placeholder' => 'Judul keunggulan'],
                                      ['key' => 'description', 'type' => 'textarea', 'label' => 'Deskripsi keunggulan', 'rows' => 3, 'placeholder' => 'Penjelasan singkat keunggulan ini'],
                                      ['key' => 'image', 'type' => 'image', 'label' => 'Foto latar kartu'],
                                  ]" />
            </div>
        </x-admin.card>

        <div class="flex items-center justify-end gap-3">
            <x-ui.button :href="route('admin.dashboard')" variant="secondary">Batal</x-ui.button>
            <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
        </div>
    </form>
@endsection