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

    <form method="POST" action="{{ route('admin.contact.update') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @csrf
        @method('PUT')

        {{-- ===== 1. Hero ===== --}}
        <x-admin.card title="Bagian Utama (Hero)" description="Foto besar dengan judul di bagian paling atas halaman Kontak. Tulisan di hero selalu berwarna putih.">
            <x-admin.hero-fields :hero="$contact" :content="$content['hero']"
                                 remove-label="Hapus foto ini (website menampilkan latar hitam polos)" />
        </x-admin.card>

        {{-- ===== 2. Informasi kontak ===== --}}
        <x-admin.card title="Informasi Kontak" description="Tampil di halaman Kontak, footer, dan kartu Hubungi langsung.">
            <div class="space-y-6">
                <x-admin.section-preview label="Gambaran kartu kontak di website (tampilan saat ini, berubah setelah disimpan)">
                    <ul class="grid gap-4 p-6 md:grid-cols-3">
                        <x-web.contact-row icon="map-pin" label="Alamat">{{ $content['address'] }}</x-web.contact-row>
                        <x-web.contact-row icon="phone" label="Telepon">{{ $content['phone'] }}</x-web.contact-row>
                        @if ($content['email'])
                            <x-web.contact-row icon="envelope" label="Email">{{ $content['email'] }}</x-web.contact-row>
                        @endif
                    </ul>
                </x-admin.section-preview>

                <x-ui.textarea name="address" label="Alamat" rows="3"
                               :value="old('address', $contact->address)"
                               hint="Maksimal 500 karakter." required />

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="space-y-2">
                        <x-ui.input name="phone" label="Nomor Telepon" :value="old('phone', $contact->phone)"
                                    placeholder="Contoh: 0851-0042-9026" required />
                        <p class="text-xs text-neutral-400">Boleh memakai spasi atau strip. Tombol telepon dibuat otomatis dari nomor ini.</p>
                    </div>

                    <div class="space-y-2">
                        <x-ui.input name="whatsapp_number" label="Nomor WhatsApp" :value="old('whatsapp_number', $contact->whatsapp_number)"
                                    placeholder="Contoh: 6285100429026" inputmode="numeric" required />
                        <p class="text-xs text-neutral-400">Pakai kode negara tanpa tanda + (62 untuk Indonesia, bukan 0). Dipakai untuk form pesan di halaman Kontak.</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <x-ui.input name="email" label="Email" type="email" :value="old('email', $contact->email)"
                                placeholder="Contoh: nama@perusahaan.com" />
                    <p class="text-xs text-neutral-400">Opsional. Jika dikosongkan, baris email disembunyikan di website.</p>
                </div>
            </div>
        </x-admin.card>

        {{-- ===== 3. Peta ===== --}}
        <x-admin.card title="Peta Lokasi" description="Link dari Google Maps. Keduanya harus diawali https://.">
            <div class="space-y-6">
                @if ($content['maps_embed_url'])
                    <x-admin.section-preview label="Gambaran peta di website (tampilan saat ini, berubah setelah disimpan)">
                        <div class="relative h-[22rem] bg-neutral-100">
                            <iframe src="{{ $content['maps_embed_url'] }}" title="Gambaran peta lokasi" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" class="absolute inset-0 h-full w-full"></iframe>
                        </div>
                    </x-admin.section-preview>
                @endif

                <div class="space-y-2">
                    <x-ui.input name="maps_url" label="Link Google Maps" :value="old('maps_url', $contact->maps_url)"
                                placeholder="https://maps.app.goo.gl/..." required />
                    <p class="text-xs text-neutral-400">Dibuka saat pengunjung mengeklik alamat. Di Google Maps: cari lokasi, klik Bagikan, lalu salin link.</p>
                </div>

                <div class="space-y-2">
                    <x-ui.input name="maps_embed_url" label="Link Peta Sematan" :value="old('maps_embed_url', $contact->maps_embed_url)"
                                placeholder="https://www.google.com/maps/embed?pb=..." required />
                    <p class="text-xs text-neutral-400">Peta yang tampil di halaman Kontak. Di Google Maps: Bagikan, tab Sematkan peta, salin isi src="..." dari kode iframe (tanpa tanda kutip).</p>
                </div>
            </div>
        </x-admin.card>

        <div class="flex items-center justify-end gap-3">
            <x-ui.button :href="route('admin.dashboard')" variant="secondary">Kembali</x-ui.button>
            <x-ui.button type="submit">Simpan Perubahan</x-ui.button>
        </div>
    </form>
@endsection