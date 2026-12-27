@props([
    'news',
])

<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-white transition hover:border-terracotta/60 hover:shadow-lg">
    <a href="{{ route('news.show', $news->slug) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
        <img src="{{ $news->featured_image_url }}" alt="Foto berita: {{ $news->title }}" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.03]">
    </a>
    <div class="flex flex-1 flex-col p-5">
        <p class="font-mono text-[11px] font-medium tracking-wider text-terracotta uppercase">
            {{ $news->category }} <span class="mx-1 text-outline">•</span> {{ App\Support\IndonesianDate::format($news->published_at) }}
        </p>
        <h3 class="mt-2.5 font-display text-lg leading-snug font-bold text-deep-brown">
            <a href="{{ route('news.show', $news->slug) }}" class="transition group-hover:text-terracotta">{{ $news->title }}</a>
        </h3>
        @if ($news->excerpt)
            <p class="mt-2 line-clamp-3 font-body text-sm leading-relaxed text-on-surface-variant">{{ $news->excerpt }}</p>
        @endif
    </div>
</article>
