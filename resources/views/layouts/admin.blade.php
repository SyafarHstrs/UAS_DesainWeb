<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'CMS — Arunika Pascasarjana')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-warm-ivory font-sans text-deep-brown antialiased" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
        $menuItems = [
            ['label' => 'Dashboard', 'route' => 'cms.dashboard', 'active' => request()->routeIs('cms.dashboard'), 'adminOnly' => false,
             'icon' => '<rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="8" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/>'],
            ['label' => 'Seminar', 'route' => 'cms.seminars.index', 'active' => request()->routeIs('cms.seminars.*'), 'adminOnly' => false,
             'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3 10h18"/>'],
            ['label' => 'Berita', 'route' => 'cms.news.index', 'active' => request()->routeIs('cms.news.*'), 'adminOnly' => false,
             'icon' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M7 9h10M7 13h10M7 17h6"/>'],
            ['label' => 'Program Studi', 'route' => 'cms.programs.index', 'active' => request()->routeIs('cms.programs.*'), 'adminOnly' => false,
             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4 3 9l9 5 9-5-9-5Zm-6 7.5V16c0 1.5 12 1.5 12 0v-4.5M3 9v5m18-5v5"/>'],
            ['label' => 'Pengumuman', 'route' => 'cms.announcements.index', 'active' => request()->routeIs('cms.announcements.*'), 'adminOnly' => false,
             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m3 11 18-6-4 14-5-4-4 5-1.5-6L3 11Z"/>'],
            ['label' => 'Pesan Kontak', 'route' => 'cms.contact-messages.index', 'active' => request()->routeIs('cms.contact-messages.*'), 'adminOnly' => true,
             'badge' => $user?->isAdmin() ? (function () { try { return \App\Models\ContactMessage::query()->unread()->count(); } catch (\Throwable) { return 0; } })() : 0,
             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>'],
            ['label' => 'Pengguna', 'route' => 'cms.users.index', 'active' => request()->routeIs('cms.users.*'), 'adminOnly' => true,
             'icon' => '<circle cx="9" cy="8" r="3.5"/><path stroke-linecap="round" d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5M16 5.2a3.5 3.5 0 0 1 0 5.9M17.5 15.3c2 .6 3.4 2.2 4 4.7"/>'],
            ['label' => 'Fasilitas', 'route' => 'cms.facilities.index', 'active' => request()->routeIs('cms.facilities.*'), 'adminOnly' => true,
             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>'],
            ['label' => 'Institusi & Kontak', 'route' => 'cms.settings.edit', 'active' => request()->routeIs('cms.settings.*'), 'adminOnly' => true,
             'icon' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z"/>'],
            ['label' => 'Profil Saya', 'route' => 'cms.profile.edit', 'active' => request()->routeIs('cms.profile.*'), 'adminOnly' => false,
             'icon' => '<circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4.5 20.5c1-3.8 4-5.5 7.5-5.5s6.5 1.7 7.5 5.5"/>'],
        ];
    @endphp

    {{-- Sidebar desktop --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-deep-brown text-white lg:flex">
        <div class="flex items-center gap-3 px-6 py-6">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold">A</span>
            <span class="leading-tight">
                <span class="block font-display text-[15px] font-bold tracking-wide uppercase">Arunika</span>
                <span class="block font-mono text-[10px] tracking-[0.18em] text-golden-yellow uppercase">Portal CMS</span>
            </span>
        </div>
        <nav class="flex-1 space-y-1 px-4 pb-6" aria-label="Navigasi CMS">
            @foreach ($menuItems as $item)
                @continue($item['adminOnly'] && ! $user?->isAdmin())
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-semibold transition {{ $item['active'] ? 'bg-terracotta text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                   @if ($item['active']) aria-current="page" @endif>
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">{!! $item['icon'] !!}</svg>
                    {{ $item['label'] }}
                    @if (! empty($item['badge']))
                        <span class="ml-auto rounded-full bg-golden-yellow px-2 py-0.5 font-mono text-[11px] font-medium text-deep-brown tabular-nums" aria-label="{{ $item['badge'] }} belum dibaca">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="border-t border-white/10 px-4 py-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-semibold text-white/80 transition hover:bg-white/10 hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M4 12h11m0 0-4-4m4 4-4 4"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Drawer mobile --}}
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" @keydown.escape.window="sidebarOpen = false">
        <div class="absolute inset-0 bg-dark-charcoal/60" @click="sidebarOpen = false"></div>
        <aside class="absolute inset-y-0 left-0 flex w-72 max-w-[85vw] flex-col bg-deep-brown text-white" x-transition>
            <div class="flex items-center justify-between px-6 py-6">
                <span class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold">A</span>
                    <span class="leading-tight">
                        <span class="block font-display text-[15px] font-bold tracking-wide uppercase">Arunika</span>
                        <span class="block font-mono text-[10px] tracking-[0.18em] text-golden-yellow uppercase">Portal CMS</span>
                    </span>
                </span>
                <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg hover:bg-white/10">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-4 pb-4" aria-label="Navigasi CMS mobile">
                @foreach ($menuItems as $item)
                    @continue($item['adminOnly'] && ! $user?->isAdmin())
                    <a href="{{ route($item['route']) }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold transition {{ $item['active'] ? 'bg-terracotta text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">{!! $item['icon'] !!}</svg>
                        {{ $item['label'] }}
                        @if (! empty($item['badge']))
                            <span class="ml-auto rounded-full bg-golden-yellow px-2 py-0.5 font-mono text-[11px] font-medium text-deep-brown tabular-nums" aria-label="{{ $item['badge'] }} belum dibaca">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
            {{-- Keluar selalu terlihat di drawer mobile (tidak ikut ter-scroll) --}}
            <div class="shrink-0 border-t border-white/15 px-4 py-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M4 12h11m0 0-4-4m4 4-4 4"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 border-b border-outline-variant bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3.5 md:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu" aria-controls="sidebarOpen" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-outline-variant lg:hidden">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <p class="truncate font-mono text-xs tracking-wider text-deep-brown/70 uppercase">@yield('breadcrumb', 'CMS')</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="rounded-full px-3 py-1 font-mono text-[11px] font-medium tracking-wider uppercase {{ $user?->isAdmin() ? 'bg-secondary-container text-on-secondary-container' : 'bg-tertiary-container text-on-tertiary-container' }}">
                        {{ $user?->isAdmin() ? 'Admin' : 'Editor' }}
                    </span>
                    <span class="hidden font-display text-sm font-bold sm:inline">{{ $user?->name }}</span>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-5 md:px-8 md:py-10">
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-olive-green/40 bg-secondary-container/50 px-5 py-3.5 font-body text-sm text-on-secondary-container" role="status">{{ session('success') }}</div>
            @endif
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-olive-green/40 bg-secondary-container/50 px-5 py-3.5 font-body text-sm text-on-secondary-container" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
