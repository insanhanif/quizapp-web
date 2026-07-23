@php
$isEdit = isset($question);
$options = ['A', 'B', 'C', 'D', 'E'];
$correctAnswer = old(
'correct_answer',
optional($isEdit ? $question->options->firstWhere('is_correct', true) : null)->option_label
);
@endphp

<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-info-circle-fill text-primary me-2"></i>
        Informasi Soal
    </div>

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Kategori Soal</label>
            <input type="text" class="form-control" value="{{ $category->name }}" readonly>
        </div>

        <div class="col-md-4">
            <label class="form-label">Bobot Nilai</label>
            <input type="number" name="score" min="1" class="form-control @error('score') is-invalid @enderror" value="{{ old('score', $question->score ?? 10) }}">

            @error('score')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-patch-question-fill text-primary me-2"></i>
        Pertanyaan
    </div>

    <textarea name="question" rows="6" class="form-control @error('question') is-invalid @enderror" placeholder="Masukkan pertanyaan soal...">{{ old('question', $question->question ?? '') }}</textarea>

    @error('question')
    <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="alert alert-info question-tip">
    <i class="bi bi-lightbulb-fill me-2"></i>
    Pilih <strong>satu jawaban yang benar</strong> dengan mencentang radio button pada setiap pilihan jawaban.
</div>

@foreach($options as $option)
@php
$optionValue = old(
'option_' . strtolower($option),
optional($isEdit ? $question->options->firstWhere('option_label', $option) : null)->option_text
);
@endphp

<label class="answer-card d-block mb-3">
    <span class="badge bg-success answer-correct">
        <i class="bi bi-check-circle-fill me-1"></i>
        Jawaban Benar
    </span>

    <div class="row align-items-center">
        <div class="col-auto">
            <div class="form-check">
                <input class="form-check-input answer-radio" type="radio" name="correct_answer" value="{{ $option }}" {{ $correctAnswer == $option ? 'checked' : '' }}>
            </div>
        </div>

        <div class="col">
            <label class="form-label fw-semibold">Pilihan {{ $option }}</label>

            <div class="input-group mt-2">
                <span class="input-group-text answer-label">{{ $option }}</span>
                <input type="text" name="option_{{ strtolower($option) }}" class="form-control @error('option_' . strtolower($option)) is-invalid @enderror" value="{{ $optionValue }}" placeholder="Masukkan pilihan {{ $option }}">
            </div>

            @error('option_' . strtolower($option))
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</label>
@endforeach

@error('correct_answer')
<div class="text-danger mb-4">{{ $message }}</div>
@enderror

<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-chat-square-text-fill text-warning me-2"></i>
        Pembahasan
        <small class="text-muted ms-2">(Opsional)</small>
    </div>

    <textarea name="discussion" rows="5" class="form-control @error('discussion') is-invalid @enderror" placeholder="Masukkan pembahasan jawaban...">{{ old('discussion', $question->discussion ?? '') }}</textarea>

    @error('discussion')
    <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <small class="text-muted">Pembahasan akan ditampilkan kepada siswa setelah kuis selesai.</small>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('guru.questions.show', $category) }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        {{ $isEdit ? 'Perbarui' : 'Simpan' }}
    </button>
</div>