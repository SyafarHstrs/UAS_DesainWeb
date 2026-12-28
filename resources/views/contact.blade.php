@extends('layouts.app')

@section('title', 'Hubungi Kami — Arunika Pascasarjana')

@section('content')
    <x-page-hero
        eyebrow="Layanan Informasi"
        title="Hubungi Kami"
        image="images/design/campus.jpg"
        tone="terracotta"
        :show-image="false" />

    <section class="relative mx-auto max-w-7xl overflow-hidden px-5 py-14 md:px-8 md:py-16">
        <div class="doodle doodle-corner-br right-0 bottom-0 hidden h-72 w-2/3 opacity-[0.08] md:block" aria-hidden="true"></div>
        @if (session('success'))
            <div class="mb-8 rounded-lg border border-olive-green/40 bg-secondary-container/50 px-5 py-3.5 font-body text-sm text-on-secondary-container" role="status">{{ session('success') }}</div>
        @endif

        <div class="relative grid gap-8 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-2">
                <article class="rounded-xl border border-outline-variant bg-white p-7">
                    <h2 class="font-display text-xl font-bold">Informasi Sekretariat</h2>
                    <dl class="mt-6 space-y-6">
                        <div class="flex gap-3.5">
                            <svg class="mt-0.5 h-6 w-6 shrink-0 text-terracotta" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            <div>
                                <dt class="font-display text-sm font-bold">Alamat Kampus</dt>
                                <dd class="mt-1 font-body text-sm text-on-surface-variant">{{ $contact['address'] ?? 'Kampus Arunika Pascasarjana — pendidikan pascasarjana jenjang Magister (S2) dan Doktor (S3)' }}</dd>
                            </div>
                        </div>
                        <div class="flex gap-3.5">
                            <svg class="mt-0.5 h-6 w-6 shrink-0 text-terracotta" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/></svg>
                            <div>
                                <dt class="font-display text-sm font-bold">Korespondensi Akademik</dt>
                                <dd class="mt-1 font-body text-sm text-on-surface-variant">{{ $contact['email'] ?? 'Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak' }}</dd>
                            </div>
                        </div>
                        <div class="flex gap-3.5">
                            <svg class="mt-0.5 h-6 w-6 shrink-0 text-terracotta" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
                            <div>
                                <dt class="font-display text-sm font-bold">Layanan Informasi</dt>
                                <dd class="mt-1 font-body text-sm text-on-surface-variant">{{ $contact['phone'] ?? 'Layanan informasi akademik melalui formulir kontak' }}</dd>
                            </div>
                        </div>
                    </dl>
                </article>

                <article class="flex min-h-56 flex-col items-center justify-center rounded-xl border border-outline-variant bg-soft-sand p-8 text-center">
                    <svg class="h-9 w-9 text-deep-brown/70" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 4-6 2v14l6-2 6 2 6-2V4l-6 2-6-2Zm0 0v14m6-12v14"/></svg>
                    <h2 class="mt-4 font-display text-lg font-bold">Peta Lokasi Kampus</h2>
                    <p class="mt-1 font-body text-sm text-on-surface-variant">{{ $contact['map_label'] ?? 'Peta lokasi kampus dapat dimintakan melalui sekretariat akademik Arunika Pascasarjana.' }}</p>
                </article>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="rounded-xl border border-outline-variant bg-white p-7 md:p-9 lg:col-span-3" novalidate>
                @csrf
                <h2 class="font-display text-2xl font-bold">Formulir Pesan</h2>
                <div class="mt-7 grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Masukkan nama lengkap" class="form-input">
                        @error('name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="form-label" for="email">Alamat Email</label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="nama@email.com" class="form-input">
                        @error('email') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-6">
                    <label class="form-label" for="subject">Subjek Pertanyaan</label>
                    <input id="subject" name="subject" type="text" required value="{{ old('subject') }}" placeholder="Misal: Informasi Pendaftaran S2/S3" class="form-input">
                    @error('subject') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="mt-6">
                    <label class="form-label" for="message">Pesan</label>
                    <textarea id="message" name="message" rows="7" required placeholder="Tuliskan pertanyaan Anda..." class="form-input">{{ old('message') }}</textarea>
                    @error('message') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn-primary mt-8">Kirim Pesan</button>
            </form>
        </div>
    </section>
@endsection
