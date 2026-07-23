@extends('layouts.app')

@section('page-title', 'Kelola Soal Quiz')

@section('header')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="fw-bold">Kelola Soal Quiz</h2>
        <p class="text-muted mb-0">Pilih soal yang akan digunakan pada quiz <strong>{{ $quiz->title }}</strong></p>
    </div>
</div>
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Quiz</small>
                <h5 class="fw-bold mt-2">{{ $quiz->title }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Mata Pelajaran</small>
                <h5 class="fw-bold mt-2">{{ $quiz->subject->name }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Soal Dipilih</small>
                <h5 class="fw-bold mt-2">{{ $quiz->questions->count() }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari pertanyaan..." value="{{ $search }}">
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>

                    @foreach($categories as $item)
                    <option value="{{ $item->id }}" {{ $category == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>
                    Cari
                </button>
            </div>
        </form>

        <form action="{{ route('guru.quizzes.questions.update', $quiz) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                @forelse($questions as $question)
                <div class="col-lg-6 mb-3">
                    <div class="card h-100 border">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="questions[]" value="{{ $question->id }}" {{ $quiz->questions->contains($question->id) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold">Pilih Soal</label>
                            </div>

                            <hr>

                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $question->category->name }}</span>
                            </div>

                            <p class="mb-3">{{ $question->question }}</p>
                            <small class="text-muted">Bobot : <strong>{{ $question->score }}</strong></small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-warning">Belum ada soal ditemukan.</div>
                </div>
                @endforelse
            </div>

            <div class="mt-3">{{ $questions->links() }}</div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('guru.quizzes.index') }}" class="btn btn-secondary">Batal</a>
                <button class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Pilihan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection