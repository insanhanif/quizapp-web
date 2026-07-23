@extends('layouts.app')

@section('title', 'Dashboard Analitik')

@section('page-title', 'Dashboard Analitik')

@section('content')

<!-- Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">
                        Mata Pelajaran
                    </label>
                    <select
                        name="subject"
                        class="form-select">
                        <option value="">
                            Semua
                        </option>
                        @foreach($subjects as $subject)
                        <option
                            value="{{ $subject->id }}"
                            @selected(request('subject')==$subject->id)>
                            {{ $subject->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">
                        Kelas
                    </label>
                    <select
                        name="classroom"
                        class="form-select">
                        <option value="">
                            Semua
                        </option>
                        @foreach($classrooms as $classroom)
                        <option
                            value="{{ $classroom->id }}"
                            @selected(request('classroom')==$classroom->id)>
                            {{ $classroom->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">
                        Quiz
                    </label>
                    <select
                        name="quiz"
                        class="form-select">
                        <option value="">
                            Semua
                        </option>
                        @foreach($quizzes as $quiz)
                        <option
                            value="{{ $quiz->id }}"
                            @selected(request('quiz')==$quiz->id)>
                            {{ $quiz->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-2"></i>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- KPI CARD -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3 dashboard-hover">
        @include('guru.analytics.card',[
        'title'=>'Total Quiz',
        'value'=>$totalQuiz,
        'icon'=>'bi-grid',
        'color'=>'primary'
        ])
    </div>
    <div class="col-md-6 col-xl-3 dashboard-hover">
        @include('guru.analytics.card',[
        'title'=>'Quiz Aktif',
        'value'=>$activeQuiz,
        'icon'=>'bi-lightning',
        'color'=>'success'
        ])
    </div>
    <div class="col-md-6 col-xl-3 dashboard-hover">
        @include('guru.analytics.card',[
        'title'=>'Peserta',
        'value'=>$totalParticipant,
        'icon'=>'bi-people',
        'color'=>'warning'
        ])
    </div>
    <div class="col-md-6 col-xl-3 dashboard-hover">
        @include('guru.analytics.card',[
        'title'=>'Rata-rata',
        'value'=>$averageScore,
        'icon'=>'bi-graph-up',
        'color'=>'danger'
        ])
    </div>
</div>

<!-- KPI Analisis -->
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-hover border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Tingkat Keberhasilan
                </div>

                <h3 class="fw-bold text-success mt-2">
                    {{ number_format($averageScore,1) }}%
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-hover border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Soal Dianalisis
                </div>

                <h3 class="fw-bold">
                    {{ $questionAnalysis->count() }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-hover border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Soal Sulit
                </div>

                <h3 class="fw-bold text-danger">
                    {{ $questionAnalysis->where('level','Sulit')->count() }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-hover border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Soal Mudah
                </div>

                <h3 class="fw-bold text-success">
                    {{ $questionAnalysis->where('level','Mudah')->count() }}
                </h3>

            </div>

        </div>

    </div>

</div>

<!-- grafik distribusi nilai -->
<div class="row g-4">
    <!-- Grafik -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">
                Distribusi Nilai
            </div>
            <div class="card-body">
                <div class="chart-wrapper">
                    <canvas id="scoreChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- Top performer -->
    <div class="col-lg-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-header bg-white">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-trophy-fill text-warning me-2"></i>

                    Top Performer

                </h5>

            </div>

            <div class="card-body py-3">

                @forelse($ranking as $item)

                @php

                $bg = match($loop->iteration){
                1 => 'bg-warning text-dark',
                2 => 'bg-secondary text-white',
                3 => 'bg-bronze text-white',
                default => 'bg-primary text-white',
                };

                @endphp

                <div class="d-flex align-items-center mb-3 dashboard-hover">

                    <div
                        class="rounded-circle {{ $bg }} fw-bold d-flex justify-content-center align-items-center me-3"
                        style="width:42px;height:42px;flex-shrink:0;">

                        {{ $loop->iteration }}

                    </div>

                    <div class="flex-grow-1">

                        <div class="fw-semibold">

                            {{ $item->student->user->name }}

                        </div>

                        <small class="text-muted">

                            {{ $item->student->classroom->name }}

                        </small>

                    </div>

                    <span class="badge bg-primary rounded-pill px-2 py-2">

                        {{ number_format($item->score,0) }}

                    </span>

                </div>

                @empty

                <div class="text-center text-muted py-5">

                    Belum ada data.

                </div>

                @endforelse

            </div>

        </div>

    </div>
</div>

<!-- Analisis Soal -->

<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">

        <h5 class="fw-bold mb-0">

            <i class="bi bi-list-check me-2"></i>

            Analisis Soal

        </h5>

    </div>

    <div class="table-responsive">

        <table class="table align-middle mb-0">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Soal</th>

                    <th class="text-center">Benar</th>

                    <th class="text-center">Salah</th>

                    <th style="width:220px">Persentase</th>

                    <th class="text-center">Tingkat</th>

                    <th class="text-center">Status</th>

                    <th></th>

                </tr>

            </thead>

            <tbody>

                @forelse($questionAnalysis as $item)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td style="max-width:380px">

                        {{ Str::limit($item['question']->question,80) }}

                    </td>

                    <td class="text-center text-success fw-bold">

                        {{ $item['correct'] }}

                    </td>

                    <td class="text-center text-danger fw-bold">

                        {{ $item['wrong'] }}

                    </td>

                    <td>

                        <div class="progress mb-1" style="height:10px">

                            <div
                                class="progress-bar progress-bar-striped progress-bar-animated bg-{{ $item['badge'] }}"

                                style="width:{{ $item['percent'] }}%">

                            </div>

                        </div>

                        <span class="badge bg-dark">

                            {{ $item['percent'] }}%

                        </span>

                    </td>

                    <td class="text-center">

                        <span class="badge bg-{{ $item['badge'] }}">

                            {{ $item['level'] }}

                        </span>

                    </td>

                    <td class="text-center">

                        @if($item['level']=='Mudah')

                        <span class="badge bg-success">

                            Tidak Perlu Revisi

                        </span>

                        @elseif($item['level']=='Sedang')

                        <span class="badge bg-warning text-dark">

                            Evaluasi

                        </span>

                        @else

                        <span class="badge bg-danger">

                            Revisi

                        </span>

                        @endif

                    </td>

                    <td>

                        <button

                            class="btn btn-outline-primary btn-sm"

                            title="Lihat Analisis Lengkap"

                            data-bs-toggle="modal"

                            data-bs-target="#questionModal{{ $loop->iteration }}">

                            <i class="bi bi-eye"></i>

                        </button>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8"

                        class="text-center py-5">

                        Belum ada data.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Modal detail analisis soal -->
@foreach($questionAnalysis as $item)

<div
    class="modal fade"
    id="questionModal{{ $loop->iteration }}"
    tabindex="-1">

    <div class="modal-dialog modal-xl">

        <div class="modal-content border-0">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-bar-chart-fill me-2"></i>

                    Detail Analisis Soal

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <div class="mb-4">

                    <h5 class="fw-bold">

                        {{ $item['question']->question }}

                    </h5>

                </div>

                <div class="row text-center mb-4">

                    <div class="col-md-4">

                        <div class="card border-success">

                            <div class="card-body">

                                <h2 class="text-success">

                                    {{ $item['correct'] }}

                                </h2>

                                <div>

                                    Jawaban Benar

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card border-danger">

                            <div class="card-body">

                                <h2 class="text-danger">

                                    {{ $item['wrong'] }}

                                </h2>

                                <div>

                                    Jawaban Salah

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card border-primary">

                            <div class="card-body">

                                <h2 class="text-primary">

                                    {{ $item['percent'] }}%

                                </h2>

                                <div>

                                    Tingkat Keberhasilan

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <h6 class="fw-bold mb-3">

                    Persentase Jawaban Benar

                </h6>

                <div class="progress mb-4" style="height:18px;">

                    <div

                        class="progress-bar bg-success"

                        style="width:{{ $item['percent'] }}%">

                        {{ $item['percent'] }}%

                    </div>

                </div>

                <h6 class="fw-bold mb-3">

                    Distribusi Jawaban

                </h6>

                <table class="table table-bordered align-middle">

                    <thead>

                        <tr>

                            <th width="80">

                                Opsi

                            </th>

                            <th>

                                Jawaban

                            </th>

                            <th width="120">

                                Dipilih

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($item['options'] as $option)

                        <tr>

                            <td>

                                @if($option['correct'])

                                <span class="badge bg-success">

                                    {{ $option['label'] }}

                                </span>

                                @else

                                <span class="badge bg-secondary">

                                    {{ $option['label'] }}

                                </span>

                                @endif

                            </td>

                            <td>

                                {{ $option['text'] }}

                            </td>

                            <td>

                                <strong>

                                    {{ $option['count'] }}

                                </strong>

                                siswa

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

                @if($item['question']->discussion)

                <div class="alert alert-warning mt-4">

                    <h6 class="fw-bold">

                        <i class="bi bi-lightbulb-fill me-2"></i>

                        Pembahasan Guru

                    </h6>

                    <p class="mb-0">

                        {{ $item['question']->discussion }}

                    </p>

                </div>

                @endif

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Tutup

                </button>

            </div>

        </div>

    </div>

</div>

@endforeach

<!-- Insight Pembelajaran -->

<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">

        <h5 class="fw-bold mb-0">

            <i class="bi bi-lightbulb-fill text-warning me-2"></i>

            Insight Pembelajaran

        </h5>

    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="border dashboard-hover rounded p-3 h-100">

                    <h6 class="fw-bold text-success mb-3">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        Ringkasan

                    </h6>

                    <ul class="mb-0">

                        <li class="mb-2">

                            Total peserta mengikuti kuis sebanyak

                            <strong>

                                {{ $totalParticipant }}

                            </strong>

                            siswa.

                        </li>

                        <li class="mb-2">

                            Nilai rata-rata seluruh peserta adalah

                            <strong>

                                {{ number_format($averageScore,1) }}

                            </strong>

                        </li>

                        <li>

                            Guru telah membuat

                            <strong>

                                {{ $totalQuiz }}

                            </strong>

                            kuis.

                        </li>

                    </ul>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="border dashboard-hover rounded p-3 h-100">

                    <h6 class="fw-bold text-danger mb-3">

                        <i class="bi bi-graph-down-arrow me-2"></i>

                        Evaluasi Soal

                    </h6>

                    @if($hardest)

                    <p class="mb-3">

                        <strong>

                            Soal tersulit

                        </strong>

                        memiliki tingkat keberhasilan

                        <span class="badge bg-danger">

                            {{ $hardest['percent'] }}%

                        </span>

                    </p>

                    @endif

                    @if($easiest)

                    <p class="mb-0">

                        <strong>

                            Soal termudah

                        </strong>

                        memiliki tingkat keberhasilan

                        <span class="badge bg-success">

                            {{ $easiest['percent'] }}%

                        </span>

                    </p>

                    @endif

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="card dashboard-hover bg-success bg-opacity-10 border-success h-100">

                    <div class="card-body">

                        <h6 class="text-success fw-bold">

                            👍 Kelebihan

                        </h6>

                        <p class="mb-0">

                            Mayoritas siswa mampu menyelesaikan kuis dengan nilai rata-rata

                            <strong>

                                {{ number_format($averageScore,1) }}

                            </strong>.

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card dashboard-hover bg-warning bg-opacity-10 border-warning h-100">

                    <div class="card-body">

                        <h6 class="text-warning fw-bold">

                            ⚠ Perhatian

                        </h6>

                        <p class="mb-0">

                            Soal dengan tingkat keberhasilan rendah sebaiknya ditinjau kembali atau diberikan pembahasan tambahan.

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card dashboard-hover bg-primary bg-opacity-10 border-primary h-100">

                    <div class="card-body">

                        <h6 class="text-primary fw-bold">

                            💡 Rekomendasi

                        </h6>

                        <p class="mb-0">

                            Gunakan hasil analisis ini untuk mengevaluasi kualitas soal dan menentukan materi yang perlu diulang pada pertemuan berikutnya.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- analisis per kelas -->
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">

        <h5 class="fw-bold mb-0">

            <i class="bi bi-building me-2"></i>

            Analisis Per Kelas

        </h5>

    </div>

    <div class="card-body">

        <div class="row g-4">

            @foreach($classAnalytics as $item)

            <div class="col-lg-4">

                <div class="card dashboard-hover border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="fw-bold">

                            {{ $item['classroom']->name }}

                        </h5>

                        <hr>

                        <div class="mb-2">

                            <strong>

                                Rata-rata

                            </strong>

                            {{ $item['average'] }}

                        </div>

                        <div class="progress mb-3">

                            <div

                                class="progress-bar bg-{{ $item['color'] }}"

                                style="width:{{ $item['average'] }}%">

                            </div>

                        </div>

                        <div class="small mb-2">

                            Peserta :

                            <strong>

                                {{ $item['participant'] }}

                            </strong>

                        </div>

                        <div class="small mb-2">

                            Nilai Tertinggi :

                            <strong>

                                {{ $item['highest'] }}

                            </strong>

                        </div>

                        <div class="small mb-2">

                            Nilai Terendah :

                            <strong>

                                {{ $item['lowest'] }}

                            </strong>

                        </div>

                        <span class="badge bg-{{ $item['color'] }}">

                            {{ $item['status'] }}

                        </span>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

<!-- Analisis per Siswa -->
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">

        <h5 class="fw-bold mb-0">

            <i class="bi bi-person-lines-fill me-2"></i>

            Analisis Per Siswa

        </h5>

    </div>

    <div class="table-responsive">

        <table class="table align-middle mb-0">

            <thead>

                <tr>

                    <th>Ranking</th>

                    <th>Nama</th>

                    <th>Kelas</th>

                    <th>Quiz</th>

                    <th>Rata-rata</th>

                    <th>Tertinggi</th>

                    <th>Terendah</th>

                    <th></th>

                </tr>

            </thead>

            <tbody>

                @foreach($studentAnalytics as $item)

                <tr>

                    <td>

                        #{{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $item['student']->user->name }}

                    </td>

                    <td>

                        {{ $item['student']->classroom->name }}

                    </td>

                    <td>

                        {{ $item['totalQuiz'] }}

                    </td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $item['average'] }}

                        </span>

                    </td>

                    <td class="text-success">

                        {{ $item['highest'] }}

                    </td>

                    <td class="text-danger">

                        {{ $item['lowest'] }}

                    </td>

                    <td>

                        <button

                            class="btn btn-outline-primary btn-sm"

                            data-bs-toggle="modal"

                            data-bs-target="#student{{ $loop->iteration }}">

                            Detail

                        </button>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<!-- modal analisis siswa -->
@foreach($studentAnalytics as $item)

<div
    class="modal fade"
    id="student{{ $loop->iteration }}"
    tabindex="-1">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    {{ $item['student']->user->name }}

                </h5>

                <button
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <div class="row text-center mb-4">

                    <div class="col">

                        <h2>

                            {{ $item['average'] }}

                        </h2>

                        <small>Rata-rata</small>

                    </div>

                    <div class="col">

                        <h2 class="text-success">

                            {{ $item['highest'] }}

                        </h2>

                        <small>Tertinggi</small>

                    </div>

                    <div class="col">

                        <h2 class="text-danger">

                            {{ $item['lowest'] }}

                        </h2>

                        <small>Terendah</small>

                    </div>

                </div>

                <table class="table">

                    <thead>

                        <tr>

                            <th>Quiz</th>

                            <th>Nilai</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($item['history'] as $quiz)

                        <tr>

                            <td>

                                {{ $quiz->quiz->title }}

                            </td>

                            <td>

                                {{ $quiz->score }}

                            </td>

                            <td>

                                <span class="badge bg-success">

                                    {{ ucfirst($quiz->status) }}

                                </span>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endforeach

<!-- analisis perkembangan -->
<div class="row g-4 mt-1">

    <!-- Top siswa -->
    <div class="col-lg-6">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-trophy-fill text-warning me-2"></i>

                    Top 5 Siswa Terbaik

                </h5>

            </div>

            <div class="card-body py-3">

                @foreach($topStudents as $item)

                <div class="d-flex align-items-center mb-3 dashboard-hover">

                    <div
                        class="rounded-circle bg-success text-white fw-bold d-flex justify-content-center align-items-center me-3"
                        style="width:42px;height:42px;flex-shrink:0;">

                        <i class="bi bi-arrow-up"></i>

                    </div>

                    <div class="flex-grow-1">

                        <div class="fw-semibold">

                            {{ $item['student']->user->name }}

                        </div>

                        <small class="text-muted">

                            {{ $item['student']->classroom->name }}

                        </small>

                    </div>

                    <span class="badge bg-success rounded-pill px-3 py-2">

                        {{ $item['average'] }}

                    </span>

                </div>

                @endforeach

            </div>

        </div>

    </div>

    <!-- Pendampingan -->
    <div class="col-lg-6">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>

                    Memerlukan Pendampingan

                </h5>

            </div>

            <div class="card-body py-3">

                @forelse($needAttention as $item)

                <div class="d-flex align-items-center mb-3 dashboard-hover">

                    <div
                        class="rounded-circle bg-danger text-white fw-bold d-flex justify-content-center align-items-center me-3"
                        style="width:42px;height:42px;flex-shrink:0;">

                        <i class="bi bi-exclamation-lg"></i>

                    </div>

                    <div class="flex-grow-1">

                        <div class="fw-semibold">

                            {{ $item['student']->user->name }}

                        </div>

                        <small class="text-muted">

                            {{ $item['student']->classroom->name }}

                        </small>

                    </div>

                    <span class="badge bg-danger rounded-pill px-3 py-2">

                        {{ $item['average'] }}

                    </span>

                </div>

                @empty

                <div class="text-center py-5 text-success">

                    <i class="bi bi-check-circle-fill fs-1"></i>

                    <p class="mt-3 mb-0">

                        Tidak ada siswa yang memerlukan pendampingan.

                    </p>

                </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

<!-- ranking kelas -->
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">

        <h5 class="fw-bold mb-0">

            🏫 Ranking Kelas

        </h5>

    </div>

    <div class="table-responsive">

        <table class="table align-middle mb-0">

            <thead>

                <tr>

                    <th>Peringkat</th>

                    <th>Kelas</th>

                    <th>Rata-rata</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @foreach($classRanking as $item)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $item['classroom']->name }}

                    </td>

                    <td>

                        {{ $item['average'] }}

                    </td>

                    <td>

                        <span class="badge bg-{{ $item['color'] }}">

                            {{ $item['status'] }}

                        </span>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('scoreChart');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: @json(array_keys($distribution)),

            datasets: [{

                label: 'Jumlah Siswa',

                data: @json(array_values($distribution)),

                backgroundColor: [
                    '#60a5fa',
                    '#60a5fa',
                    '#60a5fa',
                    '#60a5fa',
                    '#60a5fa'
                ],

                borderRadius: 12,

                borderSkipped: false,

                hoverBackgroundColor: '#1d4ed8'

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            animation: {

                duration: 1200,

                easing: 'easeOutQuart'

            },

            interaction: {

                intersect: false,

                mode: 'index'

            },

            plugins: {

                legend: {

                    display: false

                },

                tooltip: {

                    backgroundColor: '#1e293b',

                    titleColor: '#fff',

                    bodyColor: '#fff',

                    cornerRadius: 12,

                    padding: 12,

                    displayColors: false

                }

            },

            scales: {

                x: {

                    grid: {

                        display: false

                    }

                },

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    },

                    grid: {

                        color: 'rgba(0,0,0,.05)'

                    }

                }

            }

        }

    });
</script>
@endpush