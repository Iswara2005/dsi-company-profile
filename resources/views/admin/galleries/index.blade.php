@extends('layouts.app')

@section('title', 'Foto Galeri')

@section('content')
    <x-admin.page-header title="Foto Galeri" description="Atur bagian utama (hero) halaman Galeri, lalu tahan ikon ≡ di kiri daftar foto dan geser baris untuk memindahkan posisi foto. Urutan tersimpan otomatis dan sama dengan tampilan di halaman Galeri.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.galleries.create')" size="sm" class="gap-2">
                <x-ui.icon name="plus" stroke="2.5" class="h-4 w-4" />
                Tambah Foto
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.hero-editor page="gallery" :hero="$hero" :content="$heroContent" class="mt-8" />

    <x-admin.card flush class="mt-8">
        @if ($galleries->isEmpty())
            <x-admin.empty-state icon="photo" title="Belum ada foto" description="Tambahkan foto pertama agar tampil di halaman Galeri website.">
                <x-ui.button :href="route('admin.galleries.create')" size="sm">Tambah Foto</x-ui.button>
            </x-admin.empty-state>
        @else
            <x-admin.table :headers="['Geser', 'Foto', 'Judul', 'Ditambahkan', 'Aksi']"
                           :sortable="route('admin.galleries.reorder.update')">
                @foreach ($galleries as $gallery)
                    <x-admin.sortable-row :item-id="$gallery->id">
                        <td class="px-6 py-3">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" loading="lazy" draggable="false"
                                 class="h-12 w-[4.5rem] rounded-md bg-neutral-100 object-cover">
                        </td>
                        <td class="px-6 py-3 font-medium text-brand-black">{{ $gallery->title }}</td>
                        <td class="whitespace-nowrap px-6 py-3 text-neutral-500">{{ $gallery->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <x-ui.button :href="route('admin.galleries.edit', $gallery)" variant="secondary" size="xs">Edit</x-ui.button>
                                <x-ui.confirm-delete
                                    :action="route('admin.galleries.destroy', $gallery)"
                                    :title="'Hapus '.$gallery->title.'?'"
                                    message="Foto ini akan dihapus permanen dari galeri website." />
                            </div>
                        </td>
                    </x-admin.sortable-row>
                @endforeach
            </x-admin.table>

            <x-admin.pagination :paginator="$galleries" />
        @endif
    </x-admin.card>
@endsection