@extends('layouts.admin')

@section('title', 'Tambah Program Studi — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Program Studi / Form Program')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Tambah / Edit Program Studi</h1>
        <a href="{{ route('cms.programs.index') }}" class="font-display text-sm font-semibold text-terracotta hover:text-primary">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('cms.programs.store') }}" enctype="multipart/form-data" class="mt-7 rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @include('admin.programs._form')
    </form>
@endsection
