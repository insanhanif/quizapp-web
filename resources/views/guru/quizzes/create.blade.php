@extends('layouts.app')

@section('page-title', 'Buat Kuis')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Buat Kuis</h2>
    <p class="text-muted mb-0">Buat kuis baru untuk peserta didik.</p>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.quizzes.store') }}" method="POST">
            @csrf
            @include('guru.quizzes._form')
        </form>
    </div>
</div>
@endsection