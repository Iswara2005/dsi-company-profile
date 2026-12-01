{{-- Props: vision (satu kalimat), missions (array teks misi). Bagian Visi dan Misi di Tentang Kami; tulisan misi berwarna hitam. Dipakai halaman publik dan gambaran di CMS.
     Pita hitam selebar halaman berisi Visi (dengan potongan merah miring di kanan), lalu panel putih Misi yang menumpuk di atas dasar pita.
     Misi = daftar bernomor 2 kolom; jumlah misi bebas bertambah, daftar otomatis mengalir ke bawah. --}}
@props(['vision', 'missions'])

<section id="visi-misi" class="scroll-mt-20 bg-neutral-50 pb-20 lg:pb-28">

    {{-- Visi --}}
    <div class="relative isolate overflow-hidden bg-brand-black pb-32 pt-16 text-white lg:pb-36 lg:pt-20">
        <div class="absolute inset-y-0 right-0 -z-10 hidden w-32 bg-brand-red [clip-path:polygon(44px_0,100%_0,100%_100%,0_100%)] sm:block lg:w-48 xl:w-64" aria-hidden="true"></div>

        <div class="mx-auto max-w-7xl px-6">
            <x-web.section-heading title="Visi" :side="true" />

            <p class="mt-8 max-w-3xl text-2xl font-semibold leading-snug text-balance sm:pr-24 sm:text-3xl lg:pr-0">
                {{ $vision }}
            </p>
        </div>
    </div>

    {{-- Misi: panel putih menumpuk di atas pita hitam --}}
    <div class="relative mx-auto -mt-20 max-w-7xl px-6 lg:-mt-24">
        <div class="border border-t-4 border-neutral-200 border-t-brand-red bg-white p-8 sm:p-10">
            <x-web.section-heading title="Misi" :side="true" />

            <ol class="mt-8 grid border-b border-neutral-200 lg:grid-cols-2 lg:gap-x-12">
                @foreach ($missions as $mission)
                    <li class="group flex items-start gap-4 border-t border-neutral-200 py-5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center border border-brand-red text-xs font-bold text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white motion-reduce:transition-none">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="pt-1.5 text-sm leading-relaxed text-brand-black">{{ $mission }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>