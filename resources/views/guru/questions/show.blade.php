@extends('layouts.app')

@section('page-title', 'Kelola Soal')

@section('header')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <a href="{{ route('guru.questions.index') }}" class="btn btn-outline-secondary rounded-pill mb-4">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>

        <h2 class="fw-bold">Kelola Soal</h2>
        <p class="text-muted mb-0">Kelola seluruh soal pada kategori <strong>{{ $category->name }}</strong>.</p>
    </div>

    <a href="{{ route('guru.questions.create', $category) }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Soal
    </a>
</div>
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4 dashboard-hover">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Kategori</small>
                <h4 class="fw-bold mt-2 mb-0">{{ $category->name }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4 dashboard-hover">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Mata Pelajaran</small>
                <h4 class="fw-bold mt-2 mb-0">{{ $category->subject->name }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4 dashboard-hover">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Jumlah Soal</small>
                <h4 class="fw-bold mt-2 mb-0">{{ $questions->total() }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($questions->count())
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Pertanyaan</th>
                        <th width="120">Bobot</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($questions as $item)
                    <tr>
                        <td>{{ $loop->iteration + $questions->firstItem() - 1 }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->question, 80) }}</td>
                        <td>{{ $item->score }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailQuestion{{ $item->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <a href="{{ route('guru.questions.edit', $item) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteQuestion{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $questions->links() }}
        @else
        <div class="text-center py-5">
            <i class="bi bi-journal-x display-5 text-secondary"></i>
            <h5 class="mt-3">Belum Ada Soal</h5>
            <p class="text-muted">Tambahkan soal pertama untuk kategori ini.</p>
        </div>
        @endif
    </div>
</div>

@include('guru.questions._detail-modal')
@include('guru.questions._delete-modal')
@endsection