<div class="mb-3">
    <label class="form-label">Mata Pelajaran</label>
    <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
        <option value="">-- Pilih Mata Pelajaran --</option>

        @foreach($subjects as $subject)
        <option value="{{ $subject->id }}" @selected(old('subject_id', $category->subject_id ?? '') == $subject->id)>
            {{ $subject->name }}
        </option>
        @endforeach
    </select>

    @error('subject_id')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input
        type="text"
        name="name"
        value="{{ old('name', $category->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror">

    @error('name')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label class="form-label">Deskripsi</label>
    <textarea
        rows="4"
        name="description"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('guru.question-categories.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        Simpan
    </button>
</div>