@extends('layouts.app')

@section('page-title','Hasil Quiz')

@section('header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">
            Hasil Quiz
        </h2>

        <p class="text-muted mb-0">
            Rekap hasil seluruh quiz.
        </p>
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
                    placeholder="Cari quiz..."
                    value="{{ $search }}">
            </div>

            <div class="col-auto">
                <button
                    class="btn btn-primary">
                    Cari
                </button>
            </div>
        </form>
        @include('guru.results._table')
    </div>
</div>

@endsection