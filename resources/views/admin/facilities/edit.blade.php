@extends('layouts.admin')

@section('title', 'Edit Fasilitas — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Fasilitas / Form Fasilitas')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Tambah / Edit Fasilitas</h1>
        <a href="{{ route('cms.facilities.index') }}" class="font-display text-sm font-semibold text-terracotta hover:text-primary">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('cms.facilities.update', $facility) }}" enctype="multipart/form-data" class="mt-7 rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @method('PUT')
        @include('admin.facilities._form')
    </form>
@endsection
