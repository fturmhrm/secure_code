@extends('layouts.app')
@section('title', 'Register - Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger px-3 py-2">⚠ VULNERABLE REGISTER</span>
            <span class="text-muted small">Password akan disimpan <strong>PLAINTEXT</strong>!</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="alert alert-danger border-0 shadow-sm small mb-3">
                <strong><i class="bi bi-exclamation-octagon me-2"></i>Vulnerabilities:</strong>
                <ul class="mb-0 mt-2 ps-3">
                    <li>Password disimpan PLAINTEXT</li>
                    <li>Tidak ada password rules</li>
                    <li>Tidak ada password confirmation</li>
                    <li>Minimal validation</li>
                </ul>
            </div>

            <div class="card border-0 shadow-sm border-danger border-opacity-25">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('vulnerable.register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Nama</label>
                            <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Nama Lengkap" required>
                            @error('name')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Email</label>
                            <input type="email" name="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="email@example.com" required>
                            @error('email')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Password</label>
                            <input type="password" name="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                                placeholder="Password apa saja!" required>
                            <div class="text-danger mt-1" style="font-size:0.72rem">
                                <i class="bi bi-exclamation-triangle me-1"></i> Password bisa apa saja! Tidak ada aturan!
                            </div>
                            @error('password')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-semibold">
                            <i class="bi bi-person-plus me-2"></i> Register (Vulnerable)
                        </button>
                    </form>
                    <hr class="my-3 opacity-10">
                    <p class="text-center small text-muted mb-0">
                        Sudah punya akun? <a href="{{ route('vulnerable.login') }}" class="text-danger fw-semibold text-decoration-none">Login (Vulnerable)</a>
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3 border-danger border-opacity-25">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-2 small text-danger"><i class="bi bi-database-exclamation me-2"></i>Demo: Lihat Database</h6>
                    <p class="text-muted small mb-2">Setelah register, lihat bagaimana password tersimpan <strong>PLAINTEXT</strong>!</p>
                    <a href="{{ route('vulnerable.show-users') }}" class="btn btn-outline-danger btn-sm px-3">
                        <i class="bi bi-eye me-1"></i> Lihat Semua User + Password
                    </a>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('register') }}" class="btn btn-outline-success btn-sm px-3">
                    <i class="bi bi-shield-check me-1"></i> Bandingkan dengan Secure Register
                </a>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-3 py-2 bg-dark rounded-top d-flex align-items-center gap-2">
                        <i class="bi bi-code-slash text-muted small"></i>
                        <span class="text-muted small font-monospace">VulnerableRegisterController.php</span>
                    </div>
                    <pre class="bg-dark text-light p-3 mb-0 rounded-bottom small" style="font-size:0.75rem"><code>public function store(Request $request)
{
    <span class="text-danger">// ❌ Minimal validation - no password rules!</span>
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required', <span class="text-danger">// No min, no confirmation!</span>
    ]);

    <span class="text-danger">// ❌ PASSWORD STORED AS PLAINTEXT!!!</span>
    $user = VulnerableUser::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password, <span class="text-danger">// NOT HASHED!</span>
    ]);
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
