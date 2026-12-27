@props([
    'eyebrow',
    'title',
    'text' => null,
    'image' => null,
    'imageAlt' => '',
    'tone' => 'deep-brown',
    'showImage' => true,
])

@php
    $tones = [
        'deep-brown' => 'bg-deep-brown',
        'terracotta' => 'bg-terracotta',
        'burnt-orange' => 'bg-burnt-orange',
    ];
@endphp

<section class="relative overflow-hidden {{ $tones[$tone] ?? $tones['deep-brown'] }} text-white">
    @if ($image)
        <img src="{{ asset($image) }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r {{ $tone === 'burnt-orange' ? 'from-burnt-orange/80 via-burnt-orange/70 to-burnt-orange/40' : ($tone === 'terracotta' ? 'from-terracotta/85 via-terracotta/75 to-terracotta/40' : 'from-deep-brown/90 via-deep-brown/80 to-deep-brown/40') }}"></div>
    @endif

    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 md:px-8 md:py-20 {{ $image && $showImage ? 'lg:grid-cols-5' : '' }}">
        <div class="{{ $image && $showImage ? 'lg:col-span-3' : 'max-w-3xl' }}">
            {{ $slot ?? '' }}
            <p class="font-mono text-xs font-medium tracking-[0.18em] text-golden-yellow uppercase">{{ $eyebrow }}</p>
            <h1 class="mt-3 font-display text-4xl leading-[1.05] font-bold tracking-tight uppercase md:text-5xl">{{ $title }}</h1>
            @if ($text)
                <p class="mt-4 max-w-2xl font-body text-base leading-relaxed text-white/85 md:text-lg">{{ $text }}</p>
            @endif
        </div>

        @if ($image && $showImage)
            <div class="hidden lg:col-span-2 lg:block">
                <img src="{{ asset($image) }}" alt="{{ $imageAlt }}" class="aspect-[4/3] w-full rounded-xl border-2 border-burnt-orange/70 object-cover shadow-2xl">
            </div>
        @endif
    </div>
</section>
