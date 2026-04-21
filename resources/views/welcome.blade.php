<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Ticketing - SMK Wikrama Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7f6; }
        .hero { background: linear-gradient(135deg, #172554 0%, #1e3a8a 60%, #2563eb 100%); min-height: 100vh; }
        .feature-card { transition: transform 0.2s, box-shadow 0.2s; }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.1) !important; }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark position-absolute w-100" style="z-index:10;background:transparent">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
                <i class="bi bi-shield-lock-fill text-info"></i> SECURE TICKETING
            </a>
            <div class="ms-auto d-flex gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light btn-sm px-4 fw-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-4">Login</a>
                    @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm px-4 fw-semibold">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero d-flex align-items-center text-white">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill mb-3 small">
                        <i class="bi bi-shield-check me-1 text-success"></i> Bootcamp Secure Coding
                    </span>
                    <h1 class="display-5 fw-bold mb-3" style="line-height:1.2">
                        Sistem Tiket Support<br>
                        <span style="color:#93c5fd">Aman & Terpercaya</span>
                    </h1>
                    <p class="lead opacity-75 mb-4">
                        Platform helpdesk modern dengan implementasi keamanan standar industri — RBAC, CSRF Protection, XSS Sanitization, dan lebih banyak lagi.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light px-4 py-2 fw-semibold">
                                <i class="bi bi-speedometer2 me-2"></i> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light px-4 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Mulai Sekarang
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-2">
                                Buat Akun
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block text-center">
                    <i class="bi bi-shield-lock-fill" style="font-size:12rem;opacity:0.15"></i>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Fitur Keamanan Utama</h2>
                <p class="text-muted">Dibangun dengan praktik keamanan terbaik untuk pembelajaran Secure Coding.</p>
            </div>
            <div class="row g-4">
                @php
                    $features = [
                        ['icon' => 'bi-person-lock', 'color' => 'primary', 'title' => 'Role-Based Access Control', 'desc' => 'Tiga level akses: Admin, Staff, dan User dengan izin yang berbeda-beda.'],
                        ['icon' => 'bi-shield-shaded', 'color' => 'success', 'title' => 'CSRF Protection', 'desc' => 'Setiap form dilindungi token CSRF untuk mencegah serangan Cross-Site Request Forgery.'],
                        ['icon' => 'bi-braces-asterisk', 'color' => 'warning', 'title' => 'XSS Sanitization', 'desc' => 'Input pengguna divalidasi dan disanitasi untuk mencegah serangan Cross-Site Scripting.'],
                        ['icon' => 'bi-database-fill-lock', 'color' => 'danger', 'title' => 'SQL Injection Prevention', 'desc' => 'Menggunakan Eloquent ORM dengan prepared statements untuk mencegah SQL Injection.'],
                        ['icon' => 'bi-key-fill', 'color' => 'info', 'title' => 'Bcrypt Password Hashing', 'desc' => 'Password disimpan menggunakan algoritma bcrypt yang aman dan tidak dapat di-reverse.'],
                        ['icon' => 'bi-activity', 'color' => 'secondary', 'title' => 'Rate Limiting', 'desc' => 'Pembatasan percobaan login untuk mencegah serangan brute force.'],
                    ];
                @endphp
                @foreach($features as $f)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm feature-card h-100">
                        <div class="card-body p-4">
                            <div class="icon-box bg-{{ $f['color'] }} bg-opacity-10 text-{{ $f['color'] }} rounded-3 p-3 d-inline-flex mb-3">
                                <i class="bi {{ $f['icon'] }} fs-4"></i>
                            </div>
                            <h6 class="fw-bold mb-2">{{ $f['title'] }}</h6>
                            <p class="text-muted small mb-0">{{ $f['desc'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lab Section --}}
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Lab Penetrasi Tersedia</h2>
                <p class="text-muted">Pelajari kerentanan keamanan secara langsung melalui lab interaktif.</p>
            </div>
            <div class="row g-3 justify-content-center">
                @php
                    $labs = [
                        ['label' => 'BAC/IDOR Lab', 'color' => 'warning'],
                        ['label' => 'SQL Injection Lab', 'color' => 'danger'],
                        ['label' => 'XSS Lab', 'color' => 'info'],
                        ['label' => 'CSRF Lab', 'color' => 'primary'],
                        ['label' => 'Auth Lab', 'color' => 'success'],
                        ['label' => 'Validation Lab', 'color' => 'secondary'],
                    ];
                @endphp
                @foreach($labs as $lab)
                <div class="col-auto">
                    <span class="badge bg-{{ $lab['color'] }}-subtle text-{{ $lab['color'] }} border border-{{ $lab['color'] }}-subtle px-3 py-2 rounded-pill fs-6">
                        {{ $lab['label'] }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary px-5 py-2 fw-semibold">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-5 py-2 fw-semibold">Login untuk Mulai</a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-4 bg-light border-top text-center">
        <p class="text-muted small mb-0">&copy; {{ date('Y') }} SMK Wikrama Bogor — Bootcamp Secure Coding v1.0</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
