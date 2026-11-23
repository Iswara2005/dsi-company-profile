@extends('layouts.app')

@section('title', 'Edit Kelompok')

@section('content')
    <x-admin.page-header title="Edit Kelompok" description="Perbarui nama, ringkasan, foto, atau ikon. Alamat kelompok (slug) tidak berubah agar tautan dan layanan di dalamnya tetap bekerja.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.business-groups.index')" variant="secondary" size="sm" class="gap-2">
                <x-ui.icon name="chevron-left" stroke="2" class="h-4 w-4" />
                Kembali
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.business-groups.update', $group) }}" enctype="multipart/form-data">
        @method('PUT')
        <x-admin.card class="mt-8 max-w-2xl">
            @include('admin.business-groups._form')
        </x-admin.card>
    </form>
@endsection