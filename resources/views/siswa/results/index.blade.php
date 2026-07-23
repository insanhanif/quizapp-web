@extends('layouts.app')

@section('page-title','Hasil Quiz')

@section('header')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">
            Hasil Quiz Saya
        </h2>

        <p class="text-muted mb-0">
            Riwayat seluruh quiz yang telah Anda kerjakan.
        </p>

    </div>

</div>

@endsection

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <form
            method="GET"
            class="row g-3 mb-4">

            <div class="col-md-5">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari judul quiz..."
                    value="{{ $search }}">

            </div>

            <div class="col-auto">

                <button
                    class="btn btn-primary">

                    <i class="bi bi-search me-2"></i>

                    Cari

                </button>

            </div>

        </form>

        @include('siswa.results._table')

    </div>

</div>

@endsection