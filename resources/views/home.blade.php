@extends('layouts.app')

@section('title', 'Beranda — Arunika Pascasarjana')

@section('content')
    <x-hero-slider :slides="$slides" />

    {{-- Tentang Arunika --}}
    <section class="relative mx-auto max-w-7xl overflow-hidden px-5 py-16 md:px-8 md:py-20">
        <div class="doodle doodle-corner-tr top-0 right-0 hidden h-64 w-2/3 opacity-10 md:block" aria-hidden="true"></div>
        <div class="relative grid items-center gap-10 lg:grid-cols-2">
            <img src="{{ asset('images/design/discussion.jpg') }}" alt="Mahasiswa pascasarjana Arunika berdiskusi bersama dosen di lingkungan kampus" loading="lazy" class="aspect-[4/3] w-full rounded-xl object-cover shadow-md">
            <div>
                <p class="font-mono text-xs font-medium tracking-[0.18em] text-terracotta uppercase">Tentang Arunika Pascasarjana</p>
                <h2 class="mt-3 font-display text-3xl leading-tight font-bold uppercase md:text-4xl">Kembangkan Pengetahuan, Ciptakan Dampak.</h2>
                <p class="mt-4 font-body text-base leading-relaxed text-on-surface-variant md:text-lg">
                    Sebagai portal resmi pendidikan tinggi pascasarjana, Arunika menghubungkan calon peneliti, akademisi, dan praktisi profesional dalam lingkungan belajar yang kritis, kolaboratif, dan berstandar ilmiah tinggi.
                </p>
                <div class="mt-7 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg border border-outline-variant bg-white p-4">
                        <h3 class="font-display text-base font-bold text-terracotta">Magister (S2)</h3>
                        <p class="mt-1.5 font-body text-sm leading-relaxed text-on-surface-variant">Penguatan kompetensi analitis dan terapan.</p>
                    </div>
                    <div class="rounded-lg border border-outline-variant bg-white p-4">
                        <h3 class="font-display text-base font-bold text-terracotta">Doktor (S3)</h3>
                        <p class="mt-1.5 font-body text-sm leading-relaxed text-on-surface-variant">Riset orisinal dan kontribusi keilmuan baru.</p>
                    </div>
                    <div class="rounded-lg border border-outline-variant bg-white p-4">
                        <h3 class="font-display text-base font-bold text-terracotta">Kolaborasi Riset</h3>
                        <p class="mt-1.5 font-body text-sm leading-relaxed text-on-surface-variant">Lintas fakultas dan mitra institusional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="relative overflow-hidden bg-surface-container-high">
        <div class="relative mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-20">
            <x-section-heading eyebrow="Program Akademik" title="Program Studi Magister &amp; Doktor" :link-url="route('programs.index')" link-label="Lihat Semua Program" />
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" variant="compact" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seminar Unggulan --}}
    @if ($seminar)
    <section id="seminar-unggulan" class="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-20">
        <article class="grid overflow-hidden rounded-2xl bg-terracotta text-white shadow-lg lg:grid-cols-2">
            <div class="p-8 md:p-12">
                <x-badge tone="golden">Seminar Unggulan</x-badge>
                <h2 class="mt-5 font-display text-3xl leading-tight font-bold md:text-4xl">{{ $seminar['title'] }}</h2>
                <p class="mt-4 max-w-md font-body text-base leading-relaxed text-white/85">{{ $seminar['description'] }}</p>
                <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 font-mono text-xs tracking-wide text-white/90">
                    <li class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3 10h18"/></svg>
                        {{ $seminar['date'] }}
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                        {{ $seminar['time'] }}
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        {{ $seminar['location'] }}
                    </li>
                </ul>
                <a href="{{ route('seminars.show', $seminar['slug']) }}" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-deep-brown px-6 py-3 text-sm font-semibold text-white transition hover:bg-dark-charcoal">
                    Lihat Detail Seminar
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
            </div>
            <img src="{{ $seminar['image'] }}" alt="{{ $seminar['image_alt'] }}" loading="lazy" class="h-full min-h-[280px] w-full object-cover">
        </article>
    </section>
    @endif

    {{-- Berita & Pengumuman --}}
    <section class="mx-auto max-w-7xl px-5 pb-16 md:px-8 md:pb-20">
        <div class="grid gap-12 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <x-section-heading eyebrow="Berita &amp; Wawasan" title="Kabar Akademik Terkini" :link-url="route('news.index')" link-label="Semua Berita" />
                <div class="mt-8 grid gap-6 sm:grid-cols-2">
                    @foreach ($news as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <x-section-heading eyebrow="Pengumuman" title="Agenda &amp; Edaran" />
                <div class="mt-8 space-y-4">
                    @foreach ($announcements as $announcement)
                        <div class="rounded-xl border border-outline-variant bg-soft-sand p-5">
                            <x-badge :tone="$announcement['badge_style'] === 'golden' ? 'golden' : 'olive'">{{ $announcement['badge'] }}</x-badge>
                            <h3 class="mt-3 font-display text-base leading-snug font-bold text-deep-brown">
                                <a href="{{ route('announcements.show', $announcement['slug']) }}" class="transition hover:text-terracotta">{{ $announcement['title'] }}</a>
                            </h3>
                            <p class="mt-1.5 font-mono text-xs text-deep-brown/70">{{ $announcement['date'] }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('announcements.index') }}" class="mt-4 inline-flex items-center gap-2 font-mono text-xs font-semibold text-terracotta hover:text-primary">Semua Pengumuman
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <x-cta-section
        title="Melangkah Lebih Jauh Melalui Pendidikan."
        text="Temukan program Magister (S2) dan Doktor (S3) yang sesuai dengan fokus riset serta tujuan karier akademik Anda."
        :primary-url="route('programs.index') . '#penerimaan'"
        primary-label="Daftar Sekarang"
        :secondary-url="route('contact.show')"
        secondary-label="Hubungi Admisi" />
@endsection
