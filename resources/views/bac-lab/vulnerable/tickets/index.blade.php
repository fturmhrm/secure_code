@extends('layouts.app')
@section('title', 'Vulnerable - My Tickets')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE VERSION</span>
                <h4 class="fw-bold mb-0">My Tickets (Vulnerable)</h4>
            </div>
            <p class="text-muted small mb-0">Tidak ada authorization check — IDOR vulnerability aktif!</p>
        </div>
        <span class="badge bg-secondary-subtle text-secondary">{{ $tickets->count() }} tiket</span>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>IDOR VULNERABILITY!</strong> Ganti ID di URL untuk akses tiket orang lain:
        @if(auth()->user()->email === 'attacker@test.com')
            <code class="ms-1">/bac-lab/vulnerable/tickets/<span class="text-danger">6</span></code> → Tiket milik victim! 🎯
        @else
            <code class="ms-1">/bac-lab/vulnerable/tickets/<span class="text-danger">{id_lain}</span></code>
        @endif
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-bold">ID</th>
                            <th class="py-3 border-0 text-muted fw-bold">JUDUL</th>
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
                                <a href="{{ route('bac-lab.vulnerable.tickets.show', $ticket->id) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $ticket->title }}
                                </a>
                            </td>
                            <td><span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">{{ str_replace('_',' ',$ticket->status) }}</span></td>
                            <td><span class="badge {{ $ticket->priority_badge }} bg-opacity-10 text-uppercase border" style="font-size:0.65rem">{{ $ticket->priority }}</span></td>
                            <td class="px-4 text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('bac-lab.vulnerable.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('bac-lab.vulnerable.tickets.edit', $ticket->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada tiket.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>VulnerableController.php — JANGAN DITIRU!</span></div>
            <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// ❌ VULNERABLE: Tidak ada filter ownership</span>
public function index()
{
    $tickets = Ticket::with('user')->latest()->get();
    return view(...);
}</code></pre>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('bac-lab.secure.tickets.index') }}" class="btn btn-success btn-sm px-4">
            <i class="bi bi-shield-check me-1"></i> Bandingkan dengan Versi Secure
        </a>
    </div>
</div>
@endsection
