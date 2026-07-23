@foreach($questions as $question)
<div class="modal fade" id="detailQuestion{{ $question->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-patch-question me-2"></i>
                    Detail Soal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="180">Kategori</th>
                        <td>{{ $question->category->name }}</td>
                    </tr>
                    <tr>
                        <th>Bobot Nilai</th>
                        <td><span class="badge bg-primary">{{ $question->score }}</span></td>
                    </tr>
                    <tr>
                        <th>Pertanyaan</th>
                        <td>{!! nl2br(e($question->question)) !!}</td>
                    </tr>
                </table>

                <hr>

                <h6 class="fw-bold mb-3">Pilihan Jawaban</h6>

                @foreach($question->options as $option)
                <div class="d-flex align-items-start mb-2">
                    <span class="badge bg-secondary me-3">{{ $option->option_label }}</span>
                    <div class="flex-grow-1">{{ $option->option_text }}</div>

                    @if($option->is_correct)
                    <span class="badge bg-success">Jawaban Benar</span>
                    @endif
                </div>
                @endforeach

                <hr>

                <h6 class="fw-bold">Pembahasan</h6>
                <p class="mb-0">{{ $question->discussion ?: '-' }}</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach