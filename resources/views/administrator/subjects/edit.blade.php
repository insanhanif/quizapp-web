@extends('layouts.app')

@section('page-title', 'Edit Mata Pelajaran')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Edit Mata Pelajaran</h2>
    <p class="text-muted">Perbarui data mata pelajaran.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('administrator.subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            @include('administrator.subjects._form')
        </form>
    </div>
</div>
@endsection