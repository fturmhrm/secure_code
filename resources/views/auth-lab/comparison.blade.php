@extends('layouts.app')
@section('title', 'Comparison - Secure vs Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Comparison: Secure vs Vulnerable</h4>
        <p class="text-muted small mb-0">Perbandingan implementasi authentication yang aman dan rentan.</p>
    </div>

    @php
    $sections = [
        ['title' => '1. Password Storage', 'icon' => 'bi-database'],
        ['title' => '2. Rate Limiting', 'icon' => 'bi-speedometer'],
        ['title' => '3. Session Management', 'icon' => 'bi-key'],
        ['title' => '4. Password Validation', 'icon' => 'bi-check2-square'],
        ['title' => '5. Error Messages', 'icon' => 'bi-chat-left-text'],
    ];
    @endphp

    {{-- Section 1: Password Storage --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-database me-2 text-primary"></i>1. Password Storage</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-success"></i>
                            <span class="fw-semibold small text-success">SECURE</span>
                        </div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code>protected $casts = [
    <span class="text-success">'password' => 'hashed'</span>, // Auto-hash!
];
// Verify
<span class="text-success">Hash::check($input, $user->password)</span>;</code></pre>
                        <div class="px-3 py-2 bg-light">
                            <code class="small text-muted">$2y$10$xK9mN2pQr5sT8uVwXyZa...</code>
                            <span class="badge bg-success-subtle text-success ms-2 small">Tidak bisa di-reverse</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle text-danger"></i>
                            <span class="fw-semibold small text-danger">VULNERABLE</span>
                        </div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code><span class="text-danger">// Tidak ada hashing!</span>
$user->password = <span class="text-danger">$password</span>; // Plaintext!
// Verify
<span class="text-danger">$user->password === $input</span>; // Direct!</code></pre>
                        <div class="px-3 py-2 bg-light">
                            <code class="small text-danger">password123</code>
                            <span class="badge bg-danger-subtle text-danger ms-2 small">Langsung terbaca!</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Rate Limiting --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-speedometer me-2 text-primary"></i>2. Rate Limiting (Brute Force Protection)</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="fw-semibold small text-success"><i class="bi bi-shield-check me-1"></i>SECURE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code>public function authenticate(): void
{
    <span class="text-success">// Check rate limit FIRST</span>
    $this->ensureIsNotRateLimited();

    if (! Auth::attempt(...)) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::...;
    }
    RateLimiter::clear($this->throttleKey());
}
<span class="text-success">// Max 5 attempts per minute</span></code></pre>
                        <div class="px-3 py-2 bg-success-subtle">
                            <span class="small text-success fw-semibold">Attacker hanya bisa 5 attempts/menit</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="fw-semibold small text-danger"><i class="bi bi-exclamation-triangle me-1"></i>VULNERABLE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code>public function store(Request $request)
{
    $email = $request->input('email');
    $password = $request->input('password');

    <span class="text-danger">// NO RATE LIMITING AT ALL!</span>

    $user = VulnerableUser::where('email', $email)
                          ->first();
    // ...
}</code></pre>
                        <div class="px-3 py-2 bg-danger-subtle">
                            <span class="small text-danger fw-semibold">Attacker bisa unlimited attempts!</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Session --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-key me-2 text-primary"></i>3. Session Management</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="fw-semibold small text-success"><i class="bi bi-shield-check me-1"></i>SECURE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code>$request->authenticate();
<span class="text-success">// Regenerate session ID</span>
<span class="text-success">// Prevents session fixation!</span>
$request->session()->regenerate();

// Logout:
Auth::logout();
<span class="text-success">$request->session()->invalidate();</span>
<span class="text-success">$request->session()->regenerateToken();</span></code></pre>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="fw-semibold small text-danger"><i class="bi bi-exclamation-triangle me-1"></i>VULNERABLE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code><span class="text-danger">// NO SESSION REGENERATION!</span>
<span class="text-danger">// Session fixation vulnerable!</span>
session()->put('vulnerable_user', $user);

// Logout:
<span class="text-danger">session()->forget('vulnerable_user');</span>
<span class="text-danger">// Session ID stays the same!</span>
<span class="text-danger">// CSRF token not regenerated!</span></code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 4: Password Validation --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-check2-square me-2 text-primary"></i>4. Password Validation Rules</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="fw-semibold small text-success"><i class="bi bi-shield-check me-1"></i>SECURE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code>'password' => [
    'required',
    'confirmed', <span class="text-success">// Must confirm</span>
    Rules\Password::defaults()
        <span class="text-success">->min(8)</span>
        <span class="text-success">->letters()</span>
        <span class="text-success">->numbers()</span>
        <span class="text-success">->mixedCase()</span>
],</code></pre>
                        <div class="px-3 py-2 bg-success-subtle">
                            <span class="small text-success fw-semibold">Password "123" → REJECTED ✓</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="fw-semibold small text-danger"><i class="bi bi-exclamation-triangle me-1"></i>VULNERABLE</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.75rem"><code>'password' => <span class="text-danger">'required'</span>,
<span class="text-danger">// No min length!</span>
<span class="text-danger">// No confirmation!</span>
<span class="text-danger">// No complexity!</span></code></pre>
                        <div class="px-3 py-2 bg-danger-subtle">
                            <span class="small text-danger fw-semibold">Password "123" → ACCEPTED! 😱</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 5: Error Messages --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-primary"></i>5. Error Messages (Information Disclosure)</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 border border-success border-opacity-25 p-3">
                        <div class="d-flex align-items-center gap-2 mb-2"><span class="badge bg-success-subtle text-success">SECURE</span></div>
                        <div class="alert alert-danger small py-2 mb-2">"These credentials do not match our records."</div>
                        <p class="text-muted small mb-0"><i class="bi bi-check-circle-fill text-success me-1"></i>Generic — tidak membocorkan apakah email ada atau tidak.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 border border-danger border-opacity-25 p-3">
                        <div class="d-flex align-items-center gap-2 mb-2"><span class="badge bg-danger-subtle text-danger">VULNERABLE</span></div>
                        <div class="alert alert-danger small py-2 mb-2">"Email tidak ditemukan di database."</div>
                        <div class="alert alert-danger small py-2 mb-2">"Password salah."</div>
                        <p class="text-danger small mb-0"><i class="bi bi-x-circle-fill me-1"></i>Membocorkan info! Attacker tahu email mana yang valid.</p>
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
                            <th class="border-0 py-2 text-center text-success fw-bold">SECURE</th>
                            <th class="border-0 py-2 text-center text-danger fw-bold">VULNERABLE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rows = [
                            ['Password Storage','bcrypt/Argon2','Plaintext'],
                            ['Rate Limiting','5 attempts/min','Unlimited'],
                            ['Session Regeneration','Yes','No'],
                            ['Password Rules','Min 8, mixed','None'],
                            ['Error Messages','Generic','Specific'],
                            ['CSRF Protection','Yes','Yes'],
                        ]; @endphp
                        @foreach($rows as $row)
                        <tr>
                            <td>{{ $row[0] }}</td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $row[1] }} ✓</span></td>
                            <td class="text-center"><span class="badge {{ $row[2] === 'Yes' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">{{ $row[2] }} {{ $row[2] === 'Yes' ? '✓' : '✗' }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-center">
        <a href="{{ route('login') }}" class="btn btn-success px-4"><i class="bi bi-shield-check me-2"></i>Secure Login</a>
        <a href="{{ route('vulnerable.login') }}" class="btn btn-danger px-4"><i class="bi bi-exclamation-triangle me-2"></i>Vulnerable Login</a>
    </div>
</div>
@endsection
