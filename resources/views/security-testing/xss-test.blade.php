@extends('layouts.app')
@section('title', 'XSS Testing')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">XSS Testing</h4>
            <p class="text-muted small mb-0">Test XSS payloads untuk memverifikasi keamanan aplikasi.</p>
        </div>
        <a href="{{ route('security-testing.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-arrow-repeat me-2 text-danger"></i>Reflected XSS Test</h6>
                    <p class="text-muted small mb-3">Test bagaimana aplikasi menangani input dari URL parameter.</p>
                    <form method="GET" action="{{ route('security-testing.xss') }}">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control bg-light border-0" name="test"
                                value="{{ $testInput ?? '' }}" placeholder="Masukkan payload XSS...">
                            <button type="submit" class="btn btn-danger px-3"><i class="bi bi-play"></i></button>
                        </div>
                    </form>

                    @if(!empty($testInput))
                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25 small">
                            <div class="fw-semibold text-success mb-1">✅ Secure (auto-escaped): <code>@{{ $testInput }}</code></div>
                            <div class="bg-white p-2 rounded">{{ $testInput }}</div>
                        </div>
                        <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25 small">
                            <div class="fw-semibold text-danger mb-1">❌ Vulnerable (raw output): <code>@{!! $testInput !!}</code></div>
                            <div class="bg-white p-2 rounded text-muted">[Preview disabled for safety]</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2 text-primary"></i>XSS Test Checklist</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">TEST</th>
                                    <th class="border-0 py-2 text-muted fw-bold">EXPECTED</th>
                                    <th class="border-0 py-2 text-center text-muted fw-bold">✓</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $checks = [
                                    ['Basic Script Tag','Ditampilkan sebagai teks'],
                                    ['Event Handler (onerror)','Tidak ada alert'],
                                    ['SVG Payload','Tidak ada alert'],
                                    ['JavaScript URL','Link tidak berfungsi'],
                                    ['Encoded Payload','Ditampilkan sebagai teks'],
                                ]; @endphp
                                @foreach($checks as $c)
                                <tr>
                                    <td>{{ $c[0] }}</td>
                                    <td class="text-muted">{{ $c[1] }}</td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input"></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-terminal me-2 text-dark"></i>XSS Payloads</h6>
                    <p class="text-muted small mb-3">Klik untuk copy payload ke clipboard:</p>

                    @php
                    $allPayloads = [
                        ['group'=>'Basic Payloads','items'=>[
                            '<script>alert("XSS")</script>',
                            '<img src=x onerror=alert("XSS")>',
                            '<svg onload=alert("XSS")>',
                            '<body onload=alert("XSS")>',
                            '<iframe src="javascript:alert(\'XSS\')">',
                        ]],
                        ['group'=>'Event Handler Payloads','items'=>[
                            '<input onfocus=alert("XSS") autofocus>',
                            '<marquee onstart=alert("XSS")>',
                            '<details open ontoggle=alert("XSS")>',
                            '<a href="javascript:alert(\'XSS\')">Click</a>',
                        ]],
                    ];
                    @endphp

                    @foreach($allPayloads as $group)
                    <div class="small fw-semibold text-muted mb-2">{{ $group['group'] }}:</div>
                    @foreach($group['items'] as $i => $payload)
                    <div class="input-group input-group-sm mb-2">
                        <input type="text" class="form-control font-monospace bg-light border-0"
                            value="{{ $payload }}" id="p_{{ $loop->parent->index }}_{{ $i }}" readonly style="font-size:0.7rem">
                        <button class="btn btn-outline-secondary" type="button"
                            onclick="copyPayload('p_{{ $loop->parent->index }}_{{ $i }}')">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                    @endforeach
                    @endforeach

                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <a href="{{ route('xss-lab.reflected.secure') }}?q={{ urlencode('<script>alert(1)</script>') }}"
                           class="btn btn-success btn-sm px-3" target="_blank">
                            <i class="bi bi-lock me-1"></i> Test Secure Page
                        </a>
                        <a href="{{ route('xss-lab.reflected.vulnerable') }}?q={{ urlencode('<script>alert(1)</script>') }}"
                           class="btn btn-danger btn-sm px-3" target="_blank">
                            <i class="bi bi-unlock me-1"></i> Test Vulnerable Page
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyPayload(id) {
    const input = document.getElementById(id);
    input.select();
    navigator.clipboard.writeText(input.value);
    const btn = input.nextElementSibling;
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check"></i>';
    btn.classList.replace('btn-outline-secondary', 'btn-success');
    setTimeout(() => { btn.innerHTML = orig; btn.classList.replace('btn-success', 'btn-outline-secondary'); }, 1500);
}
</script>
@endpush
@endsection
