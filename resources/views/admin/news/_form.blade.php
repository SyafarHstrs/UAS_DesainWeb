@php $isEdit = $news->exists; @endphp

<div>
    <label class="form-label" for="title">Judul Artikel</label>
    <input id="title" name="title" type="text" required value="{{ old('title', $news->title) }}" placeholder="Masukkan judul berita" class="form-input">
    @error('title') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6 grid gap-6 md:grid-cols-3">
    <div>
        <label class="form-label" for="slug">Slug</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $news->slug) }}" placeholder="slug-artikel" class="form-input font-mono text-sm">
        @error('slug') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="category">Kategori</label>
        <select id="category" name="category" class="form-input">
            @foreach (['Riset & Inovasi', 'Akademik', 'Kemahasiswaan', 'Umum'] as $category)
                <option value="{{ $category }}" @selected(old('category', $news->category ?? 'Riset & Inovasi') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="status">Status Publikasi</label>
        <select id="status" name="status" class="form-input">
            @foreach (['published' => 'Dipublikasikan', 'draft' => 'Draft'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $news->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="published_at">Tanggal Publikasi (opsional)</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}" class="form-input">
        @error('published_at') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="featured_image">Featured Image (16:9, maks. 5 MB)</label>
        <input id="featured_image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input py-2">
        @error('featured_image') <span class="form-error">{{ $message }}</span> @enderror
        @if ($isEdit && $news->featured_image)
            <img src="{{ $news->featured_image_url }}" alt="Featured image saat ini" class="mt-3 max-h-40 rounded-lg object-contain">
        @endif
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="excerpt">Ringkasan (excerpt, opsional)</label>
    <textarea id="excerpt" name="excerpt" rows="3" placeholder="Ringkasan singkat berita (otomatis dari konten bila kosong)" class="form-input">{{ old('excerpt', $news->excerpt) }}</textarea>
    @error('excerpt') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="content">Konten Artikel (Rich Text Editor)</label>
    <textarea id="content" name="content" rows="10" required placeholder="Tuliskan isi berita akademik di sini..." class="form-input">{{ old('content', $news->content) }}</textarea>
    @error('content') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary flex-1 sm:flex-none">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</button>
    <a href="{{ route('cms.news.index') }}" class="btn-outline flex-1 sm:flex-none">Batal</a>
</div>
