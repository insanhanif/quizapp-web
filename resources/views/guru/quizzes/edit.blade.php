@extends('layouts.app')

@section('page-title', 'Edit Quiz')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Edit Quiz</h2>
    <p class="text-muted mb-0">Perbarui informasi quiz.</p>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.quizzes.update', $quiz) }}" method="POST">
            @csrf
            @method('PUT')

            @include('guru.quizzes._form')
        </form>
    </div>
</div>
@endsection