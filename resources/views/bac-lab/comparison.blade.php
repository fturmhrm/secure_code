@extends('layouts.app')
@section('title', 'Comparison - BAC/IDOR Lab')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Comparison: Secure vs Vulnerable (IDOR)</h4>
            <p class="text-muted small mb-0">Perbandingan implementasi authorization yang aman dan rentan.</p>
        </div>
        <a href="{{ route('bac-lab.home') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @php
    $sections = [
        ['num'=>'1','title'=>'Controller - show() Method','icon'=>'bi-code-slash'],
        ['num'=>'2','title'=>'Laravel Policy','icon'=>'bi-file-earmark-lock'],
        ['num'=>'3','title'=>'Index Page - Query Scoping','icon'=>'bi-list-ul'],
        ['num'=>'4','title'=>'Route & Model Binding','icon'=>'bi-signpost-split'],
    ];
    @endphp

    {{-- Section 1: Controller --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-code-slash me-2 text-primary"></i>1. Controller — show() Method</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="small fw-semibold text-success"><i class="bi bi-shield-check me-1"></i>SECURE — SecureController.php</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// Auto authorize!</span>
public function __construct()
{
    $this->authorizeResource(
        <span class="text-info">Ticket::class</span>, 'ticket'
    );
}

public function show(<span class="text-info">Ticket</span> $ticket)
{
    <span class="text-success">// Policy sudah dipanggil otomatis!</span>
    return view('...', compact('ticket'));
}</code></pre>
                        <div class="px-3 py-2 bg-success-subtle"><span class="badge bg-success-subtle text-success small">AMAN - Ada authorization</span></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small fw-semibold text-danger"><i class="bi bi-exclamation-triangle me-1"></i>VULNERABLE — VulnerableController.php</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// Tidak ada constructor authorization!</span>

public function show(<span class="text-warning">$id</span>)
{
    <span class="text-danger">// Langsung find tanpa check!</span>
    $ticket = Ticket::findOrFail($id);

    <span class="text-danger">// TIDAK ADA ownership check!</span>

    return view('...', compact('ticket'));
}</code></pre>
                        <div class="px-3 py-2 bg-danger-subtle"><span class="badge bg-danger-subtle text-danger small">RENTAN - IDOR Attack!</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Policy --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-lock me-2 text-primary"></i>2. Laravel Policy (Authorization)</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="small fw-semibold text-success"><i class="bi bi-shield-check me-1"></i>SECURE — TicketPolicy.php</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code>public function view(User $user, Ticket $ticket): bool
{
    <span class="text-success">// Hanya owner atau admin</span>
    return $ticket->user_id === $user->id
        || $user->isAdmin();
}

public function update(User $user, Ticket $ticket): bool
{
    return $ticket->user_id === $user->id
        || $user->hasAnyRole(['admin', 'staff']);
}

public function delete(User $user, Ticket $ticket): bool
{
    return $user->isAdmin(); <span class="text-success">// Hanya admin!</span>
}</code></pre>
                        <div class="px-3 py-2 bg-success-subtle"><span class="small text-success fw-semibold">User hanya bisa akses data miliknya sendiri</span></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small fw-semibold text-danger"><i class="bi bi-exclamation-triangle me-1"></i>VULNERABLE — Tidak Ada Policy</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code>class VulnerableController
{
    <span class="text-danger">// Tidak pakai Policy!</span>
    <span class="text-danger">// Tidak ada authorizeResource()</span>

    public function show($id)
    {
        <span class="text-danger">// Ambil data langsung tanpa check</span>
        $ticket = Ticket::findOrFail($id);

        <span class="text-danger">// User bisa akses ticket SIAPAPUN</span>
        <span class="text-danger">// /tickets/1 → /tickets/2 → /tickets/3</span>

        return view('...', compact('ticket'));
    }
}</code></pre>
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small text-danger fw-semibold">Attacker bisa akses semua data!</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Query Scoping --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-ul me-2 text-primary"></i>3. Index Page — Query Scoping</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="small fw-semibold text-success"><i class="bi bi-shield-check me-1"></i>SECURE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code>public function index()
{
    $user = auth()->user();

    <span class="text-success">// Filter berdasarkan role</span>
    if ($user->isAdmin()) {
        $tickets = Ticket::with('user')->latest()->get();
    } else {
        <span class="text-success">// User hanya lihat milik sendiri</span>
        $tickets = $user->tickets()->latest()->get();
    }
    return view('...', compact('tickets'));
}</code></pre>
                        <div class="px-3 py-2 bg-success-subtle"><span class="small text-success fw-semibold">User biasa: hanya tiket sendiri ✓</span></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small fw-semibold text-danger"><i class="bi bi-exclamation-triangle me-1"></i>VULNERABLE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code>public function index()
{
    <span class="text-danger">// TIDAK ADA FILTER!</span>
    <span class="text-danger">// Semua user bisa lihat SEMUA ticket</span>

    $tickets = Ticket::with('user')
        ->latest()
        ->get();

    <span class="text-danger">// Information disclosure!</span>
    return view('...', compact('tickets'));
}</code></pre>
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small text-danger fw-semibold">Semua user lihat SEMUA 10 ticket! ⚠️</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 4: IDOR Demo --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-bug me-2 text-danger"></i>4. IDOR Attack Demo</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small text-danger mb-2"><i class="bi bi-person-fill-exclamation me-1"></i>Attacker (attacker@test.com) — Punya tiket #8, #9</div>
                        <ol class="small text-muted ps-3 mb-2">
                            <li>Login sebagai attacker</li>
                            <li>Buka tiket sendiri: <code>/bac-lab/vulnerable/tickets/8</code> ✅</li>
                            <li>Ganti ID: <code>/bac-lab/vulnerable/tickets/<span class="text-danger">6</span></code> ✅</li>
                            <li class="text-danger fw-semibold">BERHASIL melihat data victim!</li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2"><i class="bi bi-shield-check me-1"></i>Di Versi Secure</div>
                        <p class="small text-muted mb-2">Coba hal yang sama di versi secure:</p>
                        <code class="d-block bg-dark text-light p-2 rounded small">/bac-lab/secure/tickets/6 → <span class="text-danger">403 FORBIDDEN</span></code>
                        <div class="text-success small mt-2 fw-semibold">Policy melindungi data victim ✓</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Table --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-table me-2 text-primary"></i>Summary</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">ASPEK</th>
                            <th class="border-0 py-2 text-center text-success fw-bold">SECURE ✅</th>
                            <th class="border-0 py-2 text-center text-danger fw-bold">VULNERABLE ❌</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rows = [
                            ['Authorization','Policy + authorizeResource()','Tidak ada'],
                            ['Route Binding','Type-hint (Ticket $ticket)','Raw ID ($id)'],
                            ['Index Query','Scoped by role/ownership','Ambil semua data'],
                            ['IDOR Protection','403 Forbidden','Bisa akses data siapapun'],
                            ['Data Exposure','Minimal','Full disclosure'],
                        ]; @endphp
                        @foreach($rows as $r)
                        <tr>
                            <td class="fw-semibold">{{ $r[0] }}</td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $r[1] }}</span></td>
                            <td class="text-center"><span class="badge bg-danger-subtle text-danger">{{ $r[2] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-center">
        <a href="{{ route('bac-lab.vulnerable.login') }}" class="btn btn-danger px-4"><i class="bi bi-exclamation-triangle me-2"></i>Coba Vulnerable</a>
        <a href="{{ route('bac-lab.secure.login') }}" class="btn btn-success px-4"><i class="bi bi-shield-check me-2"></i>Coba Secure</a>
    </div>
</div>
@endsection
