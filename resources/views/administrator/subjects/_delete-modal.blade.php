@foreach($subjects as $subject)
<div
    class="modal fade"
    id="deleteSubject{{ $subject->id }}"
    tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash me-2"></i>
                    Hapus Mata Pelajaran
                </h5>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if(
                $subject->teachers_count > 0 ||
                $subject->question_categories_count > 0 ||
                $subject->quizzes_count > 0
                )
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Mata pelajaran ini masih digunakan sehingga tidak dapat dihapus.
                </div>
                @else
                <p>
                    Apakah Anda yakin ingin menghapus mata pelajaran berikut?
                </p>
                @endif

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="170">Nama</th>
                        <td>{{ $subject->name }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $subject->description ?: '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                @if(
                $subject->teachers_count == 0 &&
                $subject->question_categories_count == 0 &&
                $subject->quizzes_count == 0
                )
                <form
                    action="{{ route('administrator.subjects.destroy', $subject) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach