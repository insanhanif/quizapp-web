<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Judul</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Periode</th>
                <th width="170">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($quizzes as $quiz)
            <tr>
                <td>{{ $loop->iteration + ($quizzes->firstItem() - 1) }}</td>
                <td>{{ $quiz->title }}</td>
                <td><span class="badge bg-primary">{{ $quiz->subject->name }}</span></td>
                <td><span class="badge bg-secondary">{{ $quiz->classrooms->count() }} Kelas</span></td>
                <td>
                    @if($quiz->status == 'aktif')
                    <span class="badge bg-success">Aktif</span>
                    @elseif($quiz->status == 'draft')
                    <span class="badge bg-secondary">Draft</span>
                    @else
                    <span class="badge bg-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    {{ optional($quiz->start_time)->format('d M Y') }}
                    <br>
                    <small class="text-muted">s/d {{ optional($quiz->end_time)->format('d M Y') }}</small>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailQuiz{{ $quiz->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        <a href="{{ route('guru.quizzes.edit', $quiz) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <a href="{{ route('guru.quizzes.questions', $quiz) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-journal-text"></i>
                        </a>

                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteQuiz{{ $quiz->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">Belum ada kuis.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $quizzes->links() }}</div>