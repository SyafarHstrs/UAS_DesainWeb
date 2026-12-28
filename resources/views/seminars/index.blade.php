@extends('layouts.app')

@section('title', 'Seminar & Kolokium Ilmiah — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Agenda Akademik"
        title="Seminar & Kolokium Ilmiah"
        text="Jadwal seminar terbuka, diskusi riset doktoral, dan kuliah tamu pascasarjana Arunika."
        image="images/design/campus.jpg"
        tone="deep-brown"
        :show-image="false" />

    <section class="mx-auto max-w-7xl px-5 py-12 md:px-8 md:py-14">
        <form method="GET" action="{{ route('seminars.index') }}" class="flex flex-col gap-3 lg:flex-row">
            <label class="relative flex-1">
                <span class="sr-only">Cari seminar</span>
                <svg class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-deep-brown/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul seminar atau nama pembicara..." class="form-input py-3 pl-11">
            </label>
            <label>
                <span class="sr-only">Kategori</span>
                <select name="category" class="form-input py-3 lg:w-60">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="sr-only">Jenjang</span>
                <select name="degree_level" class="form-input py-3 lg:w-60">
                    <option value="">Semua Jenjang (S2 & S3)</option>
                    @foreach (['S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)', 'S2 & S3' => 'S2 & S3'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['degree_level'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn-primary px-6">Cari</button>
            @if (array_filter($filters))
                <a href="{{ route('seminars.index') }}" class="btn-outline">Atur Ulang</a>
            @endif
        </form>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($seminars as $seminar)
                <article class="group flex flex-col overflow-hidden rounded-xl border border-outline-variant bg-white transition hover:border-terracotta/60 hover:shadow-lg">
                    <a href="{{ route('seminars.show', $seminar) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                        <img src="{{ $seminar->image_url }}" alt="Poster seminar: {{ $seminar->title }}" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                    </a>
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center justify-between gap-3">
                            <x-badge :tone="$seminar->degree_level === 'S3' ? 'olive' : 'terracotta'">{{ $seminar->degree_label }}</x-badge>
                            <span class="font-mono text-xs text-deep-brown/70">{{ App\Support\IndonesianDate::format($seminar->event_date) }}</span>
                        </div>
                        <h2 class="mt-3.5 font-display text-xl leading-snug font-bold">
                            <a href="{{ route('seminars.show', $seminar) }}" class="transition group-hover:text-terracotta">{{ $seminar->title }}</a>
                        </h2>
                        <p class="mt-2.5 font-body text-sm text-on-surface-variant">Pembicara: {{ $seminar->speaker ?: 'Tim Akademik Arunika Pascasarjana' }}</p>
                        <p class="mt-1.5 font-mono text-xs text-deep-brown/70">
                            {{ $seminar->event_time ? substr($seminar->event_time, 0, 5) . ' WIB' : '' }} @if($seminar->event_time && $seminar->location) • @endif {{ $seminar->location }}
                        </p>
                        <a href="{{ route('seminars.show', $seminar) }}" class="mt-5 block rounded-lg bg-terracotta px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-primary">Detail Seminar</a>
                    </div>
                </article>
            @empty
                <p class="font-body text-on-surface-variant sm:col-span-2 lg:col-span-3">Belum ada seminar yang dipublikasikan.</p>
            @endforelse
        </div>

        <div class="mt-12">{{ $seminars->links() }}</div>
    </section>
@endsection
