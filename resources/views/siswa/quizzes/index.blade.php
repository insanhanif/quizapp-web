@extends('layouts.app')

@section('page-title','Kuis Saya')

@section('header')
<div>
    <h2 class="fw-bold">
        Kuis Saya
    </h2>

    <p class="text-muted mb-0">
        Daftar kuis yang dapat Anda kerjakan.
    </p>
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
                    placeholder="Cari quiz..."
                    value="{{ $search }}">
            </div>

            <div class="col-auto">
                <button class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>
                    Cari
                </button>
            </div>

        </form>

        @include('siswa.quizzes._table')

    </div>
</div>

@endsection