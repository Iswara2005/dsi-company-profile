@extends('layouts.app')

@section('title', 'Edit Foto')

@section('content')
    <x-admin.page-header title="Edit Foto" description="Perbarui judul atau ganti foto.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.galleries.index')" variant="secondary" size="sm" class="gap-2">
                <x-ui.icon name="chevron-left" stroke="2" class="h-4 w-4" />
                Kembali
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data">
        @method('PUT')
        <x-admin.card class="mt-8 max-w-2xl">
            @include('admin.galleries._form')
        </x-admin.card>
    </form>
@endsection