@extends('layouts.app')
@section('title', 'Show Users - Vulnerable Database')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Database Exposed!</h4>
        <p class="text-muted small mb-0">Halaman ini menunjukkan betapa bahayanya menyimpan password <strong>PLAINTEXT</strong>.</p>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-octagon-fill me-2"></i>
        Jika database bocor, semua password langsung terekspos dan bisa digunakan untuk login ke akun manapun!
    </div>

    {{-- Vulnerable Table --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="px-4 py-3 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-database-exclamation text-danger"></i>
                <span class="fw-bold small">Tabel: vulnerable_users <span class="badge bg-danger-subtle text-danger ms-1">Password Plaintext!</span></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-bold">ID</th>
                            <th class="py-3 border-0 text-muted fw-bold">NAMA</th>
                            <th class="py-3 border-0 text-muted fw-bold">EMAIL</th>
                            <th class="py-3 border-0 text-muted fw-bold">PASSWORD ⚠</th>
                            <th class="px-4 py-3 border-0 text-muted fw-bold">DIBUAT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="px-4">{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <code class="text-danger fw-bold">{{ $user->password }}</code>
                                <span class="badge bg-danger-subtle text-danger ms-1" style="font-size:0.65rem">EXPOSED!</span>
                            </td>
                            <td class="px-4 text-muted">{{ $user->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                                Belum ada user.
                                <a href="{{ route('vulnerable.register') }}" class="btn btn-sm btn-danger mt-2 d-block mx-auto" style="width:fit-content">Register untuk Demo</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Secure Table --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="px-4 py-3 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-success"></i>
                <span class="fw-bold small">Tabel: users <span class="badge bg-success-subtle text-success ms-1">Password Hashed (Aman)</span></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-bold">ID</th>
                            <th class="py-3 border-0 text-muted fw-bold">NAMA</th>
                            <th class="py-3 border-0 text-muted fw-bold">EMAIL</th>
                            <th class="px-4 py-3 border-0 text-muted fw-bold">PASSWORD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $secureUsers = \App\Models\User::take(5)->get(); @endphp
                        @forelse($secureUsers as $user)
                        <tr>
                            <td class="px-4">{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="px-4">
                                <code class="text-muted small">{{ Str::limit($user->password, 45) }}...</code>
                                <span class="badge bg-success-subtle text-success ms-1" style="font-size:0.65rem">bcrypt</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada user secure.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Key Takeaways --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Key Takeaways</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small text-danger mb-2">❌ Vulnerable (Plaintext)</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Password langsung terbaca</li>
                            <li>Jika DB bocor = semua akun compromised</li>
                            <li>Bisa digunakan untuk credential stuffing</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2">✓ Secure (Hashed)</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Password tidak bisa di-reverse</li>
                            <li>Jika DB bocor = password tetap aman</li>
                            <li>Setiap hash unik (ada salt)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('auth-lab.comparison') }}" class="btn btn-primary px-4">
            <i class="bi bi-arrows-angle-expand me-2"></i> Lihat Full Comparison
        </a>
    </div>
</div>
@endsection
