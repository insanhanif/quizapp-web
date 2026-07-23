@foreach($quizzes as $quiz)
<div class="modal fade" id="deleteQuiz{{ $quiz->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if($quiz->attempts_count > 0)
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Kuis ini sudah pernah dikerjakan oleh <strong>{{ $quiz->attempts_count }}</strong> peserta sehingga tidak dapat dihapus.
                </div>
                @else
                <p>Apakah Anda yakin ingin menghapus kuis berikut?</p>
                @endif

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="160">Judul</th>
                        <td>{{ $quiz->title }}</td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $quiz->subject->name }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Soal</th>
                        <td>{{ $quiz->questions->count() }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Kelas</th>
                        <td>{{ $quiz->classrooms->count() }}</td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                @if($quiz->attempts_count == 0)
                <form action="{{ route('guru.quizzes.destroy', $quiz) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach