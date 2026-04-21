@extends('layouts.app')
@section('title', 'Security Testing Dashboard')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Security Testing Dashboard</h4>
            <p class="text-muted small mb-0">Materi Hari 5 - Lab Lengkap XSS Prevention</p>
        </div>
        <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-25 px-3 py-2 small">
            <i class="bi bi-exclamation-triangle me-1"></i> Development Only
        </span>
    </div>

    <div class="row g-3 mb-4">
        @php $stats = [
            ['icon'=>'bi-shield-check','color'=>'success','label'=>'XSS Protection'],
            ['icon'=>'bi-key','color'=>'primary','label'=>'CSRF Token Active'],
            ['icon'=>'bi-server','color'=>'info','label'=>'Headers Configured'],
            ['icon'=>'bi-check2-square','color'=>'warning','label'=>'Audit Checklist'],
        ]; @endphp
        @foreach($stats as $s)
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-{{ $s['color'] }} bg-opacity-10 text-{{ $s['color'] }} rounded-3 p-2 flex-shrink-0">
                        <i class="bi {{ $s['icon'] }} fs-5"></i>
                    </div>
                    <div class="small fw-semibold">{{ $s['label'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        @php $tools = [
            ['title'=>'XSS Testing','color'=>'danger','icon'=>'bi-shield-exclamation','desc'=>'Test berbagai payload XSS untuk memverifikasi aplikasi aman dari Cross-Site Scripting.','items'=>['Reflected XSS','Stored XSS','DOM-Based XSS','Multiple Payload Types'],'route'=>'security-testing.xss','btn'=>'Mulai XSS Test'],
            ['title'=>'CSRF Testing','color'=>'primary','icon'=>'bi-key','desc'=>'Test CSRF protection untuk memastikan form tidak bisa disubmit dari external source.','items'=>['Form dengan CSRF token','Form tanpa CSRF token','External form simulation','AJAX request testing'],'route'=>'security-testing.csrf','btn'=>'Mulai CSRF Test'],
            ['title'=>'Security Headers','color'=>'info','icon'=>'bi-server','desc'=>'Verifikasi security headers yang dikirim server untuk perlindungan tambahan.','items'=>['Content-Security-Policy','X-Frame-Options','X-Content-Type-Options','X-XSS-Protection'],'route'=>'security-testing.headers','btn'=>'Cek Headers'],
            ['title'=>'Security Audit','color'=>'warning','icon'=>'bi-clipboard-check','desc'=>'Checklist lengkap untuk audit keamanan aplikasi sebelum deployment ke production.','items'=>['XSS Prevention','CSRF Protection','Input Validation','Auth & Authorization'],'route'=>'security-testing.audit','btn'=>'Lihat Checklist'],
        ]; @endphp
        @foreach($tools as $t)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="icon-box bg-{{ $t['color'] }} bg-opacity-10 text-{{ $t['color'] }} rounded-3 p-2 flex-shrink-0">
                            <i class="bi {{ $t['icon'] }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ $t['title'] }}</h6>
                    </div>
                    <p class="text-muted small mb-3">{{ $t['desc'] }}</p>
                    <ul class="small text-muted ps-3 mb-4">
                        @foreach($t['items'] as $item)<li>{{ $item }}</li>@endforeach
                    </ul>
                    <a href="{{ route($t['route']) }}" class="btn btn-{{ $t['color'] }} btn-sm px-4">
                        <i class="bi bi-play-circle me-1"></i> {{ $t['btn'] }}
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Quick Links</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('xss-lab.index') }}" class="btn btn-outline-danger btn-sm text-start">
                            <i class="bi bi-shield-exclamation me-2"></i> XSS Lab (Hari 4)
                        </a>
                        <a href="{{ route('demo-blade.index') }}" class="btn btn-outline-secondary btn-sm text-start">
                            <i class="bi bi-file-code me-2"></i> Blade Demo (Hari 4)
                        </a>
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-primary btn-sm text-start">
                            <i class="bi bi-ticket-perforated me-2"></i> Tickets (Hari 3)
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top">
                        <span class="text-muted small font-monospace"><i class="bi bi-terminal me-2"></i>Useful Commands</span>
                    </div>
                    <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted"># Check security headers:</span>
curl -I http://localhost:8000

<span class="text-muted"># npm audit:</span>
npm audit
npm audit fix</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>.icon-box { flex-shrink: 0; }</style>
@endpush
@endsection
