@extends('layouts.app')
@section('title', 'Reflected XSS - Secure')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ SECURE</span>
                <h4 class="fw-bold mb-0">Reflected XSS — Secure</h4>
            </div>
            <p class="text-muted small mb-0">Menggunakan Blade auto-escape <code>@{{ }}</code> untuk mencegah XSS.</p>
        </div>
        <a href="{{ route('xss-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="alert alert-success border-0 shadow-sm small mb-4">
        <i class="bi bi-shield-check me-2"></i>
        Halaman ini menggunakan Blade auto-escape. Script berbahaya akan ditampilkan sebagai teks biasa.
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-search me-2 text-success"></i>Pencarian Tiket (SECURE)</h6>
                    <form action="{{ route('xss-lab.reflected.secure') }}" method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control bg-light border-0"
                                placeholder="Cari tiket..." value="{{ $searchQuery }}">
                            <button type="submit" class="btn btn-success px-3"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                    @if($searchQuery)
                    <div class="alert alert-secondary small">
                        <strong>Hasil pencarian untuk:</strong>
                        {{-- ✅ SECURE! Blade auto-escape dengan {{ }} --}}
                        {{ $searchQuery }}
                    </div>
                    @endif
                    <p class="text-muted small">(Tidak ada hasil ditemukan — ini hanya demo)</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Secure</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">{{-- ✅ SECURE CODE --}}</span>
&lt;div class="alert"&gt;
    Hasil pencarian untuk: <span class="text-success">@{{ $searchQuery }}</span>
&lt;/div&gt;

<span class="text-muted">{{-- Blade otomatis memanggil htmlspecialchars() --}}
{{-- Input: &lt;script&gt;alert('XSS')&lt;/script&gt; --}}
{{-- Output: &amp;lt;script&amp;gt;alert('XSS')&amp;lt;/script&amp;gt; --}}
{{-- Browser menampilkan sebagai TEKS, tidak dieksekusi! --}}</span></code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-arrow-left-right me-2 text-info"></i>Perbandingan</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                                <div class="fw-semibold small text-danger mb-2">❌ Vulnerable</div>
                                <pre class="bg-dark text-light p-2 rounded-3 mb-1 small" style="font-size:0.7rem"><code>{!! $searchQuery !!}</code></pre>
                                <div class="text-muted small">User input langsung di-render tanpa escape</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                                <div class="fw-semibold small text-success mb-2">✓ Secure</div>
                                <pre class="bg-dark text-light p-2 rounded-3 mb-1 small" style="font-size:0.7rem"><code>@{{ $searchQuery }}</code></pre>
                                <div class="text-muted small">Blade auto-escape mencegah eksekusi script</div>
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
                    <p class="text-muted small mb-3">Coba masukkan payload yang sama:</p>
                    <code class="d-block bg-light p-2 rounded small mb-3" style="font-size:0.7rem">&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
                    <div class="text-success small"><i class="bi bi-check-circle me-1"></i>Script akan ditampilkan sebagai <strong>TEKS</strong>, bukan dieksekusi!</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 text-center p-3">
                <p class="text-muted small mb-2">Bandingkan dengan versi vulnerable:</p>
                <a href="{{ route('xss-lab.reflected.vulnerable') }}" class="btn btn-outline-danger btn-sm px-4">
                    <i class="bi bi-unlock me-1"></i> Versi Vulnerable
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Best Practices</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Selalu gunakan <code>@{{ }}</code> untuk output</li>
                        <li>Hindari <code>@{!! !!}</code> untuk user input</li>
                        <li>Validasi input di server</li>
                        <li>Gunakan Content Security Policy</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
