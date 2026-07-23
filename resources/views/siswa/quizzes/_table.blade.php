<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Quiz</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Periode</th>
                <th>Status</th>
                <th width="150">
                    Aksi
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse($quizzes as $quiz)
            <tr>
                <td>
                    {{ $loop->iteration + ($quizzes->firstItem() - 1) }}
                </td>

                <td>
                    {{ $quiz->title }}
                </td>

                <td>
                    <span class="badge bg-primary">
                        {{ $quiz->subject->name }}
                    </span>
                </td>

                <td>
                    {{ $quiz->teacher->user->name }}
                </td>

                <td>
                    {{ $quiz->start_time->format('d M Y H:i') }}
                    <br>
                    <small class="text-muted">
                        s/d
                        {{ $quiz->end_time->format('d M Y H:i') }}
                    </small>
                </td>

                <td>
                    @if($quiz->status != 'aktif')
                    <span class="badge bg-secondary">
                        Draft
                    </span>
                    @elseif(now()->lt($quiz->start_time))
                    <span class="badge bg-warning text-dark">
                        Belum Dimulai
                    </span>
                    @elseif(now()->between($quiz->start_time, $quiz->end_time))
                    <span class="badge bg-success">
                        Sedang Berlangsung
                    </span>
                    @else
                    <span class="badge bg-danger">
                        Berakhir
                    </span>
                    @endif
                </td>

                <td>
                    <a
                        href="{{ route('siswa.quizzes.show',$quiz) }}"
                        class="btn btn-primary btn-sm">
                        <i class="bi bi-eye me-1"></i>
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td
                    colspan="7"
                    class="text-center py-5 text-muted">
                    Tidak ada quiz.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $quizzes->links() }}
</div>