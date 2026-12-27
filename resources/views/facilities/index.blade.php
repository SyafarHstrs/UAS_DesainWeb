@extends('layouts.app')

@section('title', 'Fasilitas Kampus & Riset — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Lingkungan Akademik"
        title="Fasilitas Kampus &amp; Riset"
        text="Sarana pembelajaran, ruang kolaborasi peneliti, perpustakaan digital, dan auditorium seminar berstandar akademik."
        image="images/design/campus.jpg"
        image-alt=""
        tone="deep-brown"
        :show-image="false" />

    <section class="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-20">
        <div class="grid gap-8 md:grid-cols-2">
            @foreach ($facilities as $facility)
                <x-facility-card :facility="$facility" :accent="$loop->even ? 'olive' : 'terracotta'" />
            @endforeach
        </div>
    </section>
@endsection
