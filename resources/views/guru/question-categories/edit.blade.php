@extends('layouts.app')

@section('page-title', 'Edit Kategori Soal')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Edit Kategori Soal</h2>
    <p class="text-muted mb-0">Perbarui data kategori soal.</p>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.question-categories.update', $questionCategory) }}" method="POST">
            @csrf
            @method('PUT')

            @include('guru.question-categories._form', ['category' => $questionCategory])
        </form>
    </div>
</div>
@endsection