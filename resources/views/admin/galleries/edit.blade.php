@extends('layouts.app')

@section('title', 'Edit Foto')

@section('content')
    <x-admin.page-header title="Edit Foto" description="Perbarui judul atau ganti foto." />

    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @method('PUT')
        @include('admin.galleries._form')
    </form>
@endsection