@extends('layouts.app')

@section('page-title', 'Edit Kelas')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Edit Kelas</h2>
    <p class="text-muted">Perbarui data kelas.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form
            action="{{ route('administrator.classrooms.update', $classroom) }}"
            method="POST">
            @csrf
            @method('PUT')

            @include('administrator.classrooms._form')
        </form>
    </div>
</div>
@endsection