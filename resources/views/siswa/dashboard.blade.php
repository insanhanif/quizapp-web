@extends('layouts.app')

@section('page-title','Dashboard')

@section('header')

<div>

    <h2 class="fw-bold">
        Dashboard
    </h2>

</div>

@endsection

@section('content')

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4 dashboard-hover">

        <div class="d-flex align-items-center justify-content-between">

            <div>

                <h3 class="fw-bold mb-2">
                    Halo,
                    {{ auth()->user()->name }}
                    👋
                </h3>

                <p class="text-muted mb-0">
                    Selamat datang kembali di
                    <strong>Quizify</strong>.
                    Kerjakan kuis yang telah diberikan guru sesuai jadwal yang ditentukan.
                </p>

            </div>

            <div class="display-3">
                🎓
            </div>

        </div>

    </div>

</div>

<div class="row g-4">

    <x-ui.stat-card
        title="Total Quiz"
        :value="$totalQuiz"
        icon="bi-journal-text"
        color="primary" />

    <x-ui.stat-card
        title="Belum Dikerjakan"
        :value="$pendingQuiz"
        icon="bi-hourglass-split"
        color="warning" />

    <x-ui.stat-card
        title="Sudah Selesai"
        :value="$completedQuiz"
        icon="bi-check-circle"
        color="success" />

    <x-ui.stat-card
        title="Rata-rata Nilai"
        :value="$averageScore"
        icon="bi-graph-up-arrow"
        color="info" />

</div>

@endsection