@extends('layouts.app')

@section('page-title', 'Kelola Guru')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-lg">
        <h2 class="fw-bold mb-1">Kelola Guru</h2>
        <p class="text-muted mb-0">Kelola seluruh data guru yang terdaftar pada sistem.</p>
    </div>

    <div class="col-lg-auto">
        <div class="d-flex gap-2 flex-wrap">
            <x-ui.export-dropdown
                excelRoute="administrator.teachers.export.excel"
                pdfRoute="administrator.teachers.export.pdf" />

            <a href="{{ route('administrator.teachers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Guru
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="{{ route('administrator.teachers.index') }}" class="row g-3 mb-4">
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama, email atau NIP..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-auto">
                <button class="btn btn-outline-primary">
                    <i class="bi bi-search"></i>
                    Cari
                </button>
            </div>
        </form>

        @include('administrator.teachers._table')
    </div>
</div>

@include('administrator.teachers._detail-modal')
@include('administrator.teachers._delete-modal')
@endsection