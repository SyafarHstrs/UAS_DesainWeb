@extends('layouts.app')

@section('title', $seminar->title . ' — Arunika Pascasarjana')

@section('content')
    <article class="mx-auto max-w-7xl px-5 py-12 md:px-8 md:py-16">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Seminar', 'url' => route('seminars.index')],
            ['label' => 'Detail Seminar', 'url' => null],
        ]" />

        <div class="mt-8 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <x-badge tone="terracotta">{{ $seminar->degree_label }}</x-badge>
                <h1 class="mt-4 font-display text-4xl leading-[1.08] font-bold tracking-tight md:text-5xl">{{ $seminar->title }}</h1>

                <img src="{{ $seminar->image_url }}" alt="Poster seminar: {{ $seminar->title }}" class="mt-8 aspect-[16/9] w-full rounded-xl object-cover shadow-md">

                <h2 class="mt-10 font-display text-2xl font-bold">Deskripsi Lengkap</h2>
                <div class="mt-4 space-y-5">
                    @foreach (preg_split('/\r\n\r\n|\n\n/', (string) ($seminar->content ?: $seminar->description)) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p class="font-body text-lg leading-relaxed">{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>

                <h2 class="mt-10 font-display text-2xl font-bold">Informasi Tambahan</h2>
                <ul class="mt-4 space-y-2.5 font-body text-base text-deep-brown">
                    <li class="flex gap-3"><span class="mt-2.5 h-2 w-2 shrink-0 rounded-full bg-terracotta" aria-hidden="true"></span>Terbuka bagi mahasiswa aktif S2/S3 dan akademisi eksternal.</li>
                    <li class="flex gap-3"><span class="mt-2.5 h-2 w-2 shrink-0 rounded-full bg-terracotta" aria-hidden="true"></span>Tersedia sertifikat partisipasi akademik elektronik.</li>
                </ul>
            </div>

            <aside class="space-y-6">
                <section class="rounded-xl bg-deep-brown p-7 text-white">
                    <h2 class="font-display text-xl font-bold text-golden-yellow">Informasi Pelaksanaan</h2>
                    <dl class="mt-6 space-y-5 text-sm">
                        <div><dt class="font-mono text-[11px] tracking-wider text-white/60 uppercase">Tanggal</dt><dd class="mt-1.5 font-display text-base font-bold">{{ App\Support\IndonesianDate::format($seminar->event_date) }}</dd></div>
                        <div><dt class="font-mono text-[11px] tracking-wider text-white/60 uppercase">Waktu</dt><dd class="mt-1.5 font-display text-base font-bold">{{ trim(($seminar->event_time ? substr($seminar->event_time, 0, 5) : '') . ($seminar->event_time && $seminar->event_end_time ? ' – ' : '') . ($seminar->event_end_time ? substr($seminar->event_end_time, 0, 5) : '')) ?: '-' }} {{ $seminar->event_time ? 'WIB' : '' }}</dd></div>
                        <div><dt class="font-mono text-[11px] tracking-wider text-white/60 uppercase">Pembicara</dt><dd class="mt-1.5 font-body text-base">{{ $seminar->speaker ?: 'Tim Akademik Arunika Pascasarjana' }}</dd></div>
                        <div><dt class="font-mono text-[11px] tracking-wider text-white/60 uppercase">Lokasi</dt><dd class="mt-1.5 font-body text-base">{{ $seminar->location ?: '-' }}</dd></div>
                        <div><dt class="font-mono text-[11px] tracking-wider text-white/60 uppercase">Jenjang Program</dt><dd class="mt-1.5 font-body text-base">{{ $seminar->degree_label }}</dd></div>
                        @if ($seminar->category)
                            <div><dt class="font-mono text-[11px] tracking-wider text-white/60 uppercase">Kategori</dt><dd class="mt-1.5 font-body text-base">{{ $seminar->category }}</dd></div>
                        @endif
                    </dl>
                    @if ($seminar->registration_url)
                        <a href="{{ $seminar->registration_url }}" target="_blank" rel="noopener" class="mt-7 block rounded-lg bg-burnt-orange px-5 py-3.5 text-center font-display text-sm font-semibold text-white transition hover:bg-terracotta">Konfirmasi Kehadiran</a>
                    @else
                        <a href="{{ route('contact.show') }}" class="mt-7 block rounded-lg bg-burnt-orange px-5 py-3.5 text-center font-display text-sm font-semibold text-white transition hover:bg-terracotta">Konfirmasi Kehadiran</a>
                    @endif
                </section>

                @if ($relatedSeminars->isNotEmpty())
                    <section class="rounded-xl border border-outline-variant bg-white p-6">
                        <h2 class="font-display text-lg font-bold">Seminar Terkait</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($relatedSeminars as $related)
                                <li>
                                    <a href="{{ route('seminars.show', $related) }}" class="inline-flex items-center gap-2 font-body text-sm font-medium text-terracotta transition hover:text-primary">
                                        {{ $related->title }}
                                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </aside>
        </div>
    </article>
@endsection
