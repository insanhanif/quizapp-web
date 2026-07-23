<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th width="60">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th width="170" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
            <tr>
                <td>{{ $students->firstItem() + $loop->index }}</td>
                <td>{{ $student->user->name }}</td>
                <td>{{ $student->user->email }}</td>
                <td>{{ $student->nis }}</td>
                <td>{{ $student->classroom->name }}</td>
                <td>
                    <div class="d-flex justify-content-center gap-2">
                        {{-- Detail --}}
                        <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#detailStudent{{ $student->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        {{-- Edit --}}
                        <a
                            href="{{ route('administrator.students.edit', $student) }}"
                            class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Delete --}}
                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteStudent{{ $student->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    Belum ada data siswa.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $students->links() }}
</div>