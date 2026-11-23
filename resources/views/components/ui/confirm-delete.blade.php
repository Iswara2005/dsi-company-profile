{{-- Props: action (URL tujuan DELETE, wajib), title, message, label (teks tombol), disabled (true = tombol nonaktif), reason (alasan, tampil saat disentuh kursor jika nonaktif) --}}
@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => 'Data yang dihapus tidak dapat dikembalikan.',
    'label' => 'Hapus',
    'disabled' => false,
    'reason' => null,
])

@php
    $name = 'delete-'.md5($action);
@endphp

@if ($disabled)
    <span title="{{ $reason }}" class="inline-flex cursor-not-allowed items-center rounded-md px-3.5 py-2 text-sm font-semibold text-neutral-300">{{ $label }}</span>
@else
    <div x-data>
        <button type="button" @click="$dispatch('open-modal', '{{ $name }}')"
                class="inline-flex items-center rounded-md px-3.5 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">
            {{ $label }}
        </button>

        <x-ui.modal :name="$name" :title="$title">
            <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $message }}</p>

            <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <x-ui.button variant="secondary" size="sm" @click="open = false">Batal</x-ui.button>
                <x-ui.button type="submit" variant="danger" size="sm">Ya, Hapus</x-ui.button>
            </form>
        </x-ui.modal>
    </div>
@endif