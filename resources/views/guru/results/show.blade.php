@extends('layouts.app')

@section('page-title','Hasil Quiz')

@section('header')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <a
            href="{{ route('guru.results.index') }}"
            class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>

        <h2 class="fw-bold mb-1">
            {{ $quiz->title }}
        </h2>

        <p class="text-muted mb-0">
            {{ $quiz->subject->name }}
        </p>
    </div>

    <div>
        <x-ui.export-dropdown
            excelRoute="guru.results.export.excel"
            pdfRoute="guru.results.export.pdf"
            :routeParams="[$quiz]" />
    </div>
</div>

@endsection

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form
            method="GET"
            class="row g-3 mb-4">
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari siswa..."
                    value="{{ $search }}">
            </div>

            <div class="col-auto">
                <button class="btn btn-primary">
                    Cari
                </button>
            </div>
        </form>

        @include('guru.results._table_student')

    </div>
</div>

@endsection