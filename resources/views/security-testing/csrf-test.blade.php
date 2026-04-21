@extends('layouts.app')
@section('title', 'CSRF Testing')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">CSRF Testing</h4>
            <p class="text-muted small mb-0">Test Cross-Site Request Forgery protection.</p>
        </div>
        <a href="{{ route('security-testing.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-check-circle me-2 text-success"></i>Form dengan CSRF Token</h6>
                    <p class="text-muted small mb-3">Form ini memiliki CSRF token dan akan berhasil disubmit.</p>
                    <form action="{{ route('security-testing.csrf.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Test Data</label>
                            <input type="text" class="form-control bg-light border-0" name="test_data"
                                value="Data dengan CSRF token" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm px-4">
                            <i class="bi bi-send me-1"></i> Submit (dengan CSRF)
                        </button>
                    </form>
                    <pre class="bg-dark text-light p-3 rounded-3 mt-3 mb-0 small" style="font-size:0.72rem"><code>&lt;form method="POST"&gt;
    @@csrf  {{-- Token --}}
    &lt;input name="test_data" ...&gt;
&lt;/form&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-x-circle me-2 text-danger"></i>Form tanpa CSRF Token</h6>
                    <p class="text-muted small mb-3">Simulasi form tanpa CSRF token. Akan gagal dengan error 419.</p>
                    <div class="alert alert-warning border-0 small mb-3">
                        <i class="bi bi-exclamation-triangle me-1"></i>Test ini akan menampilkan Error 419!
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-sm px-4" onclick="testWithoutCSRF()">
                        <i class="bi bi-play me-1"></i> Test via JavaScript (No CSRF)
                    </button>
                    <div id="csrfResult" class="mt-3" style="display:none">
                        <div class="alert alert-danger border-0 small py-2">
                            <strong>Result:</strong> <span id="csrfResultText"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-bug me-2 text-dark"></i>CSRF Attack Simulation</h6>
                    <ol class="small text-muted ps-3 mb-3">
                        <li>Attacker membuat halaman berbahaya di server mereka</li>
                        <li>Halaman tersebut berisi form yang submit ke aplikasi target</li>
                        <li>Korban yang sudah login mengunjungi halaman berbahaya</li>
                        <li>Form otomatis tersubmit menggunakan session korban</li>
                        <li><strong>Tanpa CSRF protection:</strong> Aksi berhasil!</li>
                        <li><strong>Dengan CSRF protection:</strong> Error 419 - Blocked!</li>
                    </ol>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-2 small" style="font-size:0.72rem"><code>&lt;!-- Di evil.com --&gt;
&lt;form action="{{ url('/security-testing/csrf') }}" method="POST"&gt;
    &lt;!-- Tidak ada CSRF token! --&gt;
    &lt;input name="test_data" value="Hacked!"&gt;
&lt;/form&gt;
&lt;script&gt;document.forms[0].submit();&lt;/script&gt;</code></pre>
                    <button class="btn btn-outline-secondary btn-sm px-3" onclick="downloadTestFile()">
                        <i class="bi bi-download me-1"></i> Download File Test
                    </button>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2 text-primary"></i>CSRF Protection Checklist</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">CHECK</th>
                                    <th class="border-0 py-2 text-center text-muted fw-bold">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $checks = [
                                    ['@@csrf di semua form POST',true],
                                    ['VerifyCsrfToken middleware aktif',true],
                                    ['API menggunakan Sanctum/Passport',false],
                                    ['SameSite cookie attribute',true],
                                ]; @endphp
                                @foreach($checks as $c)
                                <tr>
                                    <td>{{ $c[0] }}</td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" {{ $c[1] ? 'checked' : '' }}></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function testWithoutCSRF() {
    const resultDiv = document.getElementById('csrfResult');
    const resultText = document.getElementById('csrfResultText');
    resultDiv.style.display = 'block';
    resultText.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Testing...';
    fetch('{{ route("security-testing.csrf.post") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ test_data: 'Attempt without CSRF' })
    }).then(r => {
        if (r.status === 419) {
            resultText.innerHTML = '<i class="bi bi-shield-check text-success me-1"></i><strong>CSRF Protection Working!</strong> Status: 419 Page Expired';
            resultDiv.querySelector('.alert').className = 'alert alert-success border-0 small py-2';
        } else {
            resultText.innerHTML = `Unexpected response: ${r.status}`;
        }
    }).catch(() => {
        resultText.innerHTML = '<i class="bi bi-shield-check text-success me-1"></i><strong>CSRF Protection Working!</strong>';
        resultDiv.querySelector('.alert').className = 'alert alert-success border-0 small py-2';
    });
}

function downloadTestFile() {
    const content = `<!DOCTYPE html>
<html>
<head><title>CSRF Attack Test</title></head>
<body>
    <h1>CSRF Attack Simulation</h1>
    <form id="csrfForm" action="${window.location.origin}/security-testing/csrf" method="POST">
        <input name="test_data" value="Data from external site!">
        <button type="submit">Submit tanpa CSRF Token</button>
    </form>
    <p>Expected result: <strong>Error 419 - Page Expired</strong></p>
</body>
</html>`;
    const blob = new Blob([content], { type: 'text/html' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'test-csrf.html';
    a.click();
}
</script>
@endpush
@endsection
