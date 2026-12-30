@php $isEdit = $seminar->exists; @endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="title">Judul Seminar</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $seminar->title) }}" placeholder="Masukkan judul seminar" class="form-input">
        @error('title') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="slug">Slug URL</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $seminar->slug) }}" placeholder="kolokium-riset-transisi-energi" class="form-input font-mono text-sm">
        @error('slug') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="description">Ringkasan</label>
    <textarea id="description" name="description" rows="3" placeholder="Ringkasan singkat agenda seminar (opsional, otomatis dari deskripsi bila kosong)" class="form-input">{{ old('description', $seminar->description) }}</textarea>
    @error('description') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="content">Deskripsi Lengkap</label>
    <textarea id="content" name="content" rows="7" required placeholder="Tuliskan deskripsi agenda seminar..." class="form-input">{{ old('content', $seminar->content) }}</textarea>
    @error('content') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6 grid gap-6 md:grid-cols-3">
    <div>
        <label class="form-label" for="category">Kategori</label>
        <input id="category" name="category" type="text" value="{{ old('category', $seminar->category) }}" placeholder="Kolokium Riset" class="form-input">
        @error('category') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="degree_level">Jenjang</label>
        <select id="degree_level" name="degree_level" class="form-input">
            @foreach (['S2 & S3' => 'S2 & S3', 'S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)'] as $value => $label)
                <option value="{{ $value }}" @selected(old('degree_level', $seminar->degree_level ?? 'S2 & S3') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('degree_level') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="status">Status Publikasi</label>
        <select id="status" name="status" class="form-input">
            @foreach (['published' => 'Dipublikasikan', 'draft' => 'Draft', 'archived' => 'Arsip'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $seminar->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="speaker">Pembicara</label>
        <input id="speaker" name="speaker" type="text" value="{{ old('speaker', $seminar->speaker) }}" placeholder="Nama lengkap & gelar pembicara" class="form-input">
        @error('speaker') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="location">Lokasi</label>
        <input id="location" name="location" type="text" value="{{ old('location', $seminar->location) }}" placeholder="Auditorium Utama Arunika" class="form-input">
        @error('location') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-3">
    <div>
        <label class="form-label" for="event_date">Tanggal</label>
        <input id="event_date" name="event_date" type="date" required value="{{ old('event_date', $seminar->event_date?->format('Y-m-d')) }}" class="form-input">
        @error('event_date') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="event_time">Jam Mulai</label>
        <input id="event_time" name="event_time" type="time" value="{{ old('event_time', $seminar->event_time ? substr($seminar->event_time, 0, 5) : '') }}" class="form-input">
        @error('event_time') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="event_end_time">Jam Selesai</label>
        <input id="event_end_time" name="event_end_time" type="time" value="{{ old('event_end_time', $seminar->event_end_time ? substr($seminar->event_end_time, 0, 5) : '') }}" class="form-input">
        @error('event_end_time') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="registration_url">Tautan Pendaftaran (opsional)</label>
    <input id="registration_url" name="registration_url" type="url" value="{{ old('registration_url', $seminar->registration_url) }}" placeholder="https://..." class="form-input">
    @error('registration_url') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="image">Upload Poster Seminar</label>
    <div class="rounded-lg border-2 border-dashed border-outline bg-warm-ivory px-5 py-8 text-center">
        <svg class="mx-auto h-8 w-8 text-deep-brown/60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
        <p class="mt-3 font-body text-sm">Pilih berkas JPG/PNG (maks. 5 MB)</p>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mx-auto mt-4 block font-body text-sm">
        @if ($isEdit && $seminar->image)
            <img src="{{ $seminar->image_url }}" alt="Poster seminar saat ini" class="mx-auto mt-4 max-h-44 rounded-lg object-contain">
        @endif
    </div>
    @error('image') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary flex-1 sm:flex-none">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Seminar' }}</button>
    <a href="{{ route('cms.seminars.index') }}" class="btn-outline flex-1 sm:flex-none">Batal</a>
</div>
