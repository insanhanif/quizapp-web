@extends('layouts.app')

@section('page-title', 'Tambah Mata Pelajaran')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Tambah Mata Pelajaran</h2>
    <p class="text-muted">Tambahkan mata pelajaran baru.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('administrator.subjects.store') }}" method="POST">
            @csrf
            @include('administrator.subjects._form')
        </form>
    </div>
</div>
@endsection