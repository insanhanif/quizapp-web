@foreach($quizzes as $quiz)
<div class="modal fade" id="detailQuiz{{ $quiz->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-journal-check me-2"></i>
                    Detail Kuis
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="180">Judul Kuis</th>
                        <td>{{ $quiz->title }}</td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $quiz->subject->name }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Kelas</th>
                        <td><span class="badge bg-primary">{{ $quiz->classrooms->count() }} Kelas</span></td>
                    </tr>
                    <tr>
                        <th>Jumlah Soal</th>
                        <td><span class="badge bg-success">{{ $quiz->questions->count() }} Soal</span></td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $quiz->duration }} Menit</td>
                    </tr>
                    <tr>
                        <th>Waktu Mulai</th>
                        <td>{{ optional($quiz->start_time)->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Waktu Selesai</th>
                        <td>{{ optional($quiz->end_time)->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($quiz->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                            @elseif($quiz->status == 'draft')
                            <span class="badge bg-secondary">Draft</span>
                            @else
                            <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $quiz->description ?: '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach