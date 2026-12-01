@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
    <x-admin.page-header title="Tambah Layanan" description="Tambahkan layanan baru untuk halaman Bidang Usaha website." />

    <form method="POST" action="{{ route('admin.business-activities.store') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @include('admin.business-activities._form')
    </form>
@endsection