@extends('layouts.admin')

@section('title', 'Dashboard — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Dashboard Overview')

@section('content')
    <section class="flex flex-col gap-5 rounded-xl bg-terracotta px-7 py-7 text-white md:flex-row md:items-center md:justify-between md:px-9">
        <div>
            <h1 class="font-display text-3xl font-bold">Selamat Datang di Portal CMS Arunika</h1>
            <p class="mt-2 font-body text-base text-white/85">Ringkasan publikasi seminar, berita akademik, dan pengumuman pascasarjana.</p>
        </div>
        @can('create', App\Models\Seminar::class)
            <a href="{{ route('cms.seminars.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-deep-brown px-5 py-3 font-display text-sm font-semibold text-white transition hover:bg-dark-charcoal">
                <span aria-hidden="true">+</span> Tambah Seminar
            </a>
        @endcan
    </section>

    <section class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-xl border border-outline-variant bg-white p-6">
            <p class="font-mono text-xs tracking-wider text-deep-brown/70 uppercase">Total Seminar</p>
            <p class="mt-3 font-display text-4xl font-bold">{{ $totalSeminars }}</p>
            <p class="mt-2 font-body text-sm text-terracotta">Agenda terdaftar</p>
        </article>
        <article class="rounded-xl border border-outline-variant bg-white p-6">
            <p class="font-mono text-xs tracking-wider text-deep-brown/70 uppercase">Seminar Dipublikasikan</p>
            <p class="mt-3 font-display text-4xl font-bold text-olive-green">{{ $publishedSeminars }}</p>
            <p class="mt-2 font-body text-sm text-olive-green">Tayang di portal publik</p>
        </article>
        <article class="rounded-xl border border-outline-variant bg-white p-6">
            <p class="font-mono text-xs tracking-wider text-deep-brown/70 uppercase">Total Berita</p>
            <p class="mt-3 font-display text-4xl font-bold">{{ $totalNews }}</p>
            <p class="mt-2 font-body text-sm text-on-surface-variant">Artikel &amp; wawasan</p>
        </article>
        <article class="rounded-xl border border-outline-variant bg-white p-6">
            <p class="font-mono text-xs tracking-wider text-deep-brown/70 uppercase">Total Pengumuman</p>
            <p class="mt-3 font-display text-4xl font-bold text-terracotta">{{ $totalAnnouncements }}</p>
            <p class="mt-2 font-body text-sm text-on-surface-variant">{{ $priorityAnnouncements }} berstatus prioritas</p>
        </article>
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-5">
        <article class="rounded-xl border border-outline-variant bg-white p-6 lg:col-span-3">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-display text-xl font-bold">Seminar Mendatang</h2>
                <a href="{{ route('cms.seminars.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-terracotta hover:text-primary">Kelola
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
            </div>
            @forelse ($upcomingSeminars as $seminar)
                <div class="flex items-center justify-between gap-4 border-b border-outline-variant py-4 last:border-b-0">
                    <div class="min-w-0">
                        <h3 class="font-display text-base font-bold break-words">{{ $seminar['title'] }}</h3>
                        <p class="mt-1 font-mono text-xs text-deep-brown/70">{{ App\Support\IndonesianDate::format($seminar['event_date']) }} <span class="mx-1">•</span> {{ $seminar['location'] }}</p>
                    </div>
                    <x-status-badge :status="$seminar['status'] === 'published' ? 'published' : ($seminar['status'] === 'archived' ? 'archived' : 'draft')" />
                </div>
            @empty
                <p class="py-6 font-body text-sm text-on-surface-variant">Belum ada seminar mendatang.</p>
            @endforelse
        </article>

        <article class="rounded-xl border border-outline-variant bg-white p-6 lg:col-span-2">
            <h2 class="font-display text-xl font-bold">Aksi Cepat</h2>
            <div class="mt-5 space-y-3">
                <a href="{{ route('cms.seminars.create') }}" class="flex items-center justify-between rounded-lg border border-outline-variant bg-soft-sand px-5 py-3.5 font-display text-sm font-semibold transition hover:border-terracotta hover:text-terracotta">
                    Buat Agenda Seminar Baru
                    <svg class="h-5 w-5 text-terracotta" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a href="{{ route('cms.news.create') }}" class="flex items-center justify-between rounded-lg border border-outline-variant bg-soft-sand px-5 py-3.5 font-display text-sm font-semibold transition hover:border-terracotta hover:text-terracotta">
                    Tulis Berita Kampus
                    <svg class="h-5 w-5 text-terracotta" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a href="{{ route('cms.announcements.create') }}" class="flex items-center justify-between rounded-lg border border-outline-variant bg-soft-sand px-5 py-3.5 font-display text-sm font-semibold transition hover:border-terracotta hover:text-terracotta">
                    Terbitkan Pengumuman
                    <svg class="h-5 w-5 text-terracotta" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
            </div>
        </article>
    </section>

    <section class="mt-8 rounded-xl border border-outline-variant bg-white p-6">
        <h2 class="font-display text-xl font-bold">Aktivitas Terbaru</h2>
        @forelse ($recentActivity as $activity)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant py-3.5 last:border-b-0">
                <div class="min-w-0">
                    <p class="font-display text-sm font-bold break-words">{{ $activity['title'] }}</p>
                    <p class="mt-0.5 font-mono text-xs text-deep-brown/60">{{ $activity['type'] }} • {{ App\Support\IndonesianDate::format($activity['date']) }}</p>
                </div>
                <x-status-badge :status="$activity['status']" />
            </div>
        @empty
            <p class="py-4 font-body text-sm text-on-surface-variant">Belum ada aktivitas konten.</p>
        @endforelse
    </section>
@endsection
