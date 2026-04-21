@extends('layouts.app')
@section('title', 'Demo: Stacks & Push')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Stacks & Push</h4>
            <p class="text-muted small mb-0">Menambahkan CSS/JS khusus per halaman tanpa mengubah layout utama.</p>
        </div>
        <a href="{{ route('demo-blade.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-1-circle me-2 text-primary"></i>Konsep @@stack dan @@push</h6>
                    <p class="text-muted small mb-3">Memungkinkan kita menambahkan CSS atau JavaScript khusus per halaman.</p>

                    <div class="small fw-semibold text-muted mb-2">Di Layout (app.blade.php):</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-3 small" style="font-size:0.72rem"><code>&lt;head&gt;
    ...
    @@stack('styles')  {{-- Stack untuk CSS --}}
&lt;/head&gt;
&lt;body&gt;
    ...
    @@stack('scripts') {{-- Stack untuk JS --}}
&lt;/body&gt;</code></pre>

                    <div class="small fw-semibold text-muted mb-2">Di Child View:</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>@@push('styles')
&lt;style&gt;
    .custom-class { color: red; }
&lt;/style&gt;
@@endpush

@@push('scripts')
&lt;script&gt;
    console.log('Loaded!');
&lt;/script&gt;
@@endpush</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-2-circle me-2 text-info"></i>@@prepend vs @@push</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="small fw-semibold text-muted mb-1">@@push (menambah di akhir):</div>
                            <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>@@push('scripts')
    &lt;script src="script1.js"&gt;&lt;/script&gt;
@@endpush
@@push('scripts')
    &lt;script src="script2.js"&gt;&lt;/script&gt;
@@endpush
<span class="text-muted">// Hasil: script1.js → script2.js</span></code></pre>
                        </div>
                        <div class="col-12">
                            <div class="small fw-semibold text-muted mb-1">@@prepend (menambah di awal):</div>
                            <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>@@push('scripts')
    &lt;script src="script1.js"&gt;&lt;/script&gt;
@@endpush
@@prepend('scripts')
    &lt;script src="script0.js"&gt;&lt;/script&gt;
@@endprepend
<span class="text-muted">// Hasil: script0.js → script1.js</span></code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-3-circle me-2 text-success"></i>Hasil @@push('styles')</h6>
                    <p class="text-muted small mb-3">CSS di bawah ini ditambahkan via <code>@@push('styles')</code> dan hanya berlaku di halaman ini.</p>
                    <div class="demo-box gradient-box mb-3">
                        <h6 class="mb-1">Gradient Box</h6>
                        <p class="mb-0 small">Hover untuk efek scale</p>
                    </div>
                    <div class="demo-box animated-border mb-3">
                        <h6 class="mb-1">Animated Border</h6>
                        <p class="mb-0 small">Border dengan gradient</p>
                    </div>
                    <div class="custom-highlight">
                        <h6 class="mb-1">Custom Highlight</h6>
                        <p class="mb-0 small">Styling khusus untuk callout</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-4-circle me-2 text-warning"></i>Demo @@push('scripts')</h6>
                    <p class="text-muted small mb-3">Klik tombol untuk melihat JavaScript yang ditambahkan via @@push:</p>
                    <div class="d-flex gap-2 mb-3">
                        <button id="demoButton" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-hand-index me-1"></i> Klik Saya
                        </button>
                        <button id="counterButton" class="btn btn-success btn-sm px-3">
                            <i class="bi bi-plus-circle me-1"></i> Counter: <span id="counter">0</span>
                        </button>
                    </div>
                    <div id="demoOutput" class="p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 small d-none">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        JavaScript dari @push('scripts') berjalan!
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('demo-blade.includes') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Sebelumnya</a>
        <a href="{{ route('xss-lab.index') }}" class="btn btn-danger btn-sm px-4">Lanjut: XSS Lab <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection


@push('styles')
<style>
    .demo-box { padding: 20px; border-radius: 10px; transition: all 0.3s ease; }
    .demo-box:hover { transform: scale(1.02); }
    .gradient-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .animated-border { border: 3px solid transparent; background: linear-gradient(white, white) padding-box, linear-gradient(45deg, #f093fb, #f5576c) border-box; }
    .custom-highlight { background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const demoButton = document.getElementById('demoButton');
    const demoOutput = document.getElementById('demoOutput');
    demoButton.addEventListener('click', function() {
        demoOutput.classList.remove('d-none');
        demoButton.innerHTML = '<i class="bi bi-check me-1"></i> Berhasil!';
        demoButton.classList.replace('btn-primary', 'btn-success');
    });

    const counterButton = document.getElementById('counterButton');
    const counter = document.getElementById('counter');
    let count = 0;
    counterButton.addEventListener('click', function() {
        count++;
        counter.textContent = count;
    });
});
</script>
@endpush
