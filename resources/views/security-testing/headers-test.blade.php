@extends('layouts.app')
@section('title', 'Security Headers')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Security Headers</h4>
            <p class="text-muted small mb-0">Verifikasi security headers yang dikirim oleh server.</p>
        </div>
        <a href="{{ route('security-testing.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-info"></i>Expected Security Headers</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">HEADER</th>
                                    <th class="border-0 py-2 text-muted fw-bold">VALUE</th>
                                    <th class="border-0 py-2 text-muted fw-bold">FUNGSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expectedHeaders as $header => $value)
                                <tr>
                                    <td><code class="small">{{ $header }}</code></td>
                                    <td class="text-muted" style="font-size:0.72rem">{{ Str::limit($value, 40) }}</td>
                                    <td class="text-muted" style="font-size:0.72rem">
                                        @switch($header)
                                            @case('X-Content-Type-Options') Mencegah MIME type sniffing @break
                                            @case('X-Frame-Options') Mencegah clickjacking @break
                                            @case('X-XSS-Protection') XSS filter bawaan browser @break
                                            @case('Referrer-Policy') Kontrol informasi referrer @break
                                            @case('Content-Security-Policy') Kontrol sumber daya yang dimuat @break
                                            @default -
                                        @endswitch
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-broadcast me-2 text-primary"></i>Live Header Check</h6>
                    <p class="text-muted small mb-3">Klik tombol di bawah untuk mengecek headers yang dikirim server:</p>
                    <button class="btn btn-primary btn-sm px-4 mb-3" onclick="checkHeaders()">
                        <i class="bi bi-arrow-repeat me-1"></i> Check Headers
                    </button>
                    <div id="headersResult" style="display:none">
                        <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code id="headersOutput"></code></pre>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Content-Security-Policy Details</h6>
                    <p class="text-muted small mb-3">CSP adalah header paling penting untuk mencegah XSS.</p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">DIRECTIVE</th>
                                    <th class="border-0 py-2 text-muted fw-bold">VALUE</th>
                                    <th class="border-0 py-2 text-muted fw-bold">ARTI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $csp = [
                                    ['default-src',"'self'",'Fallback: hanya dari domain sendiri'],
                                    ['script-src',"'self' 'unsafe-inline' cdn...",'JS dari domain sendiri, inline, CDN'],
                                    ['style-src',"'self' 'unsafe-inline' cdn...",'CSS dari domain sendiri, inline, CDN'],
                                    ['img-src',"'self' data: https:",'Gambar dari sendiri, data URI, HTTPS'],
                                    ['frame-ancestors',"'self'",'Hanya bisa di-iframe oleh domain sendiri'],
                                    ['form-action',"'self'",'Form hanya submit ke domain sendiri'],
                                ]; @endphp
                                @foreach($csp as $c)
                                <tr>
                                    <td><code class="small">{{ $c[0] }}</code></td>
                                    <td class="text-muted" style="font-size:0.72rem">{{ $c[1] }}</td>
                                    <td class="text-muted" style="font-size:0.72rem">{{ $c[2] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-warning border-0 small mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <code>'unsafe-inline'</code> dan <code>'unsafe-eval'</code> mengurangi efektivitas CSP. Idealnya gunakan nonce atau hash untuk inline scripts.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-terminal me-2 text-dark"></i>Cara Cek Manual</h6>
                    <div class="small fw-semibold text-muted mb-2">Via Terminal (curl):</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-3 small" style="font-size:0.72rem"><code>curl -I {{ url('/') }}

# Verbose
curl -v {{ url('/') }} 2>&1 | grep -i "^< "</code></pre>
                    <div class="small fw-semibold text-muted mb-2">Via Browser DevTools:</div>
                    <ol class="small text-muted ps-3 mb-0">
                        <li>Buka Chrome/Firefox DevTools (F12)</li>
                        <li>Pergi ke tab <strong>Network</strong></li>
                        <li>Refresh halaman</li>
                        <li>Klik request pertama (document)</li>
                        <li>Lihat <strong>Response Headers</strong></li>
                    </ol>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-tools me-2 text-secondary"></i>Online Security Header Tools</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="https://securityheaders.com" target="_blank" class="btn btn-outline-primary btn-sm text-start">
                            <i class="bi bi-box-arrow-up-right me-2"></i> SecurityHeaders.com
                        </a>
                        <a href="https://observatory.mozilla.org" target="_blank" class="btn btn-outline-primary btn-sm text-start">
                            <i class="bi bi-box-arrow-up-right me-2"></i> Mozilla Observatory
                        </a>
                        <a href="https://csp-evaluator.withgoogle.com" target="_blank" class="btn btn-outline-primary btn-sm text-start">
                            <i class="bi bi-box-arrow-up-right me-2"></i> CSP Evaluator (Google)
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>SecurityHeaders Middleware</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>public function handle(Request $request, Closure $next)
{
    $response = $next($request);

    $response->headers->set(
        'X-Content-Type-Options', 'nosniff');
    $response->headers->set(
        'X-Frame-Options', 'SAMEORIGIN');
    $response->headers->set(
        'X-XSS-Protection', '1; mode=block');
    $response->headers->set(
        'Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->headers->set(
        'Content-Security-Policy', "default-src 'self'...");

    return $response;
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function checkHeaders() {
    const resultDiv = document.getElementById('headersResult');
    const output = document.getElementById('headersOutput');
    resultDiv.style.display = 'block';
    output.textContent = 'Loading...';
    fetch('{{ url("/") }}', { method: 'HEAD' }).then(response => {
        let headers = '';
        const secHeaders = ['x-content-type-options','x-frame-options','x-xss-protection','content-security-policy','referrer-policy','strict-transport-security'];
        response.headers.forEach((value, key) => {
            if (secHeaders.includes(key.toLowerCase())) headers += `${key}: ${value}\n`;
        });
        output.textContent = headers || 'No security headers found!\n(Make sure SecurityHeaders middleware is registered)';
    }).catch(e => { output.textContent = 'Error: ' + e.message; });
}
</script>
@endpush
@endsection
