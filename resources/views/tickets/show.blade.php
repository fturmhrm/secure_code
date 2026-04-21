@extends('layouts.app')

@section('title', 'Tiket #' . $ticket->id)

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <h4 class="fw-bold mb-0">{{ $ticket->title }}</h4>
            <span class="text-muted small">Tiket #{{ $ticket->id }} · {{ $ticket->created_at->format('d M Y, H:i') }}</span>
        </div>
    </div>

    <div class="row g-4">

        {{-- Konten Utama --}}
        <div class="col-lg-8">

            {{-- Deskripsi --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-muted small text-uppercase">Rincian Permasalahan</h6>
                    <div class="text-dark" style="line-height:1.8">
                        {!! nl2br(e($ticket->description)) !!}
                    </div>
                </div>
            </div>

            {{-- Aksi --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <h6 class="fw-bold mb-2 small text-muted text-uppercase">Kontrol Status</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @can('update', $ticket)
                                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-primary btn-sm px-3">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                @endcan
                                @can('changeStatus', $ticket)
                                    @if($ticket->status !== 'in_progress')
                                    <form action="{{ route('tickets.update-status', $ticket) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="in_progress">
                                        <button type="submit" class="btn btn-outline-info btn-sm px-3">Proses</button>
                                    </form>
                                    @endif
                                    @if($ticket->status !== 'closed')
                                    <form action="{{ route('tickets.update-status', $ticket) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="closed">
                                        <button type="submit" class="btn btn-outline-success btn-sm px-3">Tutup</button>
                                    </form>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        @can('assign-tickets')
                        <div class="col-md-5">
                            <h6 class="fw-bold mb-2 small text-muted text-uppercase">Tugaskan Petugas</h6>
                            <form action="{{ route('tickets.assign', $ticket) }}" method="POST" class="d-flex gap-2">
                                @csrf @method('PATCH')
                                <select name="assigned_to" class="form-select form-select-sm">
                                    <option value="">-- Lepas --</option>
                                    @foreach($staffList ?? [] as $staff)
                                    <option value="{{ $staff->id }}" {{ $ticket->assigned_to == $staff->id ? 'selected' : '' }}>
                                        {{ $staff->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-dark btn-sm px-3">Set</button>
                            </form>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- Komentar --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-chat-left-text text-primary"></i> Diskusi
                        <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $ticket->comments->count() }}</span>
                    </h6>

                    {{-- Form Komentar --}}
                    <div class="mb-4 p-3 rounded-3 bg-light">
                        <form action="{{ route('comments.store', $ticket) }}" method="POST">
                            @csrf
                            <textarea name="content" id="content" rows="3"
                                class="form-control border-0 bg-white mb-2 @error('content') is-invalid @enderror"
                                placeholder="Tambahkan tanggapan atau solusi..." required minlength="3" maxlength="2000">{{ old('content') }}</textarea>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size:0.72rem" id="charCounter">2000 karakter tersisa</span>
                                <button type="submit" class="btn btn-dark btn-sm px-4">
                                    Kirim <i class="bi bi-send-fill ms-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- List Komentar --}}
                    <div class="d-flex flex-column gap-3">
                        @forelse($ticket->comments as $comment)
                        <div class="p-3 rounded-3 border bg-white">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                        style="width:34px;height:34px;font-size:0.8rem;flex-shrink:0">
                                        {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-semibold small">{{ $comment->user->name ?? 'Unknown' }}</span>
                                        @if($comment->user_id === $ticket->user_id)
                                            <span class="badge bg-info-subtle text-info ms-1" style="font-size:0.65rem">Author</span>
                                        @endif
                                        <div class="text-muted" style="font-size:0.72rem">{{ $comment->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                @if(auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Hapus komentar?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger border-0 bg-transparent p-0">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            <div class="small text-dark ps-5" style="line-height:1.6">
                                {!! nl2br(e($comment->content)) !!}
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-chat-square-dots fs-2 d-block mb-2 opacity-25"></i>
                            <span class="small">Belum ada diskusi.</span>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3" style="position:sticky;top:1rem">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Detail Tiket</h6>

                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div class="text-muted small mb-1">Status & Prioritas</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge {{ $ticket->status_badge }} rounded-pill text-capitalize">
                                    {{ str_replace('_', ' ', $ticket->status) }}
                                </span>
                                <span class="badge {{ $ticket->priority_badge }} bg-opacity-10 text-capitalize border">
                                    {{ $ticket->priority }} Priority
                                </span>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <div class="text-muted small mb-2">Pelapor</div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold"
                                    style="width:34px;height:34px;font-size:0.8rem;flex-shrink:0">
                                    {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $ticket->user->name ?? 'Unknown' }}</div>
                                    <div class="text-muted" style="font-size:0.72rem">{{ $ticket->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <div class="text-muted small mb-2">Petugas</div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center fw-bold"
                                    style="width:34px;height:34px;font-size:0.8rem;flex-shrink:0">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <div class="fw-semibold small">{{ $ticket->assignee->name ?? 'Belum Ditugaskan' }}</div>
                            </div>
                        </div>

                        <div class="border-top pt-3 p-2 rounded-3 bg-success bg-opacity-10">
                            <div class="small text-success fw-semibold mb-1">
                                <i class="bi bi-shield-lock-fill me-1"></i> Data Protection
                            </div>
                            <div class="text-muted" style="font-size:0.72rem">Dilindungi sistem otorisasi RBAC dan enkripsi SSL.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const textarea = document.getElementById('content');
        const counter = document.getElementById('charCounter');
        if (textarea && counter) {
            textarea.addEventListener('input', function() {
                const remaining = 2000 - this.value.length;
                counter.textContent = `${remaining} karakter tersisa`;
                counter.className = remaining < 100 ? 'text-danger fw-bold' : 'text-muted';
                counter.style.fontSize = '0.72rem';
            });
        }
    });
</script>
@endpush
@endsection
