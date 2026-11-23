{{-- Props: itemId (wajib, id data yang dikirim saat urutan disimpan). Slot = sel <td> setelah kolom "Geser". Baris tabel yang bisa digeser; dipakai di dalam <x-admin.table :sortable="..."> --}}
@props(['itemId'])

<tr data-id="{{ $itemId }}" draggable="true"
    {{ $attributes->merge(['class' => 'cursor-grab transition hover:bg-neutral-50/70 active:cursor-grabbing']) }}>
    <td class="w-16 px-6 py-3 text-neutral-400">
        <x-ui.icon name="menu" stroke="2" class="h-5 w-5" />
    </td>
    {{ $slot }}
</tr>