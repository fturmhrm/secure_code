@extends('layouts.app')
@section('title', 'XSS Lab')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">XSS Lab</h4>
            <p class="text-muted small mb-0">Materi Hari 4 - Cross-Site Scripting</p>
        </div>
        <form action="{{ route('xss-lab.reset-comments') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm px-3" onclick="return confirm('Reset semua komentar?')">
                <i class="bi bi-arrow-clockwise me-1"></i> Reset Comments
            </button>
        </form>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>PERINGATAN:</strong> Lab ini HANYA untuk pembelajaran. Jangan gunakan teknik ini untuk menyerang website lain!
    </div>

    {{-- Lab Cards --}}
    <div class="row g-3 mb-4">
        @php $labs = [
            ['title'=>'Reflected XSS','color'=>'danger','icon'=>'bi-arrow-repeat','desc'=>'Payload dikirim via URL dan langsung di-reflect ke response tanpa disimpan.','items'=>['Payload ada di URL','Tidak disimpan di database','Korban harus klik link berbahaya'],'vuln'=>'xss-lab.reflected.vulnerable','secure'=>'xss-lab.reflected.secure'],
            ['title'=>'Stored XSS','color'=>'warning','icon'=>'bi-database','desc'=>'Payload disimpan di database dan dieksekusi setiap kali halaman dikunjungi.','items'=>['Payload tersimpan di database','Menyerang SEMUA pengunjung','Lebih berbahaya!'],'vuln'=>'xss-lab.stored.vulnerable','secure'=>'xss-lab.stored.secure'],
            ['title'=>'DOM-Based XSS','color'=>'info','icon'=>'bi-code-slash','desc'=>'Eksploitasi terjadi di client-side. Payload tidak pernah dikirim ke server.','items'=>['Manipulasi DOM via JavaScript','Server tidak melihat payload','Sulit dideteksi di server log'],'vuln'=>'xss-lab.dom.vulnerable','secure'=>'xss-lab.dom.secure'],
        ]; @endphp
        @foreach($labs as $lab)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="icon-box bg-{{ $lab['color'] }} bg-opacity-10 text-{{ $lab['color'] }} rounded-3 p-2 flex-shrink-0">
                            <i class="bi {{ $lab['icon'] }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ $lab['title'] }}</h6>
                    </div>
                    <p class="text-muted small mb-3">{{ $lab['desc'] }}</p>
                    <ul class="small text-muted ps-3 mb-4">
                        @foreach($lab['items'] as $item)<li>{{ $item }}</li>@endforeach
                    </ul>
                    <div class="d-flex gap-2">
                        <a href="{{ route($lab['vuln']) }}" class="btn btn-danger btn-sm flex-fill">
                            <i class="bi bi-unlock me-1"></i> Vulnerable
                        </a>
                        <a href="{{ route($lab['secure']) }}" class="btn btn-success btn-sm flex-fill">
                            <i class="bi bi-lock me-1"></i> Secure
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Payloads --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-terminal me-2 text-dark"></i>Payload untuk Testing</h6>
            <p class="text-muted small mb-3">Copy payload di bawah untuk testing di halaman vulnerable:</p>
            <div class="row g-2">
                @php $payloads = [
                    ['id'=>'p1','code'=>"<script>alert('XSS')</script>"],
                    ['id'=>'p2','code'=>"<img src=x onerror=alert('XSS')>"],
                    ['id'=>'p3','code'=>"<svg onload=alert('XSS')>"],
                    ['id'=>'p4','code'=>"<body onload=alert('XSS')>"],
                    ['id'=>'p5','code'=>"<input onfocus=alert('XSS') autofocus>"],
                    ['id'=>'p6','code'=>"<marquee onstart=alert('XSS')>"],
                ]; @endphp
                @foreach($payloads as $p)
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 p-2 bg-light rounded-3">
                        <code class="small flex-grow-1" id="{{ $p['id'] }}">{{ $p['code'] }}</code>
                        <button class="btn btn-sm btn-outline-secondary flex-shrink-0" onclick="copyPayload('{{ $p['id'] }}')">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Blade Escape --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-braces me-2 text-primary"></i>Perbandingan @{{ }} vs @{!! !!}</h6>
            @php $maliciousInput = "<script>alert(\"XSS\")</script>"; @endphp
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-success border-opacity-25">
                        <div class="px-3 py-2 bg-success-subtle"><span class="small fw-semibold text-success">✓ AMAN: @{{ $input }}</span></div>
                        <div class="p-3">
                            <div class="text-muted small mb-1">Output:</div>
                            <div class="bg-light p-2 rounded small">{{ $maliciousInput }}</div>
                            <div class="text-success mt-2" style="font-size:0.72rem">Script ditampilkan sebagai TEKS, tidak dieksekusi!</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded-3 overflow-hidden border border-danger border-opacity-25">
                        <div class="px-3 py-2 bg-danger-subtle"><span class="small fw-semibold text-danger">❌ BERBAHAYA: {!! $input !!}</span></div>
                        <div class="p-3">
                            <div class="text-muted small mb-1">Output:</div>
                            <div class="bg-light p-2 rounded small text-danger">[Script akan dieksekusi oleh browser!]</div>
                            <div class="text-danger mt-2" style="font-size:0.72rem">Script akan DIEKSEKUSI! Jangan gunakan dengan user input!</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>.icon-box { flex-shrink: 0; }</style>
@endpush

@push('scripts')
<script>
function copyPayload(id) {
    const el = document.getElementById(id);
    const ta = document.createElement('textarea');
    ta.innerHTML = el.textContent;
    navigator.clipboard.writeText(ta.value).then(() => alert('Payload copied!'));
}
</script>
@endpush
@endsection
