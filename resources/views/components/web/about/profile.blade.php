{{-- Props: image (link foto profil, boleh kosong), profile (array paragraf). Bagian "Profil Perusahaan" di Tentang Kami; dipakai halaman publik dan gambaran di CMS --}}
@props(['image' => null, 'profile'])

<x-web.section id="profil">
    <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">

        {{-- Foto kotak tanpa lengkung. Saat kursor di atas foto, muncul garis dan siluet merah di tepinya (hanya transisi box-shadow, ringan) --}}
        <div class="group relative isolate">
            <div class="relative overflow-hidden bg-brand-black transition-shadow duration-300 hover:shadow-[0_0_0_3px_var(--color-brand-red),0_0_28px_4px_rgba(250,2,3,0.45)] motion-reduce:transition-none">
                @if ($image)
                    <img src="{{ $image }}" alt="Profil {{ config('company.name') }}" loading="lazy"
                         class="aspect-[4/3] w-full object-cover grayscale-[40%] transition duration-700 ease-out group-hover:scale-105 group-hover:grayscale-0 motion-reduce:transition-none">
                @else
                    <div class="aspect-[4/3] w-full" aria-hidden="true"></div>
                @endif
            </div>
        </div>

        <div>
            <x-web.section-heading title="Profil Perusahaan" :side="true" />

            <div class="mt-6 space-y-5 text-justify leading-relaxed text-neutral-600">
                @foreach ($profile as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </div>
</x-web.section>