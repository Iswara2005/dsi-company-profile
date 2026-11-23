<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-white font-sans text-neutral-800 antialiased">

    <x-ui.flash-message />

    {{-- Garis merah tipis di atas (hanya HP) --}}
    <div class="h-1 bg-brand-red lg:hidden" aria-hidden="true"></div>

    <div class="grid min-h-svh lg:grid-cols-[1.1fr_1fr]">

        {{-- Panel merek (hanya desktop): foto hero beranda + lapisan hitam 90% + garis merah miring, selaras hero website --}}
        <aside class="relative isolate hidden flex-col justify-between p-14 text-white lg:flex">

            <div class="absolute inset-0 -z-10 overflow-hidden bg-brand-black lg:[clip-path:polygon(0_0,100%_0,calc(100%_-_4rem)_100%,0_100%)]">
                @if (config('company.heroes.home.image'))
                    <img src="{{ config('company.heroes.home.image') }}" alt=""
                         class="absolute inset-0 h-full w-full object-cover motion-safe:animate-hero-zoom">
                @endif
                <div class="absolute inset-0 bg-brand-black/90"></div>
            </div>

            {{-- Garis merah di tepi miring, makin ke bawah makin transparan --}}
            <div class="absolute inset-y-0 right-0 -z-10 w-16 bg-linear-to-b from-brand-red to-transparent [clip-path:polygon(calc(100%_-_0.25rem)_0,100%_0,0.25rem_100%,0_100%)]" aria-hidden="true"></div>

            <div class="inline-block self-start rounded-lg bg-white p-3 motion-safe:animate-hero-fade">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ config('company.name') }}" class="h-14 w-auto">
            </div>

            <div class="max-w-lg motion-safe:animate-hero-rise [animation-delay:150ms]">
                <h2 class="text-5xl font-extrabold leading-[1.08] tracking-tight text-balance">
                    Satu panel untuk <span class="text-brand-red">seluruh konten</span> website.
                </h2>
                <div class="mt-7 h-1 w-14 origin-left rounded bg-brand-red motion-safe:animate-bar-in [animation-delay:400ms]"></div>
                <p class="mt-7 max-w-md text-base leading-relaxed text-neutral-300">
                    Perbarui informasi dan konten {{ config('company.name') }} dengan cepat, rapi, dan aman.
                </p>
            </div>

            {{-- Penyeimbang agar judul tetap di tengah (pengganti baris copyright yang dihapus) --}}
            <div aria-hidden="true"></div>
        </aside>

        <main class="flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-sm motion-safe:animate-hero-rise">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ config('company.name') }}" class="mb-10 h-14 w-auto lg:hidden">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>