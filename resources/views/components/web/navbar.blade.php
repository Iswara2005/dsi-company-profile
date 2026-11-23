{{-- Props: menu (array: label, route, dropdown?), businessLines (array kelompok: slug, title), companyName --}}
@props(['menu', 'businessLines', 'companyName'])

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-neutral-200 bg-white">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6">

        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $companyName }}" class="h-14 w-auto">
        </a>

        {{-- Menu desktop --}}
        <nav class="hidden h-full items-stretch text-sm font-medium text-brand-black lg:flex" aria-label="Menu utama">
            @foreach ($menu as $item)
                @if (! empty($item['dropdown']))
                    {{-- Tanpa "relative": panel mega menu mengikuti lebar header (header bersifat sticky) --}}
                    <div class="group/dd flex">
                        <x-web.nav-link :route="$item['route']" class="gap-1.5">
                            {{ $item['label'] }}
                            <x-ui.icon name="chevron-down" stroke="2.5"
                                       class="h-3.5 w-3.5 transition-transform duration-300 group-hover/dd:rotate-180 group-focus-within/dd:rotate-180 motion-reduce:transition-none" />
                        </x-web.nav-link>

                        {{-- Mega menu: kelompok berjajar dari kiri ke kanan, tiap judul menuju kelompoknya.
                             Jumlah kolom menyesuaikan jumlah kelompok (auto-fit), turun ke baris baru jika tidak muat --}}
                        <div class="invisible absolute inset-x-0 top-full translate-y-2 border-t-[3px] border-brand-red bg-white opacity-0 shadow-xl ring-1 ring-black/5
                                    transition duration-200 ease-out motion-reduce:transition-none
                                    group-hover/dd:visible group-hover/dd:translate-y-0 group-hover/dd:opacity-100
                                    group-focus-within/dd:visible group-focus-within/dd:translate-y-0 group-focus-within/dd:opacity-100">
                            <div class="mx-auto grid max-w-7xl gap-8 px-6 py-6 lg:grid-cols-[repeat(auto-fit,minmax(10rem,1fr))]">
                                @foreach ($businessLines as $line)
                                    <x-web.dropdown-item
                                        :href="route($item['route'], ['kelompok' => $line['slug']]).'#kegiatan'"
                                        :title="$line['title']" />
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <x-web.nav-link :route="$item['route']">{{ $item['label'] }}</x-web.nav-link>
                @endif
            @endforeach
        </nav>

        <div class="hidden lg:block">
            <x-ui.button :href="route('contact')">Kontak</x-ui.button>
        </div>

        {{-- Tombol menu HP --}}
        <button type="button" aria-label="Buka menu" aria-controls="mobile-menu"
                :aria-expanded="open.toString()" @click="open = ! open"
                class="rounded-md p-2 text-brand-black hover:bg-neutral-100 lg:hidden">
            <x-ui.icon name="menu" stroke="2" class="h-7 w-7" />
        </button>
    </div>

    {{-- Menu HP: tertutup otomatis saat salah satu link diklik --}}
    <div id="mobile-menu" x-show="open" x-cloak @click="open = false"
         class="border-t border-neutral-200 bg-white lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-6 py-4 text-sm font-medium text-brand-black">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}" class="rounded-md px-3 py-3 hover:bg-neutral-100">{{ $item['label'] }}</a>
            @endforeach
            <x-ui.button :href="route('contact')" class="mt-2 w-full">Kontak</x-ui.button>
        </nav>
    </div>
</header>