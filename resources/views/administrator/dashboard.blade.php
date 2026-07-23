@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted mb-0">
        Selamat datang kembali,
        {{ auth()->user()->name }} 👋
        Kelola seluruh data Quizify melalui dashboard administrator.
    </p>
</div>
@endsection

@section('content')
<div class="row g-4">
    <x-ui.stat-card
        title="Guru"
        :value="$teacherCount"
        icon="bi-person-workspace"
        color="primary" />

    <x-ui.stat-card
        title="Siswa"
        :value="$studentCount"
        icon="bi-mortarboard"
        color="success" />

    <x-ui.stat-card
        title="Kelas"
        :value="$classroomCount"
        icon="bi-building"
        color="warning" />

    <x-ui.stat-card
        title="Mata Pelajaran"
        :value="$subjectCount"
        icon="bi-book"
        color="danger" />
</div>
@endsection