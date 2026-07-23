<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Kategori</th>
                <th>Mata Pelajaran</th>
                <th width="150">Jumlah Soal</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $loop->iteration + ($categories->firstItem() - 1) }}</td>
                <td>{{ $category->name }}</td>
                <td><span class="badge bg-primary">{{ $category->subject->name }}</span></td>
                <td><span class="badge bg-success">{{ $category->questions_count }} Soal</span></td>
                <td>
                    <a href="{{ route('guru.questions.show', $category) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-journal-text me-1"></i>
                        Kelola Soal
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-5 text-muted">Belum ada kategori soal.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $categories->links() }}</div>