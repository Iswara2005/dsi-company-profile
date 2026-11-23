{{-- Props: name (awalan nama field, default "scope"), rows (data awal: title, description, items). Baris cakupan bisa ditambah, dihapus, dan dipindah (Alpine). Isiannya memakai markup sendiri karena nama field-nya dinamis. Rincian: satu baris = satu poin --}}
@props(['name' => 'scope', 'rows' => []])

@php
    $field = 'block w-full rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 transition hover:border-neutral-300 focus:border-brand-red focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-red/10';
    $messages = collect($errors->get($name.'.*'))->flatten()->merge($errors->get($name))->unique();
@endphp

<div class="space-y-3" x-data="scopeEditor(@js($rows))">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-brand-black">Cakupan Layanan</p>
            <p class="mt-0.5 text-xs text-neutral-400">Tampil sebagai daftar bernomor di halaman detail layanan. Boleh dikosongkan.</p>
        </div>
        <x-ui.button variant="secondary" size="xs" class="shrink-0 gap-1.5" @click="add()">
            <x-ui.icon name="plus" stroke="2.5" class="h-4 w-4" />
            Tambah Cakupan
        </x-ui.button>
    </div>

    <p x-show="rows.length === 0" x-cloak
       class="rounded-lg border border-dashed border-neutral-300 px-4 py-6 text-center text-sm text-neutral-400">
        Belum ada cakupan. Klik "Tambah Cakupan" untuk menambahkan.
    </p>

    <template x-for="(row, index) in rows" :key="row.key">
        <div class="space-y-3 rounded-lg border border-neutral-200 p-4">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-red" x-text="'Cakupan ' + (index + 1)"></span>

                <div class="flex items-center gap-1">
                    <x-ui.button variant="secondary" size="xs" aria-label="Naikkan cakupan"
                                 class="disabled:cursor-not-allowed disabled:opacity-40"
                                 @click="move(index, -1)" x-bind:disabled="index === 0">
                        <x-ui.icon name="chevron-down" stroke="2" class="h-4 w-4 rotate-180" />
                    </x-ui.button>
                    <x-ui.button variant="secondary" size="xs" aria-label="Turunkan cakupan"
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

            <input type="text" :name="'{{ $name }}[' + index + '][title]'" x-model="row.title"
                   placeholder="Judul cakupan, mis. Komputer dan Laptop" aria-label="Judul cakupan" class="{{ $field }}">

            <textarea rows="2" :name="'{{ $name }}[' + index + '][description]'" x-model="row.description"
                      placeholder="Penjelasan singkat cakupan ini" aria-label="Deskripsi cakupan" class="{{ $field }}"></textarea>

            <textarea rows="4" :name="'{{ $name }}[' + index + '][items]'" x-model="row.items"
                      placeholder="Rincian (opsional), satu baris satu poin" aria-label="Rincian cakupan" class="{{ $field }}"></textarea>
        </div>
    </template>

    @foreach ($messages as $message)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @endforeach
</div>