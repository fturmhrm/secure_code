@extends('layouts.app')
@section('title', 'CSRF untuk AJAX')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">CSRF untuk AJAX Request</h4>
            <p class="text-muted small mb-0">Untuk AJAX/Fetch, CSRF token dikirim via header, bukan hidden input.</p>
        </div>
        <a href="{{ route('csrf-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-1-circle me-2 text-primary"></i>Step 1: Meta Tag di Layout</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;!-- layouts/app.blade.php --&gt;
&lt;head&gt;
    ...
    <span class="text-primary">&lt;meta name="csrf-token" content="&#123;&#123; csrf_token() &#125;&#125;"&gt;</span>
&lt;/head&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-2-circle me-2 text-success"></i>Step 2: Fetch API dengan CSRF</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>const token = document.querySelector(
    'meta[name="csrf-token"]'
).content;

fetch('/api/action', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        <span class="text-success">'X-CSRF-TOKEN': token</span>  // ← Penting!
    },
    body: JSON.stringify({ data: 'value' })
});</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-3-circle me-2 text-warning"></i>Axios: Auto Header Setup</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>// resources/js/bootstrap.js
import axios from 'axios';
window.axios = axios;

<span class="text-warning">axios.defaults.headers.common['X-CSRF-TOKEN'] =
    document.querySelector('meta[name="csrf-token"]').content;</span>

// Semua axios request otomatis include CSRF token!
axios.post('/api/action', { data: 'value' });</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-4-circle me-2 text-info"></i>jQuery AJAX Setup</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-info">$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});</span>

// Atau per-request
$.ajax({
    url: '/api/action', type: 'POST',
    headers: { 'X-CSRF-TOKEN': $('meta[...]').attr('content') },
    data: { message: 'Hello' }
});</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-check-circle me-2 text-success"></i>Test: AJAX dengan CSRF Token</h6>
                    <div class="mb-3">
                        <input type="text" id="ajaxMessageSuccess" class="form-control form-control-sm bg-light border-0"
                            value="Hello from AJAX with CSRF!" placeholder="Ketik pesan...">
                    </div>
                    <button type="button" class="btn btn-success btn-sm px-4" onclick="testAjaxWithCSRF()">
                        <i class="bi bi-send me-1"></i> Kirim dengan CSRF Token
                    </button>
                    <div id="ajaxSuccessResult" class="mt-3" style="display:none"></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-x-circle me-2 text-danger"></i>Test: AJAX tanpa CSRF Token</h6>
                    <p class="text-muted small mb-3">Expected: <strong>419 Error</strong></p>
                    <button type="button" class="btn btn-danger btn-sm px-4" onclick="testAjaxWithoutCSRF()">
                        <i class="bi bi-bug me-1"></i> Kirim tanpa CSRF Token
                    </button>
                    <div id="ajaxFailResult" class="mt-3" style="display:none"></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-primary"></i>Riwayat Request</h6>
                        <span class="badge bg-secondary-subtle text-secondary">{{ count($ajaxResults) }}</span>
                    </div>
                    <div style="max-height:200px;overflow-y:auto">
                        @forelse($ajaxResults as $result)
                        <div class="p-2 rounded-3 mb-2 bg-success bg-opacity-5 border border-success border-opacity-25 small">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">{{ $result['message'] }}</span>
                                <span class="text-muted" style="font-size:0.72rem">{{ $result['time'] }}</span>
                            </div>
                            <span class="badge bg-info-subtle text-info" style="font-size:0.65rem">{{ $result['method'] }}</span>
                        </div>
                        @empty
                        <div class="text-center text-muted py-3 small">Belum ada request.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">CSRF Checklist</h6>
                    <div class="d-flex flex-column gap-2 small">
                        @php $checks = [
                            ['ok'=>true,'text'=>'Gunakan @@csrf di SEMUA form POST/PUT/DELETE'],
                            ['ok'=>true,'text'=>'Tambahkan meta tag csrf-token di layout'],
                            ['ok'=>true,'text'=>'Kirim X-CSRF-TOKEN header untuk AJAX'],
                            ['ok'=>false,'text'=>'Disable CSRF middleware untuk route web'],
                            ['ok'=>false,'text'=>'Exclude route sensitif dari CSRF check'],
                        ]; @endphp
                        @foreach($checks as $c)
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi {{ $c['ok'] ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} flex-shrink-0"></i>
                            <span class="text-muted">{{ $c['text'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('csrf-lab.protection-demo') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Demo Protection</a>
        <a href="{{ route('csrf-lab.index') }}" class="btn btn-primary btn-sm px-4"><i class="bi bi-house me-1"></i> Kembali ke Menu</a>
    </div>
</div>

@push('scripts')
<script>
function testAjaxWithCSRF() {
    const message = document.getElementById('ajaxMessageSuccess').value;
    const resultDiv = document.getElementById('ajaxSuccessResult');
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div class="alert alert-info py-2 small"><i class="bi bi-hourglass-split me-1"></i>Sending...</div>';
    fetch('{{ route("csrf-lab.ajax-action") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ message })
    }).then(r => r.json()).then(data => {
        resultDiv.innerHTML = `<div class="alert alert-success py-2 small"><i class="bi bi-check-circle me-1"></i><strong>Success!</strong> Message: ${data.data}</div>`;
        setTimeout(() => location.reload(), 1000);
    }).catch(e => {
        resultDiv.innerHTML = `<div class="alert alert-danger py-2 small">Error: ${e.message}</div>`;
    });
}
function testAjaxWithoutCSRF() {
    const resultDiv = document.getElementById('ajaxFailResult');
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div class="alert alert-info py-2 small"><i class="bi bi-hourglass-split me-1"></i>Sending without CSRF...</div>';
    fetch('{{ route("csrf-lab.ajax-action") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ message: 'Test tanpa CSRF' })
    }).then(r => {
        if (r.status === 419) {
            resultDiv.innerHTML = '<div class="alert alert-success py-2 small"><i class="bi bi-shield-check me-1"></i><strong>CSRF Protection Working!</strong> Status: 419 Page Expired</div>';
        } else {
            resultDiv.innerHTML = `<div class="alert alert-warning py-2 small">Unexpected status: ${r.status}</div>`;
        }
    }).catch(() => {
        resultDiv.innerHTML = '<div class="alert alert-success py-2 small"><i class="bi bi-shield-check me-1"></i><strong>CSRF Protection Working!</strong></div>';
    });
}
</script>
@endpush
@endsection
