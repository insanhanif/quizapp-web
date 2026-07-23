@extends('layouts.app')

@section('page-title', 'Kelola Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Kelola Siswa</h2>
        <p class="text-muted">Kelola seluruh data siswa yang terdaftar pada sistem.</p>
    </div>

    <div class="d-flex gap-2 pe-2">
        <x-ui.export-dropdown
            excelRoute="administrator.students.export.excel"
            pdfRoute="administrator.students.export.pdf" />

        <a
            href="{{ route('administrator.students.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Siswa
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row mb-4">
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama, email atau NIS..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-auto">
                <button class="btn btn-outline-primary">
                    <i class="bi bi-search"></i>
                    Cari
                </button>
            </div>
        </form>

        @include('administrator.students._table')
    </div>
</div>

@include('administrator.students._detail-modal')
@include('administrator.students._delete-modal')
@endsection