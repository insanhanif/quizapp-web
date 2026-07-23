@foreach($teachers as $teacher)
<div
    class="modal fade"
    id="deleteTeacher{{ $teacher->id }}"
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
                <p>Apakah Anda yakin ingin menghapus guru berikut?</p>

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="100">Nama</th>
                        <td>{{ $teacher->user->name }}</td>
                    </tr>
                    <tr>
                        <th>NIP</th>
                        <td>{{ $teacher->nip }}</td>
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

                <form action="{{ route('administrator.teachers.destroy', $teacher) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach