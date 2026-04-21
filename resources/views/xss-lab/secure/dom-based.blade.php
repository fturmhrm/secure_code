@extends('layouts.app')
@section('title', 'DOM-Based XSS - Secure')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ SECURE</span>
                <h4 class="fw-bold mb-0">DOM-Based XSS — Secure</h4>
            </div>
            <p class="text-muted small mb-0">Menggunakan <code>textContent</code> sebagai pengganti <code>innerHTML</code>.</p>
        </div>
        <a href="{{ route('xss-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person me-2 text-success"></i>Selamat Datang (SECURE)</h6>
                    <p class="text-muted small mb-3">Halaman ini membaca nama dari URL hash (#) dan menampilkannya dengan aman.</p>
                    <div class="p-4 bg-light rounded text-center mb-4">
                        <h3>Hello, <span id="username">Guest</span>!</h3>
                    </div>
                    <p class="text-muted small mb-2">Coba klik link di bawah:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#Budi" class="btn btn-outline-success btn-sm" onclick="setTimeout(updateGreeting,100)">#Budi</a>
                        <a href="#Ani" class="btn btn-outline-success btn-sm" onclick="setTimeout(updateGreeting,100)">#Ani</a>
                        <a href="#Admin" class="btn btn-outline-success btn-sm" onclick="setTimeout(updateGreeting,100)">#Admin</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Secure (JavaScript)</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ SECURE CODE</span>
function updateGreeting() {
    var hash = window.location.hash.substring(1);
    hash = decodeURIComponent(hash);
    if (hash) {
        <span class="text-success">// SECURE! textContent tidak parse HTML</span>
        document.getElementById('username').textContent = hash;
    }
}

<span class="text-muted">// Alternatif lain yang aman:
// 1. textContent (tidak parse HTML)
// 2. createElement() + appendChild()
// 3. Validasi input dengan whitelist
// 4. DOMPurify untuk rich text</span></code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-arrow-left-right me-2 text-info"></i>Perbandingan</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                                <div class="fw-semibold small text-danger mb-2">❌ Vulnerable</div>
                                <pre class="bg-dark text-light p-2 rounded-3 mb-1 small" style="font-size:0.7rem"><code>element.innerHTML = userInput;
// Jika input = "&lt;script&gt;..."
// Script akan dieksekusi!</code></pre>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                                <div class="fw-semibold small text-success mb-2">✓ Secure</div>
                                <pre class="bg-dark text-light p-2 rounded-3 mb-1 small" style="font-size:0.7rem"><code>element.textContent = userInput;
// Jika input = "&lt;script&gt;..."
// Ditampilkan sebagai teks</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-success"></i>Cara Testing</h6>
                    <p class="text-muted small mb-3">Coba payload yang sama:</p>
                    <a href="#<img src=x onerror=alert('XSS')>" class="btn btn-outline-success btn-sm d-block mb-3"
                       onclick="setTimeout(updateGreeting, 100)">
                        Test: img onerror
                    </a>
                    <div class="text-success small"><i class="bi bi-check-circle me-1"></i><strong>Aman!</strong> Payload ditampilkan sebagai TEKS biasa.</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 text-center p-3">
                <p class="text-muted small mb-2">Bandingkan dengan versi vulnerable:</p>
                <a href="{{ route('xss-lab.dom.vulnerable') }}" class="btn btn-outline-danger btn-sm px-4">
                    <i class="bi bi-unlock me-1"></i> Versi Vulnerable
                </a>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Best Practices</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Gunakan <code>textContent</code> bukan <code>innerHTML</code></li>
                        <li>Hindari <code>eval()</code>, <code>setTimeout(string)</code></li>
                        <li>Validasi input dengan whitelist</li>
                        <li>Gunakan DOMPurify untuk rich text</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-3 py-2 bg-dark rounded-top"><span class="text-muted small font-monospace">DOMPurify</span></div>
                    <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.7rem"><code>// npm install dompurify
import DOMPurify from 'dompurify';

element.innerHTML =
    DOMPurify.sanitize(userInput);</code></pre>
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
        document.getElementById('username').textContent = hash;
    }
}
window.addEventListener('hashchange', updateGreeting);
if (window.location.hash) { updateGreeting(); }
</script>
@endpush
@endsection
