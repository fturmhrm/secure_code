@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">
    <div class="row g-0 shadow rounded-4 overflow-hidden w-100" style="max-width:900px">

        {{-- Panel Kiri --}}
        <div class="col-md-5 d-none d-md-flex flex-column justify-content-center align-items-center p-5 text-white text-center"
            style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
            <i class="bi bi-person-plus-fill mb-4" style="font-size:4rem;opacity:0.9"></i>
            <h4 class="fw-bold mb-2">Bergabung Bersama Kami</h4>
            <p class="small opacity-75 mb-4">Buat akun Anda untuk mengakses sistem bantuan terpadu SMK Wikrama Bogor.</p>
            <div class="p-3 rounded-3 w-100 text-start" style="background:rgba(255,255,255,0.1)">
                <div class="small fw-semibold mb-2 opacity-75 text-uppercase" style="font-size:0.65rem;letter-spacing:1px">Keamanan Registrasi</div>
                <div class="d-flex flex-column gap-1">
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Aturan password kuat</span>
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Konfirmasi password</span>
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Bcrypt auto-hashing</span>
                    <span class="small"><i class="bi bi-check-circle-fill me-2 text-success"></i>Validasi anti-XSS</span>
                </div>
            </div>
        </div>

        {{-- Panel Kanan --}}
        <div class="col-md-7 bg-white p-4 p-lg-5">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
                    <p class="text-muted small mb-0">Lengkapi data diri Anda di bawah ini.</p>
                </div>
                <a href="{{ route('vulnerable.register') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3" style="font-size:0.72rem">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Mode Vulnerable
                </a>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small text-muted text-uppercase">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" id="name"
                            class="form-control bg-light border-0 @error('name') is-invalid @enderror"
                            placeholder="Nama Lengkap Anda" value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-muted text-uppercase">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email"
                            class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-muted text-uppercase">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                            class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                            placeholder="••••••••" required>
                        <button class="btn bg-light border-0 text-muted" type="button" id="togglePassword">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    <div class="text-muted mt-1" style="font-size:0.72rem">
                        <i class="bi bi-info-circle me-1"></i> Min 8 karakter, huruf besar/kecil & angka.
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small text-muted text-uppercase">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-key-fill"></i></span>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control bg-light border-0"
                            placeholder="Ulangi Password Anda" required>
                        <button class="btn bg-light border-0 text-muted" type="button" id="toggleConfirmPassword">
                            <i class="bi bi-eye" id="eyeIconConfirm"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                    Daftar Sekarang <i class="bi bi-person-plus ms-2"></i>
                </button>

                <p class="text-center text-muted small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none text-primary">Login di sini</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePass(btnId, inputId, iconId) {
        document.getElementById(btnId).addEventListener('click', function() {
            const p = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            p.type = p.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    }
    togglePass('togglePassword', 'password', 'eyeIcon');
    togglePass('toggleConfirmPassword', 'password_confirmation', 'eyeIconConfirm');
</script>
@endsection
