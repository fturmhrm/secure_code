@extends('layouts.app')
@section('title', 'Vulnerable - Edit Tiket #' . $ticket->id)
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('bac-lab.vulnerable.tickets.show', $ticket) }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger px-2 py-1">⚠ IDOR pada UPDATE</span>
                <h4 class="fw-bold mb-0">Edit Tiket #{{ $ticket->id }}</h4>
            </div>
        </div>
    </div>

    @if($ticket->user_id !== auth()->id())
    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>BERBAHAYA!</strong> Anda bisa mengedit tiket milik <strong>{{ $ticket->user->name }}</strong>!
        Attacker bisa memodifikasi/merusak data orang lain.
    </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    @if($ticket->user_id !== auth()->id())
                    <div class="alert alert-warning small mb-3">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <strong>Tiket milik:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})
                    </div>
                    @endif

                    <form action="{{ route('bac-lab.vulnerable.tickets.update', $ticket) }}" method="POST">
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
                                <select name="status" class="form-select bg-light border-0">
                                    @foreach(['open','in_progress','resolved','closed'] as $s)
                                    <option value="{{ $s }}" {{ $ticket->status == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger px-4 fw-semibold">
                                <i class="bi bi-save me-2"></i> Update (VULNERABLE)
                            </button>
                            <a href="{{ route('bac-lab.vulnerable.tickets.show', $ticket) }}" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>VulnerableController.php</span></div>
                    <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-danger">// ❌ VULNERABLE!</span>
public function update(
    Request $request, $id)
{
    $validated = $request->validate([...]);

    <span class="text-danger">// Langsung update tanpa check!</span>
    $ticket = Ticket::findOrFail($id);
    $ticket->update($validated);

    <span class="text-danger">// Attacker bisa ubah data victim!</span>
    return redirect()->route(...);
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
