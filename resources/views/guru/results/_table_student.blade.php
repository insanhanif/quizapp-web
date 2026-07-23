<div class="table-responsive">

    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Attempt</th>
                <th>Nilai</th>
                <th>Warning</th>
                <th>Durasi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($attempts as $attempt)
            <tr>
                <td>
                    {{ $loop->iteration + ($attempts->firstItem()-1) }}
                </td>
                <td>
                    {{ $attempt->student->user->name }}
                </td>
                <td>
                    {{ $attempt->student->classroom->name }}
                </td>
                <td>
                    {{ $attempt->attempt_number }}x
                </td>
                <td>
                    <span class="badge bg-success">
                        {{ $attempt->score }}
                    </span>
                </td>
                <td>
                    {{ $attempt->warning_count }}
                </td>
                <td>
                    {{ $attempt->started_at->diff($attempt->submitted_at)->format('%i Menit %s Detik') }}
                </td>
                <td>
                    <a
                        href="{{ route('guru.results.detail',$attempt) }}"
                        class="btn btn-primary btn-sm">
                        <i class="bi bi-eye"></i>
                        Detail
                    </a>
                </td>
            </tr>

            @empty

            <tr>
                <td
                    colspan="7"
                    class="text-center py-5">
                    Belum ada peserta.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $attempts->links() }}
</div>