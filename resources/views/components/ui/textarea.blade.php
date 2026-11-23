{{-- Props: name (wajib), label, value, rows, hint (keterangan kecil di bawah isian). Atribut lain (required, placeholder, dll.) diteruskan ke <textarea> --}}
@props(['name', 'label' => null, 'value' => null, 'rows' => 4, 'hint' => null])

@php
    $classes = 'block w-full rounded-lg border bg-neutral-50 px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 transition focus:bg-white focus:outline-none focus:ring-4 '
        .($errors->has($name)
            ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10'
            : 'border-neutral-200 hover:border-neutral-300 focus:border-brand-red focus:ring-brand-red/10');
@endphp

<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-brand-black">{{ $label }}</label>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
              {{ $attributes->merge(['class' => $classes]) }}>{{ $value }}</textarea>

    @if ($hint)
        <p class="text-xs text-neutral-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @enderror
</div>