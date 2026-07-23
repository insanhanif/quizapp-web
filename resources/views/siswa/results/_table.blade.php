<div class="table-responsive">

    <table class="table align-middle">

        <thead>

            <tr>

                <th width="60">No</th>

                <th>Quiz</th>

                <th>Mata Pelajaran</th>

                <th width="120">Nilai</th>

                <th width="140">Status</th>

                <th width="170">Tanggal</th>

                <th width="120">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($attempts as $attempt)

            <tr>

                <td>
                    {{ $loop->iteration + ($attempts->firstItem() - 1) }}
                </td>

                <td>
                    {{ $attempt->quiz->title }}
                </td>

                <td>
                    <span class="badge bg-primary">
                        {{ $attempt->quiz->subject->name }}
                    </span>
                </td>

                <td>
                    <span class="badge bg-success">
                        {{ $attempt->score }}
                    </span>
                </td>

                <td>
                    <span class="badge bg-success">
                        Selesai
                    </span>
                </td>

                <td>
                    {{ optional($attempt->submitted_at)->format('d M Y H:i') }}
                </td>

                <td>

                    <a
                        href="{{ route('siswa.results.show',$attempt) }}"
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

                    Belum ada hasil quiz.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-3">
    {{ $attempts->links() }}
</div>