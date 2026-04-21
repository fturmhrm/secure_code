@extends('layouts.app')
@section('title', 'Lab Otorisasi (RBAC)')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lab Otorisasi (RBAC)</h4>
        <p class="text-muted small mb-0">Mempelajari Role-Based Access Control pada Laravel.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Skenario Lab</h6>
            <p class="text-muted small mb-3">Sistem ini menggunakan 3 jenis Role (Peran) untuk membatasi akses:</p>
            <div class="d-flex flex-column gap-2 mb-4">
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                    <span class="badge bg-danger px-2 py-1 flex-shrink-0">Admin</span>
                    <span class="small text-muted">Memiliki akses penuh ke seluruh sistem (Dashboard Admin, Kelola User, Semua Tiket).</span>
                </div>
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                    <span class="badge bg-warning text-dark px-2 py-1 flex-shrink-0">Staff</span>
                    <span class="small text-muted">Bisa melihat laporan dan menangani tiket yang ditugaskan kepadanya.</span>
                </div>
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                    <span class="badge bg-primary px-2 py-1 flex-shrink-0">User</span>
                    <span class="small text-muted">Hanya bisa membuat tiket dan melihat tiket miliknya sendiri.</span>
                </div>
            </div>
            <a href="{{ route('authorization-lab.login') }}" class="btn btn-primary px-4">
                <i class="bi bi-arrow-right-circle me-2"></i> Mulai Simulasi Login
            </a>
        </div>
    </div>
</div>
@endsection
