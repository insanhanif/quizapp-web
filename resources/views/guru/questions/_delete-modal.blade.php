@foreach($questions as $question)
<div class="modal fade" id="deleteQuestion{{ $question->id }}" tabindex="-1" aria-hidden="true">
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
                <p>Apakah Anda yakin ingin menghapus soal berikut?</p>

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="150">Kategori</th>
                        <td>{{ $question->category->name }}</td>
                    </tr>
                    <tr>
                        <th>Bobot</th>
                        <td>{{ $question->score }}</td>
                    </tr>
                    <tr>
                        <th>Pertanyaan</th>
                        <td>{{ Str::limit($question->question, 100) }}</td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                <form action="{{ route('guru.questions.destroy', $question) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach