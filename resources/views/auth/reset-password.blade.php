@extends('layouts.auth')

@section('title', 'Atur Ulang Password — Arunika Pascasarjana')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-deep-brown px-5 py-14">
    <div class="w-full max-w-md">
        <div class="rounded-xl bg-white p-8 shadow-2xl md:p-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold text-white">A</span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-bold tracking-wide uppercase">Arunika</span>
                    <span class="block font-mono text-[10px] tracking-[0.18em] text-terracotta uppercase">Portal CMS</span>
                </span>
            </a>

            <h1 class="mt-7 font-display text-3xl font-bold">Atur Ulang Password</h1>
            <p class="mt-3 font-body text-sm leading-relaxed text-on-surface-variant">Masukkan password baru untuk akun institusi Anda.</p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="mb-2 block font-display text-sm font-semibold">Email Institusi</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"
                           class="w-full rounded-lg border border-outline bg-warm-ivory px-4 py-3 font-body text-base focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none @error('email') border-error @enderror">
                    @error('email') <p class="mt-2 font-body text-sm text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block font-display text-sm font-semibold">Password Baru</label>
                    <input id="password" name="password" type="password" required autofocus autocomplete="new-password"
                           class="w-full rounded-lg border border-outline bg-warm-ivory px-4 py-3 font-body text-base focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none @error('password') border-error @enderror">
                    @error('password') <p class="mt-2 font-body text-sm text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block font-display text-sm font-semibold">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-outline bg-warm-ivory px-4 py-3 font-body text-base focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none">
                </div>
                <button type="submit" class="w-full rounded-lg bg-terracotta px-6 py-3.5 font-display text-base font-semibold text-white transition hover:bg-primary">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>
@endsection
