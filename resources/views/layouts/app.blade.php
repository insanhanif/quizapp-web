<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Quizify') }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body
    data-toast="{{ session('success') ?? session('error') ?? session('warning') ?? session('info') }}"
    data-toast-type="{{ session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : (session('info') ? 'info' : ''))) }}">
    
    <div class="wrapper">
        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Overlay Mobile --}}
        <div class="sidebar-overlay"></div>

        {{-- Main Content --}}
        <div class="main-content">
            {{-- Navbar --}}
            @include('partials.navbar')

            {{-- Page Content --}}
            <main class="container-fluid py-4">
                @yield('header')
                @yield('content')
            </main>

            <footer class="app-footer">
                © {{ date('Y') }} Quizify - Smart Online Quiz Platform
            </footer>
        </div>
    </div>

    @include('partials.profile-modal')
    @stack('scripts')
</body>

</html>