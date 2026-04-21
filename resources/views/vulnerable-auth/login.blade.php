@extends('layouts.app')
@section('title', 'Login - Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger px-3 py-2">⚠ VULNERABLE LOGIN</span>
            <span class="text-muted small">Form ini SENGAJA TIDAK AMAN untuk pembelajaran.</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="alert alert-danger border-0 shadow-sm small mb-3">
                <strong><i class="bi bi-exclamation-octagon me-2"></i>Vulnerabilities:</strong>
                <ul class="mb-0 mt-2 ps-3">
                    <li>Tidak ada rate limiting</li>
                    <li>Password plaintext comparison</li>
                    <li>Tidak ada session regeneration</li>
                    <li>Information disclosure di error</li>
                </ul>
            </div>

            <div class="card border-0 shadow-sm border-danger border-opacity-25">
                <div class="card-body p-4">
                    <div class="alert alert-warning small py-2 mb-3">
                        <i class="bi bi-graph-up me-1"></i>
                        <strong>Login Attempts (5 menit terakhir):</strong>
                        <span class="badge bg-dark ms-1">{{ $recentAttempts ?? 0 }}</span>
                        <div class="text-muted mt-1" style="font-size:0.72rem">Tidak ada batasan! Coba brute force!</div>
                    </div>

                    <form method="POST" action="{{ route('vulnerable.login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Email</label>
                            <input type="email" name="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="email@example.com" required>
                            @error('email')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Password</label>
                            <input type="password" name="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                                placeholder="Password" required>
                            @error('password')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login (Vulnerable)
                        </button>
                    </form>

                    <hr class="my-3 opacity-10">
                    <p class="text-center small text-muted mb-0">
                        Belum punya akun? <a href="{{ route('vulnerable.register') }}" class="text-danger fw-semibold text-decoration-none">Register (Vulnerable)</a>
                    </p>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm px-3">
                    <i class="bi bi-shield-check me-1"></i> Bandingkan dengan Secure Login
                </a>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-0">
                    <div class="px-3 py-2 bg-dark rounded-top d-flex align-items-center gap-2">
                        <i class="bi bi-code-slash text-muted small"></i>
                        <span class="text-muted small font-monospace">VulnerableLoginController.php</span>
                    </div>
                    <pre class="bg-dark text-light p-3 mb-0 rounded-bottom small" style="font-size:0.75rem"><code>public function store(Request $request)
{
    $email = $request->input('email');
    $password = $request->input('password');

    <span class="text-danger">// ❌ TIDAK ADA RATE LIMITING!</span>

    $user = VulnerableUser::where('email', $email)->first();

    if (!$user) {
        <span class="text-danger">// ❌ Information disclosure!</span>
        return back()->withErrors(['email' => 'Email tidak ditemukan.']);
    }

    <span class="text-danger">// ❌ PLAINTEXT PASSWORD COMPARISON!</span>
    if ($user->password !== $password) {
        return back()->withErrors([...]);
    }

    <span class="text-danger">// ❌ TIDAK ADA SESSION REGENERATION!</span>
    session()->put('vulnerable_user', $user);
}</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-2 small"><i class="bi bi-lightning me-2 text-warning"></i>Demo: Brute Force Attack</h6>
                    <p class="text-muted small mb-2">Coba login berkali-kali dengan password salah. Tidak ada batasan!</p>
                    <a href="{{ route('vulnerable.brute-force-stats') }}" class="btn btn-warning btn-sm px-3">
                        <i class="bi bi-graph-up me-1"></i> Lihat Statistik
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
