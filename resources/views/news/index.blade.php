@extends('layouts.app')

@section('title', 'Berita & Wawasan Kampus — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Portal Warta Akademik"
        title="Berita & Wawasan Kampus"
        tone="terracotta" />

    <section class="relative mx-auto max-w-7xl overflow-hidden px-5 py-14 md:px-8 md:py-16">
        <div class="doodle doodle-corner-tl top-0 left-0 hidden h-56 w-1/2 opacity-[0.07] lg:block" aria-hidden="true"></div>
        @if ($featuredNews)
            <article class="group relative grid overflow-hidden rounded-xl border border-outline-variant bg-white transition hover:border-terracotta/60 hover:shadow-lg lg:grid-cols-2">
                <a href="{{ route('news.show', $featuredNews) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                    <img src="{{ $featuredNews->featured_image_url }}" alt="Foto berita: {{ $featuredNews->title }}" class="h-full min-h-[260px] w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                </a>
                <div class="flex flex-col justify-center p-7 md:p-10">
                    <div>
                        <x-badge tone="golden">Berita Unggulan · {{ $featuredNews->category }}</x-badge>
                    </div>
                    <h2 class="mt-4 font-display text-3xl leading-tight font-bold">
                        <a href="{{ route('news.show', $featuredNews) }}" class="transition group-hover:text-terracotta">{{ $featuredNews->title }}</a>
                    </h2>
                    <p class="mt-3 font-body text-base leading-relaxed text-on-surface-variant">{{ $featuredNews->excerpt }}</p>
                    <p class="mt-4 font-mono text-xs text-deep-brown/70">{{ App\Support\IndonesianDate::format($featuredNews->published_at) }} <span class="mx-1 text-outline">•</span> {{ $featuredNews->author }}</p>
                </div>
            </article>
        @endif

        <form method="GET" action="{{ route('news.index') }}" class="relative mt-12 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2.5" role="group" aria-label="Filter kategori berita">
                <a href="{{ route('news.index', array_filter(['q' => $filters['q'] ?? null])) }}"
                   class="rounded-full border px-4.5 py-2.5 font-mono text-xs tracking-wider uppercase transition {{ ($filters['category'] ?? '') === '' ? 'border-deep-brown bg-deep-brown text-white' : 'border-outline-variant bg-white hover:border-terracotta hover:text-terracotta' }}"
                   @if (($filters['category'] ?? '') === '') aria-current="true" @endif>Semua</a>
                @foreach ($categories as $category)
                    <a href="{{ route('news.index', array_filter(['q' => $filters['q'] ?? null, 'category' => $category])) }}"
                       class="rounded-full border px-4.5 py-2.5 font-mono text-xs tracking-wider uppercase transition {{ ($filters['category'] ?? '') === $category ? 'border-deep-brown bg-deep-brown text-white' : 'border-outline-variant bg-white hover:border-terracotta hover:text-terracotta' }}"
                       @if (($filters['category'] ?? '') === $category) aria-current="true" @endif>{{ $category }}</a>
                @endforeach
            </div>

            <label class="relative block w-full max-w-sm">
                <span class="sr-only">Cari berita</span>
                <svg class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-deep-brown/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari berita..."
                       class="form-input py-3 pl-11">
                @if (! empty($filters['category']))
                    <input type="hidden" name="category" value="{{ $filters['category'] }}">
                @endif
            </label>
            <button type="submit" class="btn-primary">Cari</button>
        </form>

        <div class="relative mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($news as $item)
                <x-news-card :news="$item" />
            @empty
                <p class="font-body text-on-surface-variant sm:col-span-2 lg:col-span-3">Tidak ada berita yang ditemukan.</p>
            @endforelse
        </div>

        <div class="relative mt-12">{{ $news->links() }}</div>
    </section>
@endsection
