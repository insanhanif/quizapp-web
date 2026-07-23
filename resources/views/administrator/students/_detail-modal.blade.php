@foreach($students as $student)
<div
    class="modal fade"
    id="detailStudent{{ $student->id }}"
    tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-vcard me-2"></i>
                    Detail Siswa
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
                        <td>{{ $student->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $student->user->email }}</td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td>{{ $student->nis }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $student->classroom->name }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Nomor HP</th>
                        <td>{{ $student->phone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $student->address ?: '-' }}</td>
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