@extends('layouts.app')
@section('title', 'Implementasi CSRF Protection')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Implementasi CSRF Protection</h4>
            <p class="text-muted small mb-0">Cara mengimplementasikan CSRF protection yang benar di Laravel.</p>
        </div>
        <a href="{{ route('csrf-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="alert alert-success border-0 shadow-sm small mb-4">
        <i class="bi bi-shield-check me-2"></i>
        Semua metode di bawah ini <strong>wajib</strong> digunakan untuk melindungi form dari serangan CSRF.
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-1-circle me-2 text-success"></i>Method 1: @@csrf Directive (Recommended)</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-2 small" style="font-size:0.72rem"><code>&lt;form method="POST" action="/transfer"&gt;
    <span class="text-success">@@csrf</span>  {{-- Wajib untuk POST/PUT/DELETE --}}
    &lt;input name="amount" type="number"&gt;
    &lt;button&gt;Transfer&lt;/button&gt;
&lt;/form&gt;</code></pre>
                    <div class="text-muted small">Output: <code>&lt;input type="hidden" name="_token" value="{{ substr(csrf_token(), 0, 20) }}..."&gt;</code></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-2-circle me-2 text-primary"></i>Method 2: csrf_field() Helper</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;form method="POST" action="/transfer"&gt;
    <span class="text-primary">&#123;&#123; csrf_field() &#125;&#125;</span>
    &lt;!-- form fields --&gt;
&lt;/form&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-3-circle me-2 text-info"></i>Method 3: Manual Hidden Input</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;form method="POST" action="/transfer"&gt;
    &lt;input type="hidden" name="_token"
           value="<span class="text-info">&#123;&#123; csrf_token() &#125;&#125;</span>"&gt;
    &lt;!-- form fields --&gt;
&lt;/form&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Method Spoofing (PUT/DELETE)</h6>
                    <p class="text-muted small mb-2">HTML form hanya support GET dan POST. Untuk PUT/PATCH/DELETE:</p>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;form method="POST" action="/tickets/1"&gt;
    @@csrf
    <span class="text-warning">@@method('PUT')</span>
    &lt;!-- form fields --&gt;
&lt;/form&gt;

&lt;form method="POST" action="/tickets/1"&gt;
    @@csrf
    <span class="text-warning">@@method('DELETE')</span>
    &lt;button&gt;Hapus&lt;/button&gt;
&lt;/form&gt;</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-play-circle me-2 text-success"></i>Coba Form dengan CSRF</h6>
                    <p class="text-muted small mb-3">Form ini menggunakan <code>@@csrf</code>. Submit akan berhasil karena token valid.</p>
                    <form action="{{ route('csrf-lab.protected-action') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Pilih Aksi</label>
                            <select name="action_type" class="form-select form-select-sm bg-light border-0" required>
                                <option value="">-- Pilih --</option>
                                <option value="update_profile">Update Profile</option>
                                <option value="change_settings">Change Settings</option>
                                <option value="delete_data">Delete Data</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Deskripsi (Opsional)</label>
                            <input type="text" name="description" class="form-control form-control-sm bg-light border-0" placeholder="Contoh: Update email ke baru@email.com">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm px-4">
                            <i class="bi bi-send me-1"></i> Submit dengan CSRF
                        </button>
                    </form>
                    <div class="mt-3 p-2 rounded-3 bg-light">
                        <div class="text-muted" style="font-size:0.72rem"><strong>Current CSRF Token:</strong></div>
                        <code style="font-size:0.65rem;word-break:break-all">{{ csrf_token() }}</code>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Riwayat Aksi</h6>
                        <span class="badge bg-secondary-subtle text-secondary">{{ count($actions) }}</span>
                    </div>
                    <div style="max-height:200px;overflow-y:auto">
                        @forelse($actions as $action)
                        <div class="p-2 rounded-3 mb-2 bg-success bg-opacity-5 border border-success border-opacity-25 small">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">{{ ucwords(str_replace('_',' ',$action['type'])) }}</span>
                                <span class="text-muted" style="font-size:0.72rem">{{ $action['time'] }}</span>
                            </div>
                            <div class="text-muted">{{ $action['description'] }}</div>
                            <span class="badge bg-success-subtle text-success" style="font-size:0.65rem">CSRF Valid ✓</span>
                        </div>
                        @empty
                        <div class="text-center text-muted py-3 small">Belum ada aksi. Coba submit form di atas.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-gear me-2 text-secondary"></i>Konfigurasi Middleware</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-2 small" style="font-size:0.72rem"><code><span class="text-success">// CSRF protection sudah AKTIF secara default</span>
// bootstrap/app.php
->withMiddleware(function (Middleware $middleware) {
    <span class="text-success">// Tidak perlu konfigurasi tambahan!</span>
})</code></pre>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-warning">// Exclude routes (Hati-hati!)</span>
$middleware->validateCsrfTokens(except: [
    'api/*',        <span class="text-muted">// API stateless</span>
    'webhook/*',    <span class="text-muted">// Webhook endpoints</span>
]);</code></pre>
                </div>
            </div>
        </div>
    </div>

    {{-- Key Takeaways --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Ringkasan Penting</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2">✓ WAJIB Dilakukan</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Tambahkan <code>@@csrf</code> di SEMUA form POST/PUT/DELETE</li>
                            <li>Gunakan <code>@@method</code> untuk PUT/DELETE</li>
                            <li>Sertakan X-CSRF-TOKEN header di AJAX</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small text-danger mb-2">❌ JANGAN Dilakukan</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Exclude route sensitif dari CSRF middleware</li>
                            <li>Menonaktifkan CSRF protection secara global</li>
                            <li>Menggunakan GET untuk aksi yang mengubah data</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-warning bg-opacity-5 border border-warning border-opacity-25">
                        <div class="fw-semibold small text-warning mb-2">💡 Tips</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Token otomatis di-refresh setiap session</li>
                            <li>Error 419 = Token expired/invalid</li>
                            <li>Untuk SPA, regenerate token setelah login</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('csrf-lab.attack-demo') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Demo Serangan</a>
        <a href="{{ route('csrf-lab.ajax-demo') }}" class="btn btn-warning btn-sm px-4">CSRF untuk AJAX <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
