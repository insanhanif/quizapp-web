@foreach($subjects as $subject)
<div
    class="modal fade"
    id="detailSubject{{ $subject->id }}"
    tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-book me-2"></i>
                    Detail Mata Pelajaran
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="180">Nama</th>
                        <td>{{ $subject->name }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $subject->description ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Guru</th>
                        <td>
                            <span class="badge bg-primary">
                                {{ $subject->teachers_count }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Kategori Soal</th>
                        <td>
                            <span class="badge bg-success">
                                {{ $subject->question_categories_count }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Quiz</th>
                        <td>
                            <span class="badge bg-warning text-dark">
                                {{ $subject->quizzes_count }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach