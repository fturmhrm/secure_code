@extends('layouts.app')

@section('title', 'Edit Tiket #' . $ticket->id)

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <h4 class="fw-bold mb-0">Edit Tiket #{{ $ticket->id }}</h4>
            <p class="text-muted small mb-0">Dibuat {{ $ticket->created_at->diffForHumans() }}</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    @if($errors->any())
                    <div class="alert alert-danger border-0 border-start border-danger border-4 small mb-4">
                        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-2 ps-3">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-4">

                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold small text-muted text-uppercase">Judul Tiket</label>
                                <input type="text" name="title" id="title"
                                    class="form-control bg-light border-0 @error('title') is-invalid @enderror"
                                    value="{{ old('title', $ticket->title) }}" required>
                                @error('title')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>

                            @if(auth()->user()->hasAnyRole(['admin', 'staff']))
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold small text-muted text-uppercase">Status</label>
                                <select name="status" id="status" class="form-select bg-light border-0">
                                    <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="resolved" {{ old('status', $ticket->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            @endif

                            <div class="{{ auth()->user()->hasAnyRole(['admin', 'staff']) ? 'col-md-6' : 'col-12' }}">
                                <label for="priority" class="form-label fw-semibold small text-muted text-uppercase">Prioritas</label>
                                <select name="priority" id="priority" class="form-select bg-light border-0">
                                    <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority', $ticket->priority) == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold small text-muted text-uppercase">Deskripsi</label>
                                <textarea name="description" id="description"
                                    class="form-control bg-light border-0 @error('description') is-invalid @enderror"
                                    rows="5" required>{{ old('description', $ticket->description) }}</textarea>
                                @error('description')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                                    <i class="bi bi-save me-2"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-outline-secondary px-4 py-2">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Info Tiket</h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="small text-muted">Status Saat Ini</span>
                            <span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="small text-muted">Login Sebagai</span>
                            <span class="fw-semibold small">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span class="small text-muted">Role</span>
                            <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst(Auth::user()->role) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @can('delete', $ticket)
            <div class="card border-0 shadow-sm border-danger border-opacity-25">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-2 small text-danger text-uppercase">Zona Berbahaya</h6>
                    <p class="small text-muted mb-3">Tindakan ini tidak dapat dibatalkan.</p>
                    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus permanen tiket ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash3 me-1"></i> Hapus Tiket Ini
                        </button>
                    </form>
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection
