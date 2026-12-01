@extends('layouts.app')

@section('title', 'Kelompok Usaha')

@section('content')
    <x-admin.page-header title="Kelompok Usaha" description="Kategori yang mengelompokkan layanan di website. Tahan ikon ≡ di kiri lalu geser baris untuk mengatur urutannya di menu, beranda, dan halaman Bidang Usaha.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.business-groups.create')" size="sm" class="gap-2">
                <x-ui.icon name="plus" stroke="2.5" class="h-4 w-4" />
                Tambah Kelompok
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card flush class="mt-8">
        @if ($groups->isEmpty())
            <x-admin.empty-state icon="squares" title="Belum ada kelompok" description="Tambahkan kelompok pertama agar layanan bisa dikelompokkan di website.">
                <x-ui.button :href="route('admin.business-groups.create')" size="sm">Tambah Kelompok</x-ui.button>
            </x-admin.empty-state>
        @else
            <x-admin.table :headers="['Geser', 'Ikon', 'Kelompok', 'Layanan', 'Aksi']"
                           :sortable="route('admin.business-groups.reorder.update')">
                @foreach ($groups as $group)
                    <x-admin.sortable-row :item-id="$group->id">
                        <td class="px-6 py-3">
                            {{-- Warna sama seperti di website: ikon unggahan ikut berwarna merah merek --}}
                            <span class="flex h-10 w-10 items-center justify-center rounded-md bg-brand-red/10 text-brand-red">
                                <x-ui.group-icon :name="$group->icon" :image="$group->icon_image_url" class="h-5 w-5" />
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <p class="font-medium text-brand-black">{{ $group->title }}</p>
                            <p class="mt-0.5 max-w-md truncate text-xs text-neutral-400">{{ $group->summary }}</p>
                        </td>
                        <td class="whitespace-nowrap px-6 py-3">
                            <x-ui.badge :variant="$group->activities_count > 0 ? 'brand' : 'neutral'">{{ $group->activities_count }} layanan</x-ui.badge>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <x-ui.button :href="route('admin.business-groups.edit', $group)" variant="secondary" size="xs">Edit</x-ui.button>
                                <x-ui.confirm-delete
                                    :action="route('admin.business-groups.destroy', $group)"
                                    :title="'Hapus '.$group->title.'?'"
                                    :message="$group->activities_count > 0
                                        ? 'Kelompok ini beserta '.$group->activities_count.' layanan di dalamnya akan dihapus permanen dari website dan tidak dapat dikembalikan.'
                                        : 'Kelompok ini akan dihapus permanen dari website.'" />
                            </div>
                        </td>
                    </x-admin.sortable-row>
                @endforeach
            </x-admin.table>

            <x-admin.pagination :paginator="$groups" />
        @endif
    </x-admin.card>
@endsection