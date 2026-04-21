@extends('layouts.app')
@section('title', 'Secure - Edit Tiket #' . $ticket->id)
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('bac-lab.secure.tickets.show', $ticket) }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success px-2 py-1">✓ EDIT AUTHORIZED</span>
                <h4 class="fw-bold mb-0">Edit Tiket #{{ $ticket->id }}</h4>
            </div>
            <p class="text-muted small mb-0">Policy check berhasil — Anda diizinkan mengedit tiket ini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('bac-lab.secure.tickets.update', $ticket) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Judul</label>
                            <input type="text" name="title" class="form-control bg-light border-0 @error('title') is-invalid @enderror"
                                value="{{ old('title', $ticket->title) }}" required>
                            @error('title')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Deskripsi</label>
                            <textarea name="description" class="form-control bg-light border-0 @error('description') is-invalid @enderror"
                                rows="4" required>{{ old('description', $ticket->description) }}</textarea>
                            @error('description')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Prioritas</label>
                                <select name="priority" class="form-select bg-light border-0">
                                    @foreach(['low','medium','high'] as $p)
                                    <option value="{{ $p }}" {{ $ticket->priority == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted text-uppercase">Status</label>
                                @if(auth()->user()->isAdmin())
                                <select name="status" class="form-select bg-light border-0">
                                    @foreach(['open','in_progress','resolved','closed'] as $s)
                                    <option value="{{ $s }}" {{ $ticket->status == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                    @endforeach
                                </select>
                                @else
                                <input type="text" class="form-control bg-light border-0" value="{{ ucfirst(str_replace('_',' ',$ticket->status)) }}" disabled>
                                <div class="text-muted mt-1" style="font-size:0.72rem">Hanya Admin yang bisa mengubah status</div>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4 fw-semibold">
                                <i class="bi bi-save me-2"></i> Simpan (SECURE)
                            </button>
                            <a href="{{ route('bac-lab.secure.tickets.show', $ticket) }}" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>SecureController + TicketPolicy</span></div>
                    <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ Policy Protected</span>
public function update(
    Request $request, Ticket $ticket)
{
    <span class="text-success">// authorizeResource() otomatis check</span>
    $validated = $request->validate([...]);
    $ticket->update($validated);
    return redirect()->route(...);
}

<span class="text-info">// TicketPolicy.php</span>
public function update(
    User $user, Ticket $ticket): bool
{
    <span class="text-success">// Hanya owner & belum closed</span>
    return $ticket->user_id === $user->id
        && $ticket->status !== 'closed';
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
