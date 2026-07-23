<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-circle me-2 text-primary"></i> Informasi Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                {{-- Avatar --}}
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center shadow" style="width:80px; height:80px; font-size:2rem;">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold mt-3 mb-1">
                        {{ auth()->user()->name }}
                    </h5>
                    <span class="badge bg-primary text-capitalize">
                        {{ auth()->user()->role }}
                    </span>
                </div>

                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th width="35%">Nama</th>
                            <td>{{ auth()->user()->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ auth()->user()->email }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td class="text-capitalize">{{ auth()->user()->role }}</td>
                        </tr>

                        {{-- GURU --}}
                        @if(auth()->user()->role == 'guru')
                        <tr>
                            <th>NIP</th>
                            <td>{{ auth()->user()->teacher->nip }}</td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td>{{ auth()->user()->teacher->subjects->pluck('name')->join(', ') }}</td>
                        </tr>
                        @endif

                        {{-- SISWA --}}
                        @if(auth()->user()->role == 'siswa')
                        <tr>
                            <th>NIS</th>
                            <td>{{ auth()->user()->student->nis }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ auth()->user()->student->classroom->name }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="modal-footer border-0">
                <button class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>