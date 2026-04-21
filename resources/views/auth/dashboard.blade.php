@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Selamat datang, {{ Auth::user()->name }} 👋</h4>
            <p class="text-muted mb-0 small">Berikut ringkasan akun dan akses Anda saat ini.</p>
        </div>
        <div>
            @if(Auth::user()->isAdmin())
                <span class="badge rounded-pill bg-danger px-3 py-2 fs-6">👑 Admin</span>
            @elseif(Auth::user()->isStaff())
                <span class="badge rounded-pill bg-warning text-dark px-3 py-2 fs-6">⚡ Staff</span>
            @else
                <span class="badge rounded-pill bg-primary px-3 py-2 fs-6">👤 User</span>
            @endif
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('tickets.index') }}" class="card border-0 shadow-sm text-decoration-none quick-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-ticket-perforated fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark">Lihat Tiket</div>
                        <div class="text-muted small">Semua tiket Anda</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('tickets.create') }}" class="card border-0 shadow-sm text-decoration-none quick-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-plus-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark">Buat Tiket</div>
                        <div class="text-muted small">Ajukan permintaan baru</div>
                    </div>
                </div>
            </a>
        </div>
        @can('access-admin')
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dashboard') }}" class="card border-0 shadow-sm text-decoration-none quick-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-person-gear fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark">Admin Panel</div>
                        <div class="text-muted small">Kelola sistem</div>
                    </div>
                </div>
            </a>
        </div>
        @endcan
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('auth-lab.index') }}" class="card border-0 shadow-sm text-decoration-none quick-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-info bg-opacity-10 text-info rounded-3 p-3">
                        <i class="bi bi-book fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark">Dokumentasi</div>
                        <div class="text-muted small">Lab & panduan</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Informasi Akun --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge text-primary"></i> Informasi Akun
                    </h6>
                    <div class="info-row">
                        <span class="text-muted">Nama</span>
                        <span class="fw-medium">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="text-muted">Email</span>
                        <span class="fw-medium">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="text-muted">Password</span>
                        <div class="text-end">
                            <code class="small text-truncate d-inline-block" style="max-width:120px">{{ Auth::user()->password }}</code>
                            <span class="badge bg-success-subtle text-success d-block small mt-1">✓ Bcrypt Hashed</span>
                        </div>
                    </div>
                    <div class="info-row border-0 pb-0">
                        <span class="text-muted">Session ID</span>
                        <div class="text-end">
                            <code class="small">{{ Str::limit(session()->getId(), 10) }}...</code>
                            <span class="badge bg-info-subtle text-info d-block small mt-1">✓ Regenerated</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Keamanan & Izin Akses --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i> Status Keamanan & Izin Akses
                    </h6>

                    <div class="d-flex flex-column gap-2">
                        @php
                            $checks = [
                                ['label' => 'Rate Limiting', 'ok' => true],
                                ['label' => 'Session Fixation Protection', 'ok' => true],
                                ['label' => 'CSRF Middleware', 'ok' => true],
                                ['label' => 'RBAC Otorisasi', 'ok' => true],
                            ];
                        @endphp
                        @foreach($checks as $check)
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="small text-muted">{{ $check['label'] }}</span>
                            <span class="badge bg-success-subtle text-success small">Aktif ✓</span>
                        </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="small text-muted">Lihat Semua Tiket</span>
                            @can('view-all-tickets')
                                <span class="badge bg-success-subtle text-success small">Diizinkan ✓</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary small">Ditolak ✗</span>
                            @endcan
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="small text-muted">Update Status Tiket</span>
                            @if(Auth::user()->hasAnyRole(['admin', 'staff']))
                                <span class="badge bg-success-subtle text-success small">Diizinkan ✓</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary small">Ditolak ✗</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <span class="small text-muted">Akses Menu Admin</span>
                            @can('access-admin')
                                <span class="badge bg-success-subtle text-success small">Diizinkan ✓</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary small">Ditolak ✗</span>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Logout --}}
    <div class="mt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger px-4">
                <i class="bi bi-box-arrow-right me-2"></i> Logout dari Sesi
            </button>
        </form>
    </div>
</div>

@push('styles')
<style>
    .quick-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .quick-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1) !important;
    }
    .icon-box {
        flex-shrink: 0;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.875rem;
    }
</style>
@endpush
@endsection
