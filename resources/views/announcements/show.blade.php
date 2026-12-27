@extends('layouts.app')

@section('title', $announcement->title . ' — Arunika Pascasarjana')

@section('content')
    <article class="mx-auto max-w-4xl px-5 py-12 md:px-8 md:py-16">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman', 'url' => route('announcements.index')],
            ['label' => 'Detail', 'url' => null],
        ]" />

        <div class="mt-8 rounded-xl border border-outline-variant bg-white p-7 md:p-10">
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex rounded-full px-3 py-1 font-mono text-[11px] font-medium tracking-wider uppercase {{ $announcement->is_priority ? 'bg-tertiary-container text-on-tertiary-container' : 'bg-secondary-container text-on-secondary-container' }}">
                    {{ $announcement->is_priority ? 'Prioritas · ' : '' }}{{ $announcement->category ?: 'Akademik' }}
                </span>
                <span class="font-mono text-xs text-deep-brown/70">Dipublikasikan: {{ App\Support\IndonesianDate::format($announcement->published_at) }}</span>
            </div>

            <h1 class="mt-5 font-display text-3xl leading-tight font-bold tracking-tight md:text-4xl">{{ $announcement->title }}</h1>

            <div class="mt-6 space-y-5">
                @foreach (preg_split('/\r\n\r\n|\n\n/', (string) $announcement->content) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p class="font-body text-lg leading-relaxed">{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>

            @if ($announcement->attachment)
                <div class="mt-9 flex flex-wrap items-center justify-between gap-4 rounded-lg border border-outline-variant bg-soft-sand px-5 py-4">
                    <div class="flex items-center gap-3">
                        <svg class="h-6 w-6 text-terracotta" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l4 4v14H7zM14 3v4h4M10 13h5m-5 4h5"/></svg>
                        <div>
                            <p class="font-display text-sm font-bold">{{ basename($announcement->attachment) }}</p>
                            <p class="font-mono text-[11px] tracking-wider text-deep-brown/60 uppercase">Lampiran Resmi Akademik</p>
                        </div>
                    </div>
                    <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener" class="rounded-lg bg-terracotta px-5 py-2.5 font-display text-sm font-semibold text-white transition hover:bg-primary">Unduh Berkas</a>
                </div>
            @endif
        </div>

        @if ($relatedAnnouncements->isNotEmpty())
            <section class="mt-12">
                <h2 class="font-display text-2xl font-bold">Pengumuman Terkait</h2>
                <div class="mt-6 space-y-4">
                    @foreach ($relatedAnnouncements as $related)
                        <article class="rounded-xl border border-outline-variant bg-white p-5 transition hover:border-terracotta/60 hover:shadow-md">
                            <p class="font-mono text-[11px] font-medium tracking-wider text-terracotta uppercase">{{ $related->category ?: 'Akademik' }}</p>
                            <h3 class="mt-1.5 font-display text-lg leading-snug font-bold">
                                <a href="{{ route('announcements.show', $related) }}" class="transition hover:text-terracotta">{{ $related->title }}</a>
                            </h3>
                            <p class="mt-1.5 font-mono text-xs text-deep-brown/60">{{ App\Support\IndonesianDate::format($related->published_at) }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
