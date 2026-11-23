@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <x-admin.page-header title="Kontak" description="Atur halaman Kontak: bagian utama (hero), alamat, telepon, WhatsApp, email, dan peta. Alamat, telepon, dan email juga tampil di footer serta ajakan menghubungi di semua halaman.">
        <x-slot:actions>
            <x-ui.button :href="route('contact')" target="_blank" rel="noopener" variant="secondary" size="sm" class="gap-2">
                <x-ui.icon name="arrow-up-right" stroke="2" class="h-4 w-4" />
                Lihat Halaman
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.contact.update') }}" enctype="multipart/form-data" class="mt-8 max-w-3xl space-y-8">
        @csrf
        @method('PUT')

        <x-admin.card title="Bagian Utama (Hero)" description="Foto besar dengan judul di bagian atas halaman Kontak. Untuk kata berwarna merah pada judul, apit dengan [[ dan ]], contoh: Kontak [[Kami]].">
            <div class="space-y-6">
                <div class="space-y-3">
                    <x-ui.file-upload name="hero_image" label="Foto Hero"
                                      :current="$contact->hero_image_url"
                                      hint="Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto." />

                    @if ($contact->hero_image)
                        <x-ui.checkbox name="remove_hero_image" label="Hapus foto ini (website menampilkan latar hitam polos)"
                                       :checked="(bool) old('remove_hero_image', false)" />
                    @endif
                </div>

                <x-ui.input name="hero_title" label="Judul" :value="old('hero_title', $contact->hero_title)" required />

                <x-ui.textarea name="hero_description" label="Deskripsi" rows="3"
                               :value="old('hero_description', $contact->hero_description)"
                               hint="Maksimal 500 karakter." required />
            </div>
        </x-admin.card>

        <x-admin.card title="Informasi Kontak" description="Tampil di halaman Kontak, footer, dan kartu Hubungi langsung.">
            <div class="space-y-6">
                <x-ui.textarea name="address" label="Alamat" rows="3"
                               :value="old('address', $contact->address)"
                               hint="Maksimal 500 karakter." required />

                <x-ui.input name="phone" label="Nomor Telepon" :value="old('phone', $contact->phone)"
                            placeholder="Contoh: 0851-0042-9026" required />
                <p class="-mt-4 text-xs text-neutral-400">Boleh memakai spasi atau strip. Tombol telepon dibuat otomatis dari nomor ini.</p>

                <x-ui.input name="whatsapp_number" label="Nomor WhatsApp" :value="old('whatsapp_number', $contact->whatsapp_number)"
                            placeholder="Contoh: 6285100429026" inputmode="numeric" required />
                <p class="-mt-4 text-xs text-neutral-400">Pakai kode negara tanpa tanda + (62 untuk Indonesia, bukan 0). Dipakai untuk form pesan di halaman Kontak.</p>

                <x-ui.input name="email" label="Email" type="email" :value="old('email', $contact->email)"
                            placeholder="Contoh: nama@perusahaan.com" />
                <p class="-mt-4 text-xs text-neutral-400">Opsional. Jika dikosongkan, baris email disembunyikan di website.</p>
            </div>
        </x-admin.card>

        <x-admin.card title="Peta Lokasi" description="Link dari Google Maps. Keduanya harus diawali https://.">
            <div class="space-y-6">
                <x-ui.input name="maps_url" label="Link Google Maps" :value="old('maps_url', $contact->maps_url)"
                            placeholder="https://maps.app.goo.gl/..." required />
                <p class="-mt-4 text-xs text-neutral-400">Dibuka saat pengunjung mengeklik alamat. Di Google Maps: cari lokasi, klik Bagikan, lalu salin link.</p>

                <x-ui.input name="maps_embed_url" label="Link Peta Sematan" :value="old('maps_embed_url', $contact->maps_embed_url)"
                            placeholder="https://www.google.com/maps/embed?pb=..." required />
                <p class="-mt-4 text-xs text-neutral-400">Peta yang tampil di halaman Kontak. Di Google Maps: Bagikan, tab Sematkan peta, salin isi src="..." dari kode iframe (tanpa tanda kutip).</p>
            </div>
        </x-admin.card>

        <div class="flex items-center justify-end gap-3">
            <x-ui.button :href="route('admin.dashboard')" variant="secondary">Batal</x-ui.button>
            <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
        </div>
    </form>
@endsection