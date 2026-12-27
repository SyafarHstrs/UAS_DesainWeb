@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Manajemen Pengumuman')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Manajemen Pengumuman</h1>
        @can('create', App\Models\Announcement::class)
            <a href="{{ route('cms.announcements.create') }}" class="btn-primary"><span aria-hidden="true">+</span> Tambah Pengumuman</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('cms.announcements.index') }}" class="mt-7 flex flex-col gap-3 rounded-xl border border-outline-variant bg-white p-4 md:flex-row">
        <label class="flex-1"><span class="sr-only">Cari pengumuman</span>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul pengumuman..." class="form-input">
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
                <th class="admin-th">Judul Pengumuman</th><th class="admin-th">Prioritas</th><th class="admin-th">Tanggal Publikasi</th><th class="admin-th">Status</th><th class="admin-th text-right">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($announcements as $announcement)
                    <tr class="border-t border-outline-variant">
                        <td class="admin-td font-display font-bold">{{ $announcement->title }}</td>
                        <td class="admin-td">
                            @if ($announcement->is_priority)
                                <span class="inline-flex rounded-full bg-tertiary-container px-3 py-1 font-mono text-[11px] font-medium tracking-wider text-on-tertiary-container uppercase">Prioritas</span>
                            @else
                                <span class="text-on-surface-variant">—</span>
                            @endif
                        </td>
                        <td class="admin-td font-mono text-xs">{{ App\Support\IndonesianDate::format($announcement->published_at) }}</td>
                        <td class="admin-td"><x-status-badge :status="$announcement->status" /></td>
                        <td class="admin-td whitespace-nowrap text-right">
                            @can('update', $announcement)
                                <a href="{{ route('cms.announcements.edit', $announcement) }}" class="mr-3 font-semibold text-terracotta hover:text-primary">Edit</a>
                            @endcan
                            @can('delete', $announcement)
                                <form method="POST" action="{{ route('cms.announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirm('Hapus pengumuman ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-error hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-td py-10 text-center text-on-surface-variant">Belum ada pengumuman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $announcements->links() }}</div>
@endsection
