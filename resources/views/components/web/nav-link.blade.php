{{-- Props: route (nama route tujuan; halaman turunannya, mis. route.show, ikut menandai menu aktif). Slot = label. Garis merah memanjang dari kiri saat kursor di atas menu (hover/fokus), saat dropdown induknya terbuka (group "dd"), atau saat menu sedang aktif --}}
@props(['route'])

<a href="{{ route($route) }}" @if (request()->routeIs($route, $route.'.*')) aria-current="page" @endif {{ $attributes->merge(['class' => implode(' ', [
    'relative flex items-center px-4 transition-colors duration-200 motion-reduce:transition-none',
    'aria-[current=page]:text-brand-red aria-[current=page]:after:scale-x-100',
    'hover:bg-neutral-50 hover:text-brand-red focus-visible:bg-neutral-50 focus-visible:text-brand-red',
    'group-hover/dd:bg-neutral-50 group-hover/dd:text-brand-red group-focus-within/dd:bg-neutral-50 group-focus-within/dd:text-brand-red',
    'after:absolute after:inset-x-0 after:bottom-0 after:h-[3px] after:origin-left after:scale-x-0 after:bg-brand-red after:transition-transform after:duration-300 motion-reduce:after:transition-none',
    'hover:after:scale-x-100 focus-visible:after:scale-x-100 group-hover/dd:after:scale-x-100 group-focus-within/dd:after:scale-x-100',
])]) }}>{{ $slot }}</a>