@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
    <x-admin.page-header title="Edit Layanan" description="Perbarui isi layanan. Alamat halaman (URL) tidak berubah agar tautan lama tetap bekerja." />

    <form method="POST" action="{{ route('admin.business-activities.update', $activity) }}" enctype="multipart/form-data" class="mt-8 space-y-8">
        @method('PUT')
        @include('admin.business-activities._form')
    </form>
@endsection