@extends('layouts.app')

@section('title', 'Tambah Kelompok')

@section('content')
    <x-admin.page-header title="Tambah Kelompok" description="Tambahkan kelompok usaha baru. Kelompok baru langsung tampil di menu, beranda, dan halaman Bidang Usaha." />

    <form method="POST" action="{{ route('admin.business-groups.store') }}" enctype="multipart/form-data">
        <x-admin.card class="mt-8">
            @include('admin.business-groups._form')
        </x-admin.card>
    </form>
@endsection