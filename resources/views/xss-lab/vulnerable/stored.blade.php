@extends('layouts.app')
@section('title', 'Stored XSS - Vulnerable')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger px-2 py-1">⚠ VULNERABLE</span>
                <h4 class="fw-bold mb-0">Stored XSS — Vulnerable</h4>
            </div>
            <p class="text-muted small mb-0">Komentar disimpan dan ditampilkan <strong>TANPA escaping</strong>. XSS payload dieksekusi setiap kali halaman dibuka!</p>
        </div>
        <a href="{{ route('xss-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1">{{ $ticket->title ?? 'Sample Ticket' }}</h6>
                    <p class="text-muted small mb-0">{{ $ticket->description ?? 'Deskripsi tiket untuk demo stored XSS.' }}</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-chat-dots me-2 text-danger"></i>Tambah Komentar (VULNERABLE)</h6>
                    <form action="{{ route('xss-lab.stored.vulnerable.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id ?? 1 }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Nama</label>
                            <input type="text" name="author_name" class="form-control bg-light border-0" required placeholder="Masukkan nama Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Komentar</label>
                            <textarea name="content" rows="3" class="form-control bg-light border-0" required placeholder="Tulis komentar Anda..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm px-4">
                            <i class="bi bi-send me-1"></i> Kirim Komentar
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4 border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-danger"></i>Komentar ({{ $comments->count() }})</h6>
                    @forelse($comments as $comment)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="small">
                                {{-- ❌ VULNERABLE! Nama tanpa escape --}}
                                {!! $comment->author_name !!}
                            </strong>
                            <span class="text-muted" style="font-size:0.72rem">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="mt-1 small">
                            {{-- ❌ VULNERABLE! Konten tanpa escape --}}
                            {!! $comment->content !!}
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0"><i class="bi bi-chat me-1"></i>Belum ada komentar.</p>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Vulnerable</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">{{-- ❌ VULNERABLE! --}}</span>
&lt;strong&gt;<span class="text-danger">{!! $comment->author_name !!}</span>&lt;/strong&gt;
&lt;p&gt;<span class="text-danger">{!! $comment->content !!}</span>&lt;/p&gt;

<span class="text-muted">{{-- Jika user menyimpan: &lt;script&gt;alert('XSS')&lt;/script&gt; --}}
{{-- Script akan dieksekusi SETIAP KALI halaman dibuka! --}}
{{-- SEMUA pengunjung akan terkena! --}}</span></code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3 border-warning border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Cara Testing</h6>
                    <p class="text-muted small mb-3">Coba submit komentar dengan payload:</p>
                    <div class="small fw-semibold text-muted mb-1">Di field Nama:</div>
                    <code class="d-block bg-light p-2 rounded mb-3 small" style="font-size:0.7rem">Hacker&lt;img src=x onerror=alert('Name XSS')&gt;</code>
                    <div class="small fw-semibold text-muted mb-1">Di field Komentar:</div>
                    <code class="d-block bg-light p-2 rounded mb-3 small" style="font-size:0.7rem">Komentar&lt;script&gt;alert('Content XSS')&lt;/script&gt;</code>
                    <div class="alert alert-warning border-0 small mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <strong>Berbahaya!</strong> Payload tersimpan di database dan akan menyerang SEMUA pengunjung!
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 text-center p-3">
                <p class="text-muted small mb-2">Lihat versi yang sudah diperbaiki:</p>
                <a href="{{ route('xss-lab.stored.secure') }}" class="btn btn-success btn-sm px-4">
                    <i class="bi bi-shield-check me-1"></i> Versi Secure
                </a>
            </div>

            <div class="card border-0 shadow-sm text-center p-3">
                <p class="text-muted small mb-2">Reset komentar?</p>
                <form action="{{ route('xss-lab.reset-comments') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-trash me-1"></i> Hapus Semua Komentar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
