@extends('layouts.admin')

@section('title', 'Edit Berita — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Berita / Form Artikel')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Tulis / Edit Berita</h1>
        <a href="{{ route('cms.news.index') }}" class="font-display text-sm font-semibold text-terracotta hover:text-primary">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('cms.news.update', $news) }}" enctype="multipart/form-data" class="mt-7 rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @method('PUT')
        @include('admin.news._form')
    </form>
@endsection
