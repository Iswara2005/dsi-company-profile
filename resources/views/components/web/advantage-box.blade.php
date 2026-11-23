{{-- Props: icon (nama icon di x-ui.icon), title. Slot = penjelasan. Kotak keunggulan pada latar gelap: ikon merah dalam kotak kecil; saat kursor di atasnya, bingkai jadi merah, ikon terisi merah, dan garis merah di dasar memanjang --}}
@props(['icon', 'title'])

<div {{ $attributes->merge(['class' => 'group relative transform-gpu overflow-hidden border border-white/15 bg-white/5 p-6 transition-[transform,border-color] duration-300 ease-out hover:-translate-y-1 hover:border-brand-red motion-reduce:transition-none motion-reduce:hover:translate-y-0']) }}>
    <span class="flex h-10 w-10 items-center justify-center border border-brand-red text-brand-red transition-colors duration-300 group-hover:bg-brand-red group-hover:text-white motion-reduce:transition-none">
        <x-ui.icon :name="$icon" class="h-5 w-5" />
    </span>

    <h3 class="mt-5 text-lg font-semibold text-white">{{ $title }}</h3>
    <p class="mt-2 text-sm leading-relaxed text-neutral-300">{{ $slot }}</p>

    <div class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-brand-red transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none" aria-hidden="true"></div>
</div>