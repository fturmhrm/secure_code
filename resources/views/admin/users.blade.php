@extends('layouts.app')

@section('title', 'Kelola Users')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Users</h4>
            <p class="text-muted small mb-0">Daftar seluruh pengguna yang terdaftar di sistem.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted small fw-bold">ID</th>
                            <th class="py-3 border-0 text-muted small fw-bold">NAMA</th>
                            <th class="py-3 border-0 text-muted small fw-bold">EMAIL</th>
                            <th class="py-3 border-0 text-muted small fw-bold">ROLE</th>
                            <th class="py-3 border-0 text-muted small fw-bold">TIKET</th>
                            <th class="px-4 py-3 border-0 text-muted small fw-bold">BERGABUNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="px-4 text-muted small">{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold" style="width:34px;height:34px;font-size:0.8rem">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold small">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="small text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger-subtle text-danger">Admin</span>
                                @elseif($user->role === 'staff')
                                    <span class="badge bg-warning-subtle text-warning">Staff</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary">User</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ $user->tickets_count }} tiket</span>
                            </td>
                            <td class="px-4 small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
        <div class="card-footer bg-white border-0 pb-3 px-4">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    <div class="alert alert-info border-0 shadow-sm mt-4 small">
        <i class="bi bi-shield-check me-2"></i>
        Halaman ini dilindungi oleh Gate <code>manage-users</code>. Hanya admin yang dapat melihat daftar users.
    </div>
</div>
@endsection
