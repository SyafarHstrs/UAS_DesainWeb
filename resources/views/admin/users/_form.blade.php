@php $isEdit = $user->exists; @endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="name">Nama Lengkap</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" placeholder="Nama pengguna" class="form-input">
        @error('name') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="email">Email Institusi</label>
        <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" placeholder="nama@arunika.ac.id" class="form-input">
        @error('email') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="password">{{ $isEdit ? 'Password Baru (kosongkan bila tidak diubah)' : 'Password' }}</label>
        <input id="password" name="password" type="password" @if (! $isEdit) required @endif autocomplete="new-password" class="form-input">
        @error('password') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" @if (! $isEdit) required @endif autocomplete="new-password" class="form-input">
    </div>
</div>

<div class="mt-6 max-w-md">
    <label class="form-label" for="role">Role</label>
    <select id="role" name="role" class="form-input">
        @foreach (['admin' => 'Admin', 'editor' => 'Editor'] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user->role ?? 'editor') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role') <span class="form-error">{{ $message }}</span> @enderror
    @if ($isEdit && (int) $user->id === (int) auth()->id())
        <p class="mt-2 font-body text-sm text-on-surface-variant">Anda tidak dapat mengubah role akun Anda sendiri dari halaman ini.</p>
    @endif
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary flex-1 sm:flex-none">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
    <a href="{{ route('cms.users.index') }}" class="btn-outline flex-1 sm:flex-none">Batal</a>
</div>
