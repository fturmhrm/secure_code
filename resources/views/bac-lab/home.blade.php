@extends('layouts.app')
@section('title', 'BAC Lab Home')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lab: Broken Access Control</h4>
        <p class="text-muted small mb-0">OWASP A01:2025 — #1 di OWASP Top 10!</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle text-danger"></i> IDOR Vulnerability
                    </h6>
                    <p class="text-muted small mb-3"><strong>IDOR</strong> (Insecure Direct Object Reference) terjadi ketika:</p>
                    <ul class="small text-muted ps-3 mb-3">
                        <li>Aplikasi menggunakan ID yang <strong>predictable</strong></li>
                        <li><strong>Tidak ada</strong> authorization check</li>
                        <li>User bisa ganti ID di URL untuk akses data orang lain</li>
                    </ul>
                    <div class="p-2 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <code class="small text-danger">/tickets/1 → /tickets/2 (bukan miliknya)</code>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i> Solusi: Laravel Policy
                    </h6>
                    <p class="text-muted small mb-3"><strong>Policy</strong> adalah cara Laravel untuk authorization:</p>
                    <ul class="small text-muted ps-3 mb-3">
                        <li>Centralized authorization logic</li>
                        <li>Otomatis check ownership</li>
                        <li>Consistent & testable</li>
                    </ul>
                    <div class="p-2 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <code class="small text-success">$this->authorize('view', $ticket);</code>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Test Accounts --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-primary"></i>Test Accounts untuk BAC/IDOR Lab</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">EMAIL</th>
                            <th class="border-0 py-2 text-muted fw-bold">PASSWORD</th>
                            <th class="border-0 py-2 text-muted fw-bold">ROLE</th>
                            <th class="border-0 py-2 text-muted fw-bold">TIKET</th>
                            <th class="border-0 py-2 text-muted fw-bold">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>admin@wikrama.sch.id</code></td>
                            <td><code>password</code></td>
                            <td><span class="badge bg-danger-subtle text-danger">admin</span></td>
                            <td>#10</td>
                            <td class="text-muted">Bisa akses semua</td>
                        </tr>
                        <tr>
                            <td><code>victim@test.com</code></td>
                            <td><code>password</code></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">user</span></td>
                            <td><strong>#6, #7</strong></td>
                            <td><span class="badge bg-warning-subtle text-warning">TARGET - Data sensitif</span></td>
                        </tr>
                        <tr>
                            <td><code>attacker@test.com</code></td>
                            <td><code>password</code></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">user</span></td>
                            <td>#8, #9</td>
                            <td><span class="badge bg-danger-subtle text-danger">ATTACKER - Akan coba IDOR</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Comparison --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-danger-subtle text-danger">VULNERABLE</span>
                        <h6 class="fw-bold mb-0">Cara Test IDOR</h6>
                    </div>
                    <ol class="small text-muted ps-3 mb-3">
                        <li>Login sebagai <code>attacker@test.com</code></li>
                        <li>Buka tiket sendiri: <code>/bac-lab/vulnerable/tickets/8</code></li>
                        <li>Ganti ID: <code>/bac-lab/vulnerable/tickets/6</code></li>
                        <li><span class="text-danger fw-semibold">✓ BERHASIL</span> lihat data victim!</li>
                    </ol>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-3 small" style="font-size:0.72rem"><code><span class="text-danger">// ❌ VULNERABLE</span>
public function show($id) {
    $ticket = Ticket::find($id);
    // Tidak ada check!
    return view(...);
}</code></pre>
                    @auth
                    <a href="{{ route('bac-lab.vulnerable.tickets.index') }}" class="btn btn-danger btn-sm px-4">
                        <i class="bi bi-exclamation-triangle me-1"></i> Coba Vulnerable
                    </a>
                    @else
                    <a href="{{ route('bac-lab.vulnerable.login') }}" class="btn btn-outline-danger btn-sm px-4">Login untuk test</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success-subtle text-success">SECURE</span>
                        <h6 class="fw-bold mb-0">Cara Test Policy</h6>
                    </div>
                    <ol class="small text-muted ps-3 mb-3">
                        <li>Login sebagai <code>attacker@test.com</code></li>
                        <li>Buka tiket sendiri: <code>/bac-lab/secure/tickets/8</code></li>
                        <li>Ganti ID: <code>/bac-lab/secure/tickets/6</code></li>
                        <li><span class="text-success fw-semibold">✗ 403 FORBIDDEN</span> - Dilindungi Policy!</li>
                    </ol>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-3 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ SECURE dengan Policy</span>
public function show(Ticket $ticket) {
    // authorizeResource() otomatis check
    return view(...);
}</code></pre>
                    @auth
                    <a href="{{ route('bac-lab.secure.tickets.index') }}" class="btn btn-success btn-sm px-4">
                        <i class="bi bi-shield-check me-1"></i> Coba Secure
                    </a>
                    @else
                    <a href="{{ route('bac-lab.secure.login') }}" class="btn btn-outline-success btn-sm px-4">Login untuk test</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @guest
    <div class="card border-0 shadow-sm text-center p-4">
        <p class="text-muted small mb-3">Silakan login untuk mencoba demo IDOR vulnerable vs secure</p>
        <div>
            <a href="{{ route('bac-lab.vulnerable.login') }}" class="btn btn-warning btn-sm px-4">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login ke BAC Lab
            </a>
        </div>
    </div>
    @endguest
</div>
@endsection
