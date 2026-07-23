@extends('layouts.app')

@section('page-title', 'Edit Soal')

@section('header')
<div class="mb-4">
    <h2 class="fw-bold">Edit Soal</h2>
    <p class="text-muted mb-0">Perbarui soal pada kategori <strong>{{ $category->name }}</strong></p>
</div>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.questions.update', $question) }}" method="POST">
            @csrf
            @method('PUT')

            @include('guru.questions._form')
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function refresh() {
            document.querySelectorAll('.answer-card').forEach(card => card.classList.remove('active'));

            document.querySelectorAll('.answer-radio').forEach(radio => {
                if (radio.checked) {
                    radio.closest('.answer-card').classList.add('active');
                }
            });
        }

        refresh();

        document.querySelectorAll('.answer-radio').forEach(radio => {
            radio.addEventListener('change', refresh);
        });
    });
</script>
@endpush