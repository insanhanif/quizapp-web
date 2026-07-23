<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="70">No</th>
                <th>Nama Kelas</th>
                <th>Tahun Ajaran</th>
                <th width="170">Jumlah Siswa</th>
                <th width="170" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($classrooms as $classroom)
            <tr>
                <td>{{ $classrooms->firstItem() + $loop->index }}</td>
                <td>{{ $classroom->name }}</td>
                <td>{{ $classroom->academic_year }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $classroom->students_count }} Siswa
                    </span>
                </td>
                <td>
                    <div class="d-flex justify-content-center gap-2">
                        {{-- Detail --}}
                        <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#detailClassroom{{ $classroom->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        {{-- Edit --}}
                        <a
                            href="{{ route('administrator.classrooms.edit', $classroom) }}"
                            class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Delete --}}
                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteClassroom{{ $classroom->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-5 text-muted">
                    Belum ada data kelas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $classrooms->links() }}
</div>