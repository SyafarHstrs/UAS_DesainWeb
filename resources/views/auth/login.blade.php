@extends('layouts.auth')

@section('title', 'Masuk Portal CMS — Arunika Pascasarjana')

@section('content')
<div class="relative grid min-h-screen lg:grid-cols-2">
    {{-- Doodle memenuhi seluruh latar cream di belakang card login (mobile/tablet: penuh; desktop: sisi cream kanan). Card login tetap solid di atasnya. --}}
    <div class="doodle inset-0 opacity-[0.12] lg:left-1/2" aria-hidden="true"></div>

    <div class="relative hidden flex-col justify-between overflow-hidden bg-deep-brown p-10 text-white lg:flex xl:p-14">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold">A</span>
            <span class="leading-tight">
                <span class="block font-display text-base font-bold tracking-wide uppercase">Arunika</span>
                <span class="block font-mono text-[10px] tracking-[0.18em] text-golden-yellow uppercase">Pascasarjana</span>
            </span>
        </a>
        <div class="max-w-lg">
            <p class="font-mono text-xs tracking-[0.18em] text-golden-yellow uppercase">Portal Administrasi &amp; Editor</p>
            <h1 class="mt-4 font-display text-4xl leading-[1.05] font-bold uppercase xl:text-5xl">Sistem Manajemen Konten Akademik</h1>
            <p class="mt-4 font-body text-lg leading-relaxed text-white/80">Kelola agenda seminar, berita kampus, pengumuman resmi, dan data program studi Magister (S2) serta Doktor (S3) secara terpusat.</p>
        </div>
        <img src="{{ asset('images/design/campus.jpg') }}" alt="Arsitektur kampus Arunika Pascasarjana" class="aspect-[16/8] w-full rounded-xl border-2 border-burnt-orange/60 object-cover">
    </div>

    <div class="relative flex items-center justify-center px-5 py-12 md:px-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold text-white">A</span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-bold tracking-wide uppercase">Arunika</span>
                    <span class="block font-mono text-[10px] tracking-[0.18em] text-terracotta uppercase">Pascasarjana</span>
                </span>
            </a>

            <div class="rounded-xl border border-outline-variant bg-white p-7 shadow-sm md:p-9">
                <h2 class="font-display text-3xl font-bold">Masuk ke Portal CMS</h2>
                <p class="mt-2 font-body text-sm text-on-surface-variant">Gunakan akun institusi Admin atau Editor Anda.</p>

                @if (session('status'))
                    <div class="mt-5 rounded-lg border border-olive-green/40 bg-secondary-container/50 px-4 py-3 font-body text-sm text-on-secondary-container" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5" novalidate>
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block font-display text-sm font-semibold">Email atau Username</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="admin@arunika.ac.id"
                               class="w-full rounded-lg border border-outline bg-warm-ivory px-4 py-3 font-body text-base focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none @error('email') border-error @enderror">
                        @error('email') <p class="mt-2 font-body text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block font-display text-sm font-semibold">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-lg border border-outline bg-warm-ivory px-4 py-3 font-body text-base focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none @error('password') border-error @enderror">
                        @error('password') <p class="mt-2 font-body text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <label class="inline-flex cursor-pointer items-center gap-2.5 font-body text-sm">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4.5 w-4.5 rounded border-outline accent-terracotta">
                            Ingat saya
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-terracotta hover:text-primary">Lupa password?</a>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-terracotta px-6 py-3.5 font-display text-base font-semibold text-white transition hover:bg-primary">Masuk Portal</button>
                </form>

                <div class="mt-7 border-t border-outline-variant pt-5 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-body text-sm text-deep-brown/80 transition hover:text-terracotta">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
                        Kembali ke Portal Publik
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
