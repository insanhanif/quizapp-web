<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('page-title') - Quizify</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/quizify.css') }}">
</head>

<body class="quiz-layout">
    <div class="quiz-wrapper">
        {{-- HEADER --}}
        <div class="quiz-header">
            <div>
                <h4 class="fw-bold mb-1">Quizify</h4>
                <small class="text-muted">@yield('quiz-title')</small>
            </div>
            <div class="quiz-timer">
                <i class="bi bi-clock-history me-2"></i>
                <span id="timer">--:--:--</span>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="quiz-content">
            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>

</html>