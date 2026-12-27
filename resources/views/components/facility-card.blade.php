@props([
    'facility',
    'accent' => 'terracotta',
])

<article class="overflow-hidden rounded-xl border border-outline-variant bg-white transition hover:border-terracotta/60 hover:shadow-lg">
    <img src="{{ $facility->image_url }}" alt="Foto fasilitas: {{ $facility->name }}" loading="lazy" class="aspect-[16/10] w-full object-cover">
    <div class="p-6">
        <p class="font-mono text-[11px] font-medium tracking-[0.16em] uppercase {{ $accent === 'olive' ? 'text-olive-green' : 'text-terracotta' }}">
            {{ $facility->category }}
        </p>
        <h3 class="mt-2.5 font-display text-xl leading-snug font-bold text-deep-brown">{{ $facility->name }}</h3>
        <p class="mt-2.5 font-body text-sm leading-relaxed text-on-surface-variant">{{ $facility->description }}</p>
    </div>
</article>
