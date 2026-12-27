@extends('layouts.admin')

@section('title', 'Manajemen Seminar — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Manajemen Seminar')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Manajemen Seminar</h1>
        @can('create', App\Models\Seminar::class)
            <a href="{{ route('cms.seminars.create') }}" class="btn-primary"><span aria-hidden="true">+</span> Tambah Seminar</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('cms.seminars.index') }}" class="mt-7 flex flex-col gap-3 rounded-xl border border-outline-variant bg-white p-4 md:flex-row">
        <label class="flex-1">
            <span class="sr-only">Cari seminar</span>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul seminar atau pembicara..." class="form-input">
        </label>
        <label>
            <span class="sr-only">Status</span>
            <select name="status" class="form-input md:w-52">
                <option value="">Semua Status</option>
                @foreach (['published' => 'Dipublikasikan', 'draft' => 'Draft', 'archived' => 'Arsip'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="sr-only">Jenjang</span>
            <select name="degree_level" class="form-input md:w-52">
                <option value="">Semua Jenjang</option>
                @foreach (['S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)', 'S2 & S3' => 'S2 & S3'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['degree_level'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn-outline">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl border border-outline-variant bg-white">
        <table class="w-full min-w-[760px]">
            <thead class="bg-soft-sand">
                <tr>
                    <th class="admin-th">Judul</th><th class="admin-th">Jenjang</th><th class="admin-th">Tanggal</th><th class="admin-th">Lokasi</th><th class="admin-th">Status</th><th class="admin-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($seminars as $seminar)
                    <tr class="border-t border-outline-variant">
                        <td class="admin-td font-display font-bold">{{ $seminar->title }}</td>
                        <td class="admin-td">{{ $seminar->degree_label }}</td>
                        <td class="admin-td font-mono text-xs">{{ App\Support\IndonesianDate::format($seminar->event_date) }}</td>
                        <td class="admin-td">{{ $seminar->location }}</td>
                        <td class="admin-td"><x-status-badge :status="$seminar->status" /></td>
                        <td class="admin-td whitespace-nowrap text-right">
                            @can('update', $seminar)
                                <a href="{{ route('cms.seminars.edit', $seminar) }}" class="mr-3 font-semibold text-terracotta hover:text-primary">Edit</a>
                            @endcan
                            @can('delete', $seminar)
                                <form method="POST" action="{{ route('cms.seminars.destroy', $seminar) }}" class="inline" onsubmit="return confirm('Hapus seminar ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-error hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="admin-td py-10 text-center text-on-surface-variant">Belum ada seminar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $seminars->links() }}</div>
@endsection
