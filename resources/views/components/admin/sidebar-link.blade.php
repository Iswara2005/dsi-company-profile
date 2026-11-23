{{-- Props: route (nama route), label, icon, pattern (pola nama route untuk status aktif; default = route) --}}
@props(['route', 'label', 'icon', 'pattern' => null])

@php
    $active = request()->routeIs($pattern ?? $route);
@endphp

<a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
   class="relative flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition
          {{ $active ? 'bg-neutral-100 text-brand-black' : 'text-neutral-600 hover:bg-neutral-50 hover:text-brand-black' }}">
    @if ($active)
        <span class="absolute inset-y-2 left-0 w-[3px] rounded-r bg-brand-red" aria-hidden="true"></span>
    @endif
    <x-ui.icon :name="$icon" class="h-5 w-5 {{ $active ? 'text-brand-red' : 'text-neutral-400' }}" />
    {{ $label }}
</a>