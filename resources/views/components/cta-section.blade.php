@props([
    'eyebrow' => 'Penerimaan Mahasiswa Baru',
    'title',
    'text' => null,
    'tone' => 'burnt-orange',
    'primaryLabel' => 'Daftar Sekarang',
    'primaryUrl' => null,
    'secondaryLabel' => null,
    'secondaryUrl' => null,
])

@php
    $tones = [
        'burnt-orange' => 'bg-burnt-orange',
        'deep-brown' => 'bg-deep-brown',
        'terracotta' => 'bg-terracotta',
    ];
@endphp

<section id="penerimaan" class="relative overflow-hidden {{ $tones[$tone] ?? $tones['burnt-orange'] }} text-white">
    <svg class="pointer-events-none absolute right-6 bottom-0 hidden h-40 w-96 text-white/15 md:block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 384 160" aria-hidden="true">
        <path d="M40 160V80m0 0h304m-304 0 20-30h264l20 30M92 160v-50m60 50v-50m60 50v-50m60 50v-50m60 50v-50M192 50V20m-14 12h28M60 125h24m276 0h24M60 100h24m276 0h24"/>
        <circle cx="50" cy="140" r="14"/><circle cx="334" cy="140" r="14"/>
    </svg>

    <div class="relative mx-auto flex max-w-7xl flex-col gap-8 px-5 py-14 md:px-8 md:py-16 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <p class="font-mono text-xs font-medium tracking-[0.18em] text-white/80 uppercase">{{ $eyebrow }}</p>
            <h2 class="mt-3 font-display text-3xl leading-tight font-bold uppercase md:text-4xl">{{ $title }}</h2>
            @if ($text)
                <p class="mt-3 font-body text-base leading-relaxed text-white/85">{{ $text }}</p>
            @endif
        </div>

        <div class="flex shrink-0 flex-wrap gap-3">
            @if ($primaryUrl)
                <a href="{{ $primaryUrl }}" class="inline-flex items-center gap-2 rounded-lg bg-deep-brown px-6 py-3 text-sm font-semibold text-white transition hover:bg-dark-charcoal">{{ $primaryLabel }}</a>
            @else
                <span class="cursor-not-allowed rounded-lg bg-deep-brown/60 px-6 py-3 text-sm font-semibold text-white/70" aria-disabled="true">{{ $primaryLabel }}</span>
            @endif

            @if ($secondaryLabel)
                @if ($secondaryUrl)
                    <a href="{{ $secondaryUrl }}" class="inline-flex items-center gap-2 rounded-lg border border-white/70 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white hover:text-deep-brown">{{ $secondaryLabel }}</a>
                @else
                    <span class="cursor-not-allowed rounded-lg border border-white/40 px-6 py-3 text-sm font-semibold text-white/60" aria-disabled="true">{{ $secondaryLabel }}</span>
                @endif
            @endif
        </div>
    </div>
</section>
