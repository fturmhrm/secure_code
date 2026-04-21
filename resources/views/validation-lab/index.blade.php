@extends('layouts.app')
@section('title', 'Lab Input Validation')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lab Input Validation</h4>
        <p class="text-muted small mb-0">Minggu 3 - Hari 2: Never Trust User Input!</p>
    </div>

    <div class="alert alert-warning border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>NEVER TRUST USER INPUT!</strong> Semua data dari user harus dianggap
        <span class="text-danger fw-bold">BERBAHAYA</span> sampai divalidasi dan disanitasi.
    </div>

    {{-- Defense in Depth --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-layers me-2 text-primary"></i>Defense in Depth</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-center p-3 rounded-3 bg-light">
                        <i class="bi bi-browser-chrome text-warning fs-2 mb-2 d-block"></i>
                        <div class="fw-semibold small mb-1">Layer 1: Client-Side</div>
                        <div class="text-muted" style="font-size:0.72rem">JavaScript / HTML5</div>
                        <div class="mt-2 d-flex gap-1 justify-content-center flex-wrap">
                            <span class="badge bg-warning-subtle text-warning" style="font-size:0.65rem">Untuk UX</span>
                            <span class="badge bg-danger-subtle text-danger" style="font-size:0.65rem">Bisa Di-bypass!</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <i class="bi bi-server text-success fs-2 mb-2 d-block"></i>
                        <div class="fw-semibold small mb-1">Layer 2: Server-Side</div>
                        <div class="text-muted" style="font-size:0.72rem">Laravel Validation</div>
                        <div class="mt-2 d-flex gap-1 justify-content-center">
                            <span class="badge bg-success-subtle text-success" style="font-size:0.65rem">WAJIB!</span>
                            <span class="badge bg-success-subtle text-success" style="font-size:0.65rem">Aman</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3 rounded-3 bg-light">
                        <i class="bi bi-database text-info fs-2 mb-2 d-block"></i>
                        <div class="fw-semibold small mb-1">Layer 3: Database</div>
                        <div class="text-muted" style="font-size:0.72rem">Constraints</div>
                        <div class="mt-2">
                            <span class="badge bg-info-subtle text-info" style="font-size:0.65rem">Last Defense</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Lab Options --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-danger-subtle text-danger px-2 py-1">VULNERABLE</span>
                        <h6 class="fw-bold mb-0">Form Vulnerable</h6>
                    </div>
                    <p class="text-muted small mb-3">Form <strong>TANPA</strong> server-side validation. Hanya mengandalkan validasi client-side.</p>
                    <div class="d-flex flex-column gap-1 mb-4">
                        @foreach(['Tidak ada validasi server','Data invalid bisa masuk','Rentan serangan'] as $item)
                        <span class="small"><i class="bi bi-x-circle-fill text-danger me-2"></i>{{ $item }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('validation-lab.vulnerable') }}" class="btn btn-danger btn-sm px-4">
                        <i class="bi bi-play-circle me-1"></i> Coba Form Vulnerable
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success-subtle text-success px-2 py-1">SECURE</span>
                        <h6 class="fw-bold mb-0">Form Secure</h6>
                    </div>
                    <p class="text-muted small mb-3">Form <strong>DENGAN</strong> server-side validation menggunakan Laravel validation rules.</p>
                    <div class="d-flex flex-column gap-1 mb-4">
                        @foreach(['Validasi di server','Data dijamin valid','Aman dari serangan'] as $item)
                        <span class="small"><i class="bi bi-check-circle-fill text-success me-2"></i>{{ $item }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('validation-lab.secure') }}" class="btn btn-success btn-sm px-4">
                        <i class="bi bi-play-circle me-1"></i> Coba Form Secure
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tipe Validasi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Tipe-Tipe Validasi</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">TIPE</th>
                            <th class="border-0 py-2 text-muted fw-bold">CONTOH RULE</th>
                            <th class="border-0 py-2 text-muted fw-bold">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $types = [
                            ['Type','string, integer, array','Cek tipe data'],
                            ['Format','email, url, date','Cek format data'],
                            ['Range','min:1, max:100, between:1,10','Cek rentang nilai'],
                            ['Length','min:5, max:255, size:10','Cek panjang string'],
                            ['Business','unique, exists, confirmed','Cek aturan bisnis'],
                        ]; @endphp
                        @foreach($types as $t)
                        <tr>
                            <td class="fw-semibold">{{ $t[0] }}</td>
                            <td><code class="small">{{ $t[1] }}</code></td>
                            <td class="text-muted">{{ $t[2] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tips --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Tips Validasi</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2">✓ DO (Lakukan)</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Validasi SEMUA input, tanpa kecuali</li>
                            <li>Gunakan whitelist approach (<code>in:a,b,c</code>)</li>
                            <li>Set maximum length untuk semua string</li>
                            <li>Gunakan Form Request untuk code organization</li>
                            <li>Tulis custom messages yang user-friendly</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small text-danger mb-2">❌ DON'T (Jangan)</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Hanya mengandalkan client-side validation</li>
                            <li>Skip validasi untuk "internal" endpoint</li>
                            <li>Trust hidden fields</li>
                            <li>Gunakan blacklist approach</li>
                            <li>Tampilkan technical error ke user</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
