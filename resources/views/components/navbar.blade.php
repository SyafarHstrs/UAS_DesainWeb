@php
    $menu = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'url' => route('programs.index'), 'active' => request()->routeIs('programs.*')],
        ['label' => 'Seminar', 'url' => route('seminars.index'), 'active' => request()->routeIs('seminars.*')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
        ['label' => 'Kontak', 'url' => route('contact.show'), 'active' => request()->routeIs('contact.*')],
    ];
@endphp

<header class="relative z-40">
    {{-- Utility bar --}}
    <div class="bg-deep-brown text-golden-yellow">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-2 font-mono text-[11px] tracking-wide uppercase md:px-8">
            <p class="truncate">
                Portal Resmi Pascasarjana S2 &amp; S3
                <span class="ml-3 hidden text-warm-ivory/80 normal-case sm:inline">Ideas in Motion — Graduate Studies</span>
            </p>
            <nav class="flex shrink-0 items-center gap-4 md:gap-6" aria-label="Tautan cepat">
                <a href="{{ route('news.index') }}" class="hidden text-warm-ivory transition hover:text-golden-yellow sm:inline">Berita &amp; Kegiatan</a>
                <a href="{{ route('programs.index') }}" class="hidden text-warm-ivory transition hover:text-golden-yellow md:inline">Informasi Akademik</a>
                <a href="{{ route('contact.show') }}" class="hidden text-warm-ivory transition hover:text-golden-yellow sm:inline">Kontak</a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-warm-ivory transition hover:text-golden-yellow">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    Portal CMS
                </a>
            </nav>
        </div>
    </div>

    {{-- Main navigation --}}
    <div class="sticky top-0 border-b border-outline-variant bg-white/95 backdrop-blur" x-data="{ mobileOpen: false }">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3 md:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Arunika Pascasarjana — Beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold text-white">A</span>
                <span class="leading-tight">
                    <span class="block font-display text-[15px] font-bold tracking-wide text-deep-brown uppercase">Arunika</span>
                    <span class="block font-mono text-[10px] tracking-[0.18em] text-terracotta uppercase">Pascasarjana</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 lg:flex xl:gap-8" aria-label="Navigasi utama">
                @foreach ($menu as $item)
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}"
                           class="border-b-2 pb-1 text-sm font-semibold transition {{ $item['active'] ? 'border-terracotta text-terracotta' : 'border-transparent text-deep-brown hover:text-terracotta' }}"
                           @if ($item['active']) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="cursor-not-allowed border-b-2 border-transparent pb-1 text-sm font-semibold text-deep-brown/45" aria-disabled="true" title="Segera hadir">{{ $item['label'] }}</span>
                    @endif
                @endforeach
            </nav>

            <div class="hidden shrink-0 items-center gap-3 lg:flex">
                <a href="{{ route('programs.index') }}#penerimaan" class="rounded-lg bg-terracotta px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary">Pendaftaran</a>
                <a href="{{ route('login') }}" class="rounded-lg border border-outline px-5 py-2.5 text-sm font-semibold text-deep-brown transition hover:border-terracotta hover:text-terracotta">Portal CMS</a>
            </div>

            <button type="button" class="flex h-11 w-11 items-center justify-center rounded-lg border border-outline-variant text-deep-brown lg:hidden"
                    @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-label="Buka menu navigasi">
                <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        {{-- Mobile navigation --}}
        <div x-show="mobileOpen" x-cloak x-transition class="border-t border-outline-variant bg-white lg:hidden">
            <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-5 py-4 md:px-8" aria-label="Navigasi mobile">
                @foreach ($menu as $item)
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}" class="rounded-lg px-3 py-3 text-base font-semibold {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-deep-brown hover:bg-warm-ivory' }}" @if ($item['active']) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="cursor-not-allowed rounded-lg px-3 py-3 text-base font-semibold text-deep-brown/45" aria-disabled="true">{{ $item['label'] }} <span class="font-mono text-xs font-normal">(segera hadir)</span></span>
                    @endif
                @endforeach
                <div class="mt-3 flex flex-col gap-2 border-t border-outline-variant pt-4 sm:flex-row">
                    <a href="{{ route('programs.index') }}#penerimaan" class="rounded-lg bg-terracotta px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-primary">Pendaftaran</a>
                    <a href="{{ route('login') }}" class="rounded-lg border border-outline px-5 py-3 text-center text-sm font-semibold text-deep-brown transition hover:border-terracotta hover:text-terracotta">Portal CMS</a>
                </div>
            </nav>
        </div>
    </div>
</header>
