@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Manajemen Fasilitas')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Manajemen Fasilitas</h1>
        @can('create', App\Models\Facility::class)
            <a href="{{ route('cms.facilities.create') }}" class="btn-primary"><span aria-hidden="true">+</span> Tambah Fasilitas</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('cms.facilities.index') }}" class="mt-7 flex gap-3 rounded-xl border border-outline-variant bg-white p-4">
        <label class="flex-1"><span class="sr-only">Cari fasilitas</span>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari fasilitas..." class="form-input">
        </label>
        <button type="submit" class="btn-outline">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl border border-outline-variant bg-white">
        <table class="w-full min-w-[680px]">
            <thead class="bg-soft-sand"><tr>
                <th class="admin-th">Nama Fasilitas</th><th class="admin-th">Kategori</th><th class="admin-th text-right">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($facilities as $facility)
                    <tr class="border-t border-outline-variant">
                        <td class="admin-td font-display font-bold">{{ $facility->name }}</td>
                        <td class="admin-td">{{ $facility->category }}</td>
                        <td class="admin-td whitespace-nowrap text-right">
                            @can('update', $facility)
                                <a href="{{ route('cms.facilities.edit', $facility) }}" class="mr-3 font-semibold text-terracotta hover:text-primary">Edit</a>
                            @endcan
                            @can('delete', $facility)
                                <form method="POST" action="{{ route('cms.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-error hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="admin-td py-10 text-center text-on-surface-variant">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $facilities->links() }}</div>
@endsection
