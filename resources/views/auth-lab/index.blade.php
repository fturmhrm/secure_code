@extends('layouts.app')
@section('title', 'Lab Authentication')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lab Authentication & Password Security</h4>
        <p class="text-muted small mb-0">Minggu 4 - Hari 1: "Who Are You? Prove It!"</p>
    </div>

    <div class="alert alert-info border-0 shadow-sm small mb-4">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>OWASP A07:2021 - Identification and Authentication Failures</strong> —
        Kelemahan dalam proses autentikasi dapat menyebabkan akun user diambil alih oleh attacker.
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success-subtle text-success px-2 py-1">SECURE</span>
                        <h6 class="fw-bold mb-0">Secure Authentication</h6>
                    </div>
                    <p class="text-muted small mb-3">Implementasi authentication yang mengikuti best practices security.</p>
                    <div class="d-flex flex-column gap-1 mb-4">
                        @foreach(['Password hashing (bcrypt)', 'Rate limiting (5 attempts/min)', 'Session regeneration', 'Strong password rules', 'CSRF protection'] as $item)
                        <span class="small"><i class="bi bi-check-circle-fill text-success me-2"></i>{{ $item }}</span>
                        @endforeach
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-success btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-success btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i> Register
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-danger-subtle text-danger px-2 py-1">VULNERABLE</span>
                        <h6 class="fw-bold mb-0">Vulnerable Authentication</h6>
                    </div>
                    <p class="text-muted small mb-3">Implementasi yang <strong>SENGAJA TIDAK AMAN</strong> untuk pembelajaran.</p>
                    <div class="d-flex flex-column gap-1 mb-4">
                        @foreach(['Password plaintext', 'No rate limiting', 'No session regeneration', 'Weak password allowed', 'Information disclosure'] as $item)
                        <span class="small"><i class="bi bi-x-circle-fill text-danger me-2"></i>{{ $item }}</span>
                        @endforeach
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('vulnerable.login') }}" class="btn btn-danger btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                        <a href="{{ route('vulnerable.register') }}" class="btn btn-outline-danger btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i> Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Skenario Lab</h6>
            <div class="row g-3">
                @php $labs = [
                    ['num'=>'1','title'=>'Brute Force','desc'=>'Bandingkan rate limiting di secure vs vulnerable login.','route'=>'vulnerable.brute-force-stats','label'=>'Lihat Stats'],
                    ['num'=>'2','title'=>'Password Storage','desc'=>'Lihat bagaimana password disimpan di database.','route'=>'vulnerable.show-users','label'=>'Lihat Database'],
                    ['num'=>'3','title'=>'Session Security','desc'=>'Cek session ID sebelum dan sesudah login.','route'=>null,'label'=>null],
                    ['num'=>'4','title'=>'Password Validation','desc'=>'Coba register dengan password lemah.','route'=>null,'label'=>null],
                ]; @endphp
                @foreach($labs as $lab)
                <div class="col-md-6">
                    <div class="d-flex gap-3 p-3 rounded-3 bg-light">
                        <span class="badge bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:28px;height:28px">{{ $lab['num'] }}</span>
                        <div>
                            <div class="fw-semibold small">{{ $lab['title'] }}</div>
                            <div class="text-muted" style="font-size:0.75rem">{{ $lab['desc'] }}</div>
                            @if($lab['route'])
                            <a href="{{ route($lab['route']) }}" class="btn btn-outline-danger btn-sm mt-2 px-3" style="font-size:0.72rem">{{ $lab['label'] }}</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('auth-lab.comparison') }}" class="btn btn-primary px-4">
            <i class="bi bi-arrows-angle-expand me-2"></i> Lihat Full Comparison
        </a>
    </div>
</div>
@endsection
