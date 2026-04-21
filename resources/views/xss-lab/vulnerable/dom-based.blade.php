@extends('layouts.app')
@section('title', 'DOM-Based XSS - Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE</span>
                <h4 class="fw-bold mb-0">DOM-Based XSS — Vulnerable</h4>
            </div>
            <p class="text-muted small mb-0">Menggunakan <code>innerHTML</code> dengan data dari URL hash. Payload tidak pernah dikirim ke server!</p>
        </div>
        <a href="{{ route('xss-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person me-2 text-danger"></i>Selamat Datang (VULNERABLE)</h6>
                    <p class="text-muted small mb-3">Halaman ini membaca nama dari URL hash (#) dan menampilkannya.</p>
                    <div class="p-4 bg-light rounded text-center mb-4">
                        <h3 id="greeting">Hello, Guest!</h3>
                    </div>
                    <p class="text-muted small mb-2">Coba klik link di bawah:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#Budi" class="btn btn-outline-primary btn-sm" onclick="updateGreeting()">#Budi</a>
                        <a href="#Ani" class="btn btn-outline-primary btn-sm" onclick="updateGreeting()">#Ani</a>
                        <a href="#Admin" class="btn btn-outline-primary btn-sm" onclick="updateGreeting()">#Admin</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Vulnerable (JavaScript)</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// ❌ VULNERABLE CODE</span>
function updateGreeting() {
    var hash = window.location.hash.substring(1);
    hash = decodeURIComponent(hash);
    if (hash) {
        <span class="text-danger">// VULNERABLE! innerHTML dengan user input</span>
        document.getElementById('greeting').innerHTML =
            'Hello, ' + hash + '!';
    }
}
<span class="text-muted">// Payload: /page#&lt;img src=x onerror=alert('XSS')&gt;
// Script akan DIEKSEKUSI!</span></code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3 border-warning border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Cara Testing</h6>
                    <p class="text-muted small mb-3">Klik link berbahaya di bawah:</p>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <a href="#<img src=x onerror=alert('DOM XSS!')>" class="btn btn-danger btn-sm text-start"
                           onclick="setTimeout(updateGreeting, 100)">
                            <i class="bi bi-bug me-1"></i> Test: img onerror
                        </a>
                        <a href="#<svg onload=alert('SVG XSS')>" class="btn btn-danger btn-sm text-start"
                           onclick="setTimeout(updateGreeting, 100)">
                            <i class="bi bi-bug me-1"></i> Test: svg onload
                        </a>
                    </div>
                    <div class="alert alert-info border-0 small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Payload ada di URL (setelah #), tidak dikirim ke server!
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm mb-3 text-center p-3">
                <p class="text-muted small mb-2">Lihat versi yang sudah diperbaiki:</p>
                <a href="{{ route('xss-lab.dom.secure') }}" class="btn btn-success btn-sm px-4">
                    <i class="bi bi-shield-check me-1"></i> Versi Secure
                </a>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Kenapa Berbeda?</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Payload tidak dikirim ke server</li>
                        <li>Tidak ada di server log</li>
                        <li>WAF tidak bisa mendeteksi</li>
                        <li>Murni client-side vulnerability</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateGreeting() {
    var hash = window.location.hash.substring(1);
    hash = decodeURIComponent(hash);
    if (hash) {
        document.getElementById('greeting').innerHTML = 'Hello, ' + hash + '!';
    }
}
window.addEventListener('hashchange', updateGreeting);
if (window.location.hash) { updateGreeting(); }
</script>
@endpush
@endsection
