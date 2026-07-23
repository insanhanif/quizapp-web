{{-- ========================================================= --}}
{{-- INFORMASI KUIS --}}
{{-- ========================================================= --}}
<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-ui-checks-grid text-primary me-2"></i>
        Informasi Kuis
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Mata Pelajaran</label>
            <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
                <option value="">-- Pilih Mata Pelajaran --</option>

                @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ old('subject_id', $quiz->subject_id ?? '') == $subject->id ? 'selected' : '' }}>
                    {{ $subject->name }}
                </option>
                @endforeach
            </select>

            @error('subject_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Judul Kuis</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $quiz->title ?? '') }}" placeholder="Contoh: Ujian Tengah Semester Informatika">

            @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mt-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Deskripsi kuis (opsional)...">{{ old('description', $quiz->description ?? '') }}</textarea>

        @error('description')
        <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

{{-- ========================================================= --}}
{{-- JADWAL --}}
{{-- ========================================================= --}}
<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-calendar-event text-success me-2"></i>
        Jadwal Pelaksanaan
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Waktu Mulai</label>
            <input type="datetime-local" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', isset($quiz) ? optional($quiz->start_time)->format('Y-m-d\TH:i') : '') }}">

            @error('start_time')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Waktu Selesai</label>
            <input type="datetime-local" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', isset($quiz) ? optional($quiz->end_time)->format('Y-m-d\TH:i') : '') }}">

            @error('end_time')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Durasi</label>
            <div class="input-group">
                <input type="number" name="duration" min="1" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $quiz->duration ?? '') }}">
                <span class="input-group-text">Menit</span>
            </div>

            @error('duration')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

{{-- ========================================================= --}}
{{-- KELAS PESERTA --}}
{{-- ========================================================= --}}
<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-building text-warning me-2"></i>
        Kelas Peserta
    </div>

    <p class="text-muted mb-3">Pilih satu atau lebih kelas yang akan mengikuti kuis ini.</p>

    <div class="row">
        @foreach($classrooms as $classroom)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="form-check border rounded p-3 h-100">
                <input class="form-check-input" type="checkbox" id="classroom{{ $classroom->id }}" name="classrooms[]" value="{{ $classroom->id }}" {{ in_array($classroom->id, old('classrooms', isset($quiz) ? $quiz->classrooms->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                <label class="form-check-label ms-2" for="classroom{{ $classroom->id }}">
                    <strong>{{ $classroom->name }}</strong>
                </label>
            </div>
        </div>
        @endforeach
    </div>

    @error('classrooms')
    <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
</div>

{{-- ========================================================= --}}
{{-- SOAL QUIZ --}}
{{-- ========================================================= --}}
<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-journal-text text-info me-2"></i>
        Soal Quiz
    </div>

    @if(isset($quiz))
    <div class="alert alert-success mb-0">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1">{{ $quiz->questions->count() }} Soal Dipilih</h6>
                <small>Untuk menambah atau mengurangi soal, gunakan menu <strong>Kelola Soal</strong> pada halaman daftar kuis.</small>
            </div>
            <i class="bi bi-journal-check fs-2"></i>
        </div>
    </div>
    @else
    <div class="alert alert-primary mb-0">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1">Soal belum dipilih</h6>
                <small>Setelah quiz disimpan, Anda akan diarahkan ke halaman <strong>Kelola Soal Quiz</strong> untuk memilih soal.</small>
            </div>
            <i class="bi bi-arrow-right-circle-fill fs-2"></i>
        </div>
    </div>
    @endif
</div>

{{-- ========================================================= --}}
{{-- PENGATURAN QUIZ --}}
{{-- ========================================================= --}}
<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-gear-fill text-primary me-2"></i>
        Pengaturan Quiz
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label">Maksimal Percobaan</label>
            <input type="number" name="max_attempt" min="1" class="form-control @error('max_attempt') is-invalid @enderror" value="{{ old('max_attempt', $quiz->max_attempt ?? 1) }}">

            <small class="text-muted">Tentukan berapa kali siswa diperbolehkan mengerjakan quiz.</small>

            @error('max_attempt')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Status Quiz</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="draft" {{ old('status', $quiz->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="aktif" {{ old('status', $quiz->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status', $quiz->status ?? '') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <small class="text-muted">Hanya quiz berstatus <strong>Aktif</strong> yang dapat dikerjakan oleh siswa.</small>

            @error('status')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

{{-- tombol --}}
<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('guru.quizzes.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        {{ isset($quiz) ? 'Perbarui Quiz' : 'Simpan & Pilih Soal' }}
    </button>
</div>