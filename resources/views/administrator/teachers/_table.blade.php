<div class="table-responsive teacher-table">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="60">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>NIP</th>
                <th>Mata Pelajaran</th>
                <th class="text-center" width="170">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($teachers as $teacher)
            <tr>
                <td>{{ $teachers->firstItem() + $loop->index }}</td>
                <td>{{ $teacher->user->name }}</td>
                <td>{{ $teacher->user->email }}</td>
                <td>{{ $teacher->nip }}</td>
                <td>
                    @forelse($teacher->subjects as $subject)
                    <span class="badge bg-primary me-1 mb-1">{{ $subject->name }}</span>
                    @empty
                    -
                    @endforelse
                </td>
                <td>
                    <div class="d-flex justify-content-center gap-2">
                        {{-- Detail --}}
                        <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#detailTeacher{{ $teacher->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        {{-- Edit --}}
                        <a
                            href="{{ route('administrator.teachers.edit', $teacher) }}"
                            class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Delete --}}
                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteTeacher{{ $teacher->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    Belum ada data guru.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $teachers->links() }}
</div>