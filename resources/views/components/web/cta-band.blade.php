{{-- Props: title, tone (brand = pita merah | light = judul + kartu kontak hitam). Kata merah pada judul: apit dengan [[ ]], jika tidak ada penanda kata terakhir yang dimerahkan. Tombol WhatsApp mengarah ke halaman Kontak. Slot = kalimat penjelas. Data kontak ($contact) dikirim otomatis oleh View composer di AppServiceProvider. Dipakai di akhir halaman untuk mengajak menghubungi perusahaan --}}
@props(['title', 'tone' => 'brand'])

@use('App\Helpers\TitleHelper')

@if ($tone === 'light')
    <section class="border-t border-neutral-200 bg-neutral-50">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-16 lg:grid-cols-[1.3fr_1fr] lg:gap-16 lg:py-20">

            {{-- Kiri: judul (kata merah) + kalimat penjelas --}}
            <div class="max-w-2xl border-l-4 border-brand-red pl-6">
                <h2 class="text-3xl font-extrabold tracking-tight text-brand-black text-balance sm:text-4xl">{{ TitleHelper::highlight($title) }}</h2>
                <p class="mt-4 leading-relaxed text-neutral-600">{{ $slot }}</p>
            </div>

            {{-- Kanan: kartu kontak langsung (telepon, email, dan tautan ke halaman Kontak) --}}
            <div class="relative overflow-hidden rounded-lg bg-brand-black p-7 text-white">
                <div class="absolute right-0 top-0 h-10 w-48 bg-brand-red [clip-path:polygon(0_0,100%_0,100%_100%,40px_100%)]" aria-hidden="true"></div>

                <p class="text-sm text-neutral-400">Hubungi langsung</p>

                <ul class="mt-5 space-y-4 text-sm">
                    <x-web.contact-item icon="phone" :href="'tel:'.$contact['phone_link']">{{ $contact['phone'] }}</x-web.contact-item>
                    @if ($contact['email'])
                        <x-web.contact-item icon="envelope" :href="'mailto:'.$contact['email']" class="break-all">{{ $contact['email'] }}</x-web.contact-item>
                    @endif
                    <x-web.contact-item icon="chat" :href="route('contact')">Hubungi WhatsApp</x-web.contact-item>
                </ul>
            </div>
        </div>
    </section>
@else
    <section class="bg-brand-red text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-14 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold sm:text-3xl">{{ $title }}</h2>
                <p class="mt-2 max-w-xl text-red-100">{{ $slot }}</p>
            </div>
            <x-ui.button :href="route('contact')" variant="light" size="lg" class="shrink-0">Hubungi Kami</x-ui.button>
        </div>
    </section>
@endif