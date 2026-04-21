@extends('layouts.app')

@section('title', 'Buat Tiket Baru')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <h4 class="fw-bold mb-0">Buat Tiket Baru</h4>
            <p class="text-muted small mb-0">Sampaikan kendala Anda, tim support siap membantu.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    @if($errors->any())
                    <div class="alert alert-danger border-0 border-start border-danger border-4 small mb-4">
                        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-2 ps-3">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('tickets.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">

                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold small text-muted text-uppercase">Judul Tiket <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control bg-light border-0 @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="Apa kendala Anda?" required>
                                @error('title')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Tingkat Prioritas <span class="text-danger">*</span></label>
                                <div class="d-flex gap-2">
                                    <input type="radio" class="btn-check" name="priority" id="low" value="low" {{ old('priority') == 'low' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary btn-sm flex-grow-1" for="low">🟢 Low</label>

                                    <input type="radio" class="btn-check" name="priority" id="medium" value="medium" {{ old('priority', 'medium') == 'medium' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary btn-sm flex-grow-1" for="medium">🟡 Medium</label>

                                    <input type="radio" class="btn-check" name="priority" id="high" value="high" {{ old('priority') == 'high' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary btn-sm flex-grow-1" for="high">🔴 High</label>
                                </div>
                                @error('priority')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="category" class="form-label fw-semibold small text-muted text-uppercase">Kategori <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="text" name="category" id="category"
                                    class="form-control bg-light border-0 @error('category') is-invalid @enderror"
                                    value="{{ old('category') }}" placeholder="Contoh: Teknis, Akun, Jaringan">
                                @error('category')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold small text-muted text-uppercase">Deskripsi Masalah <span class="text-danger">*</span></label>
                                <textarea name="description" id="description"
                                    class="form-control bg-light border-0 @error('description') is-invalid @enderror"
                                    rows="5" placeholder="Ceritakan detail masalahnya di sini..." required>{{ old('description') }}</textarea>
                                @error('description')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold">
                                    Kirim Tiket <i class="bi bi-send ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Info Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Keamanan & Validasi</h6>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-3">
                            <i class="bi bi-shield-check text-success mt-1 flex-shrink-0"></i>
                            <div class="small">
                                <div class="fw-semibold">CSRF Protection</div>
                                <div class="text-muted">Form dilindungi dari serangan Cross-Site Request Forgery.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-lock text-success mt-1 flex-shrink-0"></i>
                            <div class="small">
                                <div class="fw-semibold">Server Validation</div>
                                <div class="text-muted">Input divalidasi ketat di sisi server (StoreTicketRequest).</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-regex text-success mt-1 flex-shrink-0"></i>
                            <div class="small">
                                <div class="fw-semibold">XSS Sanitization</div>
                                <div class="text-muted">Tag HTML berbahaya otomatis dibersihkan oleh sistem.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
