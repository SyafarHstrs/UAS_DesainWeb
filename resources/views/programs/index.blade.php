@extends('layouts.app')

@section('title', 'Program Studi S2 & S3 — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Pendidikan Tinggi Pascasarjana"
        title="Program Studi Magister & Doktor"
        text="Pilihan program studi jenjang Magister (S2) dan Doktor (S3) yang dirancang untuk memperdalam riset, inovasi, dan kepemimpinan akademik."
        image="images/design/campus.jpg"
        image-alt=""
        tone="burnt-orange"
        :show-image="false" />

    {{-- Jenjang --}}
    <section class="relative mx-auto max-w-7xl overflow-hidden px-5 py-14 md:px-8 md:py-16">
        <div class="doodle doodle-corner-tr top-0 right-0 hidden h-44 w-1/2 opacity-[0.08] md:block" aria-hidden="true"></div>
        <div class="relative grid gap-6 md:grid-cols-2">
            <article class="rounded-xl border border-outline-variant bg-white p-7 md:p-8">
                <x-badge tone="terracotta">Jenjang S2</x-badge>
                <h2 class="mt-4 font-display text-2xl leading-tight font-bold md:text-3xl">Program Magister (S2)</h2>
                <p class="mt-3 font-body text-base leading-relaxed text-on-surface-variant">
                    Berfokus pada penguasaan metodologi riset, analisis masalah kompleks, serta pengembangan solusi aplikatif di bidang keilmuan masing-masing.
                </p>
            </article>
            <article class="rounded-xl border border-outline-variant bg-white p-7 md:p-8">
                <x-badge tone="olive">Jenjang S3</x-badge>
                <h2 class="mt-4 font-display text-2xl leading-tight font-bold md:text-3xl">Program Doktor (S3)</h2>
                <p class="mt-3 font-body text-base leading-relaxed text-on-surface-variant">
                    Menekankan pada kebaruan ilmiah (novelty), penelitian mandiri tingkat lanjut, dan kontribusi signifikan dalam literatur akademik global.
                </p>
            </article>
        </div>
    </section>

    {{-- Daftar Program --}}
    <section class="mx-auto max-w-7xl px-5 pb-16 md:px-8 md:pb-20">
        <x-section-heading title="Daftar Program Studi" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($programs as $program)
                <x-program-card :program="$program" variant="full" />
            @endforeach
        </div>
    </section>

    <x-cta-section
        eyebrow="Informasi Penerimaan"
        title="Siap Memulai Studi Pascasarjana?"
        text="Persiapkan dokumen akademik, proposal riset awal, dan surat rekomendasi sesuai ketentuan jalur seleksi Magister (S2) maupun Doktor (S3)."
        tone="deep-brown"
        primary-label="Konsultasi Admisi"
        :primary-url="route('contact.show')"
        secondary-label="Jadwal Seleksi"
        :secondary-url="route('announcements.index')" />
@endsection
