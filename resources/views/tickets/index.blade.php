@extends('layouts.app')

@section('title', 'Daftar Tiket')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ auth()->user()->isUser() ? 'Tiket Saya' : 'Semua Tiket Support' }}</h4>
            <p class="text-muted small mb-0">
                @if(auth()->user()->isAdmin()) Kelola dan pantau seluruh tiket sistem.
                @elseif(auth()->user()->isStaff()) Kelola tiket yang ditugaskan kepada Anda.
                @else Pantau status permintaan bantuan Anda.
                @endif
            </p>
        </div>
        @can('create', App\Models\Ticket::class)
        <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Buat Tiket
        </a>
        @endcan
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                        <i class="bi bi-envelope-open fs-5"></i>
                    </div>
                    <div>
                        <div class="h5 fw-bold mb-0">{{ \App\Models\Ticket::where('status', 'open')->count() }}</div>
                        <div class="text-muted" style="font-size:0.75rem">Open</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-info bg-opacity-10 text-info rounded-3 p-2">
                        <i class="bi bi-gear-wide-connected fs-5"></i>
                    </div>
                    <div>
                        <div class="h5 fw-bold mb-0">{{ \App\Models\Ticket::where('status', 'in_progress')->count() }}</div>
                        <div class="text-muted" style="font-size:0.75rem">In Progress</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-success bg-opacity-10 text-success rounded-3 p-2">
                        <i class="bi bi-check2-circle fs-5"></i>
                    </div>
                    <div>
                        <div class="h5 fw-bold mb-0">{{ \App\Models\Ticket::where('status', 'closed')->count() }}</div>
                        <div class="text-muted" style="font-size:0.75rem">Closed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter (Admin/Staff) --}}
    @can('view-all-tickets')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('tickets.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                <span class="small text-muted fw-semibold"><i class="bi bi-funnel me-1"></i>Filter:</span>
                <select name="status" class="form-select form-select-sm" style="width:auto">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm px-3">Terapkan</button>
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
            </form>
        </div>
    </div>
    @endcan

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted small fw-bold">JUDUL TIKET</th>
                            <th class="py-3 border-0 text-muted small fw-bold text-center">STATUS</th>
                            <th class="py-3 border-0 text-muted small fw-bold text-center">PRIORITAS</th>
                            <th class="py-3 border-0 text-muted small fw-bold">DIBUAT OLEH</th>
                            <th class="px-4 py-3 border-0 text-muted small fw-bold text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="fw-semibold text-dark text-decoration-none small">
                                        {{ $ticket->title }}
                                    </a>
                                    @if($ticket->assigned_to === auth()->id())
                                        <span class="badge bg-info-subtle text-info" style="font-size:0.65rem">Assigned to you</span>
                                    @endif
                                </div>
                                <div class="text-muted" style="font-size:0.75rem">
                                    {{ Str::limit($ticket->description, 60) }}
                                    <span class="ms-2"><i class="bi bi-clock me-1"></i>{{ $ticket->created_at->diffForHumans() }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">
                                    {{ str_replace('_', ' ', $ticket->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $ticket->priority_badge }} bg-opacity-10 text-uppercase border" style="font-size:0.65rem">
                                    {{ $ticket->priority }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $ticket->user->name ?? 'Unknown' }}</div>
                                @if($ticket->assignee)
                                    <div class="text-primary" style="font-size:0.72rem"><i class="bi bi-person-badge me-1"></i>{{ $ticket->assignee->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-secondary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @can('update', $ticket)
                                    <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @endcan
                                    @can('delete', $ticket)
                                    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus tiket ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                Tidak ada tiket ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($tickets->hasPages())
        <div class="card-footer bg-white border-0 pb-3 px-4">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>

    {{-- RBAC Info --}}
    <div class="card border-0 shadow-sm mt-4 bg-light">
        <div class="card-body p-3">
            <h6 class="fw-bold mb-2 small"><i class="bi bi-shield-lock me-2 text-primary"></i>Hak Akses: {{ ucfirst(auth()->user()->role) }}</h6>
            <div class="d-flex flex-wrap gap-3">
                @php
                    $perms = [
                        ['label' => 'Buat Tiket', 'gate' => 'create', 'model' => App\Models\Ticket::class],
                    ];
                @endphp
                <span class="small">
                    <i class="bi @can('create', App\Models\Ticket::class) bi-check-circle-fill text-success @else bi-x-circle-fill text-danger @endcan me-1"></i>Buat Tiket
                </span>
                <span class="small">
                    <i class="bi @can('view-all-tickets') bi-check-circle-fill text-success @else bi-x-circle-fill text-danger @endcan me-1"></i>Lihat Semua Tiket
                </span>
                <span class="small">
                    <i class="bi @can('assign-tickets') bi-check-circle-fill text-success @else bi-x-circle-fill text-danger @endcan me-1"></i>Assign Staff
                </span>
                <span class="small">
                    <i class="bi @can('access-admin') bi-check-circle-fill text-success @else bi-x-circle-fill text-danger @endcan me-1"></i>Akses Admin Panel
                </span>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .icon-box { flex-shrink: 0; }
</style>
@endpush
@endsection
