@extends('layouts.app')

@section('page-title', 'Kelola Mata Pelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Kelola Mata Pelajaran</h2>
        <p class="text-muted">Kelola seluruh mata pelajaran pada sistem.</p>
    </div>

    <a href="{{ route('administrator.subjects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Mata Pelajaran
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row mb-4">
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama atau deskripsi..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-auto">
                <button class="btn btn-outline-primary">
                    <i class="bi bi-search"></i>
                    Cari
                </button>
            </div>
        </form>

        @include('administrator.subjects._table')
    </div>
</div>

@include('administrator.subjects._detail-modal')
@include('administrator.subjects._delete-modal')
@endsection