@extends('layouts.app')
@section('title', 'Vulnerable Search - SQLi Demo')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE</span>
                <h4 class="fw-bold mb-0">Vulnerable Product Search</h4>
            </div>
            <p class="text-muted small mb-0">Demo search endpoint dengan SQL Injection vulnerability.</p>
        </div>
        <a href="{{ route('sqli-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-octagon-fill me-2"></i>
        Halaman ini menggunakan kode yang <strong>SENGAJA VULNERABLE</strong>. Jangan gunakan pattern ini di production!
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            {{-- Search Form --}}
            <div class="card border-0 shadow-sm mb-3 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-search me-2 text-danger"></i>Cari Produk</h6>
                    <form method="GET" action="{{ route('sqli-lab.vulnerable-search') }}">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control bg-light border-0"
                                placeholder="Cari nama produk..." value="{{ $search ?? '' }}">
                            <button type="submit" class="btn btn-danger px-3"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Payloads --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2 text-warning"></i>Contoh Payload</h6>
                    <div class="alert alert-info border-0 small mb-3">
                        <i class="bi bi-database me-1"></i>
                        <strong>Tabel:</strong> sqli_lab_products<br>
                        <code style="font-size:0.7rem">id, name, price, description, stock, created_at, updated_at</code>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        @php $payloads = [
                            ['label'=>"1. Test Vulnerability",'payload'=>"'",'note'=>'Jika muncul error SQL = vulnerable!'],
                            ['label'=>"2. OR True (Tampilkan Semua)",'payload'=>"' OR '1'='1",'note'=>'Bypass filter, tampilkan semua produk'],
                            ['label'=>"3. UNION Inject Fake Product",'payload'=>"' UNION SELECT 999, 'HACKED!', 0.00, 'Injected via SQLi', 0, NOW(), NOW()-- ",'note'=>'Inject produk palsu ke hasil'],
                            ['label'=>"4. UNION Lihat DB Version",'payload'=>"' UNION SELECT 1, version(), 0, current_database(), 0, NOW(), NOW()-- ",'note'=>'Bocorkan info database!'],
                            ['label'=>"5. Comment Out",'payload'=>"laptop' OR 1=1-- ",'note'=>'Cari "laptop" + bypass dengan OR 1=1'],
                        ]; @endphp
                        @foreach($payloads as $p)
                        <div>
                            <div class="small fw-semibold text-muted mb-1">{{ $p['label'] }}</div>
                            <button class="btn btn-outline-danger btn-sm w-100 text-start payload-btn" data-payload="{{ $p['payload'] }}">
                                <code style="font-size:0.7rem">{{ Str::limit($p['payload'], 35) }}</code>
                            </button>
                            <div class="text-muted mt-1" style="font-size:0.7rem">{{ $p['note'] }}</div>
                        </div>
                        @endforeach
                    </div>
                    <div class="alert alert-warning border-0 small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        <code>--</code> = Comment di PostgreSQL & MySQL. <code>#</code> = MySQL only.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            @if(isset($query))
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
                        <i class="bi bi-code text-muted small"></i>
                        <span class="text-muted small font-monospace">Query yang Dieksekusi</span>
                    </div>
                    <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem;white-space:pre-wrap"><code>{{ $query }}</code></pre>
                </div>
            </div>
            @endif

            @if(isset($error))
            <div class="alert alert-danger border-0 shadow-sm small mb-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-x-circle me-1"></i>SQL Error</h6>
                <pre class="mb-2 small" style="white-space:pre-wrap">{{ $error }}</pre>
                <div class="text-muted"><i class="bi bi-lightbulb me-1"></i>Error ini menunjukkan vulnerability! Attacker bisa menggunakan informasi ini.</div>
            </div>
            @endif

            @if(isset($products) && count($products) > 0)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-0">
                    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                        <span class="fw-semibold small">Hasil Pencarian</span>
                        <span class="badge bg-secondary-subtle text-secondary">{{ count($products) }} item</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-2 border-0 text-muted fw-bold">ID</th>
                                    <th class="py-2 border-0 text-muted fw-bold">NAMA</th>
                                    <th class="py-2 border-0 text-muted fw-bold">HARGA</th>
                                    <th class="py-2 border-0 text-muted fw-bold">DESKRIPSI</th>
                                    <th class="px-4 py-2 border-0 text-muted fw-bold">STOCK</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr>
                                    <td class="px-4">{{ $product->id }}</td>
                                    <td>
                                        <span class="{{ str_contains($product->name ?? '', '@') ? 'text-danger fw-bold' : 'fw-semibold' }}">{{ $product->name }}</span>
                                        @if(str_contains($product->name ?? '', '@'))
                                            <span class="badge bg-danger-subtle text-danger ms-1" style="font-size:0.65rem">LEAKED!</span>
                                        @endif
                                    </td>
                                    <td>@if(is_numeric($product->price)) Rp {{ number_format($product->price) }} @else <span class="text-danger">{{ $product->price }}</span> @endif</td>
                                    <td class="text-muted">{{ Str::limit($product->description ?? '-', 30) }}</td>
                                    <td class="px-4">{{ $product->stock ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @elseif(isset($search) && !isset($error))
            <div class="alert alert-info border-0 shadow-sm small">
                <i class="bi bi-info-circle me-1"></i> Tidak ada produk ditemukan untuk "{{ $search }}"
            </div>
            @endif

            @if(!isset($search))
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-search fs-1 d-block mb-2 opacity-25"></i>
                    <span class="small">Masukkan kata kunci atau coba payload SQL Injection</span>
                </div>
            </div>
            @endif

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Vulnerable — JANGAN DITIRU!</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// VULNERABLE: String concatenation</span>
$query = "SELECT * FROM sqli_lab_products
          WHERE name LIKE '%<span class="text-danger">{$search}</span>%'";

try {
    $products = DB::select($query);
} catch (\Exception $e) {
    <span class="text-warning">// Exposing error = SECURITY RISK!</span>
    $error = $e->getMessage();
}</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('sqli-lab.how-it-works') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Cara Kerja</a>
        <a href="{{ route('sqli-lab.vulnerable-login') }}" class="btn btn-danger btn-sm px-4">Vulnerable Login <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.payload-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelector('input[name="search"]').value = this.dataset.payload;
    });
});
</script>
@endpush
@endsection
