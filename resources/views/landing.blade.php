<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizify</title>

    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])
</head>

<body class="landing-page">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-8">
                <div class="landing-card text-center">
                    <img
                        src="{{ asset('assets/images/quizify-logo.png') }}"
                        class="landing-logo mb-4"
                        alt="Quizify">

                    <h1 class="landing-title">
                        Sistem Kuis Online Berbasis Web
                    </h1>

                    <p class="landing-description">
                        Platform evaluasi pembelajaran berbasis web yang membantu guru membuat kuis, mengelola bank soal, dan mengevaluasi hasil belajar siswa secara efisien.
                    </p>

                    <a
                        href="{{ route('login') }}"
                        class="btn btn-primary btn-lg landing-btn">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Login
                    </a>
                </div>

                <p class="text-center text-muted mt-4 mb-0">
                    <br>
                    © {{ date('Y') }} Quizify
                </p>
            </div>
        </div>
    </div>
</body>

</html>