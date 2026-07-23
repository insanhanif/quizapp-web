@foreach($teachers as $teacher)
<div
    class="modal fade"
    id="detailTeacher{{ $teacher->id }}"
    tabindex="-1"
    aria-labelledby="detailTeacherLabel{{ $teacher->id }}"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailTeacherLabel{{ $teacher->id }}">
                    <i class="bi bi-person-vcard me-2"></i>
                    Detail Guru
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="180">Nama</th>
                        <td>{{ $teacher->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $teacher->user->email }}</td>
                    </tr>
                    <tr>
                        <th>NIP</th>
                        <td>{{ $teacher->nip }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $teacher->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor HP</th>
                        <td>{{ $teacher->phone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $teacher->address ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>
                            @forelse($teacher->subjects as $subject)
                            <span class="badge bg-primary me-1">{{ $subject->name }}</span>
                            @empty
                            <span class="text-muted">-</span>
                            @endforelse
                        </td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach