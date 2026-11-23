{{-- Props: companyName, tagline, menu (array: label, route), address, mapsUrl, phone, phoneLink, email (opsional; baris email tampil hanya jika diisi) --}}
@props(['companyName', 'tagline', 'menu', 'address', 'mapsUrl', 'phone', 'phoneLink', 'email' => null])

<footer class="bg-brand-black text-neutral-300">
    {{-- Logo dan kontak dibuat sama lebar agar Tautan Cepat tepat berada di tengah --}}
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6 py-16 md:flex-row md:justify-between">

        <div class="md:w-64 lg:w-80">
            <div class="inline-block rounded-lg bg-white p-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $companyName }}" class="h-16 w-auto">
            </div>
            <p class="mt-6 text-sm leading-relaxed text-neutral-400">{{ $tagline }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Tautan Cepat</h3>
            <div class="mt-3 h-0.5 w-10 bg-brand-red" aria-hidden="true"></div>
            <ul class="mt-6 space-y-3 text-sm">
                @foreach ($menu as $item)
                    <li><a href="{{ route($item['route']) }}" class="transition hover:text-brand-red">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="md:w-64 lg:w-80">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Kontak</h3>
            <div class="mt-3 h-0.5 w-10 bg-brand-red" aria-hidden="true"></div>
            <ul class="mt-6 space-y-4 text-sm leading-relaxed">
                <x-web.contact-item icon="phone" :href="'tel:'.$phoneLink">{{ $phone }}</x-web.contact-item>
                @if ($email)
                    <x-web.contact-item icon="envelope" :href="'mailto:'.$email">{{ $email }}</x-web.contact-item>
                @endif
                <x-web.contact-item icon="map-pin" :href="$mapsUrl" target="_blank" rel="noopener">{{ $address }}</x-web.contact-item>
            </ul>
        </div>
    </div>

    <div class="border-t border-neutral-800">
        <p class="mx-auto max-w-7xl px-6 py-6 text-center text-xs text-neutral-500">
            &copy; {{ date('Y') }} {{ $companyName }}. Hak cipta dilindungi.
        </p>
    </div>
</footer>