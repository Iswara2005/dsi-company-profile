{{-- Props: name (wajib), label, options (kunci ikon => nama), value (kunci ikon terpilih). Pilih ikon lewat dropdown berisi gambar ikon (Alpine); daftar membuka di tempat (tidak melayang) agar tidak terpotong kartu. Pesan error field ditampilkan otomatis --}}
@props(['name', 'label' => null, 'options', 'value' => null])

<div class="space-y-2" x-data="{ open: false, value: @js($value ?: array_key_first($options)), labels: @js($options) }" @keydown.escape="open = false">
    @if ($label)
        <p class="text-sm font-semibold text-brand-black">{{ $label }}</p>
    @endif

    <input type="hidden" name="{{ $name }}" :value="value">

    <button type="button" @click="open = ! open" :aria-expanded="open" aria-haspopup="true"
            class="flex w-full items-center justify-between gap-3 rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-2.5 text-left text-sm text-brand-black transition hover:border-neutral-300 focus:border-brand-red focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-red/10">
        <span class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-red text-white">
                @foreach ($options as $optionValue => $optionLabel)
                    <span x-show="value === '{{ $optionValue }}'" x-cloak class="flex">
                        <x-ui.icon :name="$optionValue" class="h-5 w-5" />
                    </span>
                @endforeach
            </span>
            <span x-text="labels[value] ?? 'Pilih ikon'"></span>
        </span>

        <span :class="{ 'rotate-180': open }" class="inline-flex text-neutral-400 transition-transform">
            <x-ui.icon name="chevron-down" stroke="2.5" class="h-4 w-4" />
        </span>
    </button>

    <div x-show="open" x-cloak class="rounded-lg border border-neutral-200 bg-white p-3">
        <div class="grid grid-cols-6 gap-2 sm:grid-cols-9" role="radiogroup" aria-label="{{ $label }}">
            @foreach ($options as $optionValue => $optionLabel)
                <button type="button" role="radio" title="{{ $optionLabel }}" aria-label="{{ $optionLabel }}"
                        :aria-checked="value === '{{ $optionValue }}'"
                        @click="value = '{{ $optionValue }}'; open = false"
                        :class="value === '{{ $optionValue }}'
                            ? 'border-brand-red bg-brand-red text-white'
                            : 'border-neutral-200 bg-neutral-50 text-neutral-500 hover:border-neutral-300 hover:bg-white hover:text-brand-black'"
                        class="flex h-11 items-center justify-center rounded-lg border transition focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-red/20">
                    <x-ui.icon :name="$optionValue" class="h-5 w-5" />
                </button>
            @endforeach
        </div>
    </div>

    @error($name)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @enderror
</div>