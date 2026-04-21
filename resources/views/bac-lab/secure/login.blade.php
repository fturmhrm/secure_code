@extends('layouts.app')
@section('title', 'Login Secure - BAC/IDOR Lab')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success-subtle text-success px-3 py-2">✓ SECURE VERSION</span>
            <span class="text-muted small">BAC/IDOR Lab — Policy Protected</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="alert alert-success border-0 shadow-sm small mb-3">
                <i class="bi bi-shield-check me-2"></i>
                Setelah login, coba akses ticket milik orang lain — Anda akan mendapat <strong>403 Forbidden</strong>!
                <code class="d-block mt-1">/bac-lab/secure/tickets/6 → 403</code>
            </div>

            <div class="card border-0 shadow-sm border-success border-opacity-25">
                <div class="card-body p-4">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ route('bac-lab.secure.tickets.index') }}">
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
                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login ke Secure Version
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
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3 border-success border-opacity-25">
                <div class="card-body p-3">
                    <div class="small fw-semibold text-success mb-2"><i class="bi bi-shield-check me-1"></i>Skenario Test (Policy Protection)</div>
                    <ol class="small text-muted ps-3 mb-0">
                        <li>Login sebagai <code>attacker@test.com</code></li>
                        <li>Lihat tiket sendiri (ID #8, #9)</li>
                        <li>Coba akses: <code>/bac-lab/secure/tickets/6</code></li>
                        <li class="text-success fw-semibold">403 FORBIDDEN — Dilindungi Policy!</li>
                    </ol>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('bac-lab.home') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ route('bac-lab.vulnerable.login') }}" class="btn btn-outline-danger btn-sm px-3">
                    Coba Vulnerable <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
                        <i class="bi bi-code-slash text-muted small"></i>
                        <span class="text-muted small font-monospace">SecureController.php + TicketPolicy.php</span>
                    </div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// SecureController.php</span>
public function __construct()
{
    <span class="text-success">// Auto-authorize semua action</span>
    $this->authorizeResource(Ticket::class, 'ticket');
}

public function show(Ticket $ticket)
{
    <span class="text-success">// Policy dipanggil otomatis!</span>
    return view('...', compact('ticket'));
}

<span class="text-info">// TicketPolicy.php</span>
public function view(User $user, Ticket $ticket): bool
{
    <span class="text-success">// Hanya owner atau admin</span>
    return $ticket->user_id === $user->id
        || $user->isAdmin();
}</code></pre>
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
