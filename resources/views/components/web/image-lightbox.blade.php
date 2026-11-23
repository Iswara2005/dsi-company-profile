{{-- Penampil foto layar penuh dengan zoom in/out dan geser. Pasang SEKALI per halaman. Dibuka oleh event 'lightbox-open' dengan data { src, title }, mis. dari tombol foto di x-web.service-card. Kontrol: tombol +/-, gulir mouse, tombol keyboard + - 0, klik dua kali, seret untuk menggeser, cubit dua jari di layar sentuh, Esc untuk menutup --}}
<div x-data="imageLightbox"
     @lightbox-open.window="openWith($event.detail)"
     @keydown.window="onKey($event)"
     x-effect="document.body.classList.toggle('overflow-hidden', show)"
     x-show="show" x-cloak x-transition.opacity.duration.200ms
     role="dialog" aria-modal="true" :aria-label="'Foto ' + title"
     class="fixed inset-0 z-50 flex flex-col bg-brand-black/95">

    {{-- Bilah atas: judul + kontrol zoom --}}
    <div class="flex items-center justify-between gap-4 px-4 py-3 text-white">
        <p class="truncate text-sm font-semibold" x-text="title"></p>

        <div class="flex shrink-0 items-center gap-1">
            <button type="button" @click="zoomOut()" :disabled="scale <= min" aria-label="Perkecil"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md transition-colors hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-white disabled:opacity-40 disabled:hover:bg-transparent">
                <x-ui.icon name="minus" stroke="2" class="h-5 w-5" />
            </button>

            <span class="w-14 text-center text-sm tabular-nums" x-text="Math.round(scale * 100) + '%'"></span>

            <button type="button" @click="zoomIn()" :disabled="scale >= max" aria-label="Perbesar"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md transition-colors hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-white disabled:opacity-40 disabled:hover:bg-transparent">
                <x-ui.icon name="plus" stroke="2" class="h-5 w-5" />
            </button>

            <button type="button" @click="reset()"
                    class="ml-1 hidden h-10 items-center rounded-md px-3 text-sm font-semibold transition-colors hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-white sm:inline-flex">
                Atur ulang
            </button>

            <button type="button" x-ref="close" @click="close()" aria-label="Tutup"
                    class="ml-1 inline-flex h-10 w-10 items-center justify-center rounded-md bg-white/10 transition-colors hover:bg-brand-red focus-visible:outline-2 focus-visible:outline-white">
                <x-ui.icon name="x-mark" stroke="2" class="h-5 w-5" />
            </button>
        </div>
    </div>

    {{-- Area foto: klik di area gelap menutup penampil --}}
    <div x-ref="stage" @wheel="onWheel($event)" @click.self="close()"
         class="relative flex min-h-0 flex-1 items-center justify-center overflow-hidden px-4">

        <p x-show="! loaded" class="absolute text-sm text-neutral-300">Memuat foto...</p>

        <img x-ref="img" :src="src" :alt="title" draggable="false"
             @load="loaded = true; clamp()"
             @dblclick="toggleZoom()"
             @pointerdown="pointerDown($event)"
             @pointermove="pointerMove($event)"
             @pointerup="pointerUp($event)"
             @pointercancel="pointerUp($event)"
             :style="'transform: translate(' + x + 'px, ' + y + 'px) scale(' + scale + ')'"
             :class="[
                 loaded ? 'opacity-100' : 'opacity-0',
                 dragging ? '' : 'transition-transform duration-200 ease-out',
                 scale > 1 ? (dragging ? 'cursor-grabbing' : 'cursor-grab') : 'cursor-zoom-in',
             ]"
             class="max-h-full max-w-full touch-none select-none object-contain">
    </div>

    <p class="px-4 pb-4 text-center text-xs text-neutral-400">
        Gulir atau tekan + dan - untuk zoom, seret untuk menggeser, klik dua kali untuk memperbesar.
    </p>
</div>