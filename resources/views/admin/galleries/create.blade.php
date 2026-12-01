@extends('layouts.app')

@section('title', 'Tambah Foto')

@section('content')
    <x-admin.page-header title="Tambah Foto" description="Unggah foto baru untuk halaman Galeri website." />

    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @include('admin.galleries._form')
    </form>
@endsection