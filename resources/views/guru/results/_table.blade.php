<div class="table-responsive">

    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Quiz</th>
                <th>Mapel</th>
                <th>Peserta</th>
                <th>Rata-rata</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($quizzes as $quiz)
            <tr>
                <td>
                    {{ $loop->iteration + ($quizzes->firstItem()-1) }}
                </td>
                <td>
                    {{ $quiz->title }}
                </td>
                <td>
                    {{ $quiz->subject->name }}
                </td>
                <td>
                    {{ $quiz->total_participant }}
                </td>
                <td>
                    {{ number_format($quiz->average_score ?? 0,1) }}
                </td>
                <td>
                    <a
                        href="{{ route('guru.results.show',$quiz) }}"
                        class="btn btn-primary btn-sm">
                        Lihat
                    </a>
                </td>
            </tr>

            @empty

            <tr>
                <td
                    colspan="6"
                    class="text-center py-5">
                    Belum ada data hasil.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $quizzes->links() }}
</div>