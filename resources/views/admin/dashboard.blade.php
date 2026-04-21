@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Admin Dashboard</h4>
            <p class="text-muted small mb-0">Ringkasan sistem dan aktivitas terkini.</p>
        </div>
        <span class="badge rounded-pill bg-danger px-3 py-2">Admin Only</span>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        @php
            $stats_cards = [
                ['label' => 'Total Users', 'value' => $stats['total_users'], 'icon' => 'bi-people', 'color' => 'primary'],
                ['label' => 'Total Tiket', 'value' => $stats['total_tickets'], 'icon' => 'bi-ticket', 'color' => 'info'],
                ['label' => 'Tiket Open', 'value' => $stats['open_tickets'], 'icon' => 'bi-envelope-open', 'color' => 'warning'],
                ['label' => 'Belum Ditugaskan', 'value' => $stats['unassigned_tickets'], 'icon' => 'bi-person-x', 'color' => 'danger'],
            ];
        @endphp
        @foreach($stats_cards as $card)
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-{{ $card['color'] }} bg-opacity-10 text-{{ $card['color'] }} rounded-3 p-3">
                        <i class="bi {{ $card['icon'] }} fs-4"></i>
                    </div>
                    <div>
                        <div class="h4 fw-bold mb-0">{{ $card['value'] }}</div>
                        <div class="text-muted small">{{ $card['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Quick Actions --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-lightning-charge text-warning"></i> Aksi Cepat
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-sm text-start">
                            <i class="bi bi-people me-2"></i> Kelola Users
                        </a>
                        <a href="{{ route('admin.tickets') }}" class="btn btn-outline-info btn-sm text-start">
                            <i class="bi bi-ticket-detailed me-2"></i> Semua Tiket
                        </a>
                        <a href="{{ route('admin.tickets', ['unassigned' => true]) }}" class="btn btn-outline-warning btn-sm text-start">
                            <i class="bi bi-person-x me-2"></i> Tiket Belum Ditugaskan
                            <span class="badge bg-warning text-dark ms-1">{{ $stats['unassigned_tickets'] }}</span>
                        </a>
                        <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary btn-sm text-start">
                            <i class="bi bi-graph-up me-2"></i> Laporan & Statistik
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Tickets --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-primary"></i> Tiket Terbaru
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        @forelse($recentTickets as $ticket)
                        <a href="{{ route('tickets.show', $ticket) }}" class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light text-decoration-none text-dark hover-row">
                            <div>
                                <div class="fw-semibold small">#{{ $ticket->id }} — {{ Str::limit($ticket->title, 40) }}</div>
                                <div class="text-muted" style="font-size:0.75rem">{{ $ticket->user->name }} · {{ $ticket->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize ms-2 flex-shrink-0">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </a>
                        @empty
                        <p class="text-muted small text-center py-3">Belum ada tiket.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm mt-4 small">
        <i class="bi bi-shield-check me-2"></i>
        Halaman ini dilindungi oleh Gate <code>access-admin</code>. Hanya user dengan role <code>admin</code> yang dapat mengakses.
    </div>
</div>

@push('styles')
<style>
    .icon-box { flex-shrink: 0; }
    .hover-row { transition: background 0.15s; }
    .hover-row:hover { background-color: #e9ecef !important; }
</style>
@endpush
@endsection
