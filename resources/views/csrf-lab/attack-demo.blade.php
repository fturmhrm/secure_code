@extends('layouts.app')
@section('title', 'Demo Serangan CSRF')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Demo Serangan CSRF</h4>
            <p class="text-muted small mb-0">Simulasi serangan CSRF pada fitur transfer uang.</p>
        </div>
        <a href="{{ route('csrf-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-octagon-fill me-2"></i>
        <strong>HALAMAN DEMO SERANGAN.</strong> Hanya untuk pembelajaran — <strong>JANGAN</strong> gunakan teknik ini untuk menyerang sistem apapun!
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            {{-- Saldo --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4 text-center">
                    <div class="text-muted small fw-semibold mb-1">SALDO ANDA (SIMULASI)</div>
                    <div class="display-5 fw-bold text-primary">Rp {{ number_format($balance) }}</div>
                </div>
            </div>

            {{-- Transfer Legitimate --}}
            <div class="card border-0 shadow-sm mb-3 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i> Transfer Legitimate (dengan @@csrf)
                    </h6>
                    <p class="text-muted small mb-3">Form ini memiliki <code>@@csrf</code> token. Transfer dari sini adalah legitimate.</p>
                    <form action="{{ route('csrf-lab.secure-transfer') }}" method="POST">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="text" name="to" class="form-control form-control-sm bg-light border-0" value="Rekening Teman" placeholder="Tujuan" required>
                            </div>
                            <div class="col-md-4">
                                <input type="number" name="amount" class="form-control form-control-sm bg-light border-0" value="100000" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-send"></i> Kirim</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Simulasi Serangan --}}
            <div class="card border-0 shadow-sm border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-bug text-danger"></i> Simulasi Serangan CSRF
                    </h6>
                    <div class="alert alert-warning border-0 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Skenario:</strong> Anda mengunjungi website jahat yang diam-diam mengirim request transfer!
                    </div>

                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25 mb-3">
                        <div class="fw-semibold small text-danger mb-2"><i class="bi bi-unlock me-1"></i>Test 1: Attack ke Endpoint VULNERABLE</div>
                        <p class="text-muted small mb-2">Endpoint ini <strong>tidak dilindungi</strong> CSRF middleware. Serangan akan <strong class="text-danger">BERHASIL</strong>!</p>
                        <a href="{{ url('/attacker-simulation/evil-page.html') }}" target="_blank" class="btn btn-danger btn-sm px-3">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Evil (Vulnerable)
                        </a>
                        <div class="text-muted mt-2" style="font-size:0.72rem">Expected: Transfer Rp 2.500.000 BERHASIL ke Hacker!</div>
                    </div>

                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2"><i class="bi bi-lock me-1"></i>Test 2: Attack ke Endpoint PROTECTED</div>
                        <p class="text-muted small mb-2">Endpoint ini <strong>dilindungi</strong> CSRF middleware. Serangan akan <strong class="text-success">DIBLOKIR</strong>!</p>
                        <a href="{{ url('/attacker-simulation/evil-page-protected.html') }}" target="_blank" class="btn btn-success btn-sm px-3">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Evil (Protected)
                        </a>
                        <div class="text-muted mt-2" style="font-size:0.72rem">Expected: Error 419 Page Expired (serangan DIBLOKIR!)</div>
                    </div>

                    <pre class="bg-dark text-light p-3 rounded-3 mt-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// Kode serangan di evil.com</span>
&lt;form action="https://bank.com/transfer" method="POST"&gt;
    &lt;!-- TIDAK ADA CSRF token! --&gt;
    &lt;input type="hidden" name="to" value="Hacker"&gt;
    &lt;input type="hidden" name="amount" value="1000000"&gt;
&lt;/form&gt;
&lt;script&gt;document.forms[0].submit();&lt;/script&gt;</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            {{-- Riwayat Transfer --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Transfer</h6>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary-subtle text-secondary">{{ count($transfers) }}</span>
                            <form action="{{ route('csrf-lab.reset') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm px-2"><i class="bi bi-arrow-counterclockwise"></i></button>
                            </form>
                        </div>
                    </div>
                    <div style="max-height:400px;overflow-y:auto">
                        @forelse($transfers as $transfer)
                        @php $isAttack = in_array($transfer['source'], ['csrf_attack','external_csrf_attack']); @endphp
                        <div class="p-3 rounded-3 mb-2 {{ $isAttack ? 'bg-danger bg-opacity-5 border border-danger border-opacity-25' : 'bg-success bg-opacity-5 border border-success border-opacity-25' }}">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="small fw-semibold {{ $isAttack ? 'text-danger' : 'text-success' }}">
                                    @if($isAttack)<i class="bi bi-exclamation-triangle-fill me-1"></i>CSRF ATTACK!
                                    @else<i class="bi bi-check-circle-fill me-1"></i>Legitimate @endif
                                </span>
                                <span class="text-muted" style="font-size:0.72rem">{{ $transfer['time'] }}</span>
                            </div>
                            <div class="d-flex gap-3 small">
                                <div><span class="text-muted">Tujuan:</span> <span class="{{ $isAttack ? 'text-danger fw-semibold' : '' }}">{{ $transfer['to'] }}</span></div>
                                <div><span class="text-muted">Jumlah:</span> <span class="text-danger">-Rp {{ number_format($transfer['amount']) }}</span></div>
                            </div>
                            <div class="mt-1" style="font-size:0.72rem">
                                <span class="badge {{ $isAttack ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">{{ $transfer['source'] }}</span>
                                <span class="text-muted ms-2">Sisa: Rp {{ number_format($transfer['balance_after']) }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                            <span class="small">Belum ada transaksi. Coba lakukan transfer atau simulasi serangan.</span>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kesimpulan --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-info"></i>Kesimpulan</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">SKENARIO</th>
                                    <th class="border-0 py-2 text-muted fw-bold">HASIL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Form dengan <code>@@csrf</code></td><td><span class="badge bg-success-subtle text-success">✓ Berhasil (legitimate)</span></td></tr>
                                <tr><td>Attack ke endpoint <strong>tanpa</strong> CSRF</td><td><span class="badge bg-danger-subtle text-danger">✗ Berhasil (BERBAHAYA!)</span></td></tr>
                                <tr><td>Attack ke endpoint <strong>dengan</strong> CSRF</td><td><span class="badge bg-success-subtle text-success">✓ Diblokir (419)</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('csrf-lab.how-it-works') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Cara Kerja</a>
        <a href="{{ route('csrf-lab.protection-demo') }}" class="btn btn-success btn-sm px-4">Demo Protection <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
