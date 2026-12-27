@extends('layouts.admin')

@section('title', 'Manajemen Program Studi — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Manajemen Program Studi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Manajemen Program Studi (S2 &amp; S3)</h1>
        @can('create', App\Models\Program::class)
            <a href="{{ route('cms.programs.create') }}" class="btn-primary"><span aria-hidden="true">+</span> Tambah Program</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('cms.programs.index') }}" class="mt-7 flex flex-col gap-3 rounded-xl border border-outline-variant bg-white p-4 md:flex-row">
        <label class="flex-1"><span class="sr-only">Cari program</span>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama program..." class="form-input">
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
        <table class="w-full min-w-[680px]">
            <thead class="bg-soft-sand"><tr>
                <th class="admin-th">Nama Program</th><th class="admin-th">Jenjang</th><th class="admin-th">Status Publikasi</th><th class="admin-th text-right">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr class="border-t border-outline-variant">
                        <td class="admin-td font-display font-bold">{{ $program->name }}</td>
                        <td class="admin-td">{{ $program->degree_label }}</td>
                        <td class="admin-td"><x-status-badge :status="$program->status" /></td>
                        <td class="admin-td whitespace-nowrap text-right">
                            @can('update', $program)
                                <a href="{{ route('cms.programs.edit', $program) }}" class="mr-3 font-semibold text-terracotta hover:text-primary">Edit</a>
                            @endcan
                            @can('delete', $program)
                                <form method="POST" action="{{ route('cms.programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-error hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-td py-10 text-center text-on-surface-variant">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $programs->links() }}</div>
@endsection
