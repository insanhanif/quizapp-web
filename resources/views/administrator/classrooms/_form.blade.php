<div class="row">
    {{-- Nama Kelas --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Kelas</label>
        <input
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $classroom->name ?? '') }}">

        @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
    </div>

    {{-- Tahun Ajaran --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Tahun Ajaran</label>
        <input
            type="text"
            name="academic_year"
            class="form-control @error('academic_year') is-invalid @enderror"
            placeholder="Contoh: 2025/2026"
            value="{{ old('academic_year', $classroom->academic_year ?? '') }}">

        @error('academic_year')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
    </div>
</div>

<hr>

<div class="d-flex justify-content-end gap-2">
    <a
        href="{{ route('administrator.classrooms.index') }}"
        class="btn btn-secondary">
        Batal
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        Simpan
    </button>
</div>