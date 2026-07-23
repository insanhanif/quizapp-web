@extends('layouts.app')

@section('page-title','Detail Hasil')

@section('header')

<div class="mb-4">
    <h2 class="fw-bold">
        Detail Hasil Siswa
    </h2>

    <p class="text-muted mb-0">
        {{ $quizAttempt->student->user->name }}
        •
        {{ $quizAttempt->student->classroom->name }}
    </p>
</div>

@endsection

@section('content')

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-muted">
                    Nilai
                </h6>

                <h1 class="display-3 fw-bold text-primary">
                    {{ $quizAttempt->score }}
                </h1>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="220">
                            Nama
                        </th>

                        <td>
                            {{ $quizAttempt->student->user->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Kelas
                        </th>

                        <td>
                            {{ $quizAttempt->student->classroom->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Quiz
                        </th>

                        <td>
                            {{ $quizAttempt->quiz->title }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Mapel
                        </th>

                        <td>
                            {{ $quizAttempt->quiz->subject->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Benar
                        </th>

                        <td>
                            {{ $correct }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Salah
                        </th>

                        <td>
                            {{ $wrong }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Warning
                        </th>
                        <td>
                            {{ $quizAttempt->warning_count }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Durasi
                        </th>

                        <td>
                            {{ $duration }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Mulai
                        </th>

                        <td>
                            {{ $quizAttempt->started_at->format('d M Y H:i') }}
                        </td>

                    </tr>
                    <tr>
                        <th>
                            Selesai
                        </th>

                        <td>
                            {{ optional($quizAttempt->submitted_at)->format('d M Y H:i') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between mt-4">
    <a
        href="{{ route('guru.results.show',$quizAttempt->quiz) }}"
        class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali
    </a>

    <a
        href="{{ route('guru.results.review',$quizAttempt) }}"
        class="btn btn-primary">
        <i class="bi bi-journal-text me-2"></i>
        Review Jawaban
    </a>
</div>

@endsection