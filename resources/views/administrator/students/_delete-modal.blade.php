@foreach($students as $student)
<div
    class="modal fade"
    id="deleteStudent{{ $student->id }}"
    tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>
                    Apakah Anda yakin ingin menghapus siswa berikut?
                </p>

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="120">Nama</th>
                        <td>{{ $student->user->name }}</td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td>{{ $student->nis }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $student->classroom->name }}</td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <form
                    action="{{ route('administrator.students.destroy', $student) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach