{{-- Props: title, description, flush (true = isi tanpa padding, untuk daftar/tabel selebar kartu). Slot bernama: action (di sisi kanan judul). Isi lewat slot utama --}}
@props(['title' => null, 'description' => null, 'action' => null, 'flush' => false])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-xs']) }}>
    @if ($title)
        <header class="flex items-center justify-between gap-4 border-b border-neutral-100 px-6 py-4">
            <div>
                <h2 class="text-base font-semibold text-brand-black">{{ $title }}</h2>
                @if ($description)
                    <p class="mt-0.5 text-sm text-neutral-500">{{ $description }}</p>
                @endif
            </div>
            @if ($action)
                <div class="shrink-0">{{ $action }}</div>
            @endif
        </header>
    @endif

    <div @class(['px-6 py-5' => ! $flush])>{{ $slot }}</div>
</section>