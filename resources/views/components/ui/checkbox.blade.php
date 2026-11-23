{{-- Props: name (wajib), label. Atribut lain diteruskan ke <input> --}}
@props(['name', 'label'])

<label for="{{ $name }}" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-neutral-600">
    <input id="{{ $name }}" name="{{ $name }}" type="checkbox" value="1"
           {{ $attributes->merge(['class' => 'h-4 w-4 rounded border-neutral-300 text-brand-red focus:ring-brand-red/30']) }}>
    {{ $label }}
</label>