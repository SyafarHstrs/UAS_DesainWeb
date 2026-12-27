@extends('layouts.admin')

@section('title', 'Edit Pengumuman — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Pengumuman / Form Pengumuman')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Tambah / Edit Pengumuman</h1>
        <a href="{{ route('cms.announcements.index') }}" class="font-display text-sm font-semibold text-terracotta hover:text-primary">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('cms.announcements.update', $announcement) }}" enctype="multipart/form-data" class="mt-7 rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @method('PUT')
        @include('admin.announcements._form')
    </form>
@endsection
