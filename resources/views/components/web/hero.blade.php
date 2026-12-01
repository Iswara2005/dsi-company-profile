{{-- Props: hero (array: image, title, description, button [label, route] - opsional). Hero seragam untuk semua halaman, dengan animasi masuk ringan (hanya opacity/transform, dimatikan otomatis bagi pengguna yang mengaktifkan 'reduce motion'). Judul putih penuh (penanda [[ ]] pada judul dibuang). Foto di latar; panel gelap miring di kiri (area teks) dengan garis merah tipis di tepinya yang memudar ke bawah; area kanan memperlihatkan foto lebih terang. Bentuk diatur lewat --top dan --bottom (lebar panel di sisi atas dan bawah). Jika image kosong, latar hitam --}}
@props(['hero'])

@use('App\Helpers\TitleHelper')

<section class="relative isolate flex h-[calc(100svh-5rem)] max-h-[820px] min-h-[600px] items-center overflow-hidden bg-brand-black text-white lg:[--bottom:52%] lg:[--top:64%]">

    @if (! empty($hero['image']))
        <img src="{{ $hero['image'] }}" alt="" fetchpriority="high"
             class="absolute inset-0 -z-30 h-full w-full object-cover motion-safe:animate-hero-zoom">
    @endif

    {{-- Pelapis seluruh foto = kegelapan sisi KANAN: 50% --}}
    <div class="absolute inset-0 -z-20 bg-brand-black/50" aria-hidden="true"></div>

    {{-- Panel gelap area teks (sisi KIRI): total kegelapan 90%.
         Ditumpuk di atas pelapis 50%, jadi opasitasnya 80% (1 - (1 - 0,50) x (1 - 0,80) = 0,90).
         Di bawah lg menutupi seluruh foto, di lg ke atas berbentuk miring --}}
    <div class="absolute inset-0 -z-10 bg-brand-black/80 motion-safe:animate-hero-fade lg:[clip-path:polygon(0_0,var(--top)_0,var(--bottom)_100%,0_100%)]" aria-hidden="true"></div>

    {{-- Garis merah di tepi miring panel, dari 30% tinggi hero sampai dasar; transparan di dasar, makin ke atas makin jelas --}}
    <div class="absolute inset-x-0 bottom-0 top-[30%] -z-10 hidden bg-linear-to-t from-transparent to-brand-red motion-safe:animate-hero-fade [animation-delay:400ms] lg:block lg:[clip-path:polygon(calc(var(--top)_*_0.7_+_var(--bottom)_*_0.3)_0,calc(var(--top)_*_0.7_+_var(--bottom)_*_0.3_+_4%)_0,calc(var(--bottom)_+_4%)_100%,var(--bottom)_100%)]" aria-hidden="true"></div>

    <div class="mx-auto w-full max-w-7xl px-6 py-24">
        <div class="max-w-2xl">
            <h1 class="text-4xl font-extrabold leading-[1.1] tracking-tight text-balance text-white motion-safe:animate-hero-rise [animation-delay:100ms] sm:text-5xl">{{ TitleHelper::plain($hero['title']) }}</h1>
            <div class="mt-6 h-1 w-16 origin-left rounded bg-brand-red motion-safe:animate-bar-in [animation-delay:350ms]"></div>
            <p class="mt-6 text-lg leading-relaxed text-neutral-200 motion-safe:animate-hero-rise [animation-delay:300ms]">{{ $hero['description'] }}</p>

            @if (! empty($hero['button']))
                <div class="mt-10 motion-safe:animate-hero-rise [animation-delay:500ms]">
                    <x-ui.button :href="route($hero['button']['route'])" size="lg">{{ $hero['button']['label'] }}</x-ui.button>
                </div>
            @endif
        </div>
    </div>
</section>