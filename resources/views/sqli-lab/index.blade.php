@extends('layouts.app')
@section('title', 'Lab SQL Injection')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Lab SQL Injection Prevention</h4>
            <p class="text-muted small mb-0">Minggu 3 - Hari 4: "Inject or Be Injected"</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('sqli-lab.seed') }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-circle me-1"></i> Seed Data
            </a>
            <a href="{{ route('sqli-lab.reset') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
            </a>
        </div>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-octagon-fill me-2"></i>
        <strong>PERINGATAN:</strong> Lab ini berisi kode <strong>VULNERABLE</strong> yang sengaja dibuat untuk pembelajaran.
        <strong>JANGAN</strong> gunakan teknik ini untuk menyerang sistem apapun!
    </div>

    {{-- Definisi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-question-circle me-2 text-danger"></i>Apa itu SQL Injection?</h6>
            <p class="text-muted small mb-3">
                <strong>SQL Injection (SQLi)</strong> adalah serangan yang menyisipkan perintah SQL berbahaya ke dalam query database melalui <span class="text-danger fw-bold">input user</span>.
            </p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small fw-semibold text-danger">❌ Vulnerable Code</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code>$query = "SELECT * FROM users
          WHERE name = '<span class="text-danger">$input</span>'";

// Input: ' OR '1'='1
// Query jadi:
WHERE name = '' <span class="text-warning">OR '1'='1'</span>
// Kondisi SELALU TRUE!</code></pre>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="small fw-semibold text-success">✓ Secure Code</span></div>
                        <pre class="bg-dark text-light p-3 mb-0 small" style="font-size:0.72rem"><code>// Eloquent ORM
User::where('name', <span class="text-success">$input</span>)->get();

// Parameter Binding
DB::select(
    "SELECT * FROM users WHERE name = <span class="text-success">?</span>",
    [<span class="text-success">$input</span>]
);
// Input di-escape otomatis!</code></pre>
                    </div>
                </div>
            </div>
            <div class="alert alert-warning border-0 small mt-3 mb-0">
                <i class="bi bi-info-circle me-2"></i>
                <strong>OWASP Ranking:</strong> #5 di OWASP Top 10 2025 - "Injection"
            </div>
        </div>
    </div>

    {{-- Lab Menu --}}
    <div class="row g-3 mb-4">
        @php $labs = [
            ['title'=>'Cara Kerja SQLi','color'=>'info','icon'=>'bi-lightbulb','desc'=>'Pelajari anatomi serangan, karakter spesial SQL, dan jenis-jenis SQLi.','route'=>'sqli-lab.how-it-works','btn'=>'Pelajari'],
            ['title'=>'Vulnerable Search','color'=>'danger','icon'=>'bi-search','desc'=>'Demo endpoint search yang vulnerable. Coba Union-based attack dan extract data sensitif.','route'=>'sqli-lab.vulnerable-search','btn'=>'Coba Attack'],
            ['title'=>'Login Bypass','color'=>'warning','icon'=>'bi-key','desc'=>'Demo login form yang bisa di-bypass dengan OR 1=1 dan comment injection (--)','route'=>'sqli-lab.vulnerable-login','btn'=>'Coba Bypass'],
            ['title'=>'Blind SQLi','color'=>'secondary','icon'=>'bi-eye-slash','desc'=>'Teknik SQLi ketika tidak ada output langsung. Boolean-based dan Time-based.','route'=>'sqli-lab.blind-sqli','btn'=>'Coba Blind SQLi'],
            ['title'=>'Secure Search','color'=>'success','icon'=>'bi-shield-check','desc'=>'Cara yang benar: Eloquent ORM, Query Builder, dan Parameter Binding.','route'=>'sqli-lab.secure-search','btn'=>'Lihat Contoh'],
            ['title'=>'SQLi Cheatsheet','color'=>'dark','icon'=>'bi-journal-code','desc'=>'Kumpulan payload SQLi dan cara pencegahannya untuk referensi.','route'=>'sqli-lab.cheatsheet','btn'=>'Lihat Cheatsheet'],
        ]; @endphp
        @foreach($labs as $lab)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="icon-box bg-{{ $lab['color'] }} bg-opacity-10 text-{{ $lab['color'] }} rounded-3 p-2 flex-shrink-0">
                            <i class="bi {{ $lab['icon'] }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">{{ $lab['title'] }}</h6>
                    </div>
                    <p class="text-muted small mb-3">{{ $lab['desc'] }}</p>
                    <a href="{{ route($lab['route']) }}" class="btn btn-{{ $lab['color'] }} btn-sm px-3">
                        {{ $lab['btn'] }}
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Quick Reference --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-code-slash me-2 text-primary"></i>Quick Reference: Vulnerable vs Secure</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">PATTERN</th>
                            <th class="border-0 py-2 text-muted fw-bold">STATUS</th>
                            <th class="border-0 py-2 text-muted fw-bold">CONTOH</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>String Concatenation</td>
                            <td><span class="badge bg-danger-subtle text-danger">VULNERABLE</span></td>
                            <td><code class="small">"SELECT * FROM users WHERE id = $id"</code></td>
                        </tr>
                        <tr>
                            <td>Eloquent ORM</td>
                            <td><span class="badge bg-success-subtle text-success">SECURE</span></td>
                            <td><code class="small">User::find($id)</code></td>
                        </tr>
                        <tr>
                            <td>Query Builder</td>
                            <td><span class="badge bg-success-subtle text-success">SECURE</span></td>
                            <td><code class="small">DB::table('users')->where('id', $id)->get()</code></td>
                        </tr>
                        <tr>
                            <td>Parameter Binding</td>
                            <td><span class="badge bg-success-subtle text-success">SECURE</span></td>
                            <td><code class="small">DB::select("... WHERE id = ?", [$id])</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>.icon-box { flex-shrink: 0; }</style>
@endpush
@endsection
