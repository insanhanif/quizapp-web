@extends('layouts.app')

@section('page-title', 'Tambah Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Tambah Guru</h2>
        <p class="text-muted mb-0">Tambahkan data guru baru ke dalam sistem.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('administrator.teachers.store') }}" method="POST">
            @csrf
            @include('administrator.teachers._form')
        </form>
    </div>
</div>
@endsection