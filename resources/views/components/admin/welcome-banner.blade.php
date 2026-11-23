{{-- Props: name (nama user), date (teks tanggal), company (nama perusahaan). Banner hitam dengan garis merah miring, selaras hero website --}}
@props(['name', 'date', 'company'])

<section class="relative isolate overflow-hidden rounded-2xl bg-brand-black px-6 py-8 text-white sm:px-10 sm:py-10">
    {{-- Dekorasi: pita merah miring di sisi kanan (disembunyikan di HP agar teks tetap terbaca) --}}
    <div class="absolute inset-y-0 right-0 -z-10 hidden w-1/3 bg-linear-to-l from-brand-red/20 to-transparent sm:block" aria-hidden="true"></div>
    <div class="absolute -right-6 top-0 -z-10 hidden h-full w-28 -skew-x-12 bg-brand-red/10 sm:block" aria-hidden="true"></div>
    <div class="absolute right-28 top-0 -z-10 hidden h-full w-1 -skew-x-12 bg-linear-to-b from-brand-red to-transparent sm:block" aria-hidden="true"></div>

    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-neutral-400">{{ $date }}</p>

    <h1 class="mt-3 max-w-2xl text-2xl font-extrabold leading-tight tracking-tight text-balance sm:text-3xl">
        Selamat datang kembali, <span class="text-brand-red">{{ $name }}</span>
    </h1>

    <div class="mt-5 h-1 w-12 rounded bg-brand-red"></div>

    <p class="mt-5 max-w-xl text-sm leading-relaxed text-neutral-400">
        Pantau ringkasan konten website {{ $company }} dan perubahan terbaru dari satu tempat.
    </p>
</section>