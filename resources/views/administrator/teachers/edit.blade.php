@extends('layouts.app')

@section('page-title', 'Edit Guru')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Edit Guru</h2>
    <p class="text-muted">Perbarui data guru.</p>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('administrator.teachers.update', $teacher) }}" method="POST">
            @csrf
            @method('PUT')

            @include('administrator.teachers._form')
        </form>
    </div>
</div>
@endsection