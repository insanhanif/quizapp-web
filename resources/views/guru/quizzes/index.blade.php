@extends('layouts.app')

@section('page-title', 'Kuis')

@section('header')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="fw-bold">Kelola Kuis</h2>
        <p class="text-muted mb-0">Kelola seluruh kuis yang telah dibuat.</p>
    </div>

    <a href="{{ route('guru.quizzes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Buat Kuis
    </a>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari judul atau mata pelajaran..." value="{{ $search }}">
            </div>

            <div class="col-auto">
                <button class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>
                    Cari
                </button>
            </div>
        </form>

        @include('guru.quizzes._table')
    </div>
</div>

@include('guru.quizzes._detail-modal')
@include('guru.quizzes._delete-modal')
@endsection