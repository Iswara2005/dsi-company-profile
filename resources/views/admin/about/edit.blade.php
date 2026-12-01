@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <x-admin.page-header title="Tentang Kami" description="Atur isi halaman Tentang Kami di website: bagian utama (hero), profil, visi, misi, dan keunggulan perusahaan." />

    {{-- Hero punya form sendiri (form tidak boleh bersarang), disimpan terpisah dari isi halaman di bawahnya --}}
    <x-admin.hero-editor page="about" :hero="$hero" :content="$heroContent" class="mt-8" />

    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @csrf
        @method('PUT')

        <x-admin.card title="Profil Perusahaan" description="Foto dan teks pengantar di bagian atas halaman.">
            <div class="space-y-6">
                <x-admin.section-preview>
                    <x-web.about.profile :image="$content['image']" :profile="$content['profile']" />
                </x-admin.section-preview>

                <div class="space-y-3">
                    <x-ui.file-upload name="image" label="Foto Profil"
                                      :current="$about->image_url"
                                      hint="Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto." />

                    @if ($about->image)
                        <x-ui.checkbox name="remove_image" label="Kembalikan ke foto bawaan website (foto saat ini akan dihapus)"
                                       :checked="(bool) old('remove_image', false)" />
                    @endif
                </div>

                <x-ui.textarea name="profile" label="Profil Perusahaan" rows="9"
                               :value="old('profile', $about->profile)"
                               hint="Pisahkan paragraf dengan satu baris kosong." required />
            </div>
        </x-admin.card>

        <x-admin.card title="Visi dan Misi" description="Visi berupa satu kalimat. Misi berupa daftar bernomor yang urutannya bisa diatur.">
            <div class="space-y-6">
                <x-admin.section-preview>
                    <x-web.about.vision-mission :vision="$content['vision']" :missions="$content['missions']" />
                </x-admin.section-preview>

                <x-ui.textarea name="vision" label="Visi" rows="3"
                               :value="old('vision', $about->vision)"
                               hint="Maksimal 500 karakter." required />

                <x-admin.repeater name="missions" :rows="old('missions', $about->missions)"
                                  title="Misi"
                                  description="Tiap baris menjadi satu nomor misi di website."
                                  add-label="Tambah Misi" row-label="Misi"
                                  empty-text='Belum ada misi. Klik "Tambah Misi" untuk menambahkan.'
                                  :fields="[
                                      ['key' => 'text', 'type' => 'textarea', 'label' => 'Isi misi', 'rows' => 2, 'placeholder' => 'Tulis satu misi perusahaan'],
                                  ]" />
            </div>
        </x-admin.card>

        <x-admin.card title="Keunggulan Kami" description="Bagian gelap berisi kotak-kotak keunggulan perusahaan.">
            <div class="space-y-6">
                <x-admin.section-preview>
                    <x-web.about.advantages :intro="$content['advantages_intro']" :image="$content['advantages_image']" :advantages="$content['advantages']" />
                </x-admin.section-preview>

                <x-ui.textarea name="advantages_intro" label="Pengantar" rows="3"
                               :value="old('advantages_intro', $about->advantages_intro)"
                               hint="Opsional. Kalimat pengantar di bawah judul Keunggulan Kami. Maksimal 1000 karakter." />

                <div class="space-y-3">
                    <x-ui.file-upload name="advantages_image" label="Foto Latar"
                                      :current="$about->advantages_image_url"
                                      hint="Opsional. Pilih foto yang gelap agar tulisan tetap terbaca. JPG, PNG, atau WebP, maksimal 2 MB. Jika kosong, memakai foto bawaan website." />

                    @if ($about->advantages_image)
                        <x-ui.checkbox name="remove_advantages_image" label="Kembalikan ke foto latar bawaan website (foto saat ini akan dihapus)"
                                       :checked="(bool) old('remove_advantages_image', false)" />
                    @endif
                </div>

                <x-admin.repeater name="advantages" :rows="old('advantages', $about->advantages)"
                                  title="Daftar Keunggulan"
                                  description="Tiap baris menjadi satu kotak. Kotak tersusun 3 per baris di layar lebar."
                                  add-label="Tambah Keunggulan" row-label="Keunggulan"
                                  empty-text='Belum ada keunggulan. Klik "Tambah Keunggulan" untuk menambahkan.'
                                  :fields="[
                                      ['key' => 'icon', 'type' => 'icon', 'label' => 'Ikon', 'options' => config('admin.group_icons')],
                                      ['key' => 'title', 'type' => 'text', 'label' => 'Judul keunggulan', 'placeholder' => 'Judul keunggulan'],
                                      ['key' => 'description', 'type' => 'textarea', 'label' => 'Deskripsi keunggulan', 'rows' => 3, 'placeholder' => 'Penjelasan singkat keunggulan ini'],
                                  ]" />
            </div>
        </x-admin.card>

        <div class="flex items-center justify-end gap-3">
            <x-ui.button :href="route('admin.dashboard')" variant="secondary">Batal</x-ui.button>
            <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
        </div>
    </form>
@endsection