@extends('layouts.app')
@section('title', 'Cara Kerja CSRF')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Cara Kerja CSRF Attack</h4>
            <p class="text-muted small mb-0">Step-by-step skenario serangan CSRF.</p>
        </div>
        <a href="{{ route('csrf-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Timeline --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-4"><i class="bi bi-bug me-2 text-danger"></i>Skenario Serangan CSRF</h6>
            <div class="d-flex flex-column gap-4">
                @php $steps = [
                    ['num'=>'1','color'=>'primary','title'=>'Victim Login ke bank.com','body'=>'User login dan browser menyimpan session cookie.','code'=>"POST /login → 200 OK\nSet-Cookie: session=abc123xyz; HttpOnly; Secure"],
                    ['num'=>'2','color'=>'warning','title'=>'Victim Mengunjungi evil.com','body'=>'Attacker mengirim link berbahaya via email/chat.','code'=>null,'alert'=>'"Selamat! Anda menang undian! Klik di sini: evil.com/prize"'],
                    ['num'=>'3','color'=>'danger','title'=>'evil.com Berisi Hidden Form','body'=>'Halaman attacker berisi form tersembunyi yang auto-submit:','code'=>"<!-- Di evil.com -->\n<form id=\"hack\" action=\"https://bank.com/transfer\" method=\"POST\" style=\"display:none\">\n    <input name=\"to\" value=\"attacker_account\">\n    <input name=\"amount\" value=\"10000000\">\n</form>\n<script>document.getElementById('hack').submit();</script>"],
                    ['num'=>'4','color'=>'dark','title'=>'Browser OTOMATIS Mengirim Cookie','body'=>'Browser mengirim cookie bank.com untuk request ke bank.com:','code'=>"POST https://bank.com/transfer\nCookie: session=abc123xyz  ← OTOMATIS DIKIRIM!\n\nto=attacker_account&amount=10000000"],
                    ['num'=>'5','color'=>'danger','title'=>'bank.com Memproses Request','body'=>'Server hanya cek session, tidak tahu request dari mana:','code'=>"if (session_valid(\$cookie)) {\n    transfer(\$to, \$amount); // Rp 10.000.000 ke attacker!\n}"],
                ]; @endphp
                @foreach($steps as $step)
                <div class="d-flex gap-3">
                    <div class="rounded-circle bg-{{ $step['color'] }} text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:36px;height:36px;font-size:0.85rem">{{ $step['num'] }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold mb-1">{{ $step['title'] }}</div>
                        <p class="text-muted small mb-2">{{ $step['body'] }}</p>
                        @if(isset($step['alert']))
                        <div class="alert alert-warning py-2 small mb-0"><i class="bi bi-envelope me-1"></i>{{ $step['alert'] }}</div>
                        @endif
                        @if(isset($step['code']))
                        <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.72rem"><code>{{ $step['code'] }}</code></pre>
                        @endif
                        @if($step['num'] === '4')
                        <div class="alert alert-danger py-2 small mt-2 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>Inilah inti masalahnya! Browser selalu mengirim cookie untuk domain tujuan.</div>
                        @endif
                        @if($step['num'] === '5')
                        <div class="alert alert-danger py-2 small mt-2 mb-0"><strong>💸 Uang victim berpindah ke attacker!</strong></div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Mengapa Bisa Terjadi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-question-circle me-2 text-primary"></i>Mengapa CSRF Bisa Terjadi?</h6>
            <div class="row g-3">
                @php $reasons = [
                    ['num'=>'1','title'=>'Browser Auto-Send Cookies','desc'=>'Setiap request ke domain X, browser OTOMATIS mengirim semua cookies untuk domain X. Ini fitur, bukan bug.'],
                    ['num'=>'2','title'=>'Server Hanya Validasi Session','desc'=>'Server cuma cek: "Session valid?" tanpa verifikasi "Apakah user sengaja melakukan aksi ini?"'],
                    ['num'=>'3','title'=>'Cross-Origin Form Submit','desc'=>'Form HTML dari domain A bisa submit ke domain B. Ini fitur web yang sah (untuk integrasi).'],
                    ['num'=>'4','title'=>'Predictable Request','desc'=>'Attacker tahu struktur request (parameter apa yang dibutuhkan) dari menganalisis form target.'],
                ]; @endphp
                @foreach($reasons as $r)
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light h-100">
                        <div class="fw-semibold small mb-1"><i class="bi bi-{{ $r['num'] }}-circle text-primary me-1"></i>{{ $r['title'] }}</div>
                        <div class="text-muted small">{{ $r['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Solusi CSRF Token --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-check me-2 text-success"></i>Solusi: CSRF Token</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <ol class="small text-muted ps-3 mb-0">
                        <li class="mb-2"><strong>Generate Token</strong> — Server generate token random, simpan di session</li>
                        <li class="mb-2"><strong>Sisipkan di Form</strong> — Token disisipkan sebagai hidden input di setiap form</li>
                        <li class="mb-2"><strong>Validasi saat Submit</strong> — Server bandingkan token di request vs token di session</li>
                        <li><strong>Attacker Tidak Bisa Tahu</strong> — Same-Origin Policy mencegah JS dari domain lain membaca token</li>
                    </ol>
                </div>
                <div class="col-md-6">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-2 small" style="font-size:0.72rem"><code><span class="text-success">// Legitimate Request</span>
POST /transfer
Cookie: session=abc123
_token=xyz789  ✓ (dari form di bank.com)
→ OK! Transfer diproses</code></pre>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// CSRF Attack</span>
POST /transfer
Cookie: session=abc123
_token=???  ✗ (attacker tidak tahu!)
→ 419 REJECTED!</code></pre>
                </div>
            </div>
        </div>
    </div>

    {{-- Same-Origin Policy --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-lock me-2 text-primary"></i>Same-Origin Policy (SOP)</h6>
            <p class="text-muted small mb-3">SOP mencegah script dari satu origin mengakses data dari origin lain. <strong>Origin = Protocol + Domain + Port</strong></p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">URL</th>
                                    <th class="border-0 py-2 text-muted fw-bold">SAME ORIGIN?</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><code>https://bank.com/page1</code></td><td><span class="badge bg-success-subtle text-success">✓ Base</span></td></tr>
                                <tr><td><code>https://bank.com/page2</code></td><td><span class="badge bg-success-subtle text-success">✓ Same</span></td></tr>
                                <tr><td><code>http://bank.com/page</code></td><td><span class="badge bg-danger-subtle text-danger">✗ Protocol beda</span></td></tr>
                                <tr><td><code>https://evil.com/page</code></td><td><span class="badge bg-danger-subtle text-danger">✗ Domain beda</span></td></tr>
                                <tr><td><code>https://bank.com:8080</code></td><td><span class="badge bg-danger-subtle text-danger">✗ Port beda</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-info bg-opacity-5 border border-info border-opacity-25 small">
                        <div class="fw-semibold text-info mb-2"><i class="bi bi-lightbulb me-1"></i>Mengapa CSRF token aman?</div>
                        <p class="text-muted mb-0">Attacker bisa <em>mengirim</em> request ke bank.com, tapi tidak bisa <em>membaca</em> halaman bank.com untuk mendapatkan token karena SOP memblokir akses cross-origin.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('csrf-lab.index') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Menu</a>
        <a href="{{ route('csrf-lab.attack-demo') }}" class="btn btn-danger btn-sm px-4">Coba Demo Serangan <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
