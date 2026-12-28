@extends('layouts.app')

@section('title', 'Profil Institusi — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Profil Institusi"
        title="Jelajahi Potensi Akademik di Arunika."
        text="Mengenal identitas, sejarah pendirian, visi keilmuan, dan tata kelola institusi pendidikan tinggi pascasarjana Arunika."
        :image="$profile['hero_image']"
        :image-alt="$profile['hero_image_alt']"
        tone="deep-brown" />

    {{-- Pengenalan & Sejarah --}}
    <section class="relative mx-auto max-w-7xl overflow-hidden px-5 py-16 md:px-8 md:py-20">
        <div class="doodle doodle-corner-br right-0 bottom-0 hidden h-44 w-1/2 opacity-[0.09] md:block" aria-hidden="true"></div>
        <div class="relative grid gap-6 lg:grid-cols-2">
            <article class="rounded-xl border border-outline-variant bg-white p-7 md:p-9">
                <p class="font-mono text-xs font-medium tracking-[0.18em] text-terracotta uppercase">Pengenalan Arunika</p>
                <h2 class="mt-3 font-display text-2xl leading-tight font-bold md:text-3xl">{{ $profile['introduction_title'] }}</h2>
                @foreach ($profile['introduction_texts'] as $text)
                    <p class="mt-4 font-body text-base leading-relaxed text-on-surface-variant">{{ $text }}</p>
                @endforeach
            </article>

            <article class="rounded-xl border border-outline-variant bg-soft-sand p-7 md:p-9">
                <p class="font-mono text-xs font-medium tracking-[0.18em] text-deep-brown/70 uppercase">Sejarah Institusi</p>
                <h2 class="mt-3 font-display text-2xl leading-tight font-bold md:text-3xl">Tonggak Perjalanan Akademik</h2>
                <div class="mt-6 space-y-6">
                    @foreach ($profile['history'] as $item)
                        <div class="border-l-2 border-terracotta pl-5">
                            <p class="font-mono text-xs font-medium text-terracotta">{{ $item['period'] }}</p>
                            <p class="mt-1.5 font-body text-base leading-relaxed text-deep-brown">{{ $item['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </article>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="bg-terracotta text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 md:px-8 md:py-20 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <p class="font-mono text-xs font-medium tracking-[0.18em] text-white/80 uppercase">Visi &amp; Misi</p>
                <h2 class="mt-3 font-display text-3xl leading-tight font-bold md:text-4xl">Arah Keilmuan Jangka Panjang</h2>
                <p class="mt-4 font-body text-base leading-relaxed text-white/85 md:text-lg">{{ $profile['vision'] }}</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-3">
                @foreach ($profile['values'] as $value)
                    <article class="rounded-xl bg-deep-brown p-6">
                        @if ($value['icon'] === 'flask')
                            <svg class="h-7 w-7 text-golden-yellow" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6M10 3v6L4.5 19a2 2 0 0 0 1.8 3h11.4a2 2 0 0 0 1.8-3L14 9V3M7.5 14h9"/></svg>
                        @elseif ($value['icon'] === 'users')
                            <svg class="h-7 w-7 text-golden-yellow" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path stroke-linecap="round" d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5M16 5.2a3.5 3.5 0 0 1 0 5.9M17.5 15.3c2 .6 3.4 2.2 4 4.7"/></svg>
                        @elseif ($value['icon'] === 'book')
                            <svg class="h-7 w-7 text-golden-yellow" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6c-1.5-1.5-3.5-2-8-2v14c4.5 0 6.5.5 8 2 1.5-1.5 3.5-2 8-2V4c-4.5 0-6.5.5-8 2Zm0 0v14"/></svg>
                        @else
                            <svg class="h-7 w-7 text-golden-yellow" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z"/></svg>
                        @endif
                        <h3 class="mt-4 font-display text-lg font-bold">{{ $value['title'] }}</h3>
                        <p class="mt-2 font-body text-sm leading-relaxed text-white/75">{{ $value['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Struktur Pimpinan --}}
    <section class="relative mx-auto max-w-7xl overflow-hidden px-5 py-16 md:px-8 md:py-20">
        <div class="doodle doodle-corner-tr top-0 right-0 hidden h-48 w-1/2 opacity-[0.07] lg:block" aria-hidden="true"></div>
        <x-section-heading eyebrow="Tata Kelola" title="Struktur Pimpinan Institusi" />
        <div class="relative mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($profile['leadership'] as $leader)
                <article class="rounded-xl border border-outline-variant bg-white p-6">
                    <p class="font-mono text-[11px] font-medium tracking-wider text-terracotta uppercase">{{ $leader['role'] }}</p>
                    <h3 class="mt-2.5 font-display text-lg leading-snug font-bold text-deep-brown">{{ $leader['name'] }}</h3>
                    <p class="mt-1.5 font-body text-sm text-on-surface-variant">{{ $leader['description'] }}</p>
                </article>
            @endforeach
        </div>

        <h2 class="relative mt-16 font-display text-2xl leading-tight font-bold md:text-3xl">Galeri Kegiatan Akademik</h2>
        <div class="relative mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($profile['gallery'] as $photo)
                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['image_alt'] }}" loading="lazy" class="aspect-[4/3] w-full rounded-xl object-cover shadow-sm">
            @endforeach
        </div>
    </section>
@endsection
