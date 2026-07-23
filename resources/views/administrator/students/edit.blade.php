@extends('layouts.app')

@section('page-title', 'Edit Siswa')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Edit Siswa</h2>
    <p class="text-muted">Perbarui data siswa.</p>
</div>

<div class="card">
    <div class="card-body">
        <form
            action="{{ route('administrator.students.update', $student) }}"
            method="POST">
            @csrf
            @method('PUT')

            @include('administrator.students._form')
        </form>
    </div>
</div>
@endsection