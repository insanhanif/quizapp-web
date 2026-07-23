<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Nama Kategori</th>
                <th>Mata Pelajaran</th>
                <th>Deskripsi</th>
                <th class="text-center" width="170">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $loop->iteration + $categories->firstItem() - 1 }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <span class="badge bg-primary">{{ $category->subject->name }}</span>
                </td>
                <td>{{ $category->description ?: '-' }}</td>
                <td class="text-center">
                    <div class="d-flex justify-content-center gap-2 flex-nowrap">
                        <button
                            type="button"
                            class="btn btn-info btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#detailCategory{{ $category->id }}">
                            <i class="bi bi-eye"></i>
                        </button>

                        <a
                            href="{{ route('guru.question-categories.edit', $category) }}"
                            class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <button
                            type="button"
                            class="btn btn-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteCategory{{ $category->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-5 text-muted">
                    Belum ada kategori soal.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach($categories as $category)
@include('guru.question-categories._detail-modal')
@include('guru.question-categories._delete-modal')
@endforeach

<div class="mt-3">
    {{ $categories->links() }}
</div>