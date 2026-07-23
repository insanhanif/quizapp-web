@foreach($classrooms as $classroom)
<div
    class="modal fade"
    id="deleteClassroom{{ $classroom->id }}"
    tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if($classroom->students_count > 0)
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Kelas ini masih memiliki
                    <strong>{{ $classroom->students_count }}</strong>
                    siswa sehingga tidak dapat dihapus.
                </div>
                @else
                <p>
                    Apakah Anda yakin ingin menghapus kelas berikut?
                </p>
                @endif

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="150">Nama Kelas</th>
                        <td>{{ $classroom->name }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Ajaran</th>
                        <td>{{ $classroom->academic_year }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Siswa</th>
                        <td>{{ $classroom->students_count }}</td>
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

                @if($classroom->students_count == 0)
                <form
                    action="{{ route('administrator.classrooms.destroy', $classroom) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach