@extends('layouts.admin')

@section('title', 'Edit Pengguna — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Pengguna / Form Pengguna')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Tambah / Edit Pengguna</h1>
        <a href="{{ route('cms.users.index') }}" class="font-display text-sm font-semibold text-terracotta hover:text-primary">← Kembali</a>
    </div>
    <form method="POST" action="{{ route('cms.users.update', $user) }}" class="mt-7 rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @method('PUT')
        @include('admin.users._form')
    </form>
@endsection
