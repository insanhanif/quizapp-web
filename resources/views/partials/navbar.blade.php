<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container-fluid">
        {{-- Mobile Sidebar Button --}}
        <button id="sidebarToggle" class="btn btn-light d-lg-none me-2">
            <i class="bi bi-list fs-3"></i>
        </button>

        {{-- Page Title --}}
        <div>
            <h5 class="mb-0 fw-semibold">
                @yield('page-title', 'Dashboard')
            </h5>
        </div>

        <div class="ms-auto d-flex align-items-center gap-3">
            {{-- Notification --}}
            <button class="btn btn-light position-relative rounded-circle">
                <i class="bi bi-bell"></i>
                {{-- Aktifkan jika ada notifikasi --}}
                {{-- <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    3
                </span> --}}
            </button>

            {{-- User Dropdown --}}
            <div class="dropdown user-dropdown">
                <button class="btn btn-light user-btn dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center" style="width:36px; height:36px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="text-start d-none d-md-block">
                        <div class="fw-semibold">
                            {{ auth()->user()->name }}
                        </div>
                        <small class="text-muted text-capitalize">
                            {{ auth()->user()->role }}
                        </small>
                    </div>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 user-menu">
                    <li>
                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                            <i class="bi bi-person me-2"></i> Informasi Akun
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>