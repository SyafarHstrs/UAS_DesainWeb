@php $isEdit = $announcement->exists; @endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="title">Judul Pengumuman</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $announcement->title) }}" placeholder="Masukkan judul pengumuman" class="form-input">
        @error('title') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="slug">Slug URL</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $announcement->slug) }}" placeholder="slug-pengumuman" class="form-input font-mono text-sm">
        @error('slug') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-3">
    <div>
        <label class="form-label" for="category">Kategori</label>
        <input id="category" name="category" type="text" value="{{ old('category', $announcement->category) }}" placeholder="Akademik" class="form-input">
        @error('category') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="status">Status Publikasi</label>
        <select id="status" name="status" class="form-input">
            @foreach (['published' => 'Dipublikasikan', 'draft' => 'Draft'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $announcement->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="published_at">Tanggal Publikasi (opsional)</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}" class="form-input">
        @error('published_at') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="content">Isi Pengumuman</label>
    <textarea id="content" name="content" rows="8" required placeholder="Tuliskan isi pengumuman resmi..." class="form-input">{{ old('content', $announcement->content) }}</textarea>
    @error('content') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="attachment">Lampiran (PDF/DOC, maks. 10 MB)</label>
        <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx" class="form-input py-2">
        @error('attachment') <span class="form-error">{{ $message }}</span> @enderror
        @if ($isEdit && $announcement->attachment)
            <p class="mt-2 font-body text-sm text-on-surface-variant">Lampiran saat ini: <a href="{{ $announcement->attachment_url }}" class="font-semibold text-terracotta hover:underline" target="_blank" rel="noopener">unduh berkas</a></p>
        @endif
    </div>
    <div class="flex items-end pb-1">
        <label class="inline-flex cursor-pointer items-center gap-3 font-display text-sm font-semibold">
            <input type="checkbox" name="is_priority" value="1" @checked(old('is_priority', $announcement->is_priority)) class="h-5 w-5 rounded border-outline accent-terracotta">
            Tandai sebagai prioritas
        </label>
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary flex-1 sm:flex-none">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
    <a href="{{ route('cms.announcements.index') }}" class="btn-outline flex-1 sm:flex-none">Batal</a>
</div>
