@extends('layouts.app')

@section('page-title','Detail Quiz')

@section('header')
<div>
    <h2 class="fw-bold">
        Detail Quiz
    </h2>

    <p class="text-muted">
        Pastikan Anda membaca informasi berikut sebelum memulai kuis.
    </p>
</div>
@endsection

@section('content')

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="220">
                            Judul Quiz
                        </th>
                        <td>
                            {{ $quiz->title }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Mata Pelajaran
                        </th>
                        <td>
                            {{ $quiz->subject->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Guru
                        </th>
                        <td>
                            {{ $quiz->teacher->user->name }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Durasi
                        </th>
                        <td>
                            {{ $quiz->duration }}
                            menit
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Jumlah Soal
                        </th>
                        <td>
                            {{ $quiz->quizQuestions->count() }}
                            Soal
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Maksimal Percobaan
                        </th>
                        <td>
                            {{ $quiz->max_attempt }}
                            kali
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Jadwal
                        </th>
                        <td>
                            {{ $quiz->start_time->format('d M Y H:i') }}
                            -
                            {{ $quiz->end_time->format('d M Y H:i') }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Percobaan
                        </th>
                        <td>
                            {{ $attemptUsed }} / {{ $quiz->max_attempt }}
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <h5 class="fw-bold mb-3">
                    Ketentuan
                </h5>

                <ul class="mb-0">
                    <li>
                        Soal akan diacak otomatis.
                    </li>
                    <li>
                        Pilihan jawaban akan diacak otomatis.
                    </li>
                    <li>
                        Timer akan tetap berjalan.
                    </li>
                    <li>
                        Jika keluar tab akan mendapatkan warning.
                    </li>
                    <li>
                        Jawaban tersimpan otomatis dan akan mengambil dari percobaan terakhir.
                    </li>
                </ul>

            </div>

        </div>

    </div>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a
        href="{{ route('siswa.quizzes.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>

    @if($attemptLimitReached)

    <button
        class="btn btn-dark"
        disabled>
        <i class="bi bi-ban me-2"></i>
        Percobaan Habis
    </button>

    @elseif($quiz->status != 'aktif')

    <button
        class="btn btn-secondary"
        disabled>
        <i class="bi bi-lock-fill me-2"></i>
        Draft / Nonaktif
    </button>

    @elseif(now()->lt($quiz->start_time))

    <button
        class="btn btn-warning"
        disabled>
        <i class="bi bi-clock me-2"></i>
        Belum Dimulai
    </button>

    @elseif(now()->gt($quiz->end_time))

    <button
        class="btn btn-danger"
        disabled>
        <i class="bi bi-x-circle me-2"></i>
        Waktu Habis
    </button>

    @else

    <form
        action="{{ route('siswa.quizzes.start',$quiz) }}"
        method="POST">

        @csrf

        <button
            class="btn btn-success">
            <i class="bi bi-play-circle me-2"></i>
            Mulai Quiz
        </button>

    </form>

    @endif

</div>

@endsection