@extends('layouts.app')

@section('title', 'Tambah Kelompok')

@section('content')
    <x-admin.page-header title="Tambah Kelompok" description="Tambahkan kelompok usaha baru. Kelompok baru langsung tampil di menu, beranda, dan halaman Bidang Usaha.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.business-groups.index')" variant="secondary" size="sm" class="gap-2">
                <x-ui.icon name="chevron-left" stroke="2" class="h-4 w-4" />
                Kembali
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.business-groups.store') }}" enctype="multipart/form-data">
        <x-admin.card class="mt-8 max-w-2xl">
            @include('admin.business-groups._form')
        </x-admin.card>
    </form>
@endsection