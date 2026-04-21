@extends('layouts.app')
@section('title', 'Reflected XSS - Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE</span>
                <h4 class="fw-bold mb-0">Reflected XSS — Vulnerable</h4>
            </div>
            <p class="text-muted small mb-0">Halaman ini SENGAJA dibuat vulnerable untuk demonstrasi.</p>
        </div>
        <a href="{{ route('xss-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Halaman ini menggunakan <code>{!! !!}</code> dengan user input. Jangan gunakan pola ini di production!
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-search me-2 text-danger"></i>Pencarian Tiket (VULNERABLE)</h6>
                    <form action="{{ route('xss-lab.reflected.vulnerable') }}" method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control bg-light border-0"
                                placeholder="Cari tiket..." value="{{ $searchQuery }}">
                            <button type="submit" class="btn btn-danger px-3"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                    @if($searchQuery)
                    <div class="alert alert-secondary small">
                        <strong>Hasil pencarian untuk:</strong>
                        {{-- ❌ VULNERABLE! User input langsung di-render tanpa escape --}}
                        {!! $searchQuery !!}
                    </div>
                    @endif
                    <p class="text-muted small">(Tidak ada hasil ditemukan — ini hanya demo)</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Vulnerable</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">{{-- ❌ VULNERABLE CODE --}}</span>
&lt;div class="alert"&gt;
    Hasil pencarian untuk: <span class="text-danger">{!! $searchQuery !!}</span>
&lt;/div&gt;

<span class="text-muted">{{-- $searchQuery langsung dari user tanpa escaping! --}}
{{-- Jika user memasukkan: &lt;script&gt;alert('XSS')&lt;/script&gt; --}}
{{-- Script akan DIEKSEKUSI! --}}</span></code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3 border-warning border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Cara Testing</h6>
                    <p class="text-muted small mb-3">Coba masukkan payload berikut di form pencarian:</p>
                    <div class="d-flex flex-column gap-2">
                        @foreach(["<script>alert('XSS')</script>","<img src=x onerror=alert('XSS')>","<svg onload=alert('XSS')>"] as $p)
                        <code class="d-block bg-light p-2 rounded small" style="font-size:0.7rem">{{ $p }}</code>
                        @endforeach
                    </div>
                    <div class="text-muted mt-2 small">Jika muncul alert popup, berarti XSS berhasil!</div>
                </div>
            </div>
            <div class="card border-0 shadow-sm text-center p-3">
                <p class="text-muted small mb-2">Lihat versi yang sudah diperbaiki:</p>
                <a href="{{ route('xss-lab.reflected.secure') }}" class="btn btn-success btn-sm px-4">
                    <i class="bi bi-shield-check me-1"></i> Versi Secure
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
