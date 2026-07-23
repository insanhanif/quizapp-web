@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* ===========================================================
         * AUTO SAVE JAWABAN
         * ===========================================================
         */
        document.querySelectorAll('.answer-radio').forEach(function(radio) {
            radio.addEventListener('change', function() {
                fetch("{{ route('siswa.quizzes.answer', $quizAttempt) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        question_id: this.dataset.question,
                        option_id: this.value
                    })
                });
            });
        });

        /* ===========================================================
         * TIMER
         * ===========================================================
         */
        const timer = document.getElementById('timer');
        const endTime = {{$endTime}}* 1000;

        let warnedTwoMinutes = false;
        let warnedThirtySeconds = false;

        const countdown = setInterval(function() {
            const distance = endTime - Date.now();

            if (distance <= 0) {
                clearInterval(countdown);
                timer.textContent = "00:00:00";

                Swal.fire({
                    icon: 'success',
                    title: 'Waktu Habis!',
                    text: 'Jawaban Anda telah dikumpulkan secara otomatis.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    document.getElementById('auto-submit').submit();
                });

                return;
            }

            const hours = Math.floor(distance / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            /* ==========================================
               WARNA TIMER
            ========================================== */
            timer.classList.remove(
                'timer-warning',
                'timer-critical'
            );

            if (distance <= 120000 && distance > 30000) {
                timer.classList.add('timer-warning');
            }

            if (distance <= 30000) {
                timer.classList.add('timer-critical');
            }

            /* ==========================================
               UPDATE TIMER
            ========================================== */

            timer.textContent =
                String(hours).padStart(2, '0') +
                ':' +
                String(minutes).padStart(2, '0') +
                ':' +
                String(seconds).padStart(2, '0');

            /* ==========================================
            TOAST PENGINGAT
            ========================================== */

            if (distance <= 120000 && !warnedTwoMinutes) {
                warnedTwoMinutes = true;

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Sisa waktu 2 menit',
                    text: 'Silakan periksa kembali jawaban Anda.',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            }

            if (distance <= 30000 && !warnedThirtySeconds) {
                warnedThirtySeconds = true;

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Sisa waktu 30 detik',
                    text: 'Jawaban akan segera dikumpulkan secara otomatis.',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            }
        }, 1000);

        /* ===========================================================
         * INTERNAL NAVIGATION
         * ===========================================================
         */

        let hidden = false;
        let internalNavigation = false;

        document.querySelectorAll('.question-link').forEach(function(link) {
            link.addEventListener('click', function() {
                internalNavigation = true;
            });
        });

        /* ===========================================================
         * ANTI CHEATING
         * ===========================================================
         */

        document.addEventListener('visibilitychange', function() {
            if (document.hidden && !hidden && !internalNavigation) {
                hidden = true;

                fetch("{{ route('siswa.quizzes.warning', $quizAttempt) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.submitted) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Quiz Dihentikan',
                                html: 'Anda telah mencapai <strong>5 kali peringatan</strong>.<br><br>' +
                                    'Quiz telah dikumpulkan secara otomatis.',
                                confirmButtonColor: '#dc3545',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                timer: 2500,
                                timerProgressBar: true
                            }).then(() => {
                                window.location.href = data.redirect;
                            });
                            return;
                        }

                        Swal.fire({
                            icon: 'warning',
                            title: 'Peringatan!',
                            html: 'Anda telah meninggalkan halaman ujian.<br><br>' +
                                '<strong>Peringatan ' + data.warning + ' / 5</strong><br><br>' +
                                'Apabila mencapai <strong>5 peringatan</strong>, quiz akan otomatis dikumpulkan.',
                            confirmButtonText: 'Saya Mengerti',
                            confirmButtonColor: '#ffc107',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });
                    });
            }

            if (!document.hidden) {
                hidden = false;
            }
        });

        /* ===========================================================
         * PREVENT BACK
         * ===========================================================
         */

        history.pushState(null, null, location.href);

        window.onpopstate = function() {
            history.go(1);
        };

        /* ===========================================================
         * DISABLE RIGHT CLICK
         * ===========================================================
         */

        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        /* ===========================================================
         * DISABLE COPY / CUT / PASTE
         * ===========================================================
         */

        document.addEventListener('copy', function(e) {
            e.preventDefault();
        });

        document.addEventListener('cut', function(e) {
            e.preventDefault();
        });

        document.addEventListener('paste', function(e) {
            e.preventDefault();
        });

    });
</script>
@endpush