@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
    <x-admin.page-header title="Tambah Layanan" description="Tambahkan layanan baru untuk halaman Bidang Usaha website.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.business-activities.index')" variant="secondary" size="sm" class="gap-2">
                <x-ui.icon name="chevron-left" stroke="2" class="h-4 w-4" />
                Kembali
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.business-activities.store') }}" enctype="multipart/form-data">
        <x-admin.card class="mt-8 max-w-3xl">
            @include('admin.business-activities._form')
        </x-admin.card>
    </form>
@endsection