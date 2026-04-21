@extends('layouts.app')
@section('title', 'Lab BAC/IDOR')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lab: Broken Access Control (IDOR)</h4>
        <p class="text-muted small mb-0">Minggu 4 - Hari 4: "Who Can Access What?"</p>
    </div>

    <div class="alert alert-warning border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>OWASP A01:2025 - Broken Access Control</strong> — #1 di OWASP Top 10!
        IDOR (Insecure Direct Object Reference) adalah kerentanan dimana user bisa mengakses data orang lain dengan mengganti ID di URL.
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success-subtle text-success px-2 py-1">SECURE</span>
                        <h6 class="fw-bold mb-0">Secure Version</h6>
                    </div>
                    <p class="text-muted small mb-3">Implementasi menggunakan <strong>Laravel Policy</strong> untuk authorization.</p>
                    <div class="d-flex flex-column gap-1 mb-3">
                        @foreach(['Policy-based authorization','authorizeResource() otomatis','Query scoping by role','403 Forbidden jika tidak berhak','Route model binding'] as $item)
                        <span class="small"><i class="bi bi-check-circle-fill text-success me-2"></i>{{ $item }}</span>
                        @endforeach
                    </div>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-3 small" style="font-size:0.72rem"><code><span class="text-success">// Policy check</span>
$this->authorize('view', $ticket);</code></pre>
                    <a href="{{ route('bac-lab.secure.login') }}" class="btn btn-success btn-sm px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login (Secure)
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-danger-subtle text-danger px-2 py-1">VULNERABLE</span>
                        <h6 class="fw-bold mb-0">Vulnerable Version</h6>
                    </div>
                    <p class="text-muted small mb-3">Implementasi yang <strong>SENGAJA TIDAK AMAN</strong> untuk pembelajaran IDOR.</p>
                    <div class="d-flex flex-column gap-1 mb-3">
                        @foreach(['Tidak ada authorization check','User bisa akses data siapapun','ID predictable di URL','Tidak ada query scoping','Parameter ID langsung dipakai'] as $item)
                        <span class="small"><i class="bi bi-x-circle-fill text-danger me-2"></i>{{ $item }}</span>
                        @endforeach
                    </div>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-3 small" style="font-size:0.72rem"><code><span class="text-danger">// IDOR - Tidak ada check!</span>
$ticket = Ticket::find($id);</code></pre>
                    <a href="{{ route('bac-lab.vulnerable.login') }}" class="btn btn-danger btn-sm px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login (Vulnerable)
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Skenario Lab --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Skenario Lab</h6>
            <div class="row g-3">
                @php $scenarios = [
                    ['num'=>'1','color'=>'danger','title'=>'IDOR Attack','desc'=>'Login sebagai attacker@test.com dan coba akses ticket milik victim@test.com dengan mengganti ID di URL.','code'=>'/bac-lab/vulnerable/tickets/6 (victim\'s ticket)'],
                    ['num'=>'2','color'=>'success','title'=>'Policy Protection','desc'=>'Coba hal yang sama di versi secure. Anda akan mendapat 403 Forbidden.','code'=>'/bac-lab/secure/tickets/6 → 403 FORBIDDEN'],
                    ['num'=>'3','color'=>'warning','title'=>'Index Page','desc'=>'Bandingkan halaman index — vulnerable menampilkan semua ticket, secure hanya milik sendiri.','code'=>null],
                    ['num'=>'4','color'=>'info','title'=>'Update/Delete','desc'=>'Di vulnerable, user bisa update/delete ticket siapapun!','code'=>null],
                ]; @endphp
                @foreach($scenarios as $s)
                <div class="col-md-6">
                    <div class="d-flex gap-3 p-3 rounded-3 bg-light">
                        <span class="badge bg-{{ $s['color'] }}-subtle text-{{ $s['color'] }} rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:28px;height:28px">{{ $s['num'] }}</span>
                        <div>
                            <div class="fw-semibold small">{{ $s['title'] }}</div>
                            <div class="text-muted" style="font-size:0.75rem">{{ $s['desc'] }}</div>
                            @if($s['code'])
                            <code class="d-block bg-white p-1 rounded mt-1" style="font-size:0.7rem">{{ $s['code'] }}</code>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Test Accounts --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-primary"></i>Test Accounts</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">EMAIL</th>
                            <th class="border-0 py-2 text-muted fw-bold">PASSWORD</th>
                            <th class="border-0 py-2 text-muted fw-bold">ROLE</th>
                            <th class="border-0 py-2 text-muted fw-bold">TIKET (ID)</th>
                            <th class="border-0 py-2 text-muted fw-bold">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>victim@test.com</code></td>
                            <td><code>password</code></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">user</span></td>
                            <td><strong>#6, #7</strong></td>
                            <td><span class="badge bg-warning-subtle text-warning">TARGET - Data sensitif</span></td>
                        </tr>
                        <tr>
                            <td><code>attacker@test.com</code></td>
                            <td><code>password</code></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">user</span></td>
                            <td>#8, #9</td>
                            <td><span class="badge bg-danger-subtle text-danger">ATTACKER - Coba IDOR</span></td>
                        </tr>
                        <tr>
                            <td><code>admin@wikrama.sch.id</code></td>
                            <td><code>password</code></td>
                            <td><span class="badge bg-danger-subtle text-danger">admin</span></td>
                            <td>#10</td>
                            <td class="text-muted">Akses semua (Admin)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('bac-lab.comparison') }}" class="btn btn-primary px-4">
            <i class="bi bi-arrows-angle-expand me-2"></i> Lihat Full Comparison
        </a>
    </div>
</div>
@endsection
