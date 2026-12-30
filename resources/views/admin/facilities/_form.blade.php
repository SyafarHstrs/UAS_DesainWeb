@php $isEdit = $facility->exists; @endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="name">Nama Fasilitas</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $facility->name) }}" placeholder="Nama fasilitas" class="form-input">
        @error('name') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="slug">Slug URL</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $facility->slug) }}" placeholder="slug-fasilitas" class="form-input font-mono text-sm">
        @error('slug') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="category">Kategori</label>
    <input id="category" name="category" type="text" value="{{ old('category', $facility->category) }}" placeholder="Sumber Belajar" class="form-input">
    @error('category') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="5" required placeholder="Deskripsikan fasilitas..." class="form-input">{{ old('description', $facility->description) }}</textarea>
    @error('description') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="image">Foto Fasilitas (maks. 5 MB)</label>
    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input py-2">
    @error('image') <span class="form-error">{{ $message }}</span> @enderror
    @if ($isEdit && $facility->image)
        <img src="{{ $facility->image_url }}" alt="Foto fasilitas saat ini" class="mt-3 max-h-40 rounded-lg object-contain">
    @endif
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary flex-1 sm:flex-none">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</button>
    <a href="{{ route('cms.facilities.index') }}" class="btn-outline flex-1 sm:flex-none">Batal</a>
</div>
