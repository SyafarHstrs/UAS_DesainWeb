@extends('layouts.admin')

@section('title', 'Manajemen Berita — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Manajemen Berita')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Manajemen Berita</h1>
        @can('create', App\Models\News::class)
            <a href="{{ route('cms.news.create') }}" class="btn-primary"><span aria-hidden="true">+</span> Tambah Berita</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('cms.news.index') }}" class="mt-7 flex flex-col gap-3 rounded-xl border border-outline-variant bg-white p-4 md:flex-row">
        <label class="flex-1"><span class="sr-only">Cari berita</span>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul berita..." class="form-input">
        </label>
        <label><span class="sr-only">Kategori</span>
            <select name="category" class="form-input md:w-56">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label><span class="sr-only">Status</span>
            <select name="status" class="form-input md:w-52">
                <option value="">Semua Status</option>
                @foreach (['published' => 'Dipublikasikan', 'draft' => 'Draft'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn-outline">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl border border-outline-variant bg-white">
        <table class="w-full min-w-[760px]">
            <thead class="bg-soft-sand"><tr>
                <th class="admin-th">Judul Artikel</th><th class="admin-th">Kategori</th><th class="admin-th">Tanggal</th><th class="admin-th">Status</th><th class="admin-th text-right">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($newsItems as $item)
                    <tr class="border-t border-outline-variant">
                        <td class="admin-td font-display font-bold">{{ $item->title }}</td>
                        <td class="admin-td">{{ $item->category }}</td>
                        <td class="admin-td font-mono text-xs">{{ App\Support\IndonesianDate::format($item->published_at) }}</td>
                        <td class="admin-td"><x-status-badge :status="$item->status" /></td>
                        <td class="admin-td whitespace-nowrap text-right">
                            @can('update', $item)
                                <a href="{{ route('cms.news.edit', $item) }}" class="mr-3 font-semibold text-terracotta hover:text-primary">Edit</a>
                            @endcan
                            @can('delete', $item)
                                <form method="POST" action="{{ route('cms.news.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus berita ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-error hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-td py-10 text-center text-on-surface-variant">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $newsItems->links() }}</div>
@endsection
