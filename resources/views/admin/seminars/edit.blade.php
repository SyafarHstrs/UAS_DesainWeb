@extends('layouts.admin')

@section('title', 'Edit Seminar — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Seminar / Form Seminar')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Tambah / Edit Seminar</h1>
        <a href="{{ route('cms.seminars.index') }}" class="font-display text-sm font-semibold text-terracotta hover:text-primary">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('cms.seminars.update', $seminar) }}" enctype="multipart/form-data" class="mt-7 rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @method('PUT')
        @include('admin.seminars._form')
    </form>
@endsection
