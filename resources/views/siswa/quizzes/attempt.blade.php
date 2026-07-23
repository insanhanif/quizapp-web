@extends('layouts.quiz')

@section('page-title','Pengerjaan Quiz')

@section('quiz-title')
{{ $quizAttempt->quiz->title }}
@endsection

@section('content')
<!-- soal -->
<div class="mb-4">
    <div class="d-flex justify-content-between">
        <h6 class="fw-bold">
            Progress Quiz
        </h6>

        <span>
            {{ $number }} / {{ $totalQuestion }}
        </span>
    </div>

    <div class="progress mt-2">
        <div
            class="progress-bar"
            style="width:{{ ($number / $totalQuestion) * 100 }}%">
        </div>
    </div>
</div>

<div class="question-section">
    <div class="question-section-title">
        <i class="bi bi-patch-question-fill text-primary me-2"></i>
        Pertanyaan {{ $number }}
    </div>

    <h5 class="fw-semibold">
        {{ $currentQuestion->question->question }}
    </h5>
</div>

<!-- pilihan jawaban -->
@foreach($currentQuestion->options as $attemptOption)

@php
$option = $attemptOption->option;
@endphp

<label class="answer-card d-block mb-3">
    <div class="row align-items-center">
        <div class="col-auto">
            <div class="form-check">
                @php
                $selected = optional(
                $quizAttempt->answers
                ->where('question_id',$currentQuestion->question_id)
                ->first()
                )->question_option_id;
                @endphp

                <input
                    class="form-check-input answer-radio"
                    type="radio"
                    name="answer"
                    value="{{ $option->id }}"
                    data-question="{{ $currentQuestion->question_id }}"
                    {{ $selected == $option->id ? 'checked' : '' }}>
            </div>
        </div>

        <div class="col">
            <div class="input-group">
                <span class="input-group-text answer-label">
                    {{ chr(65 + $loop->index) }}
                </span>

                <div class="form-control">
                    {{ $option->option_text }}
                </div>
            </div>
        </div>
    </div>
</label>

@endforeach

<div class="mt-5">
    <h6 class="fw-bold mb-3">
        Navigasi Soal
    </h6>

    <div class="d-flex flex-wrap gap-2">
        @foreach($quizAttempt->questions as $index => $item)

        @php
        $current = $number == ($index + 1);

        $answered = in_array(
        $item->question_id,
        $answeredQuestions
        );
        @endphp

        <a
            href="{{ route('siswa.quizzes.question',[
                'quizAttempt'=>$quizAttempt,
                'number'=>$index+1
            ]) }}"
            class="btn question-link
                {{ $current
                    ? 'btn-primary'
                    : ($answered
                        ? 'btn-success'
                        : 'btn-outline-secondary')
                }}">
            {{ $index+1 }}
        </a>

        @endforeach
    </div>
</div>

<!-- tombol -->
<div class="d-flex justify-content-between mt-5">

    @if($number > 1)

    <a
        href="{{ route('siswa.quizzes.question',[
                'quizAttempt'=>$quizAttempt,
                'number'=>$number-1
            ]) }}"
        class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Sebelumnya
    </a>

    @else

    <button
        class="btn btn-secondary question-link"
        disabled>
        <i class="bi bi-arrow-left me-2"></i>
        Sebelumnya
    </button>

    @endif

    @if($number < $totalQuestion)

        <a
        href="{{ route('siswa.quizzes.question',[
                'quizAttempt'=>$quizAttempt,
                'number'=>$number+1
            ]) }}"
        class="btn btn-primary question-link">
        Selanjutnya
        <i class="bi bi-arrow-right ms-2"></i>
        </a>

        @else

        <button
            type="button"
            class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#submitModal">
            <i class="bi bi-check-circle me-2"></i>
            Submit Quiz
        </button>

        @endif

</div>

@endsection

@include('siswa.quizzes._script')

<div
    class="modal fade"
    id="submitModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    Konfirmasi Submit
                </h5>
            </div>

            <div class="modal-body">
                Apakah Anda yakin ingin mengumpulkan quiz?
                Setelah dikumpulkan jawaban tidak dapat diubah kembali.
            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <form
                    action="{{ route('siswa.quizzes.submit',$quizAttempt) }}"
                    method="POST">

                    @csrf

                    <button
                        class="btn btn-success">
                        Ya, Submit
                    </button>

                </form>

            </div>

        </div>
    </div>

</div>

<form
    id="auto-submit"
    action="{{ route('siswa.quizzes.submit',$quizAttempt) }}"
    method="POST"
    class="d-none">

    @csrf

</form>