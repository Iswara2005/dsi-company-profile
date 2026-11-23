@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
    <x-admin.page-header title="Edit Layanan" description="Perbarui isi layanan. Alamat halaman (URL) tidak berubah agar tautan lama tetap bekerja.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.business-activities.index')" variant="secondary" size="sm" class="gap-2">
                <x-ui.icon name="chevron-left" stroke="2" class="h-4 w-4" />
                Kembali
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.business-activities.update', $activity) }}" enctype="multipart/form-data">
        @method('PUT')
        <x-admin.card class="mt-8 max-w-3xl">
            @include('admin.business-activities._form')
        </x-admin.card>
    </form>
@endsection