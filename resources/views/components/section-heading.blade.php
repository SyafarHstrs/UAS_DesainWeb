@props([
    'eyebrow' => null,
    'title',
    'linkUrl' => null,
    'linkLabel' => null,
    'align' => 'left',
])

<div class="flex flex-wrap items-end justify-between gap-4 {{ $align === 'center' ? 'flex-col items-center text-center' : '' }}">
    <div>
        @if ($eyebrow)
            <p class="font-mono text-xs font-medium tracking-[0.18em] text-terracotta uppercase">{{ $eyebrow }}</p>
        @endif
        <h2 class="mt-2 font-display text-3xl leading-tight font-bold text-deep-brown md:text-4xl">{{ $title }}</h2>
    </div>

    @if ($linkUrl && $linkLabel)
        <a href="{{ $linkUrl }}" class="inline-flex items-center gap-2 text-sm font-semibold text-terracotta transition hover:text-primary">
            {{ $linkLabel }}
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    @endif
</div>
