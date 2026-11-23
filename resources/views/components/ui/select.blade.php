{{-- Props: name (wajib), label, options (array nilai => teks), value (yang terpilih), placeholder. Atribut lain (required, dll.) diteruskan ke <select> --}}
@props(['name', 'label' => null, 'options' => [], 'value' => null, 'placeholder' => null])

@php
    $classes = 'block w-full appearance-none rounded-lg border bg-neutral-50 px-4 py-3 pr-10 text-sm text-brand-black transition focus:bg-white focus:outline-none focus:ring-4 '
        .($errors->has($name)
            ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10'
            : 'border-neutral-200 hover:border-neutral-300 focus:border-brand-red focus:ring-brand-red/10');
@endphp

<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-brand-black">{{ $label }}</label>
    @endif

    <div class="relative">
        <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => $classes]) }}>
            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $optionValue === (string) $value)>{{ $optionLabel }}</option>
            @endforeach
        </select>
        <x-ui.icon name="chevron-down" stroke="2" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" />
    </div>

    @error($name)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @enderror
</div>