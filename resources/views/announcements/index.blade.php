@extends('layouts.app')

@section('title', 'Pengumuman Akademik — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Papan Informasi Resmi"
        title="Pengumuman Akademik"
        image="images/design/campus.jpg"
        tone="deep-brown"
        :show-image="false" />

    <section class="relative mx-auto max-w-5xl overflow-hidden px-5 py-14 md:px-8 md:py-16">
        <div class="doodle doodle-corner-br right-0 bottom-0 hidden h-56 w-2/3 opacity-[0.07] md:block" aria-hidden="true"></div>
        @if ($priorityAnnouncement)
            <article class="relative rounded-xl border-2 border-tertiary-container bg-tertiary-container/60 p-7 md:p-9">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="inline-flex rounded-full bg-deep-brown px-3 py-1 font-mono text-[11px] font-medium tracking-wider text-golden-yellow uppercase">Prioritas</span>
                    <span class="font-mono text-xs text-deep-brown/80">{{ App\Support\IndonesianDate::format($priorityAnnouncement->published_at) }}</span>
                </div>
                <h2 class="mt-4 font-display text-2xl leading-tight font-bold md:text-3xl">
                    <a href="{{ route('announcements.show', $priorityAnnouncement) }}" class="transition hover:text-terracotta">{{ $priorityAnnouncement->title }}</a>
                </h2>
                <p class="mt-3 line-clamp-3 font-body text-base leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($priorityAnnouncement->content), 260) }}</p>
            </article>
        @endif

        <form method="GET" action="{{ route('announcements.index') }}" class="relative mt-10 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <label>
                <span class="sr-only">Kategori</span>
                <select name="category" class="form-input sm:w-56" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label class="relative block sm:w-80">
                <span class="sr-only">Cari pengumuman</span>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari pengumuman..." class="form-input">
            </label>
            <button type="submit" class="btn-primary">Cari</button>
        </form>

        <div class="relative mt-8 overflow-hidden rounded-xl border border-outline-variant bg-white">
            @forelse ($announcements as $announcement)
                <article class="border-b border-outline-variant p-6 transition last:border-b-0 hover:bg-warm-ivory/60 md:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="font-mono text-[11px] font-medium tracking-wider uppercase {{ $announcement->is_priority ? 'text-tertiary' : 'text-olive-green' }}">
                            {{ $announcement->is_priority ? 'Prioritas · ' : '' }}{{ $announcement->category ?: 'Akademik' }}
                        </p>
                        <span class="font-mono text-xs text-deep-brown/70">{{ App\Support\IndonesianDate::format($announcement->published_at) }}</span>
                    </div>
                    <h2 class="mt-2.5 font-display text-xl leading-snug font-bold">
                        <a href="{{ route('announcements.show', $announcement) }}" class="transition hover:text-terracotta">{{ $announcement->title }}</a>
                    </h2>
                </article>
            @empty
                <p class="p-10 text-center font-body text-sm text-on-surface-variant">Belum ada pengumuman yang dipublikasikan.</p>
            @endforelse
        </div>

        <div class="relative mt-10">{{ $announcements->links() }}</div>
    </section>
@endsection
