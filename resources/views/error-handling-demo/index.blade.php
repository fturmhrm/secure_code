@extends('layouts.app')
@section('title', 'Demo: Error Handling & Information Disclosure')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Error Handling & Information Disclosure</h4>
        <p class="text-muted small mb-0">Minggu 5 - Hari 2: "Errors Should Never Reach Users"</p>
    </div>

    <div class="alert alert-warning border-0 shadow-sm small mb-4">
        <i class="bi bi-shield-exclamation me-2"></i>
        <strong>OWASP A02:2025 - Security Misconfiguration</strong> —
        Information Disclosure melalui error messages adalah salah satu misconfiguration paling umum.
        Debug mode yang aktif di production dapat mengekspos informasi sensitif ke attacker.
    </div>

    {{-- Learning Path --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-map me-2 text-primary"></i>Learning Path — 8 Topik</h6>
            <div class="row g-2">
                @php $topics = [
                    ['num'=>'1','color'=>'danger','label'=>'Information Disclosure','tab'=>'info-disclosure-tab'],
                    ['num'=>'2','color'=>'warning','label'=>'Error Response API','tab'=>'error-response-tab'],
                    ['num'=>'3','color'=>'info','label'=>'Exception Handler','tab'=>'exception-handler-tab'],
                    ['num'=>'4','color'=>'success','label'=>'Validation & DB Errors','tab'=>'validation-db-tab'],
                    ['num'=>'5','color'=>'secondary','label'=>'Custom Error Pages','tab'=>'error-pages-tab'],
                    ['num'=>'6','color'=>'primary','label'=>'Error ID Pattern','tab'=>'error-id-tab'],
                    ['num'=>'7','color'=>'dark','label'=>'Hide Server Info','tab'=>'http-headers-tab'],
                    ['num'=>'8','color'=>'success','label'=>'Complete Handler','tab'=>'complete-handler-tab'],
                ]; @endphp
                @foreach($topics as $t)
                <div class="col-md-3">
                    <button class="btn btn-outline-{{ $t['color'] }} btn-sm w-100 text-start" onclick="showTab('{{ $t['tab'] }}')">
                        <span class="badge bg-{{ $t['color'] }} me-2">{{ $t['num'] }}</span>{{ $t['label'] }}
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mb-4" id="demoTabs">
        @php $tabs = [
            ['id'=>'info-disclosure','label'=>'Info Disclosure','icon'=>'bi-eye-slash','active'=>true],
            ['id'=>'error-response','label'=>'Error Response','icon'=>'bi-braces','active'=>false],
            ['id'=>'exception-handler','label'=>'Exception Handler','icon'=>'bi-code-slash','active'=>false],
            ['id'=>'validation-db','label'=>'Validation & DB','icon'=>'bi-database-exclamation','active'=>false],
            ['id'=>'error-pages','label'=>'Error Pages','icon'=>'bi-file-earmark-x','active'=>false],
            ['id'=>'error-id','label'=>'Error ID','icon'=>'bi-bookmark','active'=>false],
            ['id'=>'http-headers','label'=>'Headers','icon'=>'bi-hdd-network','active'=>false],
            ['id'=>'complete-handler','label'=>'Complete','icon'=>'bi-check2-all','active'=>false],
        ]; @endphp
        @foreach($tabs as $tab)
        <li class="nav-item">
            <button class="nav-link {{ $tab['active'] ? 'active' : '' }} text-dark small"
                id="{{ $tab['id'] }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab['id'] }}" type="button">
                <i class="bi {{ $tab['icon'] }} me-1"></i>{{ $tab['label'] }}
            </button>
        </li>
        @endforeach
    </ul>

    <div class="tab-content" id="demoTabsContent">
        <div class="tab-pane fade show active" id="info-disclosure">
            @include('error-handling-demo.partials.info-disclosure')
        </div>
        <div class="tab-pane fade" id="error-response">
            @include('error-handling-demo.partials.error-response')
        </div>
        <div class="tab-pane fade" id="exception-handler">
            @include('error-handling-demo.partials.exception-handler')
        </div>
        <div class="tab-pane fade" id="validation-db">
            @include('error-handling-demo.partials.validation-db')
        </div>
        <div class="tab-pane fade" id="error-pages">
            @include('error-handling-demo.partials.error-pages')
        </div>
        <div class="tab-pane fade" id="error-id">
            @include('error-handling-demo.partials.error-id')
        </div>
        <div class="tab-pane fade" id="http-headers">
            @include('error-handling-demo.partials.http-headers')
        </div>
        <div class="tab-pane fade" id="complete-handler">
            @include('error-handling-demo.partials.complete-handler')
        </div>
    </div>

    {{-- Checklist --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-check2-square me-2 text-primary"></i>Checklist Production</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2"><i class="bi bi-shield-check me-1"></i>Yang HARUS dilakukan:</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li><code>APP_DEBUG=false</code></li>
                            <li><code>APP_ENV=production</code></li>
                            <li>Custom error pages (403, 404, 500)</li>
                            <li>Generic error messages untuk user</li>
                            <li>Detail error hanya di internal log</li>
                            <li>Hapus X-Powered-By header</li>
                            <li>Block akses ke .env, .git</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small text-danger mb-2"><i class="bi bi-x-octagon me-1"></i>Yang TIDAK BOLEH dilakukan:</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Tampilkan stack trace ke user</li>
                            <li>Expose database error message</li>
                            <li>Tampilkan file path server</li>
                            <li>Expose versi framework/library</li>
                            <li>Tinggalkan phpinfo.php di server</li>
                            <li>HTML comments berisi info sensitif</li>
                            <li>API response dengan query SQL</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabId) {
    const tab = document.getElementById(tabId);
    if (tab) { new bootstrap.Tab(tab).show(); }
}
</script>
@endsection
