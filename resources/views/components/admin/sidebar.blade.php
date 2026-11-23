{{-- Props: menu (array bagian: section, items[label, route, icon, pattern]), companyName. Di HP tampil sebagai drawer, dibuka lewat event 'toggle-sidebar' dari <x-admin.topbar> --}}
@props(['menu', 'companyName'])

@php
    // Menu yang route-nya belum dibuat tidak ditampilkan; bagian yang kosong ikut disembunyikan
    $sections = collect($menu)
        ->map(fn (array $section) => [
            'label' => $section['section'],
            'items' => collect($section['items'])->filter(fn (array $item) => Route::has($item['route'])),
        ])
        ->filter(fn (array $section) => $section['items']->isNotEmpty());
@endphp

<div x-data="{ open: false }" @toggle-sidebar.window="open = ! open" @keydown.escape.window="open = false">

    <div x-show="open" x-cloak x-transition.opacity @click="open = false"
         class="fixed inset-0 z-40 bg-brand-black/50 lg:hidden" aria-hidden="true"></div>

    <aside :class="{ 'max-lg:-translate-x-full': ! open }"
           class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-neutral-200 bg-white transition-transform duration-200 max-lg:-translate-x-full motion-reduce:transition-none"
           aria-label="Menu admin">

        <div class="flex h-20 shrink-0 items-center justify-between border-b border-neutral-200 px-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $companyName }}" class="h-11 w-auto">
                <span class="font-heading text-xs font-bold uppercase leading-tight tracking-wider text-neutral-500">Panel<br>Admin</span>
            </a>
            <button type="button" @click="open = false" aria-label="Tutup menu" class="rounded-md p-1.5 text-neutral-500 hover:bg-neutral-100 lg:hidden">
                <x-ui.icon name="x-mark" stroke="2" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6">
            @foreach ($sections as $section)
                <div>
                    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-neutral-400">{{ $section['label'] }}</p>
                    <div class="mt-3 space-y-1">
                        @foreach ($section['items'] as $item)
                            <x-admin.sidebar-link :route="$item['route']" :label="$item['label']" :icon="$item['icon']" :pattern="$item['pattern'] ?? null" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <div class="border-t border-neutral-200 p-4">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-neutral-600 transition hover:bg-neutral-50 hover:text-brand-black">
                <x-ui.icon name="globe" class="h-5 w-5 text-neutral-400" />
                Lihat Website
            </a>

            <div class="mt-3 flex items-center gap-3 rounded-lg bg-neutral-50 p-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-black text-sm font-semibold uppercase text-white">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-brand-black">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-neutral-500">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar"
                            class="rounded-md p-2 text-neutral-500 transition hover:bg-white hover:text-brand-red">
                        <x-ui.icon name="logout" class="h-5 w-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>