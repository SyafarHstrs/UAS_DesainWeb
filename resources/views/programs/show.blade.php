@extends('layouts.app')

@section('title', $program['name'] . ' — Arunika Pascasarjana')

@section('content')
    <section class="relative overflow-hidden bg-deep-brown text-white">
        <img src="{{ $program->image_url }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-deep-brown/95 via-deep-brown/85 to-deep-brown/50"></div>
        <div class="relative mx-auto max-w-7xl px-5 py-14 md:px-8 md:py-20">
            <x-breadcrumb dark :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Program Studi', 'url' => route('programs.index')],
                ['label' => 'Detail Program', 'url' => null],
            ]" />
            <div class="mt-8 max-w-3xl">
                <x-badge tone="golden">{{ $program['degree_label'] }}</x-badge>
                <h1 class="mt-4 font-display text-4xl leading-[1.05] font-bold tracking-tight md:text-5xl">{{ $program['name'] }}</h1>
                <p class="mt-4 font-body text-base leading-relaxed text-white/85 md:text-lg">{{ $program['description'] }}</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-14 md:px-8 md:py-16">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="font-display text-3xl leading-tight font-bold">Deskripsi &amp; Tujuan Pendidikan</h2>
                @if (filled($program->content))
                    <div class="mt-4 space-y-4">
                        @foreach (preg_split('/\r\n\r\n|\n\n/', (string) $program->content) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p class="font-body text-base leading-relaxed text-on-surface-variant md:text-lg">{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>
                @elseif (filled($program->description))
                    <p class="mt-4 font-body text-base leading-relaxed text-on-surface-variant md:text-lg">{{ $program->description }}</p>
                @endif
                @if (! empty($program->objectives))
                <ul class="mt-6 space-y-3">
                    @foreach ($program->objectives as $objective)
                        <li class="flex gap-3 font-body text-base leading-relaxed text-deep-brown">
                            <span class="mt-2.5 h-2 w-2 shrink-0 rounded-full bg-terracotta" aria-hidden="true"></span>
                            {{ $objective }}
                        </li>
                    @endforeach
                </ul>
                @endif

                @if (! empty($program->graduate_profiles))
                <h2 class="mt-12 font-display text-3xl leading-tight font-bold">Profil Lulusan</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    @foreach ($program->graduate_profiles as $profileItem)
                        <article class="rounded-xl border border-outline-variant bg-white p-6">
                            <h3 class="font-display text-lg font-bold text-terracotta">{{ $profileItem['title'] }}</h3>
                            <p class="mt-2 font-body text-sm leading-relaxed text-on-surface-variant">{{ $profileItem['text'] }}</p>
                        </article>
                    @endforeach
                </div>
                @endif

                @if (! empty($program->curriculum))
                <h2 class="mt-12 font-display text-3xl leading-tight font-bold">Struktur Kurikulum</h2>
                <div class="mt-6 overflow-x-auto rounded-xl border border-outline-variant bg-white">
                    <table class="w-full min-w-[520px] text-left">
                        <thead>
                            <tr class="bg-soft-sand font-mono text-xs tracking-wider text-deep-brown uppercase">
                                <th scope="col" class="px-5 py-3.5 font-medium">Semester</th>
                                <th scope="col" class="px-5 py-3.5 font-medium">Fokus Akademik</th>
                                <th scope="col" class="px-5 py-3.5 text-right font-medium">Beban SKS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($program->curriculum as $row)
                                <tr class="border-t border-outline-variant">
                                    <th scope="row" class="px-5 py-4 font-mono text-sm font-medium whitespace-nowrap">{{ $row['semester'] }}</th>
                                    <td class="px-5 py-4 font-body text-sm text-on-surface-variant">{{ $row['focus'] }}</td>
                                    <td class="px-5 py-4 text-right font-mono text-sm whitespace-nowrap">{{ $row['sks'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

            <aside class="space-y-6">
                <article class="rounded-xl border border-outline-variant bg-white p-6">
                    <h2 class="font-display text-xl font-bold">Informasi Pendaftaran</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex items-baseline justify-between gap-4 border-b border-outline-variant pb-3">
                            <dt class="font-body text-on-surface-variant">Jenjang</dt>
                            <dd class="font-display font-bold">{{ $program['degree_label'] }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4 border-b border-outline-variant pb-3">
                            <dt class="font-body text-on-surface-variant">Masa Studi</dt>
                            <dd class="font-display font-bold">{{ $program['duration'] }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4 border-b border-outline-variant pb-3">
                            <dt class="font-body text-on-surface-variant">Status</dt>
                            <dd class="font-display text-right font-bold">[Akreditasi Placeholder]</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="font-body text-on-surface-variant">Gelar Lulusan</dt>
                            <dd class="font-display text-right font-bold">{{ $program['graduate_title'] }}</dd>
                        </div>
                    </dl>
                    <span class="mt-6 block cursor-not-allowed rounded-lg bg-terracotta/70 px-5 py-3 text-center text-sm font-semibold text-white/85" aria-disabled="true" title="Segera hadir">Ajukan Pendaftaran</span>
                </article>

                <article class="rounded-xl border border-outline-variant bg-soft-sand p-6">
                    <h2 class="font-display text-xl font-bold">Program Terkait</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach ($relatedPrograms as $related)
                            <li>
                                <a href="{{ route('programs.show', $related) }}" class="inline-flex items-center gap-2 font-body text-sm font-medium text-terracotta transition hover:text-primary">
                                    {{ $related->name }}
                                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </aside>
        </div>
    </section>
@endsection
