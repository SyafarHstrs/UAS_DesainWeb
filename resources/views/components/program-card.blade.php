@props([
    'program',
    'variant' => 'full',
])

@if ($variant === 'compact')
    <article class="flex h-full flex-col rounded-xl border border-outline-variant bg-white p-6 transition hover:border-terracotta/60 hover:shadow-md">
        <div>
            <x-badge :tone="$program->degree_level === 'S3' ? 'olive' : 'terracotta'">{{ $program->degree_label }}</x-badge>
        </div>
        <h3 class="mt-4 font-display text-xl leading-snug font-bold text-deep-brown">
            <a href="{{ route('programs.show', $program->slug) }}" class="transition hover:text-terracotta">{{ $program->name }}</a>
        </h3>
        <p class="mt-2.5 flex-1 font-body text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit($program->description ?? $program->content ?? '', 160) }}</p>
        <div class="mt-5 flex items-center justify-between border-t border-outline-variant pt-4">
            <span class="font-mono text-xs text-deep-brown/70">{{ $program->duration ?? $program->degree_label }}</span>
            <a href="{{ route('programs.show', $program->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-terracotta transition hover:text-primary">
                Detail Program
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
    </article>
@else
    <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-white transition hover:border-terracotta/60 hover:shadow-lg">
        <a href="{{ route('programs.show', $program->slug) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
            <img src="{{ $program->image_url }}" alt="Foto program: {{ $program->name }}" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.03]">
        </a>
        <div class="flex flex-1 flex-col p-6">
            <div>
                <x-badge :tone="$program->degree_level === 'S3' ? 'olive' : 'terracotta'">{{ $program->degree_label }}</x-badge>
            </div>
            <h3 class="mt-3.5 font-display text-xl leading-snug font-bold text-deep-brown">
                <a href="{{ route('programs.show', $program->slug) }}" class="transition group-hover:text-terracotta">{{ $program->name }}</a>
            </h3>
            <p class="mt-2.5 flex-1 font-body text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit($program->description ?? $program->content ?? '', 220) }}</p>
            <p class="mt-4 font-mono text-xs text-deep-brown/70">Status: [Akreditasi Placeholder] <span class="mx-1 text-outline">•</span> {{ $program->duration }}</p>
            <a href="{{ route('programs.show', $program->slug) }}" class="mt-5 block rounded-lg bg-terracotta px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-primary">
                Detail Program
            </a>
        </div>
    </article>
@endif
