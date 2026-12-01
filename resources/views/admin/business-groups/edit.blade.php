@extends('layouts.app')

@section('title', 'Edit Kelompok')

@section('content')
    <x-admin.page-header title="Edit Kelompok" description="Perbarui nama, ringkasan, foto, atau ikon. Alamat kelompok (slug) tidak berubah agar tautan dan layanan di dalamnya tetap bekerja." />

    <form method="POST" action="{{ route('admin.business-groups.update', $group) }}" enctype="multipart/form-data">
        @method('PUT')
        <x-admin.card class="mt-8">
            @include('admin.business-groups._form')
        </x-admin.card>
    </form>
@endsection