@extends('layouts.admin')

@section('title', 'Profil Pengguna — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Profil Pengguna')

@section('content')
    <h1 class="font-display text-3xl font-bold">Profil Pengguna</h1>

    <form method="POST" action="{{ route('cms.profile.update') }}" class="mt-7 max-w-3xl rounded-xl border border-outline-variant bg-white p-7 md:p-9" novalidate>
        @csrf
        @method('PUT')
        <h2 class="font-display text-xl font-bold">Informasi Akun</h2>
        <div class="mt-5 grid gap-6 md:grid-cols-2">
            <div>
                <label class="form-label" for="name">Nama Lengkap</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="form-input">
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="form-label" for="email">Email Institusi</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="form-input">
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mt-6 max-w-md">
            <label class="form-label" for="role_display">Peran (Role)</label>
            <input id="role_display" type="text" readonly value="{{ $user->isAdmin() ? 'Administrator' : 'Editor' }}" class="form-input bg-soft-sand">
        </div>

        <div class="mt-9 border-t border-outline-variant pt-8">
            <h2 class="font-display text-xl font-bold">Ubah Password</h2>
            <p class="mt-2 font-body text-sm text-on-surface-variant">Kosongkan kolom password bila tidak ingin mengubah kata sandi.</p>
            <div class="mt-5">
                <label class="form-label" for="current_password">Password Saat Ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="form-input max-w-md">
                @error('current_password') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="mt-5 grid gap-6 md:grid-cols-2">
                <div>
                    <label class="form-label" for="password">Password Baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" class="form-input">
                    @error('password') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="form-input">
                </div>
            </div>
        </div>

        <div class="mt-8">
            <button type="submit" class="btn-primary w-full sm:w-auto">Simpan Perubahan</button>
        </div>
    </form>
@endsection
