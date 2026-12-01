{{-- Props: intro (kalimat pengantar, boleh kosong), highlights (array: icon, title, description, image). Bagian "Mengapa Memilih Kami" di Beranda; dipakai halaman publik dan gambaran di CMS --}}
@props(['intro' => null, 'highlights'])

<x-web.section id="keunggulan" tone="muted">
    <x-web.section-heading title="Mengapa Memilih Kami" :centered="true" />

    @if ($intro)
        <p class="mx-auto mt-6 max-w-2xl text-center leading-relaxed text-neutral-600">
            {{ $intro }}
        </p>
    @endif

    <div class="mt-14 grid gap-6 md:grid-cols-2">
        @foreach ($highlights as $highlight)
            <x-web.advantage
                :icon="$highlight['icon']"
                :title="$highlight['title']"
                :image="$highlight['image'] ?? null">
                {{ $highlight['description'] }}
            </x-web.advantage>
        @endforeach
    </div>
</x-web.section>