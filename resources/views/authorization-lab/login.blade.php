@extends('layouts.app')
@section('title', 'Test Login - Lab Otorisasi')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Kredensial Uji Coba</h4>
        <p class="text-muted small mb-0">Gunakan akun-akun di bawah untuk mencoba perbedaan akses berdasarkan Role.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">ROLE</th>
                            <th class="border-0 py-2 text-muted fw-bold">EMAIL</th>
                            <th class="border-0 py-2 text-muted fw-bold">PASSWORD</th>
                            <th class="border-0 py-2 text-muted fw-bold">AKSES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-danger">Admin</span></td>
                            <td><code>admin@wikrama.sch.id</code></td>
                            <td><code>password</code></td>
                            <td class="text-muted">Full access & Admin Panel</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">Staff</span></td>
                            <td><code>staff@wikrama.sch.id</code></td>
                            <td><code>password</code></td>
                            <td class="text-muted">Kelola tiket yang ditugaskan</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-primary">User</span></td>
                            <td><code>budi@student.wikrama.sch.id</code></td>
                            <td><code>password</code></td>
                            <td class="text-muted">Hanya tiket sendiri</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-primary px-4">
                    <i class="bi bi-shield-lock me-2"></i> Menuju Halaman Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
