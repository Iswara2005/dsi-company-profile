{{-- Props: title, eyebrow (teks kecil merah, opsional), centered (true = rata tengah), side (true = garis merah vertikal di kiri judul, bukan garis di bawahnya) --}}
@props(['title', 'eyebrow' => null, 'centered' => false, 'side' => false])

@if ($side)
    <div {{ $attributes->class('flex gap-5') }}>
        <div class="w-1 shrink-0 rounded bg-brand-red" aria-hidden="true"></div>
        <div>
            @if ($eyebrow)
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">{{ $eyebrow }}</p>
            @endif
            <h2 @class(['text-3xl font-bold sm:text-4xl', 'mt-3' => $eyebrow])>{{ $title }}</h2>
        </div>
    </div>
@else
    <div {{ $attributes->class(['mx-auto max-w-2xl text-center' => $centered]) }}>
        @if ($eyebrow)
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">{{ $eyebrow }}</p>
        @endif
        <h2 @class(['text-3xl font-bold sm:text-4xl', 'mt-3' => $eyebrow])>{{ $title }}</h2>
        <div @class(['mt-4 h-1 w-16 rounded bg-brand-red', 'mx-auto' => $centered])></div>
    </div>
@endif