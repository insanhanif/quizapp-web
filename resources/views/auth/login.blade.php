<x-guest-layout>
    <div class="container-fluid auth-wrapper">
        <div class="row min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center">
                <div class="brand-content text-center">
                    <img src="{{ asset('assets/images/quizify-logo.png') }}" class="brand-logo mb-4" alt="Quizify">

                    <h1 class="display-5 fw-bold mb-3">Quizify</h1>

                    <p class="brand-desc mb-5">
                        Smart Online Quiz Platform
                    </p>

                    <div class="brand-feature text-start mx-auto">
                        <div><i class="bi bi-check-circle-fill"></i> Responsive Design</div>
                        <div><i class="bi bi-check-circle-fill"></i> Secure Authentication</div>
                        <div><i class="bi bi-check-circle-fill"></i> Online Assessment</div>
                        <div><i class="bi bi-check-circle-fill"></i> Built for Schools</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                <div class="login-card">
                    <div class="login-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h2 class="fw-bold text-center mb-2">
                        Welcome Back
                    </h2>

                    <p class="text-center text-muted mb-4">
                        Sign in to continue
                    </p>

                    <div class="login-form-box">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        required
                                        autofocus>
                                </div>

                                @error('email')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        required>
                                </div>

                                @error('password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <button class="btn btn-primary w-100 login-btn">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>