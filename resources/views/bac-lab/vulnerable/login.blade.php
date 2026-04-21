@extends('layouts.app')
@section('title', 'Login Vulnerable - BAC/IDOR Lab')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger px-3 py-2">⚠ VULNERABLE VERSION</span>
            <span class="text-muted small">BAC/IDOR Lab — Tidak Ada Authorization!</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="alert alert-danger border-0 shadow-sm small mb-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Setelah login, coba akses ticket milik orang lain dengan mengganti ID di URL — <strong>BERHASIL!</strong>
                <code class="d-block mt-1">/bac-lab/vulnerable/tickets/6 → Terlihat!</code>
            </div>

            <div class="card border-0 shadow-sm border-danger border-opacity-25">
                <div class="card-body p-4">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ route('bac-lab.vulnerable.tickets.index') }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Email</label>
                            <input type="email" name="email" id="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="email@example.com" required autofocus>
                            @error('email')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Password</label>
                            <input type="password" name="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror"
                                placeholder="Password" required>
                            @error('password')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login ke Vulnerable Version
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-3">
                    <div class="small fw-semibold text-muted mb-2"><i class="bi bi-lightning me-1"></i>Quick Fill</div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-outline-danger btn-sm quick-fill" data-email="attacker@test.com" data-password="password">
                            <i class="bi bi-person-fill-exclamation me-1"></i>Attacker
                        </button>
                        <button class="btn btn-outline-warning btn-sm quick-fill" data-email="victim@test.com" data-password="password">
                            <i class="bi bi-bullseye me-1"></i>Victim
                        </button>
                        <button class="btn btn-outline-primary btn-sm quick-fill" data-email="admin@wikrama.sch.id" data-password="password">
                            <i class="bi bi-person-gear me-1"></i>Admin
                        </button>
                    </div>
                    <div class="text-muted mt-2" style="font-size:0.72rem">Disarankan login sebagai Attacker untuk demo IDOR</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3 border-danger border-opacity-25">
                <div class="card-body p-3">
                    <div class="small fw-semibold text-danger mb-2"><i class="bi bi-bug me-1"></i>Skenario IDOR Attack</div>
                    <ol class="small text-muted ps-3 mb-2">
                        <li>Login sebagai <code>attacker@test.com</code></li>
                        <li>Buka tiket sendiri: <code>/bac-lab/vulnerable/tickets/8</code></li>
                        <li>Ganti ID menjadi <code>6</code> (milik victim)</li>
                        <li class="text-danger fw-semibold">BERHASIL melihat data victim!</li>
                    </ol>
                    <div class="small text-muted fw-semibold mb-1">Target Tickets (Victim's Data):</div>
                    <code class="d-block small">/bac-lab/vulnerable/tickets/<strong>6</strong> <span class="badge bg-warning-subtle text-warning">victim's ticket</span></code>
                    <code class="d-block small mt-1">/bac-lab/vulnerable/tickets/<strong>7</strong> <span class="badge bg-warning-subtle text-warning">victim's ticket</span></code>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('bac-lab.home') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ route('bac-lab.secure.login') }}" class="btn btn-outline-success btn-sm px-3">
                    Coba Secure <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
                        <i class="bi bi-code-slash text-muted small"></i>
                        <span class="text-muted small font-monospace">VulnerableController.php</span>
                    </div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// ❌ VULNERABLE — JANGAN DITIRU!</span>
public function show($id)
{
    <span class="text-danger">// TIDAK ADA authorization check!</span>
    $ticket = Ticket::findOrFail($id);

    <span class="text-danger">// User bisa akses ticket SIAPAPUN</span>
    <span class="text-danger">// hanya dengan mengganti ID di URL!</span>

    return view('...', compact('ticket'));
}

<span class="text-warning">// Yang SEHARUSNYA ada:</span>
<span class="text-success">// if ($ticket->user_id !== auth()->id()) {</span>
<span class="text-success">//     abort(403);</span>
<span class="text-success">// }</span></code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.quick-fill').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('email').value = this.dataset.email;
            document.querySelector('[name=password]').value = this.dataset.password;
        });
    });
</script>
@endpush
@endsection
