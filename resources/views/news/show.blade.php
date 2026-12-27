@extends('layouts.app')

@section('title', $news->title . ' — Arunika Pascasarjana')

@section('content')
    <article class="mx-auto max-w-4xl px-5 py-12 md:px-8 md:py-16">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('news.index')],
            ['label' => 'Detail Artikel', 'url' => null],
        ]" />

        <div class="mt-7">
            <x-badge tone="terracotta">{{ $news->category }}</x-badge>
        </div>

        <h1 class="mt-4 font-display text-4xl leading-[1.1] font-bold tracking-tight md:text-5xl">{{ $news->title }}</h1>

        <p class="mt-4 font-mono text-sm text-deep-brown/70">
            Penulis: {{ $news->author }} <span class="mx-1.5 text-outline">•</span> {{ App\Support\IndonesianDate::format($news->published_at) }}
        </p>

        <img src="{{ $news->featured_image_url }}" alt="Foto berita: {{ $news->title }}" class="mt-8 aspect-[16/9] w-full rounded-xl object-cover shadow-md">

        <div class="mt-9 space-y-5">
            @foreach (preg_split('/\r\n\r\n|\n\n/', (string) $news->content) as $paragraph)
                @if (trim($paragraph) !== '')
                    <p class="font-body text-lg leading-relaxed text-deep-brown">{{ trim($paragraph) }}</p>
                @endif
            @endforeach
        </div>

        @if ($relatedNews->isNotEmpty())
            <section class="mt-14 border-t border-outline-variant pt-10">
                <h2 class="font-display text-2xl font-bold">Berita Terkait</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    @foreach ($relatedNews as $related)
                        <article class="rounded-xl border border-outline-variant bg-white p-5 transition hover:border-terracotta/60 hover:shadow-md">
                            <p class="font-mono text-[11px] font-medium tracking-wider text-terracotta uppercase">{{ $related->category }}</p>
                            <h3 class="mt-2 font-display text-lg leading-snug font-bold">
                                <a href="{{ route('news.show', $related) }}" class="transition hover:text-terracotta">{{ $related->title }}</a>
                            </h3>
                            <p class="mt-2 font-mono text-xs text-deep-brown/60">{{ App\Support\IndonesianDate::format($related->published_at) }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
