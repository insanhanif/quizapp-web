<aside class="sidebar">
    {{-- Logo --}}
    <div class="sidebar-brand dashboard-hover">
        <img src="{{ asset('assets/images/quizify-logo.png') }}" alt="Quizify">
        <div>
            <h5>Quizify</h5>
            <small>Online Quiz System</small>
        </div>
    </div>

    {{-- ============================= --}}
    {{-- ADMINISTRATOR --}}
    {{-- ============================= --}}
    @if(auth()->user()->role === 'administrator')
    <span class="sidebar-label">MENU</span>
    <a href="{{ route('administrator.dashboard') }}"
        class="sidebar-link {{ request()->routeIs('administrator.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <span class="sidebar-label mt-4">MASTER DATA</span>
    <a href="{{ route('administrator.teachers.index') }}"
        class="sidebar-link {{ request()->routeIs('administrator.teachers.*') ? 'active' : '' }}">
        <i class="bi bi-person-workspace"></i> Guru
    </a>
    <a href="{{ route('administrator.students.index') }}"
        class="sidebar-link {{ request()->routeIs('administrator.students.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Siswa
    </a>
    <a href="{{ route('administrator.classrooms.index') }}"
        class="sidebar-link {{ request()->routeIs('administrator.classrooms.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Kelas
    </a>
    <a href="{{ route('administrator.subjects.index') }}"
        class="sidebar-link {{ request()->routeIs('administrator.subjects.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Pelajaran
    </a>
    @endif

    {{-- ============================= --}}
    {{-- GURU --}}
    {{-- ============================= --}}
    @if(auth()->user()->role === 'guru')
    <span class="sidebar-label">MENU</span>
    <a href="{{ route('guru.dashboard') }}"
        class="sidebar-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>
    <a href="{{ route('guru.dashboard.analytics') }}"
        class="sidebar-link {{ request()->routeIs('guru.dashboard.analytics') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i> Dashboard Analitik
    </a>

    <span class="sidebar-label mt-4">MANAJEMEN SOAL</span>
    <a href="{{ route('guru.question-categories.index') }}"
        class="sidebar-link {{ request()->routeIs('guru.question-categories.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i> Kategori Soal
    </a>
    <a href="{{ route('guru.questions.index') }}"
        class="sidebar-link {{ request()->routeIs('guru.questions.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i> Bank Soal
    </a>

    <span class="sidebar-label mt-4">MANAJEMEN KUIS</span>
    <a href="{{ route('guru.quizzes.index') }}"
        class="sidebar-link {{ request()->routeIs('guru.quizzes.*') ? 'active' : '' }}">
        <i class="bi bi-patch-question"></i> Kuis
    </a>
    <a href="{{ route('guru.results.index') }}"
        class="sidebar-link {{ request()->routeIs('guru.results.*') ? 'active' : '' }}">
        <i class="bi bi-clipboard-data"></i> Hasil Kuis
    </a>
    @endif

    {{-- ============================= --}}
    {{-- SISWA --}}
    {{-- ============================= --}}
    @if(auth()->user()->role === 'siswa')
    <span class="sidebar-label">MENU</span>
    <a href="{{ route('siswa.dashboard') }}"
        class="sidebar-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <span class="sidebar-label mt-4">KUIS</span>
    <a href="{{ route('siswa.quizzes.index') }}"
        class="sidebar-link {{ request()->routeIs('siswa.quizzes.*') ? 'active' : '' }}">
        <i class="bi bi-patch-question"></i> Kuis Saya
    </a>

    <span class="sidebar-label mt-4">HASIL</span>
    <a href="{{ route('siswa.results.index') }}"
        class="sidebar-link {{ request()->routeIs('siswa.results.*') ? 'active' : '' }}">
        <i class="bi bi-award"></i> Hasil Kuis
    </a>
    @endif
</aside>