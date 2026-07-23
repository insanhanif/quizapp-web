@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted mb-0">
        Selamat datang kembali, {{ auth()->user()->name }} 👋
        Kelola bank soal, kuis, dan pantau hasil pembelajaran melalui dashboard guru.
    </p>
</div>
@endsection

@section('content')
<div class="row g-4">
    <x-ui.stat-card
        title="Kategori Soal"
        :value="$categoryCount"
        icon="bi-tags"
        color="primary" />

    <x-ui.stat-card
        title="Bank Soal"
        :value="$questionCount"
        icon="bi-journal-text"
        color="success" />
        
    <x-ui.stat-card
        title="Kuis"
        :value="$quizCount"
        icon="bi-ui-checks-grid"
        color="warning" />
    <x-ui.stat-card
    
        title="Hasil Kuis"
        :value="$resultCount"
        icon="bi-bar-chart"
        color="danger" />
</div>
@endsection