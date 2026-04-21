@extends('layouts.app')
@section('title', 'Secure - My Tickets')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ SECURE VERSION</span>
                <h4 class="fw-bold mb-0">{{ auth()->user()->isAdmin() ? 'All Tickets (Admin)' : 'My Tickets' }}</h4>
            </div>
            <p class="text-muted small mb-0">Halaman ini hanya menampilkan tiket milik Anda. Policy aktif.</p>
        </div>
        <span class="badge bg-secondary-subtle text-secondary">{{ $tickets->count() }} tiket</span>
    </div>

    <div class="alert alert-success border-0 shadow-sm small mb-4">
        <i class="bi bi-shield-check me-2"></i>
        <strong>SECURE VERSION — Dilindungi Policy.</strong>
        @if(auth()->user()->isAdmin()) Sebagai <strong>Admin</strong>, Anda bisa melihat semua tiket.
        @else Anda hanya melihat tiket milik Anda sendiri. @endif
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-bold">ID</th>
                            <th class="py-3 border-0 text-muted fw-bold">JUDUL</th>
                            @if(auth()->user()->isAdmin())
                            <th class="py-3 border-0 text-muted fw-bold">OWNER</th>
                            @endif
                            <th class="py-3 border-0 text-muted fw-bold">STATUS</th>
                            <th class="py-3 border-0 text-muted fw-bold">PRIORITAS</th>
                            <th class="px-4 py-3 border-0 text-muted fw-bold text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr>
                            <td class="px-4 text-muted">#{{ $ticket->id }}</td>
                            <td>
                                <a href="{{ route('bac-lab.secure.tickets.show', $ticket) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $ticket->title }}
                                </a>
                            </td>
                            @if(auth()->user()->isAdmin())
                            <td>
                                <div class="small fw-semibold">{{ $ticket->user->name }}</div>
                                <div class="text-muted" style="font-size:0.72rem">{{ $ticket->user->email }}</div>
                            </td>
                            @endif
                            <td><span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">{{ str_replace('_',' ',$ticket->status) }}</span></td>
                            <td><span class="badge {{ $ticket->priority_badge }} bg-opacity-10 text-uppercase border" style="font-size:0.65rem">{{ $ticket->priority }}</span></td>
                            <td class="px-4 text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('bac-lab.secure.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                    @can('update', $ticket)
                                    <a href="{{ route('bac-lab.secure.tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center py-4 text-muted">Tidak ada tiket.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>SecureController.php</span></div>
            <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ GUNAKAN INI!</span>
public function index()
{
    $user = auth()->user();
    if ($user->isAdmin()) {
        $tickets = Ticket::with('user')->latest()->get();
    } else {
        <span class="text-success">// User biasa hanya lihat milik sendiri</span>
        $tickets = $user->tickets()->latest()->get();
    }
    return view(...);
}</code></pre>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('bac-lab.vulnerable.tickets.index') }}" class="btn btn-outline-danger btn-sm px-4">
            <i class="bi bi-exclamation-triangle me-1"></i> Bandingkan dengan Versi Vulnerable
        </a>
    </div>
</div>
@endsection
