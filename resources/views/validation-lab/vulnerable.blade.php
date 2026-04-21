@extends('layouts.app')
@section('title', 'Form Vulnerable - Validation Lab')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE</span>
                <h4 class="fw-bold mb-0">Form TANPA Server Validation</h4>
            </div>
            <p class="text-muted small mb-0">Client-side validation (HTML5) bisa dengan mudah di-bypass menggunakan DevTools!</p>
        </div>
        <a href="{{ route('validation-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-octagon-fill me-2"></i>
        <strong>Cara bypass:</strong> Buka DevTools (F12) → Inspect input → Hapus atribut <code>required</code>, <code>min</code>, <code>max</code> → Submit!
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3 border-danger border-opacity-25">
                <div class="card-body p-4">
                    @if(session('success'))
                    <div class="alert alert-warning border-0 small mb-3"><i class="bi bi-exclamation-triangle me-1"></i>{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('validation-lab.vulnerable.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0"
                                required minlength="2" maxlength="100" placeholder="Masukkan nama">
                            <div class="text-muted mt-1" style="font-size:0.72rem">HTML5: required, minlength=2, maxlength=100</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control bg-light border-0"
                                required placeholder="contoh@email.com">
                            <div class="text-muted mt-1" style="font-size:0.72rem">HTML5: type=email, required</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Umur <span class="text-danger">*</span></label>
                            <input type="number" name="age" class="form-control bg-light border-0"
                                required min="17" max="100" placeholder="Masukkan umur">
                            <div class="text-muted mt-1" style="font-size:0.72rem">HTML5: type=number, min=17, max=100</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Prioritas <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select bg-light border-0" required>
                                <option value="">-- Pilih --</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                            <div class="text-muted mt-1" style="font-size:0.72rem">HTML5: required (tapi value bisa diubah via DevTools!)</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Pesan <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control bg-light border-0"
                                required minlength="10" maxlength="1000" rows="3" placeholder="Tulis pesan Anda..."></textarea>
                            <div class="text-muted mt-1" style="font-size:0.72rem">HTML5: required, minlength=10, maxlength=1000</div>
                        </div>
                        <button type="submit" class="btn btn-danger px-4 fw-semibold">
                            <i class="bi bi-send me-2"></i> Submit (Tanpa Server Validation)
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm border-warning border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-tools me-2 text-warning"></i>Cara Bypass Client-Side Validation</h6>
                    <ol class="small text-muted ps-3 mb-0">
                        <li>Buka <strong>DevTools</strong> (F12 atau Ctrl+Shift+I)</li>
                        <li>Klik tab <strong>Elements/Inspector</strong></li>
                        <li>Klik kanan pada input → <strong>Inspect</strong></li>
                        <li>Hapus atribut: <code>required</code>, <code>min</code>, <code>max</code>, <code>pattern</code></li>
                        <li>Ubah <code>type="email"</code> menjadi <code>type="text"</code></li>
                        <li>Submit form dengan data invalid!</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-danger"></i>Data yang Masuk</h6>
                        @if(count($submissions) > 0)
                        <form action="{{ route('validation-lab.vulnerable.clear') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm px-2"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </div>
                    @forelse($submissions as $i => $data)
                    @php
                        $issues = [];
                        if(empty($data['name'])) $issues[] = 'Nama kosong';
                        if(empty($data['email'])) $issues[] = 'Email kosong';
                        elseif(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $issues[] = 'Email invalid';
                        if(empty($data['age'])) $issues[] = 'Umur kosong';
                        elseif(!is_numeric($data['age'])) $issues[] = 'Umur bukan angka';
                        elseif($data['age'] < 17 || $data['age'] > 100) $issues[] = 'Umur di luar range';
                        if(!in_array($data['priority'] ?? '', ['low','medium','high'])) $issues[] = 'Priority invalid';
                        if(empty($data['message'])) $issues[] = 'Pesan kosong';
                        elseif(strlen($data['message']) < 10) $issues[] = 'Pesan terlalu pendek';
                    @endphp
                    <div class="p-3 rounded-3 mb-2 bg-light border small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">#{{ $i+1 }}</span>
                            <span class="text-muted" style="font-size:0.72rem">{{ $data['submitted_at'] ?? '-' }}</span>
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <div><span class="text-muted">Nama:</span> <code>{{ $data['name'] ?? '(kosong)' }}</code></div>
                            <div><span class="text-muted">Email:</span> <code>{{ $data['email'] ?? '(kosong)' }}</code></div>
                            <div><span class="text-muted">Umur:</span> <code>{{ $data['age'] ?? '(kosong)' }}</code></div>
                            <div><span class="text-muted">Priority:</span> <code>{{ $data['priority'] ?? '(kosong)' }}</code></div>
                            <div><span class="text-muted">Pesan:</span> <code>{{ Str::limit($data['message'] ?? '(kosong)', 40) }}</code></div>
                        </div>
                        @if(count($issues) > 0)
                        <div class="badge bg-danger-subtle text-danger mt-2" style="font-size:0.65rem">⚠️ Issues: {{ implode(', ', $issues) }}</div>
                        @else
                        <div class="badge bg-success-subtle text-success mt-2" style="font-size:0.65rem">✅ Data valid (kebetulan)</div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                        <span class="small">Belum ada data. Submit form untuk melihat!</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
