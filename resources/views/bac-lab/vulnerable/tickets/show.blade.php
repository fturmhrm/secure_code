@extends('layouts.app')
@section('title', 'Vulnerable - Tiket #' . $ticket->id)
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('bac-lab.vulnerable.tickets.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE</span>
                @if($ticket->user_id !== auth()->id())
                    <span class="badge bg-warning text-dark px-2 py-1">🎯 IDOR SUCCESS!</span>
                @endif
                <h4 class="fw-bold mb-0">Tiket #{{ $ticket->id }}</h4>
            </div>
        </div>
    </div>

    @if($ticket->user_id !== auth()->id())
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>BERHASIL!</strong> Anda sedang melihat tiket milik <strong>{{ $ticket->user->name }}</strong>.
        Ini seharusnya <strong>TIDAK BOLEH</strong> terjadi! Ini adalah kebocoran data (data breach).
    </div>
    @else
    <div class="alert alert-warning border-0 shadow-sm small mb-4">
        <i class="bi bi-info-circle me-2"></i>
        Ini tiket milik Anda. Coba ganti ID di URL untuk melihat tiket orang lain.
    </div>
    @endif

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
                        <a href="{{ route('bac-lab.vulnerable.tickets.edit', $ticket) }}" class="btn btn-warning btn-sm px-3">
                            <i class="bi bi-pencil me-1"></i> Edit (VULNERABLE)
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>VulnerableController.php</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// ❌ VULNERABLE — JANGAN DITIRU!</span>
public function show($id)
{
    <span class="text-danger">// Langsung find tanpa authorization</span>
    $ticket = Ticket::findOrFail($id);

    <span class="text-danger">// TIDAK ADA: $ticket->user_id === auth()->id()</span>
    <span class="text-danger">// User bisa akses ticket SIAPA SAJA!</span>

    return view('...', compact('ticket'));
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
                            <span class="fw-semibold {{ $ticket->user_id !== auth()->id() ? 'text-danger' : '' }}">{{ $ticket->user->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold">{{ $ticket->user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Role</span>
                            <span class="badge bg-secondary-subtle text-secondary">{{ $ticket->user->role }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div class="small fw-semibold text-muted mb-2">Test IDOR — Coba akses tiket lain:</div>
                    <div class="d-flex flex-column gap-1">
                        @for($i = 6; $i <= 10; $i++)
                        <a href="{{ route('bac-lab.vulnerable.tickets.show', $i) }}"
                           class="btn btn-sm {{ $i == $ticket->id ? 'btn-danger' : 'btn-outline-danger' }} text-start">
                            /tickets/{{ $i }} @if($i == $ticket->id)(current)@endif
                        </a>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('bac-lab.secure.tickets.show', $ticket) }}" class="btn btn-success btn-sm px-4">
            <i class="bi bi-shield-check me-1"></i> Coba Akses di Versi Secure
        </a>
    </div>
</div>
@endsection
