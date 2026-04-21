@extends('layouts.app')

@section('title', 'Semua Tiket - Admin')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Semua Tiket</h4>
            <p class="text-muted small mb-0">Kelola dan pantau seluruh tiket sistem.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.tickets') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Prioritas</label>
                    <select name="priority" class="form-select form-select-sm">
                        <option value="">Semua Prioritas</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-center gap-2 pt-3">
                    <div class="form-check mb-0">
                        <input type="checkbox" class="form-check-input" name="unassigned" value="1" id="unassigned" {{ request('unassigned') ? 'checked' : '' }}>
                        <label class="form-check-label small" for="unassigned">Belum Ditugaskan</label>
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('admin.tickets') }}" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted small fw-bold">ID</th>
                            <th class="py-3 border-0 text-muted small fw-bold">JUDUL</th>
                            <th class="py-3 border-0 text-muted small fw-bold">DIBUAT OLEH</th>
                            <th class="py-3 border-0 text-muted small fw-bold">DITUGASKAN KE</th>
                            <th class="py-3 border-0 text-muted small fw-bold">PRIORITAS</th>
                            <th class="py-3 border-0 text-muted small fw-bold">STATUS</th>
                            <th class="px-4 py-3 border-0 text-muted small fw-bold text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr>
                            <td class="px-4 text-muted small">#{{ $ticket->id }}</td>
                            <td>
                                <a href="{{ route('tickets.show', $ticket) }}" class="fw-semibold text-dark text-decoration-none small">
                                    {{ Str::limit($ticket->title, 45) }}
                                </a>
                            </td>
                            <td class="small text-muted">{{ $ticket->user->name }}</td>
                            <td>
                                @if($ticket->assignee)
                                    <span class="badge bg-info-subtle text-info">{{ $ticket->assignee->name }}</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $ticket->priority_badge }} bg-opacity-10 text-uppercase small border">
                                    {{ $ticket->priority }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">
                                    {{ str_replace('_', ' ', $ticket->status) }}
                                </span>
                            </td>
                            <td class="px-4 text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-secondary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(!$ticket->assigned_to)
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#assignModal{{ $ticket->id }}" title="Tugaskan">
                                        <i class="bi bi-person-plus"></i>
                                    </button>
                                    @endif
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

                        @if(!$ticket->assigned_to)
                        <div class="modal fade" id="assignModal{{ $ticket->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('admin.tickets.assign', $ticket) }}" method="POST">
                                        @csrf
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold">Tugaskan Tiket #{{ $ticket->id }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-muted mb-3">{{ Str::limit($ticket->title, 50) }}</p>
                                            <select name="assigned_to" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Staff --</option>
                                                @foreach($staffList as $staff)
                                                <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $staff->role }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm btn-primary">Tugaskan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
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
        <div class="card-footer bg-white border-0 pt-0 pb-3 px-4">
            {{ $tickets->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
