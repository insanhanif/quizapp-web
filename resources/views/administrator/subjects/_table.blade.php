<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="60">No</th>
                <th>Nama</th>
                <th>Guru</th>
                <th>Kategori</th>
                <th>Quiz</th>
                <th width="170" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($subjects as $subject)
            <tr>
                <td>{{ $subjects->firstItem() + $loop->index }}</td>
                <td>{{ $subject->name }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $subject->teachers_count }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-success">
                        {{ $subject->question_categories_count }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-warning text-dark">
                        {{ $subject->quizzes_count }}
                    </span>
                </td>
                <td>
                    <div class="d-flex justify-content-center gap-2">
                        <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#detailSubject{{ $subject->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        <a
                            href="{{ route('administrator.subjects.edit', $subject) }}"
                            class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteSubject{{ $subject->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    Belum ada data mata pelajaran.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $subjects->links() }}
</div>