@foreach($classrooms as $classroom)
<div
    class="modal fade"
    id="detailClassroom{{ $classroom->id }}"
    tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-building me-2"></i>
                    Detail Kelas
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="180">Nama Kelas</th>
                        <td>{{ $classroom->name }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Ajaran</th>
                        <td>{{ $classroom->academic_year }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Siswa</th>
                        <td>
                            <span class="badge bg-primary">
                                {{ $classroom->students_count }} Siswa
                            </span>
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