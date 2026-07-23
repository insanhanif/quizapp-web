@extends('layouts.app')

@section('page-title', 'Kategori Soal')

@section('header')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="fw-bold">Kategori Soal</h2>
        <p class="text-muted mb-0">Kelola kategori soal berdasarkan mata pelajaran yang diampu.</p>
    </div>

    <a href="{{ route('guru.question-categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Kategori
    </a>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.question-categories.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Cari nama kategori atau mata pelajaran...">
            </div>

            <div class="col-auto">
                <button class="btn btn-outline-primary">
                    <i class="bi bi-search"></i>
                    Cari
                </button>
            </div>
        </form>

        @include('guru.question-categories._table')
    </div>
</div>
@endsection