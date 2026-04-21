@extends('layouts.app')

@section('title', 'Laporan & Statistik')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan & Statistik</h4>
            <p class="text-muted small mb-0">Performa sistem dan ringkasan tiket.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Ticket Stats --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-ticket text-primary"></i> Statistik Tiket
                    </h6>
                    <div class="row g-3">
                        @php
                            $ticket_stats = [
                                ['label' => 'Total', 'value' => $ticketStats['total'], 'color' => 'primary'],
                                ['label' => 'Open', 'value' => $ticketStats['open'], 'color' => 'info'],
                                ['label' => 'In Progress', 'value' => $ticketStats['in_progress'], 'color' => 'warning'],
                                ['label' => 'Resolved', 'value' => $ticketStats['resolved'], 'color' => 'success'],
                                ['label' => 'Closed', 'value' => $ticketStats['closed'], 'color' => 'secondary'],
                            ];
                        @endphp
                        @foreach($ticket_stats as $s)
                        <div class="col-6 col-md-4 col-lg">
                            <div class="text-center p-3 rounded-3 bg-light">
                                <div class="h3 fw-bold text-{{ $s['color'] }} mb-0">{{ $s['value'] }}</div>
                                <div class="text-muted small">{{ $s['label'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Priority Breakdown --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle text-warning"></i> Breakdown Prioritas
                    </h6>
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3 border border-danger border-opacity-25 bg-danger bg-opacity-5">
                                <div class="h3 fw-bold text-danger mb-0">{{ $priorityStats['high'] }}</div>
                                <div class="small text-muted">🔴 High</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3 border border-warning border-opacity-25 bg-warning bg-opacity-5">
                                <div class="h3 fw-bold text-warning mb-0">{{ $priorityStats['medium'] }}</div>
                                <div class="small text-muted">🟡 Medium</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3 border border-success border-opacity-25 bg-success bg-opacity-5">
                                <div class="h3 fw-bold text-success mb-0">{{ $priorityStats['low'] }}</div>
                                <div class="small text-muted">🟢 Low</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Staff Performance --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-people text-info"></i> Performa Staff
                    </h6>
                    @if($staffPerformance->isEmpty())
                        <p class="text-muted small text-center py-3">Belum ada data staff.</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">STAFF</th>
                                    <th class="border-0 py-2 text-muted fw-bold">ROLE</th>
                                    <th class="border-0 py-2 text-muted fw-bold">DITUGASKAN</th>
                                    <th class="border-0 py-2 text-muted fw-bold">RESOLVED</th>
                                    <th class="border-0 py-2 text-muted fw-bold">RATE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($staffPerformance as $staff)
                                @php $rate = $staff->total_assigned > 0 ? round(($staff->resolved_count / $staff->total_assigned) * 100) : 0; @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $staff->name }}</div>
                                        <div class="text-muted" style="font-size:0.72rem">{{ $staff->email }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $staff->role === 'admin' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning' }}">
                                            {{ ucfirst($staff->role) }}
                                        </span>
                                    </td>
                                    <td>{{ $staff->total_assigned }}</td>
                                    <td>{{ $staff->resolved_count }}</td>
                                    <td style="min-width:120px">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:6px">
                                                <div class="progress-bar {{ $rate >= 70 ? 'bg-success' : ($rate >= 40 ? 'bg-warning' : 'bg-danger') }}"
                                                     style="width:{{ $rate }}%"></div>
                                            </div>
                                            <span class="text-muted" style="font-size:0.72rem;width:30px">{{ $rate }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            @if($userStats)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge text-danger"></i> Statistik User
                        <span class="badge bg-danger-subtle text-danger ms-auto small">Admin Only</span>
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="small text-muted">Total Users</span>
                            <span class="fw-bold">{{ $userStats['total'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="badge bg-danger-subtle text-danger">Admin</span>
                            <span class="fw-bold">{{ $userStats['admins'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="badge bg-warning-subtle text-warning">Staff</span>
                            <span class="fw-bold">{{ $userStats['staff'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span class="badge bg-primary-subtle text-primary">User</span>
                            <span class="fw-bold">{{ $userStats['users'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i> Info Akses
                    </h6>
                    <p class="small text-muted mb-2">Halaman ini dilindungi oleh:</p>
                    <code class="small">Gate::define('view-reports')</code>
                    <p class="small text-muted mt-2 mb-3">Hanya admin & staff yang bisa akses.</p>
                    <hr class="my-2">
                    <div class="d-flex align-items-center gap-2 small">
                        <span class="text-muted">Role Anda:</span>
                        <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-warning text-dark' }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
