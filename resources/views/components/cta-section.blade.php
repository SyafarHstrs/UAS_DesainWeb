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
