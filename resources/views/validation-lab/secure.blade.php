@extends('layouts.app')
@section('title', 'Form Secure - Validation Lab')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ SECURE</span>
                <h4 class="fw-bold mb-0">Form DENGAN Server Validation</h4>
            </div>
            <p class="text-muted small mb-0">Meskipun client-side validation di-bypass, server akan tetap menolak data invalid!</p>
        </div>
        <a href="{{ route('validation-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="alert alert-success border-0 shadow-sm small mb-4">
        <i class="bi bi-shield-check me-2"></i>
        <strong>Coba bypass:</strong> Hapus atribut HTML5 via DevTools dan submit — server akan tetap mengembalikan error!
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    @if(session('success'))
                    <div class="alert alert-success border-0 small mb-3"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                    <div class="alert alert-danger border-0 small mb-3">
                        <strong><i class="bi bi-exclamation-triangle me-1"></i>Ada kesalahan:</strong>
                        <ul class="mb-0 mt-1 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                    @endif

                    <form action="{{ route('validation-lab.secure.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" required minlength="2" maxlength="100" placeholder="Masukkan nama">
                            @error('name')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            <div class="text-muted mt-1" style="font-size:0.72rem">Server: required, string, min:2, max:100</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" required placeholder="contoh@email.com">
                            @error('email')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            <div class="text-muted mt-1" style="font-size:0.72rem">Server: required, email:rfc,dns</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Umur <span class="text-danger">*</span></label>
                            <input type="number" name="age" class="form-control bg-light border-0 @error('age') is-invalid @enderror"
                                value="{{ old('age') }}" required min="17" max="100" placeholder="Masukkan umur">
                            @error('age')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            <div class="text-muted mt-1" style="font-size:0.72rem">Server: required, integer, min:17, max:100</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Prioritas <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select bg-light border-0 @error('priority') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('priority')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            <div class="text-muted mt-1" style="font-size:0.72rem">Server: required, in:low,medium,high (WHITELIST!)</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Pesan <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control bg-light border-0 @error('message') is-invalid @enderror"
                                required minlength="10" maxlength="1000" rows="3" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            <div class="text-muted mt-1" style="font-size:0.72rem">Server: required, string, min:10, max:1000</div>
                        </div>
                        <button type="submit" class="btn btn-success px-4 fw-semibold">
                            <i class="bi bi-send me-2"></i> Submit (Dengan Server Validation)
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Server-Side Validation Code</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>$validated = $request->validate([
    'name'     => 'required|string|min:2|max:100',
    'email'    => 'required|email:rfc,dns',
    'age'      => 'required|integer|min:17|max:100',
    'priority' => 'required|in:low,medium,high',
    'message'  => 'required|string|min:10|max:1000',
], [
    'name.required' => 'Nama wajib diisi.',
    'name.min'      => 'Nama minimal :min karakter.',
    // ... custom messages lainnya
]);</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-success"></i>Data Valid yang Masuk</h6>
                        @if(count($submissions) > 0)
                        <form action="{{ route('validation-lab.secure.clear') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm px-2"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </div>
                    @forelse($submissions as $i => $data)
                    <div class="p-3 rounded-3 mb-2 bg-success bg-opacity-5 border border-success border-opacity-25 small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold text-success">#{{ $i+1 }}</span>
                            <span class="text-muted" style="font-size:0.72rem">{{ $data['submitted_at'] ?? '-' }}</span>
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <div><span class="text-muted">Nama:</span> {{ $data['name'] }}</div>
                            <div><span class="text-muted">Email:</span> {{ $data['email'] }}</div>
                            <div><span class="text-muted">Umur:</span> {{ $data['age'] }} tahun</div>
                            <div><span class="text-muted">Prioritas:</span>
                                <span class="badge {{ $data['priority'] == 'high' ? 'bg-danger-subtle text-danger' : ($data['priority'] == 'medium' ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success') }}">{{ ucfirst($data['priority']) }}</span>
                            </div>
                            <div><span class="text-muted">Pesan:</span> {{ $data['message'] }}</div>
                        </div>
                        <div class="badge bg-success-subtle text-success mt-2" style="font-size:0.65rem"><i class="bi bi-check-circle me-1"></i>Verified! Data telah divalidasi server.</div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                        <span class="small">Belum ada data valid. Submit form untuk melihat!</span>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Perbandingan</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold"></th>
                                    <th class="border-0 py-2 text-center text-danger fw-bold">Vulnerable</th>
                                    <th class="border-0 py-2 text-center text-success fw-bold">Secure</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $rows = [['Server Validation','❌ Tidak','✅ Ya'],['Bisa Bypass?','❌ Ya','✅ Tidak'],['Data Aman?','❌ Tidak','✅ Ya'],['Production Ready?','❌ TIDAK!','✅ Ya']]; @endphp
                                @foreach($rows as $r)
                                <tr>
                                    <td>{{ $r[0] }}</td>
                                    <td class="text-center text-danger">{{ $r[1] }}</td>
                                    <td class="text-center text-success">{{ $r[2] }}</td>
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
@endsection
