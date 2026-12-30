@php
    $isEdit = $program->exists;
    $objectivesText = old('objectives_text', is_array($program->objectives ?? null) ? implode("\n", $program->objectives) : '');
    $graduateText = old('graduate_profiles_text', collect($program->graduate_profiles ?? [])->map(fn ($row) => ($row['title'] ?? '') . ' | ' . ($row['text'] ?? ''))->implode("\n"));
    $curriculumText = old('curriculum_text', collect($program->curriculum ?? [])->map(fn ($row) => ($row['semester'] ?? '') . ' | ' . ($row['focus'] ?? '') . ' | ' . ($row['sks'] ?? ''))->implode("\n"));
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="name">Nama Program</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $program->name) }}" placeholder="Nama program studi" class="form-input">
        @error('name') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="slug">Slug URL</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $program->slug) }}" placeholder="slug-program" class="form-input font-mono text-sm">
        @error('slug') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-3">
    <div>
        <label class="form-label" for="degree_level">Jenjang</label>
        <select id="degree_level" name="degree_level" class="form-input">
            @foreach (['S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)'] as $value => $label)
                <option value="{{ $value }}" @selected(old('degree_level', $program->degree_level ?? 'S2') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('degree_level') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="status">Status Publikasi</label>
        <select id="status" name="status" class="form-input">
            @foreach (['published' => 'Dipublikasikan', 'draft' => 'Draft'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $program->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="duration">Masa Studi</label>
        <input id="duration" name="duration" type="text" value="{{ old('duration', $program->duration) }}" placeholder="4 Semester" class="form-input">
        @error('duration') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="description">Deskripsi Singkat</label>
    <textarea id="description" name="description" rows="3" placeholder="Deskripsi singkat program..." class="form-input">{{ old('description', $program->description) }}</textarea>
    @error('description') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="content">Konten / Deskripsi Lengkap</label>
    <textarea id="content" name="content" rows="7" placeholder="Deskripsi lengkap program studi..." class="form-input">{{ old('content', $program->content) }}</textarea>
    @error('content') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div>
        <label class="form-label" for="graduate_title">Gelar Lulusan</label>
        <input id="graduate_title" name="graduate_title" type="text" value="{{ old('graduate_title', $program->graduate_title) }}" placeholder="Magister atau Doktor, sesuai jenjang program" class="form-input">
        @error('graduate_title') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="form-label" for="image">Foto Program</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input py-2">
        @error('image') <span class="form-error">{{ $message }}</span> @enderror
        @if ($isEdit && $program->image)
            <img src="{{ $program->image_url }}" alt="Foto program saat ini" class="mt-3 max-h-40 rounded-lg object-contain">
        @endif
    </div>
</div>

<div class="mt-6">
    <label class="form-label" for="objectives_text">Tujuan Pendidikan (satu tujuan per baris)</label>
    <textarea id="objectives_text" name="objectives_text" rows="4" placeholder="Menguasai kerangka analisis..." class="form-input">{{ $objectivesText }}</textarea>
    @error('objectives_text') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="graduate_profiles_text">Profil Lulusan (format: Judul | Deskripsi, satu per baris)</label>
    <textarea id="graduate_profiles_text" name="graduate_profiles_text" rows="4" placeholder="Peneliti & Akademisi | Berperan di lembaga riset..." class="form-input">{{ $graduateText }}</textarea>
    @error('graduate_profiles_text') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-6">
    <label class="form-label" for="curriculum_text">Struktur Kurikulum (format: Semester | Fokus Akademik | SKS, satu per baris)</label>
    <textarea id="curriculum_text" name="curriculum_text" rows="4" placeholder="Semester 1 | Landasan Teori & Filsafat Ilmu | 12 SKS" class="form-input">{{ $curriculumText }}</textarea>
    @error('curriculum_text') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary flex-1 sm:flex-none">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program' }}</button>
    <a href="{{ route('cms.programs.index') }}" class="btn-outline flex-1 sm:flex-none">Batal</a>
</div>
