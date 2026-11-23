@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <x-admin.page-header title="Layanan" description="Tahan ikon ≡ di kiri lalu geser baris untuk memindahkan posisi layanan. Urutan tersimpan otomatis dan sama dengan tampilan di halaman Bidang Usaha.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.business-activities.create')" size="sm" class="gap-2">
                <x-ui.icon name="plus" stroke="2.5" class="h-4 w-4" />
                Tambah Layanan
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card flush class="mt-8">
        @if ($activities->isEmpty())
            <x-admin.empty-state icon="building" title="Belum ada layanan" description="Tambahkan layanan pertama agar tampil di halaman Bidang Usaha website.">
                <x-ui.button :href="route('admin.business-activities.create')" size="sm">Tambah Layanan</x-ui.button>
            </x-admin.empty-state>
        @else
            <x-admin.table :headers="['Geser', 'Foto', 'Layanan', 'Kelompok', 'Aksi']"
                           :sortable="route('admin.business-activities.reorder.update')">
                @foreach ($activities as $activity)
                    <x-admin.sortable-row :item-id="$activity->id">
                        <td class="px-6 py-3">
                            @if ($activity->image_url)
                                <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}" loading="lazy" draggable="false"
                                     class="h-12 w-[4.5rem] rounded-md bg-neutral-100 object-cover">
                            @else
                                <span class="flex h-12 w-[4.5rem] items-center justify-center rounded-md border border-dashed border-neutral-300 text-neutral-300" title="Memakai foto kelompok">
                                    <x-ui.icon name="photo" class="h-5 w-5" />
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <p class="font-medium text-brand-black">{{ $activity->title }}</p>
                            <p class="mt-0.5 max-w-md truncate text-xs text-neutral-400">{{ $activity->short }}</p>
                        </td>
                        <td class="whitespace-nowrap px-6 py-3">
                            <x-ui.badge>{{ $groups[$activity->group_slug] ?? $activity->group_slug }}</x-ui.badge>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <x-ui.button :href="route('admin.business-activities.edit', $activity)" variant="secondary" size="xs">Edit</x-ui.button>
                                <x-ui.confirm-delete
                                    :action="route('admin.business-activities.destroy', $activity)"
                                    :title="'Hapus '.$activity->title.'?'"
                                    message="Layanan ini akan dihapus permanen dari website beserta halaman detailnya." />
                            </div>
                        </td>
                    </x-admin.sortable-row>
                @endforeach
            </x-admin.table>

            <x-admin.pagination :paginator="$activities" />
        @endif
    </x-admin.card>
@endsection 