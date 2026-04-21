@extends('layouts.app')
@section('title', 'Dashboard - Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-2 mb-4">
        <span class="badge bg-danger px-3 py-2">⚠ VULNERABLE SESSION</span>
        <span class="text-muted small">Sesi ini TIDAK AMAN!</span>
    </div>

    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Selamat datang, {{ $user->name ?? 'Unknown' }}!</h6>
        <p class="small mb-0">Anda login dengan <strong>Vulnerable Authentication</strong>. Sesi ini tidak aman!</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase"><i class="bi bi-person me-2"></i>User Info</h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between py-2 border-bottom small">
                            <span class="text-muted">Nama</span>
                            <span class="fw-semibold">{{ $user->name ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom small">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold">{{ $user->email ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                            <span class="text-muted">Password</span>
                            <div class="text-end">
                                <code class="text-danger">{{ $user->password ?? 'N/A' }}</code>
                                <span class="badge bg-danger-subtle text-danger d-block mt-1" style="font-size:0.65rem">PLAINTEXT!</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 small">
                            <span class="text-muted">Session ID</span>
                            <div class="text-end">
                                <code class="small">{{ Str::limit(session()->getId(), 20) }}...</code>
                                <span class="badge bg-danger-subtle text-danger d-block mt-1" style="font-size:0.65rem">NOT Regenerated</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase"><i class="bi bi-bug me-2"></i>Security Status</h6>
                    <div class="d-flex flex-column gap-2">
                        @php $checks = [
                            ['label' => 'Rate Limiting', 'ok' => false, 'note' => 'Disabled'],
                            ['label' => 'Password Hashing', 'ok' => false, 'note' => 'Plaintext!'],
                            ['label' => 'Session Regeneration', 'ok' => false, 'note' => 'Not Done'],
                            ['label' => 'CSRF Protection', 'ok' => true, 'note' => 'Active'],
                        ]; @endphp
                        @foreach($checks as $c)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                            <span class="text-muted">{{ $c['label'] }}</span>
                            <span class="badge {{ $c['ok'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $c['ok'] ? '✓' : '✗' }} {{ $c['note'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-warning border-0 shadow-sm small mb-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-lightbulb me-2"></i>Apa yang salah?</h6>
        <ol class="mb-0 ps-3">
            <li>Password terlihat jelas (tidak di-hash)</li>
            <li>Session ID tidak di-regenerate setelah login</li>
            <li>Tidak ada rate limiting untuk login</li>
            <li>User data langsung disimpan di session</li>
        </ol>
    </div>

    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('vulnerable.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                <i class="bi bi-box-arrow-right me-1"></i> Logout (Vulnerable)
            </button>
        </form>
        <a href="{{ route('auth-lab.comparison') }}" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-arrows-angle-expand me-1"></i> Lihat Comparison
        </a>
    </div>
</div>
@endsection
