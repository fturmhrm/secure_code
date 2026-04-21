@extends('layouts.app')
@section('title', 'Lab CSRF Protection')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lab CSRF Protection</h4>
        <p class="text-muted small mb-0">Minggu 3 - Hari 3: Cross-Site Request Forgery</p>
    </div>

    {{-- Definisi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-question-circle me-2 text-primary"></i>Apa itu CSRF?</h6>
            <p class="text-muted small mb-3">
                <strong>Cross-Site Request Forgery (CSRF)</strong> adalah serangan yang memaksa pengguna yang sudah login untuk melakukan aksi yang <span class="text-danger fw-bold">TIDAK DIINGINKAN</span> pada aplikasi web.
            </p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small text-danger mb-2"><i class="bi bi-exclamation-triangle me-1"></i>Dampak CSRF</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Transfer uang tanpa izin</li>
                            <li>Ubah email/password akun</li>
                            <li>Hapus data penting</li>
                            <li>Post konten berbahaya</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-success bg-opacity-5 border border-success border-opacity-25">
                        <div class="fw-semibold small text-success mb-2"><i class="bi bi-shield-check me-1"></i>Solusi: CSRF Token</div>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Token random per session</li>
                            <li>Disisipkan di setiap form</li>
                            <li>Divalidasi saat submit</li>
                            <li>Attacker tidak bisa tahu token</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CSRF vs XSS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-arrows-expand me-2 text-primary"></i>CSRF vs XSS</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">ASPEK</th>
                            <th class="border-0 py-2 text-muted fw-bold">CSRF</th>
                            <th class="border-0 py-2 text-muted fw-bold">XSS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rows = [
                            ['Target','Browser trust pada website','Server trust pada browser'],
                            ['Kemampuan','Hanya WRITE (melakukan aksi)','READ dan WRITE'],
                            ['Login Required?','Ya, victim harus sudah login','Tidak selalu'],
                            ['Protection','CSRF Token','Output Encoding'],
                            ['Request Origin','Cross-domain (attacker.com)','Same-domain (target.com)'],
                        ]; @endphp
                        @foreach($rows as $r)
                        <tr>
                            <td class="fw-semibold">{{ $r[0] }}</td>
                            <td class="text-muted">{{ $r[1] }}</td>
                            <td class="text-muted">{{ $r[2] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Lab Menu --}}
    <div class="row g-3 mb-4">
        @php $labs = [
            ['title'=>'Cara Kerja CSRF','color'=>'info','icon'=>'bi-lightbulb','desc'=>'Flow serangan CSRF, Same-Origin Policy, dan mekanisme CSRF token.','route'=>'csrf-lab.how-it-works','btn'=>'Pelajari'],
            ['title'=>'Demo Serangan CSRF','color'=>'danger','icon'=>'bi-bug','desc'=>'Simulasi serangan CSRF pada fitur transfer uang. Lihat bagaimana attacker bisa mencuri!','route'=>'csrf-lab.attack-demo','btn'=>'Coba Demo'],
            ['title'=>'Implementasi Protection','color'=>'success','icon'=>'bi-shield-check','desc'=>'Cara mengimplementasikan CSRF protection yang benar di form Laravel.','route'=>'csrf-lab.protection-demo','btn'=>'Pelajari'],
            ['title'=>'CSRF untuk AJAX','color'=>'warning','icon'=>'bi-lightning','desc'=>'Meta tag csrf-token, Header X-CSRF-TOKEN, Axios, dan Fetch API.','route'=>'csrf-lab.ajax-demo','btn'=>'Coba Demo'],
        ]; @endphp
        @foreach($labs as $lab)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="icon-box bg-{{ $lab['color'] }} bg-opacity-10 text-{{ $lab['color'] }} rounded-3 p-2 flex-shrink-0">
                            <i class="bi {{ $lab['icon'] }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ $lab['title'] }}</h6>
                    </div>
                    <p class="text-muted small mb-3">{{ $lab['desc'] }}</p>
                    <a href="{{ route($lab['route']) }}" class="btn btn-{{ $lab['color'] }} btn-sm px-3">{{ $lab['btn'] }}</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Quick Reference --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-code-slash me-2 text-primary"></i>Quick Reference</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small fw-semibold mb-2">Form dengan CSRF:</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;form method="POST" action="/transfer"&gt;
    @@csrf  {{-- Wajib! --}}
    &lt;input name="amount" ...&gt;
    &lt;button&gt;Transfer&lt;/button&gt;
&lt;/form&gt;</code></pre>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small fw-semibold mb-2">AJAX dengan CSRF:</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>fetch('/api/action', {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .content
    },
    body: JSON.stringify(data)
});</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <form action="{{ route('csrf-lab.reset') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm px-4">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua Demo Data
            </button>
        </form>
    </div>
</div>

@push('styles')
<style>.icon-box { flex-shrink: 0; }</style>
@endpush
@endsection
