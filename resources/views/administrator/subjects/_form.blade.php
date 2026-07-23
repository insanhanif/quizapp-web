<div class="row">
    {{-- Nama Mata Pelajaran --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Nama Mata Pelajaran</label>
        <input
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $subject->name ?? '') }}">

        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea
            name="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror">{{ old('description', $subject->description ?? '') }}</textarea>

        @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr>

<div class="d-flex justify-content-end gap-2">
    <a
        href="{{ route('administrator.subjects.index') }}"
        class="btn btn-secondary">
        Batal
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        Simpan
    </button>
</div>