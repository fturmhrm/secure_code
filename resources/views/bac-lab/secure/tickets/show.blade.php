@extends('layouts.app')
@section('title', 'Secure - Tiket #' . $ticket->id)
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('bac-lab.secure.tickets.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ ACCESS GRANTED</span>
                <h4 class="fw-bold mb-0">Tiket #{{ $ticket->id }}</h4>
            </div>
            <p class="text-muted small mb-0">
                Anda memiliki akses karena
                @if(auth()->user()->isAdmin()) Anda adalah <strong>Admin</strong>.
                @else ini adalah tiket <strong>milik Anda</strong>. @endif
            </p>
        </div>
    </div>

    <div class="alert alert-success border-0 shadow-sm small mb-4">
        <i class="bi bi-shield-check me-2"></i>
        <strong>Policy Authorized.</strong> Akses diberikan setelah Policy check berhasil.
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">{{ $ticket->title }}</h5>
                    <div class="d-flex gap-2 mb-4">
                        <span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">{{ str_replace('_',' ',$ticket->status) }}</span>
                        <span class="badge {{ $ticket->priority_badge }} bg-opacity-10 text-capitalize border">{{ $ticket->priority }} Priority</span>
                    </div>
                    <div class="p-3 rounded-3 bg-light small" style="line-height:1.8">{{ $ticket->description }}</div>
                    <div class="d-flex gap-2 mt-4">
                        @can('update', $ticket)
                        <a href="{{ route('bac-lab.secure.tickets.edit', $ticket) }}" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        @endcan
                        @can('delete', $ticket)
                        <form action="{{ route('bac-lab.secure.tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus tiket ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3"><i class="bi bi-trash me-1"></i> Hapus</button>
                        </form>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>SecureController.php + TicketPolicy.php</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ SecureController.php</span>
public function show(Ticket $ticket)
{
    <span class="text-success">// authorizeResource() otomatis check policy</span>
    <span class="text-success">// Jika tidak berhak → 403 Forbidden</span>
    return view('...', compact('ticket'));
}

<span class="text-info">// TicketPolicy.php</span>
public function view(User $user, Ticket $ticket): bool
{
    <span class="text-success">// KUNCI PENCEGAHAN IDOR</span>
    return $ticket->user_id === $user->id;
}</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Owner Info</h6>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Nama</span>
                            <span class="fw-semibold">{{ $ticket->user->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold">{{ $ticket->user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Role</span>
                            <span class="badge {{ $ticket->user->isAdmin() ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">{{ $ticket->user->role }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Policy Check</h6>
                    <div class="d-flex flex-column gap-2 small">
                        @php $perms = [['label'=>'Can View','gate'=>'view'],['label'=>'Can Update','gate'=>'update'],['label'=>'Can Delete','gate'=>'delete']]; @endphp
                        @foreach($perms as $p)
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">{{ $p['label'] }}</span>
                            @can($p['gate'], $ticket)
                                <span class="badge bg-success-subtle text-success">✓ Yes</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">✗ No</span>
                            @endcan
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('bac-lab.vulnerable.tickets.show', $ticket) }}" class="btn btn-outline-danger btn-sm px-4">
            <i class="bi bi-exclamation-triangle me-1"></i> Lihat di Versi Vulnerable
        </a>
    </div>
</div>
@endsection
