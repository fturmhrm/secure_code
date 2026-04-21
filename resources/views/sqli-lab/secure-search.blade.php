@extends('layouts.app')
@section('title', 'Secure Search - SQLi Prevention')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ SECURE</span>
                <h4 class="fw-bold mb-0">Secure Search Methods</h4>
            </div>
            <p class="text-muted small mb-0">4 cara aman melakukan query database di Laravel.</p>
        </div>
        <a href="{{ route('sqli-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    {{-- Search Form --}}
    <div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-search me-2 text-success"></i>Cari Produk (Secure)</h6>
            <form method="GET" action="{{ route('sqli-lab.secure-search') }}">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control bg-light border-0"
                            placeholder="Cari nama produk..." value="{{ $search ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <select name="method" class="form-select bg-light border-0">
                            <option value="eloquent" {{ ($method ?? '') == 'eloquent' ? 'selected' : '' }}>Eloquent ORM</option>
                            <option value="query_builder" {{ ($method ?? '') == 'query_builder' ? 'selected' : '' }}>Query Builder</option>
                            <option value="param_binding" {{ ($method ?? '') == 'param_binding' ? 'selected' : '' }}>Parameter Binding (?)</option>
                            <option value="named_binding" {{ ($method ?? '') == 'named_binding' ? 'selected' : '' }}>Named Binding (:name)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-search me-1"></i>Cari</button>
                    </div>
                </div>
            </form>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <span class="text-muted small fw-semibold me-1">Test payload:</span>
                @foreach(["'", "' OR '1'='1", "' UNION SELECT 1,2,3,4,5-- ", "admin'-- "] as $p)
                <button class="btn btn-outline-secondary btn-sm payload-btn" data-payload="{{ $p }}"><code style="font-size:0.7rem">{{ $p }}</code></button>
                @endforeach
            </div>
            <div class="alert alert-success border-0 small mt-2 mb-0">
                <i class="bi bi-info-circle me-1"></i>Payload akan diperlakukan sebagai <strong>text biasa</strong>, bukan SQL command!
            </div>
        </div>
    </div>

    @if(isset($codeUsed))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code me-2"></i>Metode: {{ ucfirst(str_replace('_',' ',$method ?? 'eloquent')) }}</span></div>
            <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>{!! $codeUsed !!}</code></pre>
        </div>
    </div>
    @endif

    @if(isset($products) && count($products) > 0)
    <div class="card border-0 shadow-sm mb-4">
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
                            <td class="px-4">{{ $product->id ?? $product['id'] ?? '-' }}</td>
                            <td class="fw-semibold">{{ $product->name ?? $product['name'] ?? '-' }}</td>
                            <td>Rp {{ number_format($product->price ?? $product['price'] ?? 0) }}</td>
                            <td class="text-muted">{{ Str::limit($product->description ?? $product['description'] ?? '-', 30) }}</td>
                            <td class="px-4">{{ $product->stock ?? $product['stock'] ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @elseif(isset($search))
    <div class="alert alert-info border-0 shadow-sm small mb-4">
        <i class="bi bi-info-circle me-1"></i>Tidak ada produk untuk "{{ $search }}" — Input diperlakukan sebagai text literal, bukan SQL command.
    </div>
    @endif

    {{-- 4 Methods --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2 text-success"></i>Perbandingan 4 Metode Secure</h6>
            <div class="row g-3">
                @php $methods = [
                    ['title'=>'1. Eloquent ORM','badge'=>'⭐ Recommended','code'=>"SqliLabProduct::where('name', 'LIKE', '%' . \$search . '%')\n    ->get();",'notes'=>['Otomatis escape input','Type-safe dan readable','Built-in model features']],
                    ['title'=>'2. Query Builder','badge'=>'⭐ Recommended','code'=>"DB::table('sqli_lab_products')\n    ->where('name', 'LIKE', '%' . \$search . '%')\n    ->get();",'notes'=>['Fluent interface','Tidak perlu model','Otomatis parameterized']],
                    ['title'=>'3. Parameter Binding (?)','badge'=>'Good','code'=>"DB::select(\n    \"SELECT * FROM sqli_lab_products\n     WHERE name LIKE ?\",\n    ['%' . \$search . '%']\n);",'notes'=>['Raw SQL dengan binding','? = positional parameter','Urutan penting!']],
                    ['title'=>'4. Named Binding (:name)','badge'=>'Good','code'=>"DB::select(\n    \"SELECT * FROM sqli_lab_products\n     WHERE name LIKE :search\",\n    ['search' => '%' . \$search . '%']\n);",'notes'=>['Raw SQL dengan named params','Lebih readable','Urutan tidak penting']],
                ]; @endphp
                @foreach($methods as $m)
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="fw-semibold small">{{ $m['title'] }}</span>
                            <span class="badge bg-success-subtle text-success" style="font-size:0.65rem">{{ $m['badge'] }}</span>
                        </div>
                        <pre class="bg-dark text-light p-2 rounded-3 mb-2 small" style="font-size:0.7rem"><code>{{ $m['code'] }}</code></pre>
                        <ul class="small text-muted mb-0 ps-3">
                            @foreach($m['notes'] as $n)<li>{{ $n }}</li>@endforeach
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Why Secure --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-question-circle me-2 text-info"></i>Mengapa Ini Aman?</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light">
                        <div class="fw-semibold small mb-2">✓ Prepared Statements</div>
                        <p class="text-muted small mb-2">Query dan data dikirim terpisah ke database. Database tahu mana yang query structure dan mana yang data.</p>
                        <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>PREPARE stmt FROM 'SELECT * FROM users WHERE name = ?';
EXECUTE stmt USING 'John';</code></pre>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light">
                        <div class="fw-semibold small mb-2">✓ Automatic Escaping</div>
                        <p class="text-muted small mb-2">Karakter berbahaya otomatis di-escape sehingga diperlakukan sebagai string literal.</p>
                        <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>// Input: ' OR '1'='1
// Setelah escape: \' OR \'1\'=\'1
// Menjadi pencarian literal!</code></pre>
                    </div>
                </div>
            </div>
            <div class="alert alert-success border-0 small mt-3 mb-0">
                <i class="bi bi-check-circle-fill me-1"></i>
                <strong>Kesimpulan:</strong> Dengan prepared statements, input user <strong>TIDAK PERNAH bisa mengubah struktur query</strong>. Input selalu diperlakukan sebagai DATA, bukan SQL CODE.
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('sqli-lab.blind-sqli') }}" class="btn btn-outline-danger btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Blind SQLi</a>
        <a href="{{ route('sqli-lab.cheatsheet') }}" class="btn btn-dark btn-sm px-4"><i class="bi bi-file-code me-1"></i> Cheatsheet</a>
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
