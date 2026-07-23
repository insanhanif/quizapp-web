@extends('layouts.app')

@section('page-title', 'Review Jawaban')

@php
$isTeacher = auth()->user()->role == 'guru';
@endphp

@section('header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Review Jawaban</h2>
        <p class="text-muted mb-0">{{ $quizAttempt->quiz->title }}</p>
    </div>
</div>
@endsection

@section('content')
@if($isTeacher)
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body dashboard-hover">
        <div class="row">
            <div class="col-md-4">
                <small class="text-muted">Nama Siswa</small>
                <h6 class="fw-bold">{{ $quizAttempt->student->user->name }}</h6>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Kelas</small>
                <h6 class="fw-bold">{{ $quizAttempt->student->classroom->name }}</h6>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Nilai</small>
                <h6 class="fw-bold text-primary">{{ $quizAttempt->score }}</h6>
            </div>
        </div>
    </div>
</div>
@endif

@foreach($quizAttempt->questions as $question)
@php
$studentAnswer = $quizAttempt->answers->where('question_id', $question->question_id)->first();
@endphp

<div class="card shadow-sm border-0 mb-4 dashboard-hover">
    <div class="card-header bg-white">
        <strong>Soal {{ $loop->iteration }}</strong>
    </div>
    <div class="card-body">
        <div class="mb-4">
            {!! $question->question->question !!}
        </div>

        @foreach($question->options as $attemptOption)
        @php
        $option = $attemptOption->option;
        $selected = optional($studentAnswer)->question_option_id == $option->id;
        $correct = $option->is_correct;

        $class = 'border-secondary';
        $badge = '';

        if ($correct) {
        $class = 'border-success bg-success-subtle';
        $badge = '<span class="badge bg-success">Jawaban Benar</span>';

        // Jika siswa memilih jawaban yang benar ini
        if ($selected) {
        $badge .= ' <span class="badge bg-primary ms-1">Pilihan Anda</span>';
        }
        } elseif ($selected) {
        $class = 'border-danger bg-danger-subtle';
        $badge = '<span class="badge bg-danger">Jawaban Siswa</span>';
        }
        @endphp

        <div class="border rounded p-3 mb-3 {{ $class }}">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>{{ chr(65 + $loop->index) }}.</strong>
                    {{ $option->option_text }}
                </div>
                <div>
                    {!! $badge !!}
                </div>
            </div>
        </div>
        @endforeach

        @if($question->question->discussion)
        <div class="alert alert-info mt-4">
            <h6 class="fw-bold">
                <i class="bi bi-lightbulb-fill me-2"></i> Pembahasan
            </h6>
            <hr>
            {!! nl2br(e($question->question->discussion)) !!}
        </div>
        @endif
    </div>
</div>
@endforeach

<div class="d-flex justify-content-between">
    @if($isTeacher)
    <a href="{{ route('guru.results.detail', $quizAttempt) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i> Kembali
    </a>
    @else
    <a href="{{ route('siswa.results.show', $quizAttempt) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i> Kembali
    </a>
    @endif
</div>
@endsection