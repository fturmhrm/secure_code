@extends('layouts.app')
@section('title', 'Security Audit Checklist')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Security Audit Checklist</h4>
            <p class="text-muted small mb-0">Checklist keamanan sebelum deployment ke production.</p>
        </div>
        <a href="{{ route('security-testing.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Progress --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-4">
                <div class="text-center flex-shrink-0">
                    <div class="h2 fw-bold text-success mb-0" id="progressPercent">0%</div>
                    <div class="text-muted small">Progress</div>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Security Audit Progress</span>
                        <span id="progressText">0 / 0</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar bg-success" id="progressBar" style="width:0%"></div>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    <button class="btn btn-success btn-sm px-3" onclick="checkAll()"><i class="bi bi-check-all me-1"></i>Check All</button>
                    <button class="btn btn-outline-secondary btn-sm px-3" onclick="uncheckAll()"><i class="bi bi-x-lg me-1"></i>Clear</button>
                    <button class="btn btn-outline-primary btn-sm px-3" onclick="saveProgress()"><i class="bi bi-save me-1"></i>Save</button>
                    <button class="btn btn-outline-info btn-sm px-3" onclick="exportChecklist()"><i class="bi bi-download me-1"></i>Export</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Checklist Sections --}}
    <div class="row g-4 mb-4">
        @foreach($checklist as $key => $section)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            @switch($key)
                                @case('xss') <i class="bi bi-shield-exclamation text-danger"></i> @break
                                @case('csrf') <i class="bi bi-key text-primary"></i> @break
                                @case('input') <i class="bi bi-input-cursor text-success"></i> @break
                                @case('headers') <i class="bi bi-server text-info"></i> @break
                                @case('auth') <i class="bi bi-person-lock text-warning"></i> @break
                            @endswitch
                            {{ $section['title'] }}
                        </h6>
                        <span class="badge bg-secondary-subtle text-secondary section-badge" data-section="{{ $key }}">
                            0 / {{ count($section['items']) }}
                        </span>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        @foreach($section['items'] as $index => $item)
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 checklist-item" style="cursor:pointer">
                            <input type="checkbox" class="form-check-input flex-shrink-0 checklist-checkbox"
                                id="check-{{ $key }}-{{ $index }}" data-section="{{ $key }}"
                                onchange="updateProgress()">
                            <label for="check-{{ $key }}-{{ $index }}" class="small text-muted mb-0 flex-grow-1" style="cursor:pointer">
                                {{ $item }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Additional --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-code text-secondary"></i> Dependencies & Config
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        @foreach(['composer audit — no vulnerabilities','npm audit — no vulnerabilities','All packages up to date','APP_DEBUG=false in production','APP_ENV=production','.env not in version control'] as $item)
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 checklist-item" style="cursor:pointer">
                            <input type="checkbox" class="form-check-input flex-shrink-0 checklist-checkbox" onchange="updateProgress()">
                            <label class="small text-muted mb-0 flex-grow-1" style="cursor:pointer">{{ $item }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Commands --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-terminal me-2"></i>Quick Security Commands</span></div>
            <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted"># Laravel Security Check</span>
composer require enlightn/security-checker --dev
php artisan security:check

<span class="text-muted"># Composer & NPM Audit</span>
composer audit
npm audit && npm audit fix

<span class="text-muted"># Check Security Headers</span>
curl -I {{ url('/') }}</code></pre>
        </div>
    </div>
</div>

@push('styles')
<style>
.checklist-item:hover { background-color: #f8f9fa; }
.checklist-item.checked { background-color: #d4edda; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadProgress();
    updateProgress();
});

function updateProgress() {
    const all = document.querySelectorAll('.checklist-checkbox');
    const checked = document.querySelectorAll('.checklist-checkbox:checked');
    const total = all.length, completed = checked.length;
    const percent = total > 0 ? Math.round((completed / total) * 100) : 0;

    document.getElementById('progressBar').style.width = percent + '%';
    document.getElementById('progressText').textContent = `${completed} / ${total}`;
    document.getElementById('progressPercent').textContent = percent + '%';

    const sections = ['xss','csrf','input','headers','auth'];
    sections.forEach(s => {
        const sCbs = document.querySelectorAll(`[data-section="${s}"]`);
        const sChecked = document.querySelectorAll(`[data-section="${s}"]:checked`);
        const badge = document.querySelector(`.section-badge[data-section="${s}"]`);
        if (badge) {
            badge.textContent = `${sChecked.length} / ${sCbs.length}`;
            badge.className = sChecked.length === sCbs.length
                ? 'badge bg-success-subtle text-success section-badge'
                : 'badge bg-secondary-subtle text-secondary section-badge';
        }
    });

    all.forEach(cb => {
        const item = cb.closest('.checklist-item');
        if (item) item.classList.toggle('checked', cb.checked);
    });
}

function checkAll() { document.querySelectorAll('.checklist-checkbox').forEach(cb => cb.checked = true); updateProgress(); }
function uncheckAll() { document.querySelectorAll('.checklist-checkbox').forEach(cb => cb.checked = false); updateProgress(); }

function saveProgress() {
    const state = {};
    document.querySelectorAll('.checklist-checkbox').forEach((cb, i) => { state[i] = cb.checked; });
    localStorage.setItem('securityAuditChecklist', JSON.stringify(state));
    alert('Progress saved!');
}

function loadProgress() {
    const saved = localStorage.getItem('securityAuditChecklist');
    if (saved) {
        const state = JSON.parse(saved);
        document.querySelectorAll('.checklist-checkbox').forEach((cb, i) => { if (state[i] !== undefined) cb.checked = state[i]; });
    }
}

function exportChecklist() {
    const checkboxes = document.querySelectorAll('.checklist-checkbox');
    let report = `# Security Audit Report\nDate: ${new Date().toISOString()}\n\n`;
    let completed = 0;
    checkboxes.forEach(cb => {
        const label = cb.nextElementSibling?.textContent || '';
        report += `${cb.checked ? '✅' : '❌'} ${label.trim()}\n`;
        if (cb.checked) completed++;
    });
    report += `\n## Summary\nCompleted: ${completed}/${checkboxes.length} (${Math.round(completed/checkboxes.length*100)}%)`;
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([report], { type: 'text/plain' }));
    a.download = 'security-audit-report.txt';
    a.click();
}
</script>
@endpush
@endsection
