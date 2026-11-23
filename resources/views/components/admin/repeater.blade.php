{{-- Props: name (awalan nama field, mis. "missions"), rows (data awal), fields (isian tiap baris: key, type text|textarea|select, label, placeholder, rows, options), title, description, add-label, row-label, empty-text. Baris bisa ditambah, dihapus, dan dipindah (Alpine, lihat resources/js/components/list-editor.js). Isiannya memakai markup sendiri karena nama field-nya dinamis --}}
@props(['name', 'fields', 'rows' => [], 'title', 'description' => null, 'addLabel' => 'Tambah Baris', 'rowLabel' => 'Baris', 'emptyText' => 'Belum ada baris.'])

@php
    $field = 'block w-full rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 transition hover:border-neutral-300 focus:border-brand-red focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-red/10';
    // Isi baris baru: kosong, kecuali pilihan (select) yang memakai pilihan pertama
    $blank = collect($fields)->mapWithKeys(fn ($f) => [$f['key'] => $f['type'] === 'select' ? array_key_first($f['options']) : ''])->all();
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
                <span class="text-xs font-bold uppercase tracking-wider text-brand-red" x-text="'{{ $rowLabel }} ' + (index + 1)"></span>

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
                @elseif ($f['type'] === 'textarea')
                    <textarea rows="{{ $f['rows'] ?? 3 }}" :name="'{{ $name }}[' + index + '][{{ $f['key'] }}]'" x-model="row.{{ $f['key'] }}"
                              placeholder="{{ $f['placeholder'] ?? '' }}" aria-label="{{ $f['label'] }}" class="{{ $field }}"></textarea>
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