@extends('layouts.app')
@section('title', '403 - Akses Ditolak')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column align-items-center justify-content-center text-center py-5">
        <i class="bi bi-shield-exclamation text-danger mb-3" style="font-size:5rem;opacity:0.8"></i>
        <h1 class="fw-bold display-4 mb-1">403</h1>
        <h4 class="fw-bold mb-2">Akses Ditolak</h4>
        <p class="text-muted mb-4" style="max-width:480px">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
        </p>

        <div class="alert alert-danger border-0 shadow-sm small mb-4" style="max-width:480px">
            <i class="bi bi-info-circle me-2"></i>
            <strong>OWASP A01:2021 - Broken Access Control</strong><br>
            Sistem mendeteksi Anda mencoba mengakses resource yang tidak diizinkan.
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-primary px-4">
                <i class="bi bi-house me-2"></i> Kembali ke Dashboard
            </a>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-2"></i> Halaman Sebelumnya
            </a>
        </div>

        @if(config('app.debug'))
        <div class="card border-0 shadow-sm mt-5 text-start" style="max-width:480px;width:100%">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 small text-muted text-uppercase"><i class="bi bi-bug me-2"></i>Debug Info</h6>
                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">User</span>
                        <span class="fw-semibold">{{ auth()->user()->name ?? 'Guest' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Role</span>
                        <span class="fw-semibold">{{ auth()->user()->role ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">URL</span>
                        <code class="small">{{ request()->url() }}</code>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Method</span>
                        <code class="small">{{ request()->method() }}</code>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
