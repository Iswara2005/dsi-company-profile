{{-- Props: name (awalan nama field, mis. "missions"), rows (data awal), fields (isian tiap baris: key, type text|textarea|select|icon|image, label, placeholder, rows, options), title, description, add-label, row-label, empty-text. Tipe icon = pilih ikon lewat dropdown berisi gambar ikon (options = daftar kunci ikon => nama). Tipe image = upload foto per baris (foto tersimpan, foto bawaan, dan pilihan kembalikan ke foto bawaan); baris harus membawa image, default_image, image_url, reset_image. Baris bisa ditambah, dihapus, dan dipindah (Alpine, lihat resources/js/components/list-editor.js). Isiannya memakai markup sendiri karena nama field-nya dinamis --}}
@props(['name', 'fields', 'rows' => [], 'title', 'description' => null, 'addLabel' => 'Tambah Baris', 'rowLabel' => 'Baris', 'emptyText' => 'Belum ada baris.'])

@php
    $field = 'block w-full rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 transition hover:border-neutral-300 focus:border-brand-red focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-red/10';
    // Isi baris baru: kosong, kecuali pilihan (select) dan ikon yang memakai pilihan pertama
    $blank = collect($fields)->mapWithKeys(fn ($f) => [$f['key'] => in_array($f['type'], ['select', 'icon'], true) ? array_key_first($f['options']) : ''])->all();
    if (collect($fields)->contains('type', 'image')) {
        $blank += ['default_image' => '', 'image_url' => '', 'reset_image' => false];
    }
    $messages = collect($errors->get($name.'.*'))->flatten()->merge($errors->get($name))->unique();
@endphp

<div class="space-y-3" x-data="listEditor(@js($rows), @js($blank))">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-brand-black">{{ $title }}</p>
            @if ($description)
                <p class="mt-0.5 text-xs text-neutral-400">{{ $description }}</p>
            @endif
        </div>
        <x-ui.button variant="secondary" size="xs" class="shrink-0 gap-1.5" @click="add()">
            <x-ui.icon name="plus" stroke="2.5" class="h-4 w-4" />
            {{ $addLabel }}
        </x-ui.button>
    </div>

    <p x-show="rows.length === 0" x-cloak
       class="rounded-lg border border-dashed border-neutral-300 px-4 py-6 text-center text-sm text-neutral-400">
        {{ $emptyText }}
    </p>

    <template x-for="(row, index) in rows" :key="row.key">
        <div class="space-y-3 rounded-lg border border-neutral-200 p-4">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-black" x-text="'{{ $rowLabel }} ' + (index + 1)"></span>

                <div class="flex items-center gap-1">
                    <x-ui.button variant="secondary" size="xs" aria-label="Naikkan baris"
                                 class="disabled:cursor-not-allowed disabled:opacity-40"
                                 @click="move(index, -1)" x-bind:disabled="index === 0">
                        <x-ui.icon name="chevron-down" stroke="2" class="h-4 w-4 rotate-180" />
                    </x-ui.button>
                    <x-ui.button variant="secondary" size="xs" aria-label="Turunkan baris"
                                 class="disabled:cursor-not-allowed disabled:opacity-40"
                                 @click="move(index, 1)" x-bind:disabled="index === rows.length - 1">
                        <x-ui.icon name="chevron-down" stroke="2" class="h-4 w-4" />
                    </x-ui.button>
                    <button type="button" @click="remove(index)"
                            class="inline-flex items-center rounded-md px-3.5 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                        Hapus
                    </button>
                </div>
            </div>

            @foreach ($fields as $f)
                @if ($f['type'] === 'select')
                    <select :name="'{{ $name }}[' + index + '][{{ $f['key'] }}]'" x-model="row.{{ $f['key'] }}"
                            aria-label="{{ $f['label'] }}" class="{{ $field }}">
                        @foreach ($f['options'] as $optionValue => $optionLabel)
                            <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                @elseif ($f['type'] === 'icon')
                    <div x-data="{ open: false }" @keydown.escape="open = false" class="space-y-2">
                        <p class="text-sm font-semibold text-brand-black">{{ $f['label'] }}</p>

                        <input type="hidden" :name="'{{ $name }}[' + index + '][{{ $f['key'] }}]'" :value="row.{{ $f['key'] }}">

                        <button type="button" @click="open = ! open" :aria-expanded="open" aria-haspopup="true"
                                class="flex w-full items-center justify-between gap-3 rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-2.5 text-left text-sm text-brand-black transition hover:border-neutral-300 focus:border-brand-red focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-red/10">
                            <span class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-red text-white">
                                    @foreach ($f['options'] as $optionValue => $optionLabel)
                                        <span x-show="row.{{ $f['key'] }} === '{{ $optionValue }}'" x-cloak class="flex">
                                            <x-ui.icon :name="$optionValue" class="h-5 w-5" />
                                        </span>
                                    @endforeach
                                </span>
                                <span x-text="@js($f['options'])[row.{{ $f['key'] }}] ?? 'Pilih ikon'"></span>
                            </span>

                            <span :class="{ 'rotate-180': open }" class="inline-flex text-neutral-400 transition-transform">
                                <x-ui.icon name="chevron-down" stroke="2.5" class="h-4 w-4" />
                            </span>
                        </button>

                        <div x-show="open" x-cloak class="rounded-lg border border-neutral-200 bg-white p-3">
                            <div class="grid grid-cols-6 gap-2 sm:grid-cols-9" role="radiogroup" aria-label="{{ $f['label'] }}">
                                @foreach ($f['options'] as $optionValue => $optionLabel)
                                    <button type="button" role="radio" title="{{ $optionLabel }}" aria-label="{{ $optionLabel }}"
                                            :aria-checked="row.{{ $f['key'] }} === '{{ $optionValue }}'"
                                            @click="row.{{ $f['key'] }} = '{{ $optionValue }}'; open = false"
                                            :class="row.{{ $f['key'] }} === '{{ $optionValue }}'
                                                ? 'border-brand-red bg-brand-red text-white'
                                                : 'border-neutral-200 bg-neutral-50 text-neutral-500 hover:border-neutral-300 hover:bg-white hover:text-brand-black'"
                                            class="flex h-11 items-center justify-center rounded-lg border transition focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-red/20">
                                        <x-ui.icon :name="$optionValue" class="h-5 w-5" />
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @elseif ($f['type'] === 'textarea')
                    <textarea rows="{{ $f['rows'] ?? 3 }}" :name="'{{ $name }}[' + index + '][{{ $f['key'] }}]'" x-model="row.{{ $f['key'] }}"
                              placeholder="{{ $f['placeholder'] ?? '' }}" aria-label="{{ $f['label'] }}" class="{{ $field }}"></textarea>
                @elseif ($f['type'] === 'image')
                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-brand-black">{{ $f['label'] }}</p>

                        <div class="flex items-start gap-4">
                            <div class="h-24 w-32 shrink-0 overflow-hidden rounded-lg border border-dashed border-neutral-300 bg-neutral-50">
                                <img x-show="row.image_url" :src="row.image_url" alt="Pratinjau foto" class="h-full w-full object-cover">
                                <div x-show="! row.image_url" class="flex h-full w-full items-center justify-center text-neutral-300">
                                    <x-ui.icon name="photo" class="h-8 w-8" />
                                </div>
                            </div>

                            <div class="min-w-0 flex-1 space-y-3 pt-1">
                                <input type="file" :name="'{{ $name }}[' + index + '][image_file]'" accept="image/jpeg,image/png,image/webp"
                                       aria-label="{{ $f['label'] }}" @change="pickImage(row, $event)"
                                       class="block w-full cursor-pointer text-sm text-neutral-500 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-neutral-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-brand-black file:transition hover:file:bg-neutral-200">

                                <input type="hidden" :name="'{{ $name }}[' + index + '][{{ $f['key'] }}]'" :value="row.{{ $f['key'] }} ?? ''">
                                <input type="hidden" :name="'{{ $name }}[' + index + '][default_image]'" :value="row.default_image ?? ''">

                                <label x-show="row.{{ $f['key'] }}" x-cloak class="flex cursor-pointer items-center gap-2 text-sm text-neutral-700">
                                    <input type="checkbox" :name="'{{ $name }}[' + index + '][reset_image]'" value="1" x-model="row.reset_image"
                                           class="h-4 w-4 rounded border-neutral-300 accent-brand-red">
                                    <span x-text="row.default_image ? 'Kembalikan ke foto bawaan (foto saat ini akan dihapus)' : 'Hapus foto ini'"></span>
                                </label>

                                <p class="text-xs text-neutral-400">Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <input type="text" :name="'{{ $name }}[' + index + '][{{ $f['key'] }}]'" x-model="row.{{ $f['key'] }}"
                           placeholder="{{ $f['placeholder'] ?? '' }}" aria-label="{{ $f['label'] }}" class="{{ $field }}">
                @endif
            @endforeach
        </div>
    </template>

    @foreach ($messages as $message)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @endforeach
</div>