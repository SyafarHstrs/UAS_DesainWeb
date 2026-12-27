@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Manajemen Pengguna (Khusus Admin)')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-bold">Manajemen Pengguna</h1>
        @can('create', App\Models\User::class)
            <a href="{{ route('cms.users.create') }}" class="btn-primary"><span aria-hidden="true">+</span> Tambah Pengguna</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('cms.users.index') }}" class="mt-7 flex flex-col gap-3 rounded-xl border border-outline-variant bg-white p-4 md:flex-row">
        <label class="flex-1"><span class="sr-only">Cari pengguna</span>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau email..." class="form-input">
        </label>
        <label><span class="sr-only">Role</span>
            <select name="role" class="form-input md:w-52">
                <option value="">Semua Role</option>
                @foreach (['admin' => 'Admin', 'editor' => 'Editor'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn-outline">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl border border-outline-variant bg-white">
        <table class="w-full min-w-[680px]">
            <thead class="bg-soft-sand"><tr>
                <th class="admin-th">Nama</th><th class="admin-th">Email</th><th class="admin-th">Role</th><th class="admin-th">Status</th><th class="admin-th text-right">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($users as $item)
                    <tr class="border-t border-outline-variant">
                        <td class="admin-td font-display font-bold">{{ $item->name }}</td>
                        <td class="admin-td font-mono text-xs">{{ $item->email }}</td>
                        <td class="admin-td"><x-status-badge :status="$item->role" /></td>
                        <td class="admin-td"><span class="inline-flex rounded-full bg-secondary-container px-3 py-1 font-mono text-[11px] font-medium tracking-wider text-on-secondary-container uppercase">Aktif</span></td>
                        <td class="admin-td whitespace-nowrap text-right">
                            @can('update', $item)
                                <a href="{{ route('cms.users.edit', $item) }}" class="mr-3 font-semibold text-terracotta hover:text-primary">Edit</a>
                            @endcan
                            @can('delete', $item)
                                <form method="POST" action="{{ route('cms.users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-error hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-td py-10 text-center text-on-surface-variant">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection
