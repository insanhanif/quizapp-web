@extends('layouts.app')

@section('page-title', 'Tambah Siswa')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Tambah Siswa</h2>
    <p class="text-muted">Tambahkan data siswa baru.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form
            action="{{ route('administrator.students.store') }}"
            method="POST">
            @csrf
            @include('administrator.students._form')
        </form>
    </div>
</div>
@endsection