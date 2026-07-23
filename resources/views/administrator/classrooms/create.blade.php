@extends('layouts.app')

@section('page-title', 'Tambah Kelas')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Tambah Kelas</h2>
    <p class="text-muted">Tambahkan data kelas baru.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form
            action="{{ route('administrator.classrooms.store') }}"
            method="POST">
            @csrf
            @include('administrator.classrooms._form')
        </form>
    </div>
</div>
@endsection