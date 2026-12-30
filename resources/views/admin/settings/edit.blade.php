@extends('layouts.admin')

@section('title', 'Institusi & Kontak — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Institusi & Kontak')

@section('content')
    <h1 class="font-display text-3xl font-bold">Pengaturan Institusi &amp; Kontak</h1>
    <p class="mt-2 max-w-2xl font-body text-sm text-on-surface-variant">Kelola profil institusi dan informasi kontak yang tampil pada halaman publik. Baris teks terpisah dengan Enter; baris berformat pipa memakai tanda “|”.</p>

    <form method="POST" action="{{ route('cms.settings.update') }}" class="mt-7 space-y-8" novalidate>
        @csrf
        @method('PUT')

        <section class="rounded-xl border border-outline-variant bg-white p-7 md:p-9">
            <h2 class="font-display text-xl font-bold">Profil Institusi</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <label class="form-label" for="introduction_title">Judul Pengenalan</label>
                    <input id="introduction_title" name="introduction_title" type="text" value="{{ old('introduction_title', $profile['introduction_title'] ?? '') }}" class="form-input">
                    @error('introduction_title') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="hero_image_alt">Teks Alt Foto Hero Profil</label>
                    <input id="hero_image_alt" name="hero_image_alt" type="text" value="{{ old('hero_image_alt', $profile['hero_image_alt'] ?? '') }}" class="form-input">
                    @error('hero_image_alt') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-6">
                <label class="form-label" for="introduction_texts">Paragraf Pengenalan (satu paragraf per baris)</label>
                <textarea id="introduction_texts" name="introduction_texts" rows="4" class="form-input">{{ old('introduction_texts', implode("\n", $profile['introduction_texts'] ?? [])) }}</textarea>
                @error('introduction_texts') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="form-label" for="history_text">Sejarah (format: Periode | Keterangan)</label>
                    <textarea id="history_text" name="history_text" rows="4" class="form-input">{{ old('history_text', collect($profile['history'] ?? [])->map(fn ($row) => ($row['period'] ?? '') . ' | ' . ($row['text'] ?? ''))->implode("\n")) }}</textarea>
                    @error('history_text') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="vision">Visi</label>
                    <textarea id="vision" name="vision" rows="4" class="form-input">{{ old('vision', $profile['vision'] ?? '') }}</textarea>
                    @error('vision') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="form-label" for="values_text">Nilai Akademik (format: Judul | Deskripsi | ikon)</label>
                    <textarea id="values_text" name="values_text" rows="5" class="form-input">{{ old('values_text', collect($profile['values'] ?? [])->map(fn ($row) => ($row['title'] ?? '') . ' | ' . ($row['text'] ?? '') . ' | ' . ($row['icon'] ?? ''))->implode("\n")) }}</textarea>
                    @error('values_text') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="leadership_text">Struktur Pimpinan (format: Role | Nama | Bidang)</label>
                    <textarea id="leadership_text" name="leadership_text" rows="5" class="form-input">{{ old('leadership_text', collect($profile['leadership'] ?? [])->map(fn ($row) => ($row['role'] ?? '') . ' | ' . ($row['name'] ?? '') . ' | ' . ($row['description'] ?? ''))->implode("\n")) }}</textarea>
                    @error('leadership_text') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-outline-variant bg-white p-7 md:p-9">
            <h2 class="font-display text-xl font-bold">Informasi Kontak</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <label class="form-label" for="contact_address">Alamat Kampus</label>
                    <input id="contact_address" name="contact_address" type="text" value="{{ old('contact_address', $contact['address'] ?? '') }}" class="form-input">
                    @error('contact_address') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="contact_email">Email Resmi</label>
                    <input id="contact_email" name="contact_email" type="text" value="{{ old('contact_email', $contact['email'] ?? '') }}" class="form-input">
                    @error('contact_email') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="contact_phone">Nomor Telepon</label>
                    <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $contact['phone'] ?? '') }}" class="form-input">
                    @error('contact_phone') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="form-label" for="contact_map_label">Label Peta</label>
                    <input id="contact_map_label" name="contact_map_label" type="text" value="{{ old('contact_map_label', $contact['map_label'] ?? '') }}" class="form-input">
                    @error('contact_map_label') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>

        <div>
            <button type="submit" class="btn-primary w-full sm:w-auto">Simpan Pengaturan</button>
        </div>
    </form>
@endsection
