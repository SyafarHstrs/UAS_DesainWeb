@php
    $footerContact = \App\Models\Setting::getGroup('contact', [
        'address' => 'Kampus Arunika Pascasarjana — pendidikan pascasarjana jenjang Magister (S2) dan Doktor (S3)',
        'email' => 'Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak',
        'phone' => 'Layanan informasi akademik melalui formulir kontak',
    ]);
@endphp

<footer class="bg-dark-charcoal text-warm-ivory">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:grid-cols-2 md:px-8 lg:grid-cols-4">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Arunika Pascasarjana — Beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-terracotta font-display text-lg font-bold text-white">A</span>
                <span class="leading-tight">
                    <span class="block font-display text-[15px] font-bold tracking-wide uppercase">Arunika</span>
                    <span class="block font-mono text-[10px] tracking-[0.18em] text-burnt-orange uppercase">Pascasarjana</span>
                </span>
            </a>
            <p class="mt-4 max-w-xs font-body text-sm leading-relaxed text-warm-ivory/70">
                Ideas in Motion — Graduate Studies. Portal resmi pendidikan tinggi pascasarjana jenjang Magister (S2) dan Doktor (S3).
            </p>
        </div>

        <nav aria-label="Navigasi footer">
            <h3 class="font-display text-sm font-bold tracking-wide text-golden-yellow uppercase">Navigasi</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('profile') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Profil Institusi</a></li>
                <li><a href="{{ route('programs.index') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Program Studi S2 &amp; S3</a></li>
                <li><a href="{{ route('seminars.index') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Agenda Seminar</a></li>
                <li><a href="{{ route('facilities.index') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Fasilitas Kampus</a></li>
            </ul>
        </nav>

        <nav aria-label="Informasi akademik">
            <h3 class="font-display text-sm font-bold tracking-wide text-golden-yellow uppercase">Informasi Akademik</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('news.index') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Berita &amp; Wawasan</a></li>
                <li><a href="{{ route('announcements.index') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Pengumuman Resmi</a></li>
                <li><a href="{{ route('login') }}" class="text-warm-ivory/80 transition hover:text-golden-yellow">Login Portal CMS</a></li>
            </ul>
        </nav>

        <div>
            <h3 class="font-display text-sm font-bold tracking-wide text-golden-yellow uppercase">Kontak</h3>
            <address class="mt-4 space-y-2.5 text-sm font-body leading-relaxed text-warm-ivory/80 not-italic">
                <p>{{ $footerContact['address'] ?? 'Kampus Arunika Pascasarjana — pendidikan pascasarjana jenjang Magister (S2) dan Doktor (S3)' }}</p>
                <p>{{ $footerContact['email'] ?? 'Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak' }}</p>
                <p>{{ $footerContact['phone'] ?? 'Layanan informasi akademik melalui formulir kontak' }}</p>
            </address>
        </div>
    </div>

    <div class="border-t border-white/10">
        <p class="mx-auto max-w-7xl px-5 py-5 text-center font-mono text-xs text-warm-ivory/60 md:px-8">
            © 2026 Arunika Pascasarjana — Ideas in Motion. Seluruh hak cipta dilindungi.
        </p>
    </div>
</footer>
