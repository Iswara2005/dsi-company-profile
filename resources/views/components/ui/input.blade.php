{{-- Props: name (wajib), label, type (text|email|password|...), value, icon (opsional; nama icon di ui/icon, tampil di sisi kiri isian). Atribut lain (required, autofocus, autocomplete, placeholder) diteruskan ke <input>. Type password otomatis punya tombol tampilkan/sembunyikan --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'icon' => null])

@php
    $isPassword = $type === 'password';
    $classes = 'block w-full rounded-lg border bg-neutral-50 px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 transition focus:bg-white focus:outline-none focus:ring-4 '
        .($errors->has($name)
            ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10'
            : 'border-neutral-200 hover:border-neutral-300 focus:border-brand-red focus:ring-brand-red/10')
        .($isPassword ? ' pr-12' : '')
        .($icon ? ' pl-11' : '');
@endphp

<div class="space-y-2" @if ($isPassword) x-data="{ show: false }" @endif>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-brand-black">{{ $label }}</label>
    @endif

    <div class="group/field relative">
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-neutral-400 transition-colors group-focus-within/field:text-brand-red">
                <x-ui.icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif

        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
               @if ($isPassword) :type="show ? 'text' : 'password'" @else value="{{ $value }}" @endif
               {{ $attributes->merge(['class' => $classes]) }}>

        @if ($isPassword)
            <button type="button" @click="show = ! show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-lg text-neutral-400 transition hover:text-brand-black">
                <x-ui.icon name="eye" class="h-5 w-5" x-show="! show" />
                <x-ui.icon name="eye-slash" class="h-5 w-5" x-show="show" x-cloak />
            </button>
        @endif
    </div>

    @error($name)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @enderror
</div>