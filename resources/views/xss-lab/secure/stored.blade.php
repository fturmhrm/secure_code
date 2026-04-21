@extends('layouts.app')
@section('title', 'Stored XSS - Secure')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ SECURE</span>
                <h4 class="fw-bold mb-0">Stored XSS — Secure</h4>
            </div>
            <p class="text-muted small mb-0">Komentar ditampilkan dengan Blade auto-escape. Script berbahaya ditampilkan sebagai teks biasa.</p>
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

            <div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-chat-dots me-2 text-success"></i>Tambah Komentar (SECURE)</h6>
                    <form action="{{ route('xss-lab.stored.secure.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id ?? 1 }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Nama</label>
                            <input type="text" name="author_name" class="form-control bg-light border-0 @error('author_name') is-invalid @enderror"
                                required maxlength="100" value="{{ old('author_name') }}" placeholder="Masukkan nama Anda">
                            @error('author_name')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Komentar</label>
                            <textarea name="content" rows="3" class="form-control bg-light border-0 @error('content') is-invalid @enderror"
                                required maxlength="1000" placeholder="Tulis komentar Anda...">{{ old('content') }}</textarea>
                            @error('content')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-success btn-sm px-4">
                            <i class="bi bi-send me-1"></i> Kirim Komentar
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2 text-success"></i>Komentar ({{ $comments->count() }})</h6>
                    @forelse($comments as $comment)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="small">{{ $comment->author_name }}</strong>
                            <span class="text-muted" style="font-size:0.72rem">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="mt-1 small">{!! nl2br(e($comment->content)) !!}</div>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0"><i class="bi bi-chat me-1"></i>Belum ada komentar.</p>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Kode Secure</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">{{-- ✅ SECURE! Auto-escape --}}</span>
&lt;strong&gt;<span class="text-success">@{{ $comment->author_name }}</span>&lt;/strong&gt;

<span class="text-success">{{-- ✅ nl2br() + e() untuk line breaks --}}</span>
&lt;p&gt;<span class="text-success">{!! nl2br(e($comment->content)) !!}</span>&lt;/p&gt;

<span class="text-muted">{{-- e() = htmlspecialchars() --}}
{{-- nl2br() mengkonversi newlines ke &lt;br&gt; --}}
{{-- Kombinasi: line breaks tetap ada, tapi aman dari XSS --}}</span></code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-shield me-2"></i>Validasi di Controller</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ SECURE: Validasi input</span>
$validated = $request->validate([
    'ticket_id'   => 'required|exists:tickets,id',
    'author_name' => 'required|string|max:100',
    'content'     => 'required|string|max:1000',
]);

Comment::create($validated);
<span class="text-muted">// Blade akan otomatis escape saat menampilkan</span></code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3 border-success border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-success"></i>Cara Testing</h6>
                    <p class="text-muted small mb-3">Coba submit payload yang sama:</p>
                    <code class="d-block bg-light p-2 rounded mb-3 small" style="font-size:0.7rem">&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
                    <div class="text-success small"><i class="bi bi-check-circle me-1"></i><strong>Aman!</strong> Script ditampilkan sebagai TEKS biasa, tidak dieksekusi.</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 text-center p-3">
                <p class="text-muted small mb-2">Bandingkan dengan versi vulnerable:</p>
                <a href="{{ route('xss-lab.stored.vulnerable') }}" class="btn btn-outline-danger btn-sm px-4">
                    <i class="bi bi-unlock me-1"></i> Versi Vulnerable
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Best Practices</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Validasi semua input di server</li>
                        <li>Gunakan <code>@{{ }}</code> untuk output</li>
                        <li>Gunakan <code>e()</code> jika perlu <code>nl2br()</code></li>
                        <li>Set <code>maxlength</code> di form dan validasi</li>
                        <li>Pertimbangkan HTML Purifier untuk rich text</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
