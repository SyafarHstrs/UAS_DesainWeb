@props([
    'slides',
])

<section class="relative overflow-hidden bg-deep-brown text-white"
         x-data="{
             active: 0,
             total: {{ count($slides) }},
             paused: false,
             timer: null,
             init() {
                 this.start();
             },
             start() {
                 this.stop();
                 this.timer = setInterval(() => { if (!this.paused) { this.next(); } }, 6500);
             },
             stop() {
                 if (this.timer) { clearInterval(this.timer); }
             },
             go(index) {
                 this.active = (index + this.total) % this.total;
             },
             next() { this.go(this.active + 1); },
             prev() { this.go(this.active - 1); },
         }"
         @mouseenter="paused = true" @mouseleave="paused = false"
         @focusin="paused = true" @focusout="paused = false"
         aria-roledescription="carousel" aria-label="Sorotan Arunika Pascasarjana">

    <div class="flex transition-transform duration-700 ease-out" :style="`transform: translateX(-${active * 100}%)`">
        @foreach ($slides as $slide)
            <div class="relative w-full shrink-0" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $loop->count }}">
                <img src="{{ asset($slide['image']) }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-r from-deep-brown/95 via-deep-brown/80 to-deep-brown/35"></div>

                <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 md:px-8 md:py-24 lg:grid-cols-5">
                    <div class="lg:col-span-3">
                        <span class="inline-flex items-center rounded-full bg-burnt-orange px-3.5 py-1.5 font-mono text-[11px] font-medium tracking-wider text-white uppercase">
                            {{ $slide['badge'] }}
                        </span>
                        <h1 class="mt-5 max-w-3xl font-display text-4xl leading-[1.05] font-bold tracking-tight uppercase md:text-6xl">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="mt-5 max-w-xl font-body text-base leading-relaxed text-white/85 md:text-lg">
                            {{ $slide['text'] }}
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ $slide['cta_primary_url'] }}" class="inline-flex items-center gap-2 rounded-lg bg-terracotta px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary">
                                {{ $slide['cta_primary_label'] }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                            <a href="{{ $slide['cta_secondary_url'] }}" class="inline-flex items-center gap-2 rounded-lg border border-white/60 px-6 py-3 text-sm font-semibold text-white transition hover:border-golden-yellow hover:text-golden-yellow">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3 10h18"/></svg>
                                {{ $slide['cta_secondary_label'] }}
                            </a>
                        </div>
                    </div>

                    <div class="relative hidden lg:col-span-2 lg:block">
                        <img src="{{ asset($slide['image']) }}" alt="{{ $slide['image_alt'] }}" class="aspect-[4/3] w-full rounded-xl border-2 border-burnt-orange/70 object-cover shadow-2xl">
                        <div class="absolute -bottom-6 -left-6 max-w-[260px] rounded-lg bg-golden-yellow p-4 text-deep-brown shadow-xl">
                            <p class="font-mono text-[10px] font-medium tracking-wider uppercase">{{ $slide['card_label'] }}</p>
                            <p class="mt-1 font-display text-base leading-snug font-bold">{{ $slide['card_text'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="relative mx-auto flex max-w-7xl items-center justify-between px-5 pb-8 md:px-8">
        <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide">
            @foreach ($slides as $slide)
                <button type="button" role="tab"
                        :aria-selected="(active === {{ $loop->index }}).toString()"
                        aria-label="Slide {{ $loop->iteration }}"
                        @click="go({{ $loop->index }}); start()"
                        class="h-2 rounded-full transition-all"
                        :class="active === {{ $loop->index }} ? 'w-10 bg-golden-yellow' : 'w-5 bg-white/40 hover:bg-white/70'"></button>
            @endforeach
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="prev(); start()" aria-label="Slide sebelumnya" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/40 text-white transition hover:border-golden-yellow hover:text-golden-yellow">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
            </button>
            <button type="button" @click="next(); start()" aria-label="Slide berikutnya" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/40 text-white transition hover:border-golden-yellow hover:text-golden-yellow">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </button>
        </div>
    </div>
</section>
