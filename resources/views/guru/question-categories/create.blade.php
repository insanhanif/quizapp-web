@extends('layouts.app')

@section('page-title', 'Tambah Kategori Soal')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Tambah Kategori Soal</h2>
    <p class="text-muted mb-0">Tambahkan kategori soal baru.</p>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.question-categories.store') }}" method="POST">
            @csrf
            @include('guru.question-categories._form')
        </form>
    </div>
</div>
@endsection