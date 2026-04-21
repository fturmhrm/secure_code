@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">
    <div class="row g-0 shadow rounded-4 overflow-hidden w-100" style="max-width:900px">

        {{-- Panel Kiri --}}
        <div class="col-md-5 d-none d-md-flex flex-column justify-content-center align-items-center p-5 text-white text-center"
            style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
            <i class="bi bi-shield-lock-fill mb-4" style="font-size:4rem;opacity:0.9"></i>
            <h4 class="fw-bold mb-2">Selamat Datang Kembali</h4>
            <p class="small opacity-75 mb-4">Sistem bantuan terpadu untuk solusi cepat dan aman bagi seluruh warga SMK Wikrama Bogor.</p>
            <div class="p-3 rounded-3 w-100 text-start" style="background:rgba(255,255,255,0.1)">
                <div class="small fw-semibold mb-2 opacity-75 text-uppercase" style="font-size:0.65rem;letter-spacing:1px">Fitur Keamanan Aktif</div>
                <div class="d-flex flex-column gap-1">
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Rate Limiting (Anti Brute Force)</span>
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Session Regeneration</span>
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Bcrypt Hashing & CSRF</span>
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Role-Based Access Control</span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan --}}
        <div class="col-md-7 bg-white p-4 p-lg-5">
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Login ke Akun</h4>
                <p class="text-muted small mb-0">Masukkan kredensial Anda untuk melanjutkan.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-muted text-uppercase">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email"
                            class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label fw-semibold small text-muted text-uppercase">Password</label>
                        <a href="#" class="small text-decoration-none text-primary">Lupa Password?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                            class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                            placeholder="••••••••" required>
                        <button class="btn bg-light border-0 text-muted" type="button" id="togglePassword">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                    Masuk <i class="bi bi-arrow-right ms-2"></i>
                </button>

                <p class="text-center text-muted small">
                    Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none text-primary">Daftar di sini</a>
                </p>
            </form>

            <hr class="my-4 opacity-10">

            {{-- Test Accounts --}}
            <div class="bg-light rounded-3 p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0 small"><i class="bi bi-person-badge me-2"></i>Akun Uji Coba</h6>
                    <a href="{{ route('vulnerable.login') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3" style="font-size:0.72rem">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Mode Vulnerable
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered bg-white small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>admin@wikrama.sch.id</code></td>
                                <td><code>password</code></td>
                                <td><span class="badge bg-danger">admin</span></td>
                            </tr>
                            <tr>
                                <td><code>staff@wikrama.sch.id</code></td>
                                <td><code>password</code></td>
                                <td><span class="badge bg-warning text-dark">staff</span></td>
                            </tr>
                            <tr>
                                <td><code>budi@student.wikrama.sch.id</code></td>
                                <td><code>password</code></td>
                                <td><span class="badge bg-primary">user</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const p = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        p.type = p.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
</script>
@endsection
