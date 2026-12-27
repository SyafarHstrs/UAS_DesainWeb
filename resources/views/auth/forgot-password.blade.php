@extends('layouts.auth')

@section('title', 'Pemulihan Password — Arunika Pascasarjana')

@section('content')
<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-deep-brown px-5 py-14">
    <svg class="pointer-events-none absolute right-4 -bottom-2 hidden h-48 w-[480px] text-golden-yellow/25 md:block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 480 200" aria-hidden="true">
        <path d="M80 200V110m0 0h320m-320 0 24-38h272l24 38M140 200v-62m50 62v-62m50 62v-62m50 62v-62m50 62v-62M240 72V36m-16 14h32M110 165h24m212 0h24M110 140h24m212 0h24"/>
        <circle cx="74" cy="176" r="16"/><circle cx="406" cy="176" r="16"/>
    </svg>

    <div class="w-full max-w-md">
        <div class="rounded-xl bg-white p-8 shadow-2xl md:p-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold text-white">A</span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-bold tracking-wide uppercase">Arunika</span>
                    <span class="block font-mono text-[10px] tracking-[0.18em] text-terracotta uppercase">Portal CMS</span>
                </span>
            </a>

            <h1 class="mt-7 font-display text-3xl font-bold">Pemulihan Password</h1>
            <p class="mt-3 font-body text-sm leading-relaxed text-on-surface-variant">Masukkan alamat email institusi yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.</p>

            @if (session('status'))
                <div class="mt-5 rounded-lg border border-olive-green/40 bg-secondary-container/50 px-4 py-3 font-body text-sm text-on-secondary-container" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5" novalidate>
                @csrf
                <div>
                    <label for="email" class="mb-2 block font-display text-sm font-semibold">Email Institusi</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="nama@arunika.ac.id"
                           class="w-full rounded-lg border border-outline bg-warm-ivory px-4 py-3 font-body text-base focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none @error('email') border-error @enderror">
                    @error('email') <p class="mt-2 font-body text-sm text-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-terracotta px-6 py-3.5 font-display text-base font-semibold text-white transition hover:bg-primary">Kirim Tautan Pemulihan</button>
            </form>

            <div class="mt-7 border-t border-outline-variant pt-5 text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-terracotta hover:text-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
                    Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
